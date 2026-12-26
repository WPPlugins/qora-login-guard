<?php
/**
 * Plugin Name:       Qora Login Guard
 * Plugin URI:        https://qoracrm.com/wp-login-guard
 * Description:       All-in-one WordPress login security: Brute-force protection, Hide Login URL, 2FA (App & Email), Passwordless Magic Link, Turnstile, XML-RPC & User Enumeration protection — 100% free.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            IceDesign
 * Author URI:        https://profiles.wordpress.org/icedesign/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       qora-login-guard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QORA_LG_VERSION', '1.0.0' );
define( 'QORA_LG_PATH', plugin_dir_path( __FILE__ ) );
define( 'QORA_LG_URL', plugin_dir_url( __FILE__ ) );
define( 'QORA_LG_OPTION', 'qora_lg_settings' );
define( 'QORA_LG_BASENAME', plugin_basename( __FILE__ ) );
define( 'QORA_LG_DONATE_URL', 'https://qoracrm.com/donate' );

require_once QORA_LG_PATH . 'includes/class-qora-lg-protection.php';
require_once QORA_LG_PATH . 'includes/class-qora-lg-hardening.php';
require_once QORA_LG_PATH . 'includes/class-qora-lg-qr.php';
require_once QORA_LG_PATH . 'includes/class-qora-lg-auth.php';
require_once QORA_LG_PATH . 'includes/class-qora-lg-social.php';
require_once QORA_LG_PATH . 'includes/class-qora-lg-admin.php';

/**
 * Default settings.
 */
function qora_lg_default_settings() {
	return array(
		// Brute Force & IP
		'bf_enabled'          => 1,
		'max_retries'         => 3,
		'lockout_minutes'     => 15,
		'max_lockouts'        => 3,
		'extended_hours'      => 24,
		'blacklist_ips'       => '',
		'whitelist_ips'       => '',
		'blacklist_dates'     => array(),
		'whitelist_dates'     => array(),
		'trusted_only'        => 0,
		'auto_ban_usernames'  => "admin\nadministrator\nroot",
		'max_concurrent'      => 0, // 0 = unlimited
		'notify_admin_email'   => 0,
		'notify_email_address' => '',
		'telegram_bot_token'   => '',
		'telegram_chat_id'    => '',
		'country_enabled'      => 0,
		'country_provider'     => 'ipapi',
		'country_custom_url'   => '',
		'country_action'       => 'block',
		'country_codes'        => array(),
		'country_log'          => 1,

		// Hide Login & Hardening
		'custom_login_slug'      => '',
		'login_secretly_only'    => 0,
		'hide_wp_admin'          => 0,
		'wp_admin_redirect_slug' => '',
		'disable_xmlrpc'         => 1,
		'disable_pingbacks'      => 0,
		'block_user_enum'     => 1,
		'branding_enabled'    => 0,
		'branding_logo_url'   => '',
		'branding_bg_color'   => '#f3f4f6',
		'branding_accent'     => '#d4af37',

		// 2FA, Passwordless & Turnstile
		'twofa_email_enabled'    => 0,
		'twofa_app_enabled'      => 0,
		'enforce_admin_2fa'      => 0,
		'passwordless_enabled'   => 0,
		'honeypot_enabled'       => 1,
		'captcha_type'           => 'disabled',
		'recaptcha_version'      => 'v2_checkbox',
		'captcha_site_key'       => '',
		'captcha_secret_key'     => '',
		'captcha_theme'          => 'light',
		'captcha_size'           => 'normal',
		'recaptcha_domain'       => 'google.com',
		'math_ops'               => array( 'add', 'sub' ),
		'math_ttl'               => 300,
		'captcha_on_login'       => 1,
		'captcha_on_register'    => 1,
		'captcha_on_lostpw'      => 1,
		'captcha_on_comment'     => 0,
		'captcha_on_woo'         => 0,
		'captcha_hide_logged_in' => 1,
		'turnstile_site_key'     => '',
		'turnstile_secret'       => '',

		// Social Login
		'social_login_form'      => 1,
		'social_register_form'   => 1,
		'social_comment_form'    => 0,
		'social_woo_form'        => 0,
		'social_register_new'    => 1,
		'social_default_role'    => 'subscriber',
		'social_hide_admin_bar'  => 0,
		'social_button_layout'   => 'full',
		'social_button_shape'    => 'square',
		'social_container_align' => 'center',
		'social_button_align'    => 'center',
		'social_google_enabled' => 0,
		'social_google_id'      => '',
		'social_google_secret'  => '',
		'social_google_style'   => 'default',
		'social_facebook_enabled' => 0,
		'social_facebook_id'    => '',
		'social_facebook_secret'=> '',
		'social_facebook_style' => 'default',
		'social_github_enabled' => 0,
		'social_github_id'      => '',
		'social_github_secret'  => '',
		'social_github_style'   => 'default',
		'social_discord_enabled'=> 0,
		'social_discord_id'     => '',
		'social_discord_secret' => '',
		'social_discord_style'  => 'default',
		'social_linkedin_enabled'=> 0,
		'social_linkedin_id'    => '',
		'social_linkedin_secret'=> '',
		'social_linkedin_style' => 'default',
		'social_microsoft_enabled' => 0,
		'social_microsoft_id'      => '',
		'social_microsoft_secret'  => '',
		'social_microsoft_style'        => 'default',
		'social_microsoft_account_type' => 'common',
		'social_wordpress_enabled'      => 0,
		'social_wordpress_id'           => '',
		'social_wordpress_secret'       => '',
		'social_wordpress_style'        => 'default',
		'social_twitter_enabled'        => 0,
		'social_twitter_id'             => '',
		'social_twitter_secret'         => '',
		'social_twitter_style'          => 'default',
		'social_twitch_enabled'         => 0,
		'social_twitch_id'              => '',
		'social_twitch_secret'          => '',
		'social_twitch_style'           => 'default',
	);
}

/**
 * Merged settings helper.
 */
function qora_lg_get_settings() {
	$saved = get_option( QORA_LG_OPTION, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, qora_lg_default_settings() );
}

/**
 * Resolve client IP safely.
 */
function qora_lg_get_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '127.0.0.1';
	return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '127.0.0.1';
}

/**
 * Send email with a short 5s PHPMailer timeout and capture wp_mail() errors.
 *
 * @return true|WP_Error
 */
function qora_lg_send_mail( $to, $subject, $message ) {
	$captured_error = '';

	$set_timeout = static function ( $phpmailer ) {
		$phpmailer->Timeout = 5;
	};
	$on_fail     = static function ( $wp_error ) use ( &$captured_error ) {
		if ( is_wp_error( $wp_error ) ) {
			$captured_error = $wp_error->get_error_message();
		}
	};

	add_action( 'phpmailer_init', $set_timeout );
	add_action( 'wp_mail_failed', $on_fail );
	$sent = wp_mail( $to, $subject, $message );
	remove_action( 'phpmailer_init', $set_timeout );
	remove_action( 'wp_mail_failed', $on_fail );

	if ( ! $sent || '' !== $captured_error ) {
		$err_msg = '' !== $captured_error ? $captured_error : __( 'wp_mail() returned false (no working mail/SMTP server).', 'qora-login-guard' );
		set_transient( 'qora_lg_last_mail_error', $err_msg, HOUR_IN_SECONDS );
		return new WP_Error( 'qora_lg_mail_failed', $err_msg );
	}

	delete_transient( 'qora_lg_last_mail_error' );
	return true;
}

/**
 * Activation: create login logs table.
 */
function qora_lg_activate() {
	global $wpdb;
	$table_name      = $wpdb->prefix . 'qora_lg_logs';
	$charset_collate = $wpdb->get_charset_collate();

	$sql = "CREATE TABLE {$table_name} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		ip varchar(64) NOT NULL,
		username varchar(100) NOT NULL DEFAULT '',
		status varchar(20) NOT NULL DEFAULT 'failed',
		user_agent varchar(255) NOT NULL DEFAULT '',
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY ip (ip),
		KEY status (status),
		KEY created_at (created_at)
	) {$charset_collate};";

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );

	if ( false === get_option( QORA_LG_OPTION ) ) {
		add_option( QORA_LG_OPTION, qora_lg_default_settings() );
	}
}
register_activation_hook( __FILE__, 'qora_lg_activate' );

new Qora_LG_Protection();
new Qora_LG_Hardening();
new Qora_LG_Social();
new Qora_LG_Auth();
new Qora_LG_Admin();
