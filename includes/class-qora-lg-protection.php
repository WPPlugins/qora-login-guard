<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Qora_LG_Protection {

	public function __construct() {
		add_filter( 'authenticate', array( $this, 'check_before_auth' ), 25, 3 );
		add_action( 'wp_login_failed', array( $this, 'on_login_failed' ), 10, 2 );
		add_action( 'wp_login', array( $this, 'on_login_success' ), 10, 2 );
	}

	private static function ip_in_list( $ip, $list_text ) {
		if ( empty( $list_text ) ) {
			return false;
		}
		$lines = array_filter( array_map( 'trim', explode( "\n", $list_text ) ) );
		foreach ( $lines as $rule ) {
			if ( $rule === $ip ) {
				return true;
			}
			if ( false !== strpos( $rule, '-' ) ) {
				list( $start, $end ) = array_map( 'trim', explode( '-', $rule, 2 ) );
				$ip_bin              = inet_pton( $ip );
				$start_bin           = inet_pton( $start );
				$end_bin             = inet_pton( $end );
				if ( false !== $ip_bin && false !== $start_bin && false !== $end_bin && strlen( $ip_bin ) === strlen( $start_bin ) && strlen( $ip_bin ) === strlen( $end_bin ) ) {
					if ( strcmp( $ip_bin, $start_bin ) >= 0 && strcmp( $ip_bin, $end_bin ) <= 0 ) {
						return true;
					}
				}
			}
			if ( false !== strpos( $rule, '/' ) && filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) ) {
				list( $subnet, $mask ) = array_pad( explode( '/', $rule, 2 ), 2, 32 );
				$mask = (int) $mask;
				if ( filter_var( $subnet, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) && $mask >= 0 && $mask <= 32 ) {
					$ip_long     = ip2long( $ip );
					$subnet_long = ip2long( $subnet );
					$mask_long   = 0 === $mask ? 0 : ( -1 << ( 32 - $mask ) );
					if ( ( $ip_long & $mask_long ) === ( $subnet_long & $mask_long ) ) {
						return true;
					}
				}
			}
		}
		return false;
	}

	private static function log_event( $ip, $username, $status ) {
		global $wpdb;
		$table = $wpdb->prefix . 'qora_lg_logs';
		$ua    = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Insert into custom plugin login logs table.
		$wpdb->insert(
			$table,
			array(
				'ip'         => substr( $ip, 0, 64 ),
				'username'   => substr( sanitize_user( $username, true ), 0, 100 ),
				'status'     => substr( sanitize_key( $status ), 0, 20 ),
				'user_agent' => substr( $ua, 0, 255 ),
				'created_at' => current_time( 'mysql', true ),
			),
			array( '%s', '%s', '%s', '%s', '%s' )
		);
	}

	private static function get_country_code( $ip, $s ) {
		if ( ! filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
			return '';
		}
		if ( ! empty( $_SERVER['HTTP_CF_IPCOUNTRY'] ) ) {
			$cf = strtoupper( sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_IPCOUNTRY'] ) ) );
			if ( preg_match( '/^[A-Z]{2}$/', $cf ) && 'XX' !== $cf && 'T1' !== $cf ) {
				return $cf;
			}
		}

		$cache_key = 'qora_lg_geo_' . md5( $ip );
		$cached    = get_transient( $cache_key );
		if ( is_string( $cached ) && '' !== $cached ) {
			return 'NONE' === $cached ? '' : $cached;
		}

		$provider = $s['country_provider'] ?? 'ipapi';
		$url      = '';
		if ( 'ip-api' === $provider ) {
			$url = 'http://ip-api.com/json/' . rawurlencode( $ip ) . '?fields=countryCode';
		} elseif ( 'custom' === $provider && ! empty( $s['country_custom_url'] ) ) {
			$url = str_replace( '{ip}', rawurlencode( $ip ), $s['country_custom_url'] );
		} else {
			$url = 'https://ipapi.co/' . rawurlencode( $ip ) . '/country/';
		}

		$res = wp_remote_get( $url, array( 'timeout' => 3 ) );
		$cc  = '';
		if ( ! is_wp_error( $res ) && 200 === wp_remote_retrieve_response_code( $res ) ) {
			$body = trim( wp_remote_retrieve_body( $res ) );
			if ( preg_match( '/^[A-Za-z]{2}$/', $body ) ) {
				$cc = strtoupper( $body );
			} else {
				$json = json_decode( $body, true );
				if ( is_array( $json ) ) {
					$raw_cc = $json['countryCode'] ?? ( $json['country_code'] ?? ( $json['country'] ?? '' ) );
					if ( is_string( $raw_cc ) && preg_match( '/^[A-Za-z]{2}$/', trim( $raw_cc ) ) ) {
						$cc = strtoupper( trim( $raw_cc ) );
					}
				}
			}
		}

		set_transient( $cache_key, $cc ? $cc : 'NONE', DAY_IN_SECONDS );
		return $cc;
	}

	private function send_alert( $message ) {
		$s = qora_lg_get_settings();
		if ( ! empty( $s['telegram_bot_token'] ) && ! empty( $s['telegram_chat_id'] ) ) {
			$url = 'https://api.telegram.org/bot' . rawurlencode( $s['telegram_bot_token'] ) . '/sendMessage';
			wp_remote_post(
				$url,
				array(
					'blocking' => false,
					'timeout'  => 4,
					'body'     => array(
						'chat_id' => $s['telegram_chat_id'],
						'text'    => $message,
					),
				)
			);
		}
		if ( ! empty( $s['notify_admin_email'] ) ) {
			$to  = ! empty( $s['notify_email_address'] ) && is_email( $s['notify_email_address'] ) ? $s['notify_email_address'] : get_option( 'admin_email' );
			$res = qora_lg_send_mail(
				$to,
				'[' . get_bloginfo( 'name' ) . '] Qora Login Guard Alert',
				$message
			);
			if ( is_wp_error( $res ) ) {
				$this->log_event( qora_lg_get_ip(), (string) $to, 'mail_err' );
			}
		}
	}

	public static function verify_ip_access( $username = '' ) {
		$s  = qora_lg_get_settings();
		$ip = qora_lg_get_ip();

		if ( self::ip_in_list( $ip, $s['whitelist_ips'] ) ) {
			return true;
		}

		if ( ! empty( $s['trusted_only'] ) ) {
			return new WP_Error( 'qora_lg_trusted_only', __( 'Access denied: only trusted IPs are allowed.', 'qora-login-guard' ) );
		}

		if ( self::ip_in_list( $ip, $s['blacklist_ips'] ) ) {
			return new WP_Error( 'qora_lg_blacklisted', __( 'Access denied: your IP is blacklisted.', 'qora-login-guard' ) );
		}

		// Country Blocking (uses same Whitelist bypass above).
		if ( ! empty( $s['country_enabled'] ) && ! empty( $s['country_codes'] ) && is_array( $s['country_codes'] ) ) {
			$cc = self::get_country_code( $ip, $s );
			if ( '' !== $cc ) {
				$action  = ( 'allow' === ( $s['country_action'] ?? 'block' ) ) ? 'allow' : 'block';
				$in_list = in_array( $cc, $s['country_codes'], true );
				if ( ( 'block' === $action && $in_list ) || ( 'allow' === $action && ! $in_list ) ) {
					if ( ! empty( $s['country_log'] ) ) {
						self::log_event( $ip, (string) $username, 'country_' . strtolower( $cc ) );
					}
					return new WP_Error( 'qora_lg_country_blocked', __( 'Access denied: login is not allowed from your country.', 'qora-login-guard' ) );
				}
			}
		}

		if ( ! empty( $s['bf_enabled'] ) ) {
			$lock_key = 'qora_lg_lock_' . md5( $ip );
			$until    = (int) get_transient( $lock_key );
			if ( $until > time() ) {
				$mins = max( 1, (int) ceil( ( $until - time() ) / 60 ) );
				return new WP_Error(
					'qora_lg_locked',
					sprintf(
						/* translators: %d: minutes remaining */
						__( 'Too many failed login attempts. Please try again in %d minute(s).', 'qora-login-guard' ),
						$mins
					)
				);
			}
		}

		return true;
	}

	public function check_before_auth( $user, $username, $password ) {
		if ( empty( $username ) && empty( $password ) ) {
			return $user;
		}
		$access = self::verify_ip_access( $username );
		if ( is_wp_error( $access ) ) {
			return $access;
		}

		return $user;
	}

	public function on_login_failed( $username, $error = null ) {
		$s  = qora_lg_get_settings();
		$ip = qora_lg_get_ip();

		$this->log_event( $ip, (string) $username, 'failed' );

		if ( empty( $s['bf_enabled'] ) || $this->ip_in_list( $ip, $s['whitelist_ips'] ) ) {
			return;
		}

		// Auto-blacklist if attacker uses forbidden bot usernames.
		$auto_users = array_filter( array_map( 'trim', explode( "\n", strtolower( $s['auto_ban_usernames'] ) ) ) );
		if ( $username && in_array( strtolower( $username ), $auto_users, true ) && ! username_exists( $username ) ) {
			$bl = trim( $s['blacklist_ips'] );
			if ( false === strpos( $bl, $ip ) ) {
				$s['blacklist_ips'] = trim( $bl . "\n" . $ip );
				if ( ! isset( $s['blacklist_dates'] ) || ! is_array( $s['blacklist_dates'] ) ) {
					$s['blacklist_dates'] = array();
				}
				$s['blacklist_dates'][ $ip ] = gmdate( 'd/m/Y' );
				update_option( QORA_LG_OPTION, $s );
			}
			$this->log_event( $ip, (string) $username, 'locked' );
			$this->send_alert( sprintf( 'Qora Login Guard: Auto-banned IP %s for trying username "%s" on %s', $ip, $username, home_url() ) );
			return;
		}

		$hash       = md5( $ip );
		$fail_key   = 'qora_lg_fail_' . $hash;
		$lock_key   = 'qora_lg_lock_' . $hash;
		$lcount_key = 'qora_lg_lcount_' . $hash;

		$fails = (int) get_transient( $fail_key ) + 1;
		$max_r = max( 1, (int) $s['max_retries'] );

		if ( $fails >= $max_r ) {
			delete_transient( $fail_key );
			$lockouts = (int) get_transient( $lcount_key ) + 1;
			$max_l    = max( 1, (int) $s['max_lockouts'] );

			if ( $lockouts >= $max_l ) {
				$duration = max( 1, (int) $s['extended_hours'] ) * HOUR_IN_SECONDS;
				delete_transient( $lcount_key );
			} else {
				$duration = max( 1, (int) $s['lockout_minutes'] ) * MINUTE_IN_SECONDS;
				set_transient( $lcount_key, $lockouts, DAY_IN_SECONDS );
			}

			set_transient( $lock_key, time() + $duration, $duration );
			$this->log_event( $ip, (string) $username, 'locked' );
			$this->send_alert( sprintf( 'Qora Login Guard: IP %s locked out for %d min on %s (user: %s)', $ip, (int) round( $duration / 60 ), home_url(), $username ) );
		} else {
			set_transient( $fail_key, $fails, HOUR_IN_SECONDS );
		}
	}

	public function on_login_success( $user_login, $user ) {
		$s  = qora_lg_get_settings();
		$ip = qora_lg_get_ip();

		$hash = md5( $ip );
		delete_transient( 'qora_lg_fail_' . $hash );
		delete_transient( 'qora_lg_lock_' . $hash );

		$this->log_event( $ip, $user_login, 'success' );

		// Limit concurrent sessions if configured.
		$max_conc = (int) $s['max_concurrent'];
		if ( $max_conc > 0 && $user instanceof WP_User && class_exists( 'WP_Session_Tokens' ) ) {
			$manager = WP_Session_Tokens::get_instance( $user->ID );
			$all     = $manager->get_all();
			if ( count( $all ) > $max_conc ) {
				$manager->destroy_others( wp_get_session_token() );
			}
		}

		if ( $user instanceof WP_User && in_array( 'administrator', (array) $user->roles, true ) ) {
			if ( ! empty( $s['notify_admin_email'] ) || ! empty( $s['telegram_bot_token'] ) ) {
				$this->send_alert( sprintf( 'Qora Login Guard: Admin "%s" logged in from IP %s on %s', $user_login, $ip, home_url() ) );
			}
		}
	}
}
