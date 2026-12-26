<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Qora_LG_Hardening {

	public function __construct() {
		$s = qora_lg_get_settings();

		if ( ! empty( $s['disable_xmlrpc'] ) ) {
			add_filter( 'xmlrpc_enabled', '__return_false' );
		}
		if ( ! empty( $s['disable_pingbacks'] ) ) {
			add_filter( 'wp_headers', array( $this, 'remove_pingback_header' ) );
			add_filter( 'xmlrpc_methods', array( $this, 'remove_pingback_methods' ) );
		}
		if ( ! empty( $s['block_user_enum'] ) ) {
			add_action( 'template_redirect', array( $this, 'block_author_enum' ) );
			add_filter( 'rest_endpoints', array( $this, 'restrict_rest_users' ) );
		}
		if ( ! empty( $s['custom_login_slug'] ) || ! empty( $s['hide_wp_admin'] ) ) {
			add_action( 'init', array( $this, 'handle_custom_login' ), 1 );
		}
		if ( ! empty( $s['custom_login_slug'] ) && empty( $s['login_secretly_only'] ) ) {
			add_filter( 'site_url', array( $this, 'filter_login_url_string' ), 10, 4 );
			add_filter( 'network_site_url', array( $this, 'filter_login_url_string' ), 10, 3 );
			add_filter( 'wp_redirect', array( $this, 'filter_redirect_url' ), 10, 2 );
		}
		if ( ! empty( $s['branding_enabled'] ) ) {
			add_action( 'login_enqueue_scripts', array( $this, 'render_login_branding' ) );
		}
	}

	public function remove_pingback_header( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}

	public function remove_pingback_methods( $methods ) {
		unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );
		return $methods;
	}

	public function block_author_enum() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Checking public author query parameter.
		if ( ! is_admin() && isset( $_GET['author'] ) && ! is_user_logged_in() ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}

	public function restrict_rest_users( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}

	private function get_slug() {
		$s    = qora_lg_get_settings();
		$slug = sanitize_title( $s['custom_login_slug'] );
		return $slug ? trim( $slug, '/' ) : '';
	}

	public function handle_custom_login() {
		$s        = qora_lg_get_settings();
		$slug     = $this->get_slug();
		$req_uri  = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
		$req_path = trim( (string) wp_parse_url( $req_uri, PHP_URL_PATH ), '/' );
		$home_p   = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
		$rel_path = $home_p && 0 === strpos( $req_path, $home_p ) ? trim( substr( $req_path, strlen( $home_p ) ), '/' ) : $req_path;

		if ( $slug ) {
			if ( $rel_path === $slug ) {
				add_filter( 'site_url', array( $this, 'filter_login_url_string' ), 10, 4 );
				add_filter( 'network_site_url', array( $this, 'filter_login_url_string' ), 10, 3 );
				add_filter( 'wp_redirect', array( $this, 'filter_redirect_url' ), 10, 2 );
				global $pagenow, $error, $user_login, $interim_login, $action;
				$pagenow    = 'wp-login.php'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Required to load wp-login.php at custom slug.
				$user_login = $user_login ?? '';
				$error      = $error ?? '';
				require_once ABSPATH . 'wp-login.php';
				exit;
			}

			// Redirect direct GET wp-login.php access (except active logout) to Redirect URL / HomePage.
			$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Checking login action query parameter.
			$action = isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : '';
			if ( false !== strpos( $req_path, 'wp-login.php' ) && 'POST' !== $method ) {
				if ( ! ( is_user_logged_in() && 'logout' === $action ) ) {
					$redir_slug = ltrim( sanitize_text_field( (string) ( $s['wp_admin_redirect_slug'] ?? '' ) ), '/' );
					wp_safe_redirect( home_url( '/' . $redir_slug ) );
					exit;
				}
			}
		}

		// Hide WP Admin for unauthenticated users and redirect to chosen slug (default HomePage).
		if ( ! empty( $s['hide_wp_admin'] ) && is_admin() && ! is_user_logged_in() && ! wp_doing_ajax() && ! defined( 'DOING_CRON' ) ) {
			$redir_slug = ltrim( sanitize_text_field( (string) ( $s['wp_admin_redirect_slug'] ?? '' ) ), '/' );
			wp_safe_redirect( home_url( '/' . $redir_slug ) );
			exit;
		}
	}

	public function filter_login_url_string( $url, $path, $scheme = null, $blog_id = null ) {
		$slug = $this->get_slug();
		if ( $slug && false !== strpos( $url, 'wp-login.php' ) ) {
			$url = str_replace( 'wp-login.php', $slug, $url );
		}
		return $url;
	}

	public function filter_redirect_url( $location, $status ) {
		$slug = $this->get_slug();
		if ( $slug && false !== strpos( $location, 'wp-login.php' ) ) {
			$location = str_replace( 'wp-login.php', $slug, $location );
		}
		return $location;
	}

	public function render_login_branding() {
		$s      = qora_lg_get_settings();
		$bg     = sanitize_hex_color( $s['branding_bg_color'] ) ?: '#f3f4f6';
		$accent = sanitize_hex_color( $s['branding_accent'] ) ?: '#d4af37';
		$logo   = esc_url( $s['branding_logo_url'] );

		$css  = 'body.login { background: ' . $bg . '; }';
		$css .= 'body.login .button-primary { background: ' . $accent . '; border-color: ' . $accent . '; color: #212121; font-weight: 700; }';
		$css .= 'body.login .button-primary:hover { filter: brightness(0.95); }';
		if ( $logo ) {
			$css .= "body.login #login h1 a { background-image: url('" . $logo . "'); background-size: contain; width: 220px; height: 70px; }";
		}

		wp_register_style( 'qora-lg-branding', false, array(), QORA_LG_VERSION );
		wp_enqueue_style( 'qora-lg-branding' );
		wp_add_inline_style( 'qora-lg-branding', $css );
	}
}
