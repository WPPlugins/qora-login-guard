<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once QORA_LG_PATH . 'includes/admin/class-qora-lg-admin-ip.php';

class Qora_LG_Admin {

	public function __construct() {
		new Qora_LG_Admin_IP();
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'wp_dashboard_setup', array( $this, 'register_dashboard_widget' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_post_qora_lg_export_logs', array( $this, 'export_logs_csv' ) );
		add_action( 'admin_post_qora_lg_clear_logs', array( $this, 'clear_logs' ) );
		add_filter( 'plugin_action_links_' . QORA_LG_BASENAME, array( $this, 'add_plugin_action_links' ) );
		add_action( 'admin_notices', array( $this, 'render_promo_notice' ) );
		add_action( 'admin_post_qora_lg_dismiss_promo', array( $this, 'dismiss_promo_notice' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'admin_footer', array( $this, 'render_deactivation_modal' ) );
		add_action( 'wp_ajax_qora_lg_deactivation_cleanup', array( $this, 'ajax_deactivation_cleanup' ) );
	}

	public function register_menu() {
		add_menu_page(
			__( 'Qora Login Guard', 'qora-login-guard' ),
			__( 'Qora Login Guard', 'qora-login-guard' ),
			'manage_options',
			'qora-login-guard',
			array( $this, 'render_page' ),
			'dashicons-shield',
			66
		);
	}

	public function register_dashboard_widget() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		wp_add_dashboard_widget(
			'qora_lg_dashboard_widget',
			__( 'Qora Login Guard — Login Activity', 'qora-login-guard' ),
			array( $this, 'render_dashboard_widget' )
		);
	}

	public function render_dashboard_widget() {
		require QORA_LG_PATH . 'includes/admin/views/dashboard-widget.php';
	}

	public function register_settings() {
		register_setting(
			'qora_lg_settings_group',
			QORA_LG_OPTION,
			array( 'sanitize_callback' => array( $this, 'sanitize_settings' ) )
		);
	}

	public function sanitize_settings( $input ) {
		$defaults = qora_lg_default_settings();
		$existing = qora_lg_get_settings();
		$out      = wp_parse_args( $existing, $defaults );
		$tab      = isset( $input['_active_tab'] ) ? sanitize_key( $input['_active_tab'] ) : 'all';

		if ( 'hardening' === $tab || 'all' === $tab ) {
			foreach ( array( 'login_secretly_only', 'hide_wp_admin', 'disable_xmlrpc', 'disable_pingbacks', 'block_user_enum', 'branding_enabled' ) as $b ) {
				$out[ $b ] = ! empty( $input[ $b ] ) ? 1 : 0;
			}
			$out['custom_login_slug']      = sanitize_title( $input['custom_login_slug'] ?? '' );
			$out['wp_admin_redirect_slug'] = sanitize_text_field( ltrim( (string) ( $input['wp_admin_redirect_slug'] ?? '' ), '/' ) );
			$out['branding_logo_url']      = esc_url_raw( $input['branding_logo_url'] ?? '' );
			$out['branding_bg_color']      = sanitize_hex_color( $input['branding_bg_color'] ?? '' ) ?: $defaults['branding_bg_color'];
			$out['branding_accent']        = sanitize_hex_color( $input['branding_accent'] ?? '' ) ?: $defaults['branding_accent'];
		}

		if ( 'bruteforce' === $tab || 'all' === $tab ) {
			foreach ( array( 'bf_enabled', 'trusted_only', 'notify_admin_email', 'country_enabled', 'country_log' ) as $b ) {
				$out[ $b ] = ! empty( $input[ $b ] ) ? 1 : 0;
			}
			$out['max_retries']          = max( 1, min( 50, absint( $input['max_retries'] ?? $defaults['max_retries'] ) ) );
			$out['lockout_minutes']      = max( 1, min( 1440, absint( $input['lockout_minutes'] ?? $defaults['lockout_minutes'] ) ) );
			$out['max_lockouts']         = max( 1, min( 20, absint( $input['max_lockouts'] ?? $defaults['max_lockouts'] ) ) );
			$out['extended_hours']       = max( 1, min( 720, absint( $input['extended_hours'] ?? $defaults['extended_hours'] ) ) );
			$out['max_concurrent']       = max( 0, min( 50, absint( $input['max_concurrent'] ?? 0 ) ) );
			$out['auto_ban_usernames']   = sanitize_textarea_field( $input['auto_ban_usernames'] ?? '' );
			$out['notify_email_address'] = sanitize_email( $input['notify_email_address'] ?? '' );
			$out['telegram_bot_token']   = sanitize_text_field( $input['telegram_bot_token'] ?? '' );
			$out['telegram_chat_id']     = sanitize_text_field( $input['telegram_chat_id'] ?? '' );
			$cprov                       = sanitize_key( $input['country_provider'] ?? 'ipapi' );
			$out['country_provider']     = in_array( $cprov, array( 'ipapi', 'ip-api', 'custom' ), true ) ? $cprov : 'ipapi';
			$out['country_custom_url']   = esc_url_raw( $input['country_custom_url'] ?? '' );
			$cact                        = sanitize_key( $input['country_action'] ?? 'block' );
			$out['country_action']       = in_array( $cact, array( 'block', 'allow' ), true ) ? $cact : 'block';
			$raw_cc                      = isset( $input['country_codes'] ) && is_array( $input['country_codes'] ) ? $input['country_codes'] : array();
			$clean_cc                    = array();
			foreach ( $raw_cc as $cc_item ) {
				$cc_up = strtoupper( sanitize_text_field( $cc_item ) );
				if ( preg_match( '/^[A-Z]{2}$/', $cc_up ) ) {
					$clean_cc[] = $cc_up;
				}
			}
			$out['country_codes'] = array_values( array_unique( $clean_cc ) );
		}

		if ( 'auth' === $tab || 'all' === $tab ) {
			foreach ( array( 'twofa_email_enabled', 'twofa_app_enabled', 'enforce_admin_2fa', 'passwordless_enabled' ) as $b ) {
				$out[ $b ] = ! empty( $input[ $b ] ) ? 1 : 0;
			}
		}

		if ( 'social' === $tab || 'all' === $tab ) {
			foreach ( array( 'social_login_form', 'social_register_form', 'social_comment_form', 'social_woo_form', 'social_register_new', 'social_hide_admin_bar' ) as $b ) {
				$out[ $b ] = ! empty( $input[ $b ] ) ? 1 : 0;
			}
			$raw_role                    = sanitize_key( $input['social_default_role'] ?? 'subscriber' );
			$out['social_default_role']  = in_array( $raw_role, array( 'subscriber', 'customer' ), true ) ? $raw_role : 'subscriber';
			$layout_val                    = sanitize_key( $input['social_button_layout'] ?? 'full' );
			$out['social_button_layout']   = in_array( $layout_val, array( 'full', 'icon' ), true ) ? $layout_val : 'full';
			$shape_val                     = sanitize_key( $input['social_button_shape'] ?? 'square' );
			$out['social_button_shape']    = in_array( $shape_val, array( 'square', 'pill' ), true ) ? $shape_val : 'square';
			$cont_val                      = sanitize_key( $input['social_container_align'] ?? 'center' );
			$out['social_container_align'] = in_array( $cont_val, array( 'left', 'center', 'right' ), true ) ? $cont_val : 'center';
			$btn_val                       = sanitize_key( $input['social_button_align'] ?? 'center' );
			$out['social_button_align']    = in_array( $btn_val, array( 'left', 'center', 'right' ), true ) ? $btn_val : 'center';
			$ms_acct                            = sanitize_key( $input['social_microsoft_account_type'] ?? 'common' );
			$out['social_microsoft_account_type'] = in_array( $ms_acct, array( 'organizations', 'common', 'consumers' ), true ) ? $ms_acct : 'common';
			foreach ( array_keys( Qora_LG_Social::get_providers() ) as $pk ) {
				$out[ 'social_' . $pk . '_enabled' ] = ! empty( $input[ 'social_' . $pk . '_enabled' ] ) ? 1 : 0;
				$out[ 'social_' . $pk . '_id' ]      = sanitize_text_field( $input[ 'social_' . $pk . '_id' ] ?? '' );
				$out[ 'social_' . $pk . '_secret' ]  = sanitize_text_field( $input[ 'social_' . $pk . '_secret' ] ?? '' );
				$style_val                           = sanitize_key( $input[ 'social_' . $pk . '_style' ] ?? 'default' );
				$out[ 'social_' . $pk . '_style' ]   = in_array( $style_val, array( 'default', 'dark', 'light', 'bordered' ), true ) ? $style_val : 'default';
			}
		}

		if ( 'bots' === $tab || 'all' === $tab ) {
			foreach ( array( 'honeypot_enabled', 'captcha_on_login', 'captcha_on_register', 'captcha_on_lostpw', 'captcha_on_comment', 'captcha_on_woo', 'captcha_hide_logged_in' ) as $b ) {
				$out[ $b ] = ! empty( $input[ $b ] ) ? 1 : 0;
			}
			$ctype                     = sanitize_key( $input['captcha_type'] ?? 'disabled' );
			$out['captcha_type']       = in_array( $ctype, array( 'disabled', 'google', 'math', 'hcaptcha', 'turnstile' ), true ) ? $ctype : 'disabled';
			$rver                      = sanitize_key( $input['recaptcha_version'] ?? 'v2_checkbox' );
			$out['recaptcha_version']  = in_array( $rver, array( 'v2_checkbox', 'v2_invisible', 'v3' ), true ) ? $rver : 'v2_checkbox';
			$out['captcha_site_key']   = sanitize_text_field( $input['captcha_site_key'] ?? '' );
			$out['captcha_secret_key'] = sanitize_text_field( $input['captcha_secret_key'] ?? '' );
			$ctheme                    = sanitize_key( $input['captcha_theme'] ?? 'light' );
			$out['captcha_theme']      = in_array( $ctheme, array( 'light', 'dark', 'auto' ), true ) ? $ctheme : 'light';
			$csize                     = sanitize_key( $input['captcha_size'] ?? 'normal' );
			$out['captcha_size']       = in_array( $csize, array( 'normal', 'compact', 'flexible' ), true ) ? $csize : 'normal';
			$rdom                      = sanitize_text_field( $input['recaptcha_domain'] ?? 'google.com' );
			$out['recaptcha_domain']   = in_array( $rdom, array( 'google.com', 'recaptcha.net' ), true ) ? $rdom : 'google.com';
			$raw_ops                   = isset( $input['math_ops'] ) && is_array( $input['math_ops'] ) ? array_map( 'sanitize_key', $input['math_ops'] ) : array();
			$valid_ops                 = array_values( array_intersect( array( 'add', 'sub', 'mul', 'div' ), $raw_ops ) );
			$out['math_ops']           = ! empty( $valid_ops ) ? $valid_ops : array( 'add' );
			$out['math_ttl']           = max( 30, min( 3600, absint( $input['math_ttl'] ?? 300 ) ) );
			$out['turnstile_site_key'] = $out['captcha_site_key'];
			$out['turnstile_secret']   = $out['captcha_secret_key'];
		}

		$out['blacklist_ips']   = isset( $input['blacklist_ips'] ) ? sanitize_textarea_field( $input['blacklist_ips'] ) : ( $existing['blacklist_ips'] ?? '' );
		$out['whitelist_ips']   = isset( $input['whitelist_ips'] ) ? sanitize_textarea_field( $input['whitelist_ips'] ) : ( $existing['whitelist_ips'] ?? '' );
		$out['blacklist_dates'] = is_array( $existing['blacklist_dates'] ?? null ) ? $existing['blacklist_dates'] : array();
		$out['whitelist_dates'] = is_array( $existing['whitelist_dates'] ?? null ) ? $existing['whitelist_dates'] : array();

		return $out;
	}

	public function add_plugin_action_links( $links ) {
		$settings_link = '<a href="' . esc_url( admin_url( 'admin.php?page=qora-login-guard' ) ) . '">' . esc_html__( 'Settings', 'qora-login-guard' ) . '</a>';
		array_unshift( $links, $settings_link );
		return $links;
	}

	public function render_promo_notice() {
		$mail_err = get_transient( 'qora_lg_last_mail_error' );
		if ( $mail_err && current_user_can( 'manage_options' ) ) {
			?>
			<div class="notice notice-error is-dismissible">
				<p>
					<strong><?php esc_html_e( 'Qora Login Guard — Email Error:', 'qora-login-guard' ); ?></strong>
					<?php echo esc_html( $mail_err ); ?>
					<?php esc_html_e( '(Configure an SMTP plugin for reliable email alerts & 2FA.)', 'qora-login-guard' ); ?>
				</p>
			</div>
			<?php
		}
		if ( ! current_user_can( 'manage_options' ) || defined( 'QORACRM_VERSION' ) || get_transient( 'qora_lg_promo_dismissed' ) ) {
			return;
		}
		$dismiss_url = wp_nonce_url( admin_url( 'admin-post.php?action=qora_lg_dismiss_promo' ), 'qora_lg_dismiss_promo' );
		?>
		<div class="notice notice-info qora-lg-promo-notice">
			<div class="qora-lg-flex-row" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
				<span class="qora-lg-promo-badge">QoraCRM</span>
				<span><?php esc_html_e( 'Need a WordPress Form Builder, Kanban CRM & Visual Automations? Try QoraCRM — built by the same team.', 'qora-login-guard' ); ?></span>
			</div>
			<div style="display:flex;align-items:center;gap:8px;">
				<a href="https://qoracrm.com" target="_blank" rel="noopener" class="button qora-lg-btn-gold">
					<?php esc_html_e( 'Explore QoraCRM ↗', 'qora-login-guard' ); ?>
				</a>
				<a href="<?php echo esc_url( $dismiss_url ); ?>" class="button button-link">
					<?php esc_html_e( 'Hide for 30 days', 'qora-login-guard' ); ?>
				</a>
			</div>
		</div>
		<?php
	}

	public function dismiss_promo_notice() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'qora-login-guard' ) );
		}
		check_admin_referer( 'qora_lg_dismiss_promo' );
		set_transient( 'qora_lg_promo_dismissed', 1, 30 * DAY_IN_SECONDS );
		$redirect = wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=qora-login-guard' );
		wp_safe_redirect( $redirect );
		exit;
	}

	public function export_logs_csv() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'qora-login-guard' ) );
		}
		check_admin_referer( 'qora_lg_export_logs' );

		global $wpdb;
		$table = $wpdb->prefix . 'qora_lg_logs';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Export custom plugin login logs table.
		$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT id, ip, username, status, user_agent, created_at FROM %i ORDER BY id DESC', $table ), ARRAY_A );

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=qora-login-logs-' . gmdate( 'Y-m-d' ) . '.csv' );

		$format_csv = static function ( $fields ) {
			$escaped = array();
			foreach ( $fields as $val ) {
				$str = (string) $val;
				if ( '' !== $str && preg_match( '/^\s*[=+\-@\t\r]/', $str ) ) {
					$str = "'" . $str;
				}
				$escaped[] = '"' . str_replace( '"', '""', $str ) . '"';
			}
			return implode( ',', $escaped ) . "\r\n";
		};

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain text/csv download stream.
		echo $format_csv( array( 'ID', 'IP', 'Username', 'Status', 'User Agent', 'Created At (UTC)' ) );
		foreach ( $rows as $row ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain text/csv download stream.
			echo $format_csv( $row );
		}
		exit;
	}

	public function clear_logs() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'qora-login-guard' ) );
		}
		check_admin_referer( 'qora_lg_clear_logs' );

		global $wpdb;
		$table = $wpdb->prefix . 'qora_lg_logs';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Clear custom plugin login logs table.
		$wpdb->query( $wpdb->prepare( 'TRUNCATE TABLE %i', $table ) );

		wp_safe_redirect( admin_url( 'admin.php?page=qora-login-guard&tab=logs&cleared=1' ) );
		exit;
	}

	public function enqueue_admin_assets( $hook ) {
		if ( 'toplevel_page_qora-login-guard' === $hook || ( ! defined( 'QORACRM_VERSION' ) && ! get_transient( 'qora_lg_promo_dismissed' ) ) ) {
			wp_enqueue_style( 'qora-lg-admin', QORA_LG_URL . 'assets/css/qora-lg-admin.css', array(), QORA_LG_VERSION );
		}
		if ( 'toplevel_page_qora-login-guard' === $hook || 'index.php' === $hook ) {
			wp_enqueue_script( 'qora-lg-admin', QORA_LG_URL . 'assets/js/qora-lg-admin.js', array(), QORA_LG_VERSION, true );
		}
		if ( 'plugins.php' !== $hook ) {
			return;
		}
		wp_enqueue_style( 'qora-lg-deactivation', QORA_LG_URL . 'assets/css/qora-lg-deactivation.css', array(), QORA_LG_VERSION );
		wp_enqueue_script( 'qora-lg-deactivation', QORA_LG_URL . 'assets/js/qora-lg-deactivation.js', array(), QORA_LG_VERSION, true );
		wp_localize_script(
			'qora-lg-deactivation',
			'qoraLgDeact',
			array(
				'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
				'nonce'      => wp_create_nonce( 'qora_lg_deactivation_nonce' ),
				'processing' => __( 'Processing...', 'qora-login-guard' ),
			)
		);
	}

	public function render_deactivation_modal() {
		global $pagenow;
		if ( 'plugins.php' !== $pagenow ) {
			return;
		}
		$reasons = array(
			'temporary'       => __( 'This is a temporary deactivation for testing.', 'qora-login-guard' ),
			'not_working'     => __( 'The plugin is not working properly.', 'qora-login-guard' ),
			'found_better'    => __( 'I found a better alternative plugin.', 'qora-login-guard' ),
			'missing_feature' => __( 'It is missing a specific feature.', 'qora-login-guard' ),
			'other'           => __( 'Other', 'qora-login-guard' ),
		);
		?>
		<div class="qora-lg-deact-backdrop" id="qora-lg-deact-backdrop"></div>
		<div class="qora-lg-deact-modal" id="qora-lg-deact-modal" role="dialog" aria-modal="true" aria-labelledby="qora-lg-deact-title">
			<div class="qora-lg-deact-head">
				<div class="qora-lg-deact-title">
					<span class="qora-lg-deact-logo">Q</span>
					<h3 id="qora-lg-deact-title"><?php esc_html_e( 'Quick Feedback', 'qora-login-guard' ); ?></h3>
				</div>
				<button type="button" class="qora-lg-deact-close" aria-label="<?php esc_attr_e( 'Close', 'qora-login-guard' ); ?>">&times;</button>
			</div>
			<div class="qora-lg-deact-body">
				<p class="qora-lg-deact-desc"><?php esc_html_e( 'If you have a moment, please share why you are deactivating Qora Login Guard:', 'qora-login-guard' ); ?></p>
				<div>
					<?php foreach ( $reasons as $val => $label ) : ?>
						<div class="qora-lg-reason-item">
							<label>
								<input type="radio" name="qora_lg_deact_reason" value="<?php echo esc_attr( $val ); ?>" />
								<?php echo esc_html( $label ); ?>
							</label>
							<?php if ( 'temporary' !== $val ) : ?>
								<div class="qora-lg-reason-details">
									<textarea placeholder="<?php esc_attr_e( 'Please share a few details...', 'qora-login-guard' ); ?>"></textarea>
								</div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="qora-lg-delete-wrap">
					<label class="qora-lg-delete-label">
						<input type="checkbox" id="qora-lg-delete-data" value="1" />
						<span>
							<?php esc_html_e( 'Delete all Qora Login Guard data (settings and login logs) permanently', 'qora-login-guard' ); ?><br />
							<span class="qora-lg-delete-warn"><?php esc_html_e( 'Warning: This action cannot be undone!', 'qora-login-guard' ); ?></span>
						</span>
					</label>
				</div>
			</div>
			<div class="qora-lg-deact-foot">
				<button type="button" class="button" id="qora-lg-deact-skip"><?php esc_html_e( 'Skip & Deactivate', 'qora-login-guard' ); ?></button>
				<button type="button" class="button" id="qora-lg-deact-submit" style="background:#d4af37;border-color:#b89528;color:#ffffff;font-weight:700;"><?php esc_html_e( 'Submit & Deactivate', 'qora-login-guard' ); ?></button>
			</div>
			<p class="qora-lg-deact-note">
				<?php esc_html_e( 'If you select a reason and click "Submit & Deactivate", your selected reason, optional comments, site URL, and plugin version will be sent to QoraCRM (services.qoracrm.com).', 'qora-login-guard' ); ?>
			</p>
		</div>
		<?php
	}

	public function ajax_deactivation_cleanup() {
		check_ajax_referer( 'qora_lg_deactivation_nonce', 'nonce' );
		if ( ! current_user_can( 'activate_plugins' ) ) {
			wp_send_json_error();
		}

		$reason      = isset( $_POST['reason'] ) ? sanitize_text_field( wp_unslash( $_POST['reason'] ) ) : '';
		$details     = isset( $_POST['details'] ) ? sanitize_textarea_field( wp_unslash( $_POST['details'] ) ) : '';
		$delete_data = isset( $_POST['delete_data'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['delete_data'] ) );

		if ( $reason ) {
			$api_url = defined( 'QORACRM_API_URL' ) ? QORACRM_API_URL : 'https://services.qoracrm.com/api/v1';
			$payload = array(
				'plugin'  => 'qora-login-guard',
				'reason'  => $reason,
				'details' => $details,
				'domain'  => home_url(),
				'version' => QORA_LG_VERSION,
			);
			wp_remote_post(
				$api_url . '/deactivate',
				array(
					'blocking' => false,
					'headers'  => array( 'Content-Type' => 'application/json' ),
					'body'     => wp_json_encode( $payload ),
				)
			);
		}

		if ( $delete_data ) {
			delete_option( QORA_LG_OPTION );
			global $wpdb;
			$table = $wpdb->prefix . 'qora_lg_logs';
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange -- User requested full data deletion on deactivation.
			$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $table ) );
		}

		wp_send_json_success();
	}

	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$s = qora_lg_get_settings();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin tab parameter.
		$active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'hardening';
		$valid_tabs = array( 'hardening', 'bruteforce', 'auth', 'social', 'bots', 'logs' );
		if ( ! in_array( $active_tab, $valid_tabs, true ) ) {
			$active_tab = 'hardening';
		}
		?>
		<div class="wrap qora-lg-wrap">
			<h1 class="wp-heading-inline qora-lg-header-title">
				<span class="dashicons dashicons-shield qora-lg-shield-icon"></span>
				<span><?php esc_html_e( 'Qora Login Guard', 'qora-login-guard' ); ?></span>
				<span class="qora-lg-badge"><?php esc_html_e( 'All Pro Features Free · Zero SaaS', 'qora-login-guard' ); ?></span>
			</h1>
			<a href="<?php echo esc_url( QORA_LG_DONATE_URL ); ?>" target="_blank" rel="noopener" class="button qora-lg-btn-gold qora-lg-btn-donate">
				☕ <?php esc_html_e( 'Donate / Support Qora', 'qora-login-guard' ); ?>
			</a>
			<hr class="wp-header-end" style="clear:both;" />
			<p class="description"><?php esc_html_e( 'All-in-one WordPress login security: Hide Login URL, Brute Force protection, 2FA (App & Email), Magic Link, Turnstile & Hardening.', 'qora-login-guard' ); ?></p>

			<nav class="nav-tab-wrapper qora-lg-tabs">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=qora-login-guard&tab=hardening' ) ); ?>" class="nav-tab <?php echo 'hardening' === $active_tab ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'Hide Login & Hardening', 'qora-login-guard' ); ?></a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=qora-login-guard&tab=bruteforce' ) ); ?>" class="nav-tab <?php echo 'bruteforce' === $active_tab ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'Brute Force & IP Lists', 'qora-login-guard' ); ?></a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=qora-login-guard&tab=auth' ) ); ?>" class="nav-tab <?php echo 'auth' === $active_tab ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( '2FA & Passwordless', 'qora-login-guard' ); ?></a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=qora-login-guard&tab=social' ) ); ?>" class="nav-tab <?php echo 'social' === $active_tab ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'Social Login', 'qora-login-guard' ); ?></a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=qora-login-guard&tab=bots' ) ); ?>" class="nav-tab <?php echo 'bots' === $active_tab ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'Bot Protection', 'qora-login-guard' ); ?></a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=qora-login-guard&tab=logs' ) ); ?>" class="nav-tab <?php echo 'logs' === $active_tab ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'Login Logs & Analytics', 'qora-login-guard' ); ?></a>
			</nav>

			<?php if ( 'logs' === $active_tab ) : ?>
				<?php require QORA_LG_PATH . 'includes/admin/views/tab-logs.php'; ?>
			<?php else : ?>
				<?php $this->render_settings_tab( $s, $active_tab ); ?>
			<?php endif; ?>
		</div>
		<?php
	}

	private function render_settings_tab( $s, $active_tab ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only status notice flag.
		$ip_msg  = isset( $_GET['ip_msg'] ) ? sanitize_key( wp_unslash( $_GET['ip_msg'] ) ) : '';
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only status notice flag.
		$ip_type = ( isset( $_GET['ip_type'] ) && 'blacklist' === $_GET['ip_type'] ) ? __( 'Blacklist', 'qora-login-guard' ) : __( 'Whitelist', 'qora-login-guard' );
		?>
		<div class="qora-lg-layout">
		<div class="qora-lg-main">

		<?php if ( $ip_msg ) : ?>
			<?php
			$msg_map = array(
				/* translators: %s: IP list name (Whitelist or Blacklist). */
				'added'    => sprintf( __( '%s IP rule added.', 'qora-login-guard' ), $ip_type ),
				/* translators: %s: IP list name (Whitelist or Blacklist). */
				'deleted'  => sprintf( __( '%s IP rule removed.', 'qora-login-guard' ), $ip_type ),
				/* translators: %s: IP list name (Whitelist or Blacklist). */
				'cleared'  => sprintf( __( 'All %s IP rules cleared.', 'qora-login-guard' ), $ip_type ),
				/* translators: %s: IP list name (Whitelist or Blacklist). */
				'imported' => sprintf( __( '%s IPs imported from CSV.', 'qora-login-guard' ), $ip_type ),
				'invalid'  => __( 'Please enter a valid IPv4/IPv6 address or CIDR range.', 'qora-login-guard' ),
			);
			$notice_cls = 'invalid' === $ip_msg ? 'notice-error' : 'notice-success';
			if ( isset( $msg_map[ $ip_msg ] ) ) :
				?>
				<div class="notice <?php echo esc_attr( $notice_cls ); ?> is-dismissible" style="margin:0 0 14px;"><p><?php echo esc_html( $msg_map[ $ip_msg ] ); ?></p></div>
			<?php endif; ?>
		<?php endif; ?>

		<form id="qora-lg-main-form" method="post" action="options.php">
			<?php settings_fields( 'qora_lg_settings_group' ); ?>
			<input type="hidden" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[_active_tab]" value="<?php echo esc_attr( $active_tab ); ?>" />

			<?php
			$view_file = QORA_LG_PATH . 'includes/admin/views/tab-' . $active_tab . '.php';
			if ( file_exists( $view_file ) ) {
				require $view_file;
			}
			?>

		</form>

		<?php
		if ( 'bruteforce' === $active_tab ) {
			Qora_LG_Admin_IP::render_card( 'whitelist', $s );
			Qora_LG_Admin_IP::render_card( 'blacklist', $s );
		}
		?>

		<div class="qora-lg-sticky-save">
			<button type="submit" form="qora-lg-main-form" class="button button-large qora-lg-btn-gold">
				<?php esc_html_e( 'Save Security Settings', 'qora-login-guard' ); ?>
			</button>
		</div>
		</div>

		<aside class="qora-lg-sidebar">
			<div class="qora-lg-promo-card">
				<div class="qora-lg-promo-pill">QORA ECOSYSTEM</div>
				<h3><?php esc_html_e( 'QoraCRM — WordPress Forms, Leads & Automations', 'qora-login-guard' ); ?></h3>
				<p><?php esc_html_e( 'Collect leads, build visual workflows, and manage Telegram, WhatsApp, Viber & Live Chat right inside WordPress.', 'qora-login-guard' ); ?></p>
				<ul>
					<li><?php esc_html_e( 'Drag & Drop Form Builder + Stripe', 'qora-login-guard' ); ?></li>
					<li><?php esc_html_e( 'Kanban CRM & Visual Automations', 'qora-login-guard' ); ?></li>
					<li><?php esc_html_e( 'Omni-channel Live Chat Widget', 'qora-login-guard' ); ?></li>
				</ul>
				<a href="https://qoracrm.com" target="_blank" rel="noopener" class="button qora-lg-btn-gold qora-lg-btn-block"><?php esc_html_e( 'Explore QoraCRM ↗', 'qora-login-guard' ); ?></a>
			</div>

			<div class="qora-lg-donate-card">
				<h4>☕ <?php esc_html_e( 'Like that all Pro features are Free?', 'qora-login-guard' ); ?></h4>
				<p><?php esc_html_e( 'Qora Login Guard includes Hide Login, 2FA, Magic Link, Turnstile & Telegram alerts with zero subscriptions.', 'qora-login-guard' ); ?></p>
				<a href="<?php echo esc_url( QORA_LG_DONATE_URL ); ?>" target="_blank" rel="noopener" class="button qora-lg-btn-gold qora-lg-btn-block"><?php esc_html_e( 'Donate to Support Qora ❤️', 'qora-login-guard' ); ?></a>
			</div>
		</aside>
		</div>
		<?php
	}
}
