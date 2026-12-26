<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Qora_LG_Auth {

	public function __construct() {
		add_action( 'login_form', array( $this, 'render_login_extras' ) );
		add_action( 'register_form', array( $this, 'render_register_captcha' ) );
		add_action( 'lostpassword_form', array( $this, 'render_lostpw_captcha' ) );
		add_action( 'comment_form_after_fields', array( $this, 'render_comment_captcha' ) );
		add_action( 'comment_form_logged_in_after', array( $this, 'render_comment_captcha' ) );
		add_action( 'woocommerce_login_form', array( $this, 'render_woo_captcha' ) );
		add_action( 'woocommerce_register_form', array( $this, 'render_woo_captcha' ) );
		add_action( 'woocommerce_review_order_before_submit', array( $this, 'render_woo_captcha' ) );

		add_filter( 'authenticate', array( $this, 'verify_captcha_and_honeypot' ), 20, 3 );
		add_filter( 'registration_errors', array( $this, 'verify_register_captcha' ), 20, 3 );
		add_action( 'lostpassword_post', array( $this, 'verify_lostpw_captcha' ), 20 );
		add_filter( 'preprocess_comment', array( $this, 'verify_comment_captcha' ), 20 );
		add_filter( 'woocommerce_process_login_errors', array( $this, 'verify_woo_captcha' ), 20 );
		add_action( 'woocommerce_checkout_process', array( $this, 'verify_woo_checkout_captcha' ), 20 );
		add_filter( 'authenticate', array( $this, 'handle_2fa_and_magic_link' ), 35, 3 );
		add_action( 'init', array( $this, 'handle_magic_link_token' ) );
		add_action( 'show_user_profile', array( $this, 'render_user_2fa_profile' ) );
		add_action( 'edit_user_profile', array( $this, 'render_user_2fa_profile' ) );
		add_action( 'personal_options_update', array( $this, 'save_user_2fa_profile' ) );
		add_action( 'edit_user_profile_update', array( $this, 'save_user_2fa_profile' ) );
		add_shortcode( 'qora_2fa_settings', array( $this, 'render_2fa_shortcode' ) );
	}

	private function get_active_captcha( $s ) {
		return $s['captcha_type'] ?? 'disabled';
	}

	private function get_captcha_keys( $s ) {
		$site   = ! empty( $s['captcha_site_key'] ) ? $s['captcha_site_key'] : ( $s['turnstile_site_key'] ?? '' );
		$secret = ! empty( $s['captcha_secret_key'] ) ? $s['captcha_secret_key'] : ( $s['turnstile_secret'] ?? '' );
		return array( $site, $secret );
	}

	public function render_register_captcha() {
		$s = qora_lg_get_settings();
		$this->render_honeypot( $s );
		if ( ! empty( $s['captcha_on_register'] ) ) {
			$this->render_captcha_widget( $s );
		}
	}

	public function render_lostpw_captcha() {
		$s = qora_lg_get_settings();
		$this->render_honeypot( $s );
		if ( ! empty( $s['captcha_on_lostpw'] ) ) {
			$this->render_captcha_widget( $s );
		}
	}

	public function render_comment_captcha() {
		$s = qora_lg_get_settings();
		if ( ! empty( $s['captcha_on_comment'] ) ) {
			$this->render_captcha_widget( $s );
		}
	}

	public function render_woo_captcha() {
		$s = qora_lg_get_settings();
		if ( ! empty( $s['captcha_on_woo'] ) ) {
			$this->render_captcha_widget( $s );
		}
	}

	private function render_honeypot( $s ) {
		if ( ! empty( $s['honeypot_enabled'] ) ) {
			echo '<p style="position:absolute;left:-9999px;opacity:0;" aria-hidden="true"><label>Leave empty <input type="text" name="qora_lg_hp" value="" tabindex="-1" autocomplete="off" /></label></p>';
		}
	}

	public function render_turnstile_and_honeypot() {
		$s = qora_lg_get_settings();
		$this->render_honeypot( $s );
		if ( ! empty( $s['captcha_on_login'] ) ) {
			$this->render_captcha_widget( $s );
		}
	}

	private function render_captcha_widget( $s ) {
		if ( ! empty( $s['captcha_hide_logged_in'] ) && is_user_logged_in() ) {
			return;
		}
		$type = $this->get_active_captcha( $s );
		if ( 'disabled' === $type ) {
			return;
		}
		$theme_raw = $s['captcha_theme'] ?? 'light';
		$size_raw  = $s['captcha_size'] ?? 'normal';
		$theme     = in_array( $theme_raw, array( 'light', 'dark', 'auto' ), true ) ? $theme_raw : 'light';
		$size      = in_array( $size_raw, array( 'normal', 'compact', 'flexible' ), true ) ? $size_raw : 'normal';
		$g_theme   = ( 'auto' === $theme ) ? 'light' : $theme;
		$g_size    = ( 'flexible' === $size ) ? 'normal' : $size;
		list( $site_key, $secret_key ) = $this->get_captcha_keys( $s );

		if ( 'math' === $type ) {
			$allowed_ops = array( 'add', 'sub', 'mul', 'div' );
			$ops         = array_values( array_intersect( $allowed_ops, (array) ( $s['math_ops'] ?? array( 'add', 'sub' ) ) ) );
			if ( empty( $ops ) ) {
				$ops = array( 'add' );
			}
			$op = $ops[ wp_rand( 0, count( $ops ) - 1 ) ];
			if ( 'sub' === $op ) {
				$b   = wp_rand( 1, 9 );
				$ans = wp_rand( 2, 12 );
				$a   = $b + $ans;
				$sym = '-';
			} elseif ( 'mul' === $op ) {
				$a   = wp_rand( 2, 9 );
				$b   = wp_rand( 2, 9 );
				$ans = $a * $b;
				$sym = '×';
			} elseif ( 'div' === $op ) {
				$b   = wp_rand( 2, 9 );
				$ans = wp_rand( 2, 9 );
				$a   = $b * $ans;
				$sym = '÷';
			} else {
				$a   = wp_rand( 2, 15 );
				$b   = wp_rand( 1, 9 );
				$ans = $a + $b;
				$sym = '+';
			}
			$ttl = max( 30, (int) ( $s['math_ttl'] ?? 300 ) );
			$mid = wp_generate_password( 16, false );
			set_transient( 'qora_lg_math_' . $mid, wp_hash( (string) $ans ), $ttl );
			echo '<div style="margin-bottom:12px;">';
			/* translators: 1: First number, 2: Math operator, 3: Second number. */
			echo '<label for="qora_lg_math_ans">' . esc_html( sprintf( __( 'Security Check: What is %1$d %2$s %3$d?', 'qora-login-guard' ), $a, $sym, $b ) ) . '</label>';
			echo '<input type="hidden" name="qora_lg_math_id" value="' . esc_attr( $mid ) . '" />';
			echo '<input type="number" name="qora_lg_math_ans" id="qora_lg_math_ans" class="input" required style="width:100%;margin-top:4px;" />';
			echo '</div>';
			return;
		}

		if ( empty( $site_key ) || empty( $secret_key ) ) {
			return;
		}

		if ( 'turnstile' === $type ) {
			echo '<div class="cf-turnstile" data-sitekey="' . esc_attr( $site_key ) . '" data-theme="' . esc_attr( $theme ) . '" data-size="' . esc_attr( $size ) . '" style="margin-bottom:12px;"></div>';
			// phpcs:ignore PluginCheck.CodeAnalysis.EnqueuedResourceOffloading.OffloadedContent -- Official Cloudflare Turnstile widget script.
			wp_enqueue_script( 'qora-lg-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), QORA_LG_VERSION, true );
			wp_script_add_data( 'qora-lg-turnstile', 'strategy', 'async' );
		} elseif ( 'hcaptcha' === $type ) {
			echo '<div class="h-captcha" data-sitekey="' . esc_attr( $site_key ) . '" data-theme="' . esc_attr( $g_theme ) . '" data-size="' . esc_attr( $g_size ) . '" style="margin-bottom:12px;"></div>';
			// phpcs:ignore PluginCheck.CodeAnalysis.EnqueuedResourceOffloading.OffloadedContent -- Official hCaptcha widget script.
			wp_enqueue_script( 'qora-lg-hcaptcha', 'https://js.hcaptcha.com/1/api.js', array(), QORA_LG_VERSION, true );
			wp_script_add_data( 'qora-lg-hcaptcha', 'strategy', 'async' );
		} elseif ( 'google' === $type ) {
			$domain  = ( 'recaptcha.net' === ( $s['recaptcha_domain'] ?? 'google.com' ) ) ? 'recaptcha.net' : 'google.com';
			$version = $s['recaptcha_version'] ?? 'v2_checkbox';
			if ( 'v3' === $version ) {
				echo '<input type="hidden" name="g-recaptcha-response" class="qora-lg-recap-v3" />';
				// phpcs:ignore PluginCheck.CodeAnalysis.EnqueuedResourceOffloading.OffloadedContent -- Official Google reCAPTCHA v3 script.
				wp_enqueue_script( 'qora-lg-recaptcha', 'https://www.' . $domain . '/recaptcha/api.js?render=' . rawurlencode( $site_key ), array(), QORA_LG_VERSION, true );
				wp_add_inline_script(
					'qora-lg-recaptcha',
					'document.addEventListener("DOMContentLoaded",function(){if(typeof grecaptcha==="undefined")return;grecaptcha.ready(function(){grecaptcha.execute("' . esc_js( $site_key ) . '",{action:"login"}).then(function(t){document.querySelectorAll(".qora-lg-recap-v3").forEach(function(el){el.value=t;});});});});'
				);
			} elseif ( 'v2_invisible' === $version ) {
				echo '<div class="g-recaptcha" data-sitekey="' . esc_attr( $site_key ) . '" data-size="invisible" data-theme="' . esc_attr( $g_theme ) . '" style="margin-bottom:12px;"></div>';
				// phpcs:ignore PluginCheck.CodeAnalysis.EnqueuedResourceOffloading.OffloadedContent -- Official Google reCAPTCHA script.
				wp_enqueue_script( 'qora-lg-recaptcha', 'https://www.' . $domain . '/recaptcha/api.js', array(), QORA_LG_VERSION, true );
				wp_script_add_data( 'qora-lg-recaptcha', 'strategy', 'async' );
			} else {
				echo '<div class="g-recaptcha" data-sitekey="' . esc_attr( $site_key ) . '" data-theme="' . esc_attr( $g_theme ) . '" data-size="' . esc_attr( $g_size ) . '" style="margin-bottom:12px;"></div>';
				// phpcs:ignore PluginCheck.CodeAnalysis.EnqueuedResourceOffloading.OffloadedContent -- Official Google reCAPTCHA script.
				wp_enqueue_script( 'qora-lg-recaptcha', 'https://www.' . $domain . '/recaptcha/api.js', array(), QORA_LG_VERSION, true );
				wp_script_add_data( 'qora-lg-recaptcha', 'strategy', 'async' );
			}
		}
	}

	private function check_captcha_submission( $s ) {
		if ( ! empty( $s['captcha_hide_logged_in'] ) && is_user_logged_in() ) {
			return true;
		}
		$type = $this->get_active_captcha( $s );
		if ( 'disabled' === $type ) {
			return true;
		}
		if ( 'math' === $type ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Form verification hook.
			$mid = isset( $_POST['qora_lg_math_id'] ) ? sanitize_text_field( wp_unslash( $_POST['qora_lg_math_id'] ) ) : '';
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Form verification hook.
			$ans    = isset( $_POST['qora_lg_math_ans'] ) ? sanitize_text_field( wp_unslash( $_POST['qora_lg_math_ans'] ) ) : '';
			$stored = $mid ? get_transient( 'qora_lg_math_' . $mid ) : '';
			if ( $mid ) {
				delete_transient( 'qora_lg_math_' . $mid );
			}
			if ( empty( $stored ) || '' === $ans || ! hash_equals( $stored, wp_hash( trim( $ans ) ) ) ) {
				return new WP_Error( 'qora_lg_math_fail', __( 'Incorrect math security answer. Please try again.', 'qora-login-guard' ) );
			}
			return true;
		}

		list( $site_key, $secret_key ) = $this->get_captcha_keys( $s );
		if ( empty( $site_key ) || empty( $secret_key ) ) {
			return true;
		}

		if ( 'turnstile' === $type ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Turnstile token verified via API.
			$token = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : '';
			// phpcs:ignore PluginCheck.CodeAnalysis.Offloading.OffloadedContent -- Official Cloudflare Turnstile verification endpoint.
			$endpoint = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
		} elseif ( 'hcaptcha' === $type ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Missing
			$token    = isset( $_POST['h-captcha-response'] ) ? sanitize_text_field( wp_unslash( $_POST['h-captcha-response'] ) ) : '';
			$endpoint = 'https://api.hcaptcha.com/siteverify';
		} elseif ( 'google' === $type ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Missing
			$token    = isset( $_POST['g-recaptcha-response'] ) ? sanitize_text_field( wp_unslash( $_POST['g-recaptcha-response'] ) ) : '';
			$domain   = ( 'recaptcha.net' === ( $s['recaptcha_domain'] ?? 'google.com' ) ) ? 'recaptcha.net' : 'google.com';
			$endpoint = 'https://www.' . $domain . '/recaptcha/api/siteverify';
		} else {
			return true;
		}

		if ( empty( $token ) ) {
			return new WP_Error( 'qora_lg_captcha', __( 'Please complete the security verification.', 'qora-login-guard' ) );
		}

		$resp = wp_remote_post(
			$endpoint,
			array(
				'timeout' => 8,
				'body'    => array(
					'secret'   => $secret_key,
					'response' => $token,
					'remoteip' => qora_lg_get_ip(),
				),
			)
		);
		$data = json_decode( wp_remote_retrieve_body( $resp ), true );
		if ( empty( $data['success'] ) ) {
			return new WP_Error( 'qora_lg_captcha_fail', __( 'Security verification failed. Please try again.', 'qora-login-guard' ) );
		}
		if ( 'google' === $type && 'v3' === ( $s['recaptcha_version'] ?? '' ) && isset( $data['score'] ) && (float) $data['score'] < 0.5 ) {
			return new WP_Error( 'qora_lg_captcha_score', __( 'Security score too low. Please try again.', 'qora-login-guard' ) );
		}
		return true;
	}

	public function verify_register_captcha( $errors, $sanitized_user_login, $user_email ) {
		$s = qora_lg_get_settings();
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! empty( $s['honeypot_enabled'] ) && ! empty( $_POST['qora_lg_hp'] ) ) {
			$errors->add( 'qora_lg_bot', __( 'Bot activity detected.', 'qora-login-guard' ) );
		}
		if ( ! empty( $s['captcha_on_register'] ) ) {
			$res = $this->check_captcha_submission( $s );
			if ( is_wp_error( $res ) ) {
				$errors->add( $res->get_error_code(), $res->get_error_message() );
			}
		}
		return $errors;
	}

	public function verify_lostpw_captcha( $errors ) {
		$s = qora_lg_get_settings();
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! empty( $s['honeypot_enabled'] ) && ! empty( $_POST['qora_lg_hp'] ) ) {
			$errors->add( 'qora_lg_bot', __( 'Bot activity detected.', 'qora-login-guard' ) );
		}
		if ( ! empty( $s['captcha_on_lostpw'] ) ) {
			$res = $this->check_captcha_submission( $s );
			if ( is_wp_error( $res ) ) {
				$errors->add( $res->get_error_code(), $res->get_error_message() );
			}
		}
	}

	public function verify_comment_captcha( $commentdata ) {
		$s = qora_lg_get_settings();
		if ( ! empty( $s['captcha_on_comment'] ) ) {
			$res = $this->check_captcha_submission( $s );
			if ( is_wp_error( $res ) ) {
				wp_die( esc_html( $res->get_error_message() ), '', array( 'back_link' => true ) );
			}
		}
		return $commentdata;
	}

	public function verify_woo_captcha( $validation_error ) {
		$s = qora_lg_get_settings();
		if ( ! empty( $s['captcha_on_woo'] ) ) {
			$res = $this->check_captcha_submission( $s );
			if ( is_wp_error( $res ) ) {
				$validation_error->add( $res->get_error_code(), $res->get_error_message() );
			}
		}
		return $validation_error;
	}

	public function verify_woo_checkout_captcha() {
		$s = qora_lg_get_settings();
		if ( ! empty( $s['captcha_on_woo'] ) ) {
			$res = $this->check_captcha_submission( $s );
			if ( is_wp_error( $res ) && function_exists( 'wc_add_notice' ) ) {
				wc_add_notice( $res->get_error_message(), 'error' );
			}
		}
	}

	public function render_login_extras() {
		$this->render_turnstile_and_honeypot();
		$s = qora_lg_get_settings();
		if ( ! empty( $s['twofa_app_enabled'] ) || ! empty( $s['twofa_email_enabled'] ) || ! empty( $s['enforce_admin_2fa'] ) ) {
			echo '<p><label for="qora_lg_otp">' . esc_html__( '2FA Code (if enabled)', 'qora-login-guard' ) . '<br />';
			echo '<input type="text" name="qora_lg_otp" id="qora_lg_otp" class="input" value="" size="20" autocomplete="one-time-code" placeholder="6-digit code" /></label></p>';
		}
		if ( ! empty( $s['passwordless_enabled'] ) ) {
			echo '<p style="margin-bottom:12px;"><label><input type="checkbox" name="qora_lg_magic" value="1" /> ' . esc_html__( 'Send me a one-time Magic Login Link instead of password', 'qora-login-guard' ) . '</label></p>';
		}
	}

	public function verify_captcha_and_honeypot( $user, $username, $password ) {
		if ( empty( $username ) && empty( $password ) ) {
			return $user;
		}
		$s = qora_lg_get_settings();

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WordPress login form handles authentication.
		if ( ! empty( $s['honeypot_enabled'] ) && ! empty( $_POST['qora_lg_hp'] ) ) {
			return new WP_Error( 'qora_lg_bot', __( 'Bot activity detected.', 'qora-login-guard' ) );
		}

		if ( ! empty( $s['captcha_on_login'] ) ) {
			$res = $this->check_captcha_submission( $s );
			if ( is_wp_error( $res ) ) {
				return $res;
			}
		}

		return $user;
	}

	public static function user_requires_2fa( WP_User $user ) {
		$s        = qora_lg_get_settings();
		$is_admin = in_array( 'administrator', (array) $user->roles, true );
		$app_sec  = (string) get_user_meta( $user->ID, 'qora_lg_totp_secret', true );
		$email_on = (bool) get_user_meta( $user->ID, 'qora_lg_email_2fa', true ) || ( ! empty( $s['twofa_email_enabled'] ) && ! empty( $s['enforce_admin_2fa'] ) && $is_admin );
		return ( ! empty( $s['twofa_app_enabled'] ) && ! empty( $app_sec ) ) || $email_on;
	}

	public function handle_2fa_and_magic_link( $user, $username, $password ) {
		$s = qora_lg_get_settings();

		// Magic Link request.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WordPress login form handles authentication.
		if ( ! empty( $s['passwordless_enabled'] ) && ! empty( $_POST['qora_lg_magic'] ) && ! empty( $username ) ) {
			$ip_access = Qora_LG_Protection::verify_ip_access( $username );
			if ( is_wp_error( $ip_access ) ) {
				return $ip_access;
			}
			$u = is_email( $username ) ? get_user_by( 'email', $username ) : get_user_by( 'login', $username );
			if ( $u instanceof WP_User && ! self::user_requires_2fa( $u ) ) {
				$token = wp_generate_password( 32, false );
				set_transient( 'qora_lg_magic_' . hash( 'sha256', $token ), $u->ID, 15 * MINUTE_IN_SECONDS );
				$magic_url = add_query_arg( array( 'qora_magic' => $token ), wp_login_url() );
				$mail_res  = qora_lg_send_mail(
					$u->user_email,
					'[' . get_bloginfo( 'name' ) . '] Your One-Time Login Link',
					"Click the link below to sign in (valid for 15 minutes):\n\n" . $magic_url
				);
				if ( is_wp_error( $mail_res ) ) {
					return new WP_Error(
						'qora_lg_mail_failed',
						/* translators: %s: Mail error message. */
						sprintf( __( 'Email delivery failed (%s). Please configure SMTP.', 'qora-login-guard' ), $mail_res->get_error_message() )
					);
				}
			}
			return new WP_Error( 'qora_lg_magic_sent', __( 'If that account exists, a one-time Magic Login Link has been sent to its email.', 'qora-login-guard' ) );
		}

		if ( ! ( $user instanceof WP_User ) ) {
			return $user;
		}

		$is_admin = in_array( 'administrator', (array) $user->roles, true );
		$app_sec  = (string) get_user_meta( $user->ID, 'qora_lg_totp_secret', true );
		$email_on = (bool) get_user_meta( $user->ID, 'qora_lg_email_2fa', true ) || ( ! empty( $s['twofa_email_enabled'] ) && ! empty( $s['enforce_admin_2fa'] ) && $is_admin );

		$needs_app   = ! empty( $s['twofa_app_enabled'] ) && ! empty( $app_sec );
		$needs_email = ! $needs_app && $email_on;

		if ( ! $needs_app && ! $needs_email ) {
			return $user;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WordPress login form handles authentication.
		$otp = isset( $_POST['qora_lg_otp'] ) ? preg_replace( '/\s+/', '', sanitize_text_field( wp_unslash( $_POST['qora_lg_otp'] ) ) ) : '';

		if ( $needs_app ) {
			if ( empty( $otp ) || ! $this->verify_totp( $app_sec, $otp ) ) {
				return new WP_Error( 'qora_lg_2fa_app', __( 'Invalid or missing Authenticator 2FA code.', 'qora-login-guard' ) );
			}
			return $user;
		}

		// Email 2FA flow.
		$tkey   = 'qora_lg_e2fa_' . $user->ID;
		$stored = get_transient( $tkey );
		if ( empty( $otp ) ) {
			$code = (string) wp_rand( 100000, 999999 );
			set_transient( $tkey, wp_hash( $code ), 10 * MINUTE_IN_SECONDS );
			$mail_res = qora_lg_send_mail(
				$user->user_email,
				'[' . get_bloginfo( 'name' ) . '] Your 2FA Verification Code',
				sprintf( "Your 6-digit login verification code is: %s\n\nValid for 10 minutes.", $code )
			);
			if ( is_wp_error( $mail_res ) ) {
				delete_transient( $tkey );
				return new WP_Error(
					'qora_lg_mail_failed',
					/* translators: %s: Mail error message. */
					sprintf( __( 'Could not send 2FA email (%s). Please configure SMTP.', 'qora-login-guard' ), $mail_res->get_error_message() )
				);
			}
			return new WP_Error( 'qora_lg_2fa_sent', __( 'A 6-digit 2FA verification code has been sent to your email. Enter it in the 2FA Code field to sign in.', 'qora-login-guard' ) );
		}

		if ( ! $stored || ! hash_equals( $stored, wp_hash( $otp ) ) ) {
			return new WP_Error( 'qora_lg_2fa_bad', __( 'Invalid or expired Email 2FA code.', 'qora-login-guard' ) );
		}

		delete_transient( $tkey );
		return $user;
	}

	public function handle_magic_link_token() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- One-time hashed token authentication.
		if ( empty( $_GET['qora_magic'] ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- One-time hashed token authentication.
		$token   = sanitize_text_field( wp_unslash( $_GET['qora_magic'] ) );
		$key     = 'qora_lg_magic_' . hash( 'sha256', $token );
		$user_id = (int) get_transient( $key );
		if ( $user_id > 0 ) {
			delete_transient( $key );
			$user = get_userdata( $user_id );
			if ( ! ( $user instanceof WP_User ) ) {
				wp_die( esc_html__( 'Invalid or expired login link.', 'qora-login-guard' ) );
			}
			$ip_access = Qora_LG_Protection::verify_ip_access( $user->user_login );
			if ( is_wp_error( $ip_access ) ) {
				wp_die( esc_html( $ip_access->get_error_message() ) );
			}
			if ( self::user_requires_2fa( $user ) ) {
				wp_die( esc_html__( 'Two-factor authentication is enabled for this account. Please sign in using the standard login form with your 2FA code.', 'qora-login-guard' ) );
			}
			wp_set_current_user( $user_id );
			wp_set_auth_cookie( $user_id, false );
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Standard WordPress core login hook.
			do_action( 'wp_login', $user->user_login, $user );
			wp_safe_redirect( admin_url() );
			exit;
		}
	}

	public function render_user_2fa_profile( $user ) {
		$secret   = (string) get_user_meta( $user->ID, 'qora_lg_totp_secret', true );
		$email_on = (bool) get_user_meta( $user->ID, 'qora_lg_email_2fa', true );
		if ( ! $secret ) {
			$secret = $this->generate_base32_secret();
		}
		$issuer  = rawurlencode( get_bloginfo( 'name' ) );
		$account = rawurlencode( $user->user_email );
		$otp_uri = "otpauth://totp/{$issuer}:{$account}?secret={$secret}&issuer={$issuer}";
		?>
		<h2 id="qora-lg-2fa"><?php esc_html_e( 'Qora Login Guard — 2FA Security', 'qora-login-guard' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th><?php esc_html_e( 'Email 2FA', 'qora-login-guard' ); ?></th>
				<td>
					<label>
						<input type="checkbox" name="qora_lg_email_2fa" value="1" <?php checked( $email_on ); ?> />
						<?php esc_html_e( 'Require a 6-digit email code when logging in', 'qora-login-guard' ); ?>
					</label>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Authenticator App (TOTP)', 'qora-login-guard' ); ?></th>
				<td>
					<label style="display:block;margin-bottom:8px;">
						<input type="checkbox" name="qora_lg_enable_totp" value="1" <?php checked( (bool) get_user_meta( $user->ID, 'qora_lg_totp_secret', true ) ); ?> />
						<?php esc_html_e( 'Enable TOTP Authenticator App (Google Authenticator, Authy, 1Password)', 'qora-login-guard' ); ?>
					</label>
					<input type="hidden" name="qora_lg_totp_candidate" value="<?php echo esc_attr( $secret ); ?>" />
					<div style="margin:10px 0;">
						<?php
						$qr_svg = Qora_LG_QR::svg( $otp_uri, 168 );
						echo wp_kses(
							$qr_svg,
							array(
								'svg'  => array(
									'xmlns'           => true,
									'viewbox'         => true,
									'width'           => true,
									'height'          => true,
									'shape-rendering' => true,
									'style'           => true,
								),
								'path' => array(
									'fill' => true,
									'd'    => true,
								),
							)
						);
						?>
					</div>
					<p style="margin:8px 0;">
						<a href="<?php echo esc_url( $otp_uri ); ?>" class="button" style="background:#d4af37;border-color:#b89528;color:#ffffff;font-weight:700;">
							<?php esc_html_e( 'Open in Authenticator App', 'qora-login-guard' ); ?>
						</a>
						<button type="button" class="button" onclick="navigator.clipboard&&navigator.clipboard.writeText('<?php echo esc_js( $secret ); ?>');this.textContent='<?php echo esc_js( __( 'Copied!', 'qora-login-guard' ) ); ?>';">
							<?php esc_html_e( 'Copy Secret Key', 'qora-login-guard' ); ?>
						</button>
					</p>
					<p class="description">
						<?php esc_html_e( 'Secret Key:', 'qora-login-guard' ); ?> <code><?php echo esc_html( $secret ); ?></code><br />
						<?php esc_html_e( 'OTP URI:', 'qora-login-guard' ); ?> <code style="word-break:break-all;"><?php echo esc_html( $otp_uri ); ?></code>
					</p>
				</td>
			</tr>
		</table>
		<?php
	}

	public function render_2fa_shortcode() {
		if ( ! is_user_logged_in() ) {
			return '<p>' . esc_html__( 'Please log in to manage your Two-Factor Authentication settings.', 'qora-login-guard' ) . '</p>';
		}
		$user    = wp_get_current_user();
		$saved   = false;
		$nonce_k = 'qora_lg_2fa_sc_nonce';

		if ( isset( $_POST['qora_lg_2fa_sc_save'], $_POST[ $nonce_k ] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce_k ] ) ), 'qora_lg_2fa_sc' ) ) {
			update_user_meta( $user->ID, 'qora_lg_email_2fa', ! empty( $_POST['qora_lg_email_2fa'] ) ? 1 : 0 );
			if ( ! empty( $_POST['qora_lg_enable_totp'] ) && ! empty( $_POST['qora_lg_totp_candidate'] ) ) {
				update_user_meta( $user->ID, 'qora_lg_totp_secret', sanitize_text_field( wp_unslash( $_POST['qora_lg_totp_candidate'] ) ) );
			} else {
				delete_user_meta( $user->ID, 'qora_lg_totp_secret' );
			}
			$saved = true;
		}

		$secret   = (string) get_user_meta( $user->ID, 'qora_lg_totp_secret', true );
		$totp_on  = (bool) $secret;
		$email_on = (bool) get_user_meta( $user->ID, 'qora_lg_email_2fa', true );
		if ( ! $secret ) {
			$secret = $this->generate_base32_secret();
		}
		$issuer  = rawurlencode( get_bloginfo( 'name' ) );
		$account = rawurlencode( $user->user_email );
		$otp_uri = "otpauth://totp/{$issuer}:{$account}?secret={$secret}&issuer={$issuer}";

		ob_start();
		?>
		<div class="qora-lg-2fa-box" style="max-width:520px;padding:18px;border:1px solid #e5e7eb;border-radius:8px;background:#ffffff;">
			<h3 style="margin-top:0;"><?php esc_html_e( 'Two-Factor Authentication (2FA)', 'qora-login-guard' ); ?></h3>
			<?php if ( $saved ) : ?>
				<p style="padding:8px 12px;background:#ecfdf5;border:1px solid #10b981;color:#065f46;border-radius:4px;"><?php esc_html_e( '2FA settings saved.', 'qora-login-guard' ); ?></p>
			<?php endif; ?>
			<form method="post">
				<?php wp_nonce_field( 'qora_lg_2fa_sc', $nonce_k ); ?>
				<input type="hidden" name="qora_lg_totp_candidate" value="<?php echo esc_attr( $secret ); ?>" />
				<p>
					<label>
						<input type="checkbox" name="qora_lg_email_2fa" value="1" <?php checked( $email_on ); ?> />
						<?php esc_html_e( 'Require 6-digit Email 2FA code on login', 'qora-login-guard' ); ?>
					</label>
				</p>
				<p>
					<label>
						<input type="checkbox" name="qora_lg_enable_totp" value="1" <?php checked( $totp_on ); ?> />
						<?php esc_html_e( 'Enable TOTP Authenticator App', 'qora-login-guard' ); ?>
					</label>
				</p>
				<p style="margin:10px 0;">
					<?php
					$qr_svg = Qora_LG_QR::svg( $otp_uri, 168 );
					echo wp_kses(
						$qr_svg,
						array(
							'svg'  => array(
								'xmlns'           => true,
								'viewbox'         => true,
								'width'           => true,
								'height'          => true,
								'shape-rendering' => true,
								'style'           => true,
							),
							'path' => array(
								'fill' => true,
								'd'    => true,
							),
						)
					);
					?>
				</p>
				<p style="margin:10px 0;">
					<a href="<?php echo esc_url( $otp_uri ); ?>" style="display:inline-block;padding:8px 14px;background:#d4af37;color:#ffffff;text-decoration:none;border-radius:4px;font-weight:700;font-size:13px;">
						<?php esc_html_e( 'Open in Authenticator App', 'qora-login-guard' ); ?>
					</a>
					<button type="button" onclick="navigator.clipboard&&navigator.clipboard.writeText('<?php echo esc_js( $secret ); ?>');this.textContent='<?php echo esc_js( __( 'Copied!', 'qora-login-guard' ) ); ?>';" style="padding:8px 12px;border:1px solid #d1d5db;background:#f9fafb;border-radius:4px;cursor:pointer;font-size:13px;">
						<?php esc_html_e( 'Copy Secret Key', 'qora-login-guard' ); ?>
					</button>
				</p>
				<p style="font-size:12px;color:#4b5563;word-break:break-all;">
					<?php esc_html_e( 'Secret Key:', 'qora-login-guard' ); ?> <code><?php echo esc_html( $secret ); ?></code>
				</p>
				<p style="margin-bottom:0;">
					<button type="submit" name="qora_lg_2fa_sc_save" value="1" style="padding:9px 16px;background:#212121;color:#d4af37;border:1px solid #d4af37;border-radius:4px;font-weight:700;cursor:pointer;">
						<?php esc_html_e( 'Save 2FA Settings', 'qora-login-guard' ); ?>
					</button>
				</p>
			</form>
		</div>
		<?php
		return ob_get_clean();
	}

	public function save_user_2fa_profile( $user_id ) {
		if ( ! current_user_can( 'edit_user', $user_id ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WordPress user profile form verifies nonce before firing this action.
		update_user_meta( $user_id, 'qora_lg_email_2fa', ! empty( $_POST['qora_lg_email_2fa'] ) ? 1 : 0 );
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WordPress user profile form verifies nonce.
		if ( ! empty( $_POST['qora_lg_enable_totp'] ) && ! empty( $_POST['qora_lg_totp_candidate'] ) ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Missing
			update_user_meta( $user_id, 'qora_lg_totp_secret', sanitize_text_field( wp_unslash( $_POST['qora_lg_totp_candidate'] ) ) );
		} else {
			delete_user_meta( $user_id, 'qora_lg_totp_secret' );
		}
	}

	private function generate_base32_secret( $length = 16 ) {
		$chars  = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
		$secret = '';
		for ( $i = 0; $i < $length; $i++ ) {
			$secret .= $chars[ wp_rand( 0, 31 ) ];
		}
		return $secret;
	}

	private function base32_decode( $secret ) {
		$alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
		$secret   = strtoupper( preg_replace( '/[^A-Z2-7]/', '', $secret ) );
		$bits     = '';
		$len      = strlen( $secret );
		for ( $i = 0; $i < $len; $i++ ) {
			$pos   = strpos( $alphabet, $secret[ $i ] );
			$bits .= str_pad( decbin( $pos ), 5, '0', STR_PAD_LEFT );
		}
		$bytes = '';
		foreach ( str_split( $bits, 8 ) as $chunk ) {
			if ( strlen( $chunk ) === 8 ) {
				$bytes .= chr( bindec( $chunk ) );
			}
		}
		return $bytes;
	}

	private function verify_totp( $secret, $code ) {
		$key = $this->base32_decode( $secret );
		$ts  = (int) floor( time() / 30 );
		for ( $offset = -1; $offset <= 1; $offset++ ) {
			$counter = pack( 'N*', 0 ) . pack( 'N*', $ts + $offset );
			$hash    = hash_hmac( 'sha1', $counter, $key, true );
			$idx     = ord( $hash[19] ) & 0x0F;
			$val     = (
				( ( ord( $hash[ $idx ] ) & 0x7F ) << 24 ) |
				( ( ord( $hash[ $idx + 1 ] ) & 0xFF ) << 16 ) |
				( ( ord( $hash[ $idx + 2 ] ) & 0xFF ) << 8 ) |
				( ord( $hash[ $idx + 3 ] ) & 0xFF )
			) % 1000000;
			if ( hash_equals( str_pad( (string) $val, 6, '0', STR_PAD_LEFT ), $code ) ) {
				return true;
			}
		}
		return false;
	}
}
