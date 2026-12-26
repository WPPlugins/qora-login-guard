<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Qora_LG_Social {

	public static function get_providers() {
		return array(
			'google'   => array(
				'label'     => 'Google',
				'color'     => '#ffffff',
				'text'      => '#1f1f1f',
				'border'    => '#747775',
				'auth_url'  => 'https://accounts.google.com/o/oauth2/v2/auth',
				'token_url' => 'https://oauth2.googleapis.com/token',
				'user_url'  => 'https://www.googleapis.com/oauth2/v3/userinfo',
				'scope'     => 'openid email profile',
				'docs_url'  => 'https://console.cloud.google.com/apis/credentials',
			),
			'facebook' => array(
				'label'     => 'Facebook',
				'color'     => '#1877F2',
				'text'      => '#ffffff',
				'border'    => '#1877F2',
				'auth_url'  => 'https://www.facebook.com/v19.0/dialog/oauth',
				'token_url' => 'https://graph.facebook.com/v19.0/oauth/access_token',
				'user_url'  => 'https://graph.facebook.com/me?fields=id,name,email',
				'scope'     => 'email,public_profile',
				'docs_url'  => 'https://developers.facebook.com/apps/',
			),
			'github'   => array(
				'label'     => 'GitHub',
				'color'     => '#24292f',
				'text'      => '#ffffff',
				'border'    => '#24292f',
				'auth_url'  => 'https://github.com/login/oauth/authorize',
				'token_url' => 'https://github.com/login/oauth/access_token',
				'user_url'  => 'https://api.github.com/user',
				'scope'     => 'read:user user:email',
				'docs_url'  => 'https://github.com/settings/developers',
			),
			'discord'  => array(
				'label'     => 'Discord',
				'color'     => '#5865F2',
				'text'      => '#ffffff',
				'border'    => '#5865F2',
				'auth_url'  => 'https://discord.com/api/oauth2/authorize',
				'token_url' => 'https://discord.com/api/oauth2/token',
				'user_url'  => 'https://discord.com/api/users/@me',
				'scope'     => 'identify email',
				'docs_url'  => 'https://discord.com/developers/applications',
			),
			'linkedin' => array(
				'label'     => 'LinkedIn',
				'color'     => '#0A66C2',
				'text'      => '#ffffff',
				'border'    => '#0A66C2',
				'auth_url'  => 'https://www.linkedin.com/oauth/v2/authorization',
				'token_url' => 'https://www.linkedin.com/oauth/v2/accessToken',
				'user_url'  => 'https://api.linkedin.com/v2/userinfo',
				'scope'     => 'openid profile email',
				'docs_url'  => 'https://www.linkedin.com/developers/apps',
			),
			'microsoft' => array(
				'label'     => 'Microsoft',
				'color'     => '#2F2F2F',
				'text'      => '#ffffff',
				'border'    => '#2F2F2F',
				'auth_url'  => 'https://login.microsoftonline.com/common/oauth2/v2.0/authorize',
				'token_url' => 'https://login.microsoftonline.com/common/oauth2/v2.0/token',
				'user_url'  => 'https://graph.microsoft.com/v1.0/me',
				'scope'     => 'openid profile email User.Read',
				'docs_url'  => 'https://portal.azure.com/#blade/Microsoft_AAD_RegisteredApps/ApplicationsListBlade',
			),
			'wordpress' => array(
				'label'     => 'WordPress.com',
				'color'     => '#2271b1',
				'text'      => '#ffffff',
				'border'    => '#2271b1',
				'auth_url'  => 'https://public-api.wordpress.com/oauth2/authorize',
				'token_url' => 'https://public-api.wordpress.com/oauth2/token',
				'user_url'  => 'https://public-api.wordpress.com/rest/v1.1/me',
				'scope'     => 'auth',
				'docs_url'  => 'https://developer.wordpress.com/apps/',
			),
			'twitter'   => array(
				'label'     => 'X (Twitter)',
				'color'     => '#14171a',
				'text'      => '#ffffff',
				'border'    => '#14171a',
				'auth_url'  => 'https://twitter.com/i/oauth2/authorize',
				'token_url' => 'https://api.twitter.com/2/oauth2/token',
				'user_url'  => 'https://api.twitter.com/2/users/me',
				'scope'     => 'tweet.read users.read',
				'docs_url'  => 'https://developer.x.com/en/portal/dashboard',
			),
			'twitch'    => array(
				'label'     => 'Twitch',
				'color'     => '#9146FF',
				'text'      => '#ffffff',
				'border'    => '#9146FF',
				'auth_url'  => 'https://id.twitch.tv/oauth2/authorize',
				'token_url' => 'https://id.twitch.tv/oauth2/token',
				'user_url'  => 'https://api.twitch.tv/helix/users',
				'scope'     => 'user:read:email',
				'docs_url'  => 'https://dev.twitch.tv/console/apps',
			),
		);
	}

	public static function get_redirect_uri( $provider ) {
		return add_query_arg( 'qora_lg_social', $provider, home_url( '/' ) );
	}

	public static function get_icon_svg( $provider, $size = 18 ) {
		$s = (int) $size;
		switch ( $provider ) {
			case 'google':
				return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/><path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/></svg>';
			case 'facebook':
				return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" aria-hidden="true"><path fill="#1877F2" d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.41c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.235 2.686.235v2.97h-1.513c-1.491 0-1.956.93-1.956 1.886v2.269h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg>';
			case 'github':
				return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>';
			case 'discord':
				return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" aria-hidden="true"><path fill="#5865F2" d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>';
			case 'linkedin':
				return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" aria-hidden="true"><path fill="#0A66C2" d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>';
			case 'microsoft':
				return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" aria-hidden="true"><path fill="#F25022" d="M1 1h10v10H1z"/><path fill="#7FBA00" d="M13 1h10v10H13z"/><path fill="#00A4EF" d="M1 13h10v10H1z"/><path fill="#FFB900" d="M13 13h10v10H13z"/></svg>';
			case 'wordpress':
				return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" aria-hidden="true"><path fill="#2271b1" d="M12 0C5.383 0 0 5.383 0 12s5.383 12 12 12 12-5.383 12-12S18.617 0 12 0zM1.56 12c0-1.503.32-2.931.894-4.222l4.92 13.479A10.448 10.448 0 0 1 1.56 12zm10.44 10.44a10.38 10.38 0 0 1-2.955-.426l3.137-9.118 3.214 8.804c.021.052.047.099.076.143a10.384 10.384 0 0 1-3.472.597zm1.434-15.29c.628-.033 1.195-.1 1.195-.1.563-.067.497-.893-.066-.86 0 0-1.693.133-2.785.133-1.026 0-2.752-.133-2.752-.133-.563-.033-.63.826-.067.86 0 0 .533.067 1.096.1l1.628 4.46-2.288 6.86-3.806-11.32c.629-.033 1.195-.1 1.195-.1.563-.067.496-.893-.067-.86 0 0-1.693.133-2.785.133-.196 0-.427-.005-.67-.013A10.435 10.435 0 0 1 12 1.56c2.717 0 5.191 1.038 7.05 2.735-.045-.003-.089-.009-.135-.009-1.026 0-1.755.893-1.755 1.852 0 .86.497 1.588 1.026 2.448.397.695.86 1.588.86 2.878 0 .893-.343 1.928-.794 3.372l-1.04 3.474-3.778-11.16zm4.96 13.108l3.175-9.181c.593-1.483.791-2.671.791-3.728 0-.383-.025-.739-.07-1.073A10.398 10.398 0 0 1 22.44 12c0 3.749-1.976 7.037-4.946 8.881z"/></svg>';
			case 'twitter':
				return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>';
			case 'twitch':
				return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" aria-hidden="true"><path fill="#9146FF" d="M11.571 4.714h1.715v5.143H11.57zm4.715 0H18v5.143h-1.714zM6 0L1.714 4.286v15.428h5.143V24l4.286-4.286h3.428L22.286 12V0zm14.571 11.143l-3.428 3.428h-3.429l-3 3v-3H6.857V1.714h13.714Z"/></svg>';
		}
		return '';
	}

	public function __construct() {
		add_action( 'init', array( $this, 'handle_oauth_flow' ), 2 );
		add_action( 'login_form', array( $this, 'render_on_login_form' ) );
		add_action( 'register_form', array( $this, 'render_on_register_form' ) );
		add_action( 'comment_form_top', array( $this, 'render_on_comment_form' ) );
		add_action( 'woocommerce_login_form', array( $this, 'render_on_woo_form' ) );
		add_action( 'woocommerce_register_form', array( $this, 'render_on_woo_form' ) );
		add_shortcode( 'qora_social_login', array( $this, 'render_shortcode' ) );
		add_filter( 'show_admin_bar', array( $this, 'maybe_hide_admin_bar' ) );
	}

	public function maybe_hide_admin_bar( $show ) {
		$s = qora_lg_get_settings();
		if ( ! empty( $s['social_hide_admin_bar'] ) && is_user_logged_in() && get_user_meta( get_current_user_id(), '_qora_lg_social_user', true ) ) {
			return false;
		}
		return $show;
	}

	private function get_enabled_providers() {
		$s         = qora_lg_get_settings();
		$providers = self::get_providers();
		$enabled   = array();
		foreach ( $providers as $key => $meta ) {
			if ( ! empty( $s[ 'social_' . $key . '_enabled' ] ) && ! empty( $s[ 'social_' . $key . '_id' ] ) && ! empty( $s[ 'social_' . $key . '_secret' ] ) ) {
				$enabled[ $key ] = $meta;
			}
		}
		return $enabled;
	}

	public function render_on_login_form() {
		$s = qora_lg_get_settings();
		if ( ! empty( $s['social_login_form'] ) ) {
			$this->render_buttons();
		}
	}

	public function render_on_register_form() {
		$s = qora_lg_get_settings();
		if ( ! empty( $s['social_register_form'] ) ) {
			$this->render_buttons();
		}
	}

	public function render_on_comment_form() {
		$s = qora_lg_get_settings();
		if ( ! is_user_logged_in() && ! empty( $s['social_comment_form'] ) ) {
			$this->render_buttons();
		}
	}

	public function render_on_woo_form() {
		$s = qora_lg_get_settings();
		if ( ! is_user_logged_in() && ! empty( $s['social_woo_form'] ) ) {
			$this->render_buttons();
		}
	}

	public function render_shortcode() {
		ob_start();
		$this->render_buttons();
		return ob_get_clean();
	}

	private function render_buttons() {
		$enabled = $this->get_enabled_providers();
		if ( empty( $enabled ) ) {
			return;
		}
		$s         = qora_lg_get_settings();
		$layout    = $s['social_button_layout'] ?? 'full';
		$shape     = $s['social_button_shape'] ?? 'square';
		$cont_al   = $s['social_container_align'] ?? 'center';
		$btn_al    = $s['social_button_align'] ?? 'center';
		$radius    = 'pill' === $shape ? ( 'icon' === $layout ? '50%' : '999px' ) : '4px';
		$flex_just = 'left' === $cont_al ? 'flex-start' : ( 'right' === $cont_al ? 'flex-end' : 'center' );
		$btn_just  = 'left' === $btn_al ? 'flex-start' : ( 'right' === $btn_al ? 'flex-end' : 'center' );
		$is_icon   = ( 'icon' === $layout );
		?>
		<div style="margin:14px 0 16px;padding-top:12px;border-top:1px solid #e5e7eb;text-align:<?php echo esc_attr( $cont_al ); ?>;">
			<div style="font-size:12px;color:#6b7280;margin-bottom:10px;"><?php esc_html_e( 'Or continue with', 'qora-login-guard' ); ?></div>
			<div style="display:flex;flex-direction:<?php echo $is_icon ? 'row' : 'column'; ?>;flex-wrap:wrap;justify-content:<?php echo esc_attr( $flex_just ); ?>;gap:8px;">
				<?php foreach ( $enabled as $key => $meta ) : ?>
					<?php
					$url   = add_query_arg( array( 'qora_lg_social' => $key, 'qora_lg_action' => 'start' ), home_url( '/' ) );
					$style = $s[ 'social_' . $key . '_style' ] ?? 'default';
					$bg    = $meta['color'];
					$fg    = $meta['text'];
					$bd    = $meta['border'];
					if ( 'dark' === $style ) {
						$bg = '#131314';
						$fg = '#f3f4f6';
						$bd = '#374151';
					} elseif ( 'light' === $style ) {
						$bg = '#f3f4f6';
						$fg = '#1f2937';
						$bd = '#d1d5db';
					} elseif ( 'bordered' === $style ) {
						$bg = '#ffffff';
						$fg = '#000000';
						$bd = '#000000';
					}
					$pad = $is_icon ? '0' : '9px 14px';
					$wh  = $is_icon ? 'width:40px;height:40px;' : '';
					?>
					<a href="<?php echo esc_url( $url ); ?>" title="<?php echo esc_attr( $meta['label'] ); ?>" style="display:inline-flex;align-items:center;justify-content:<?php echo $is_icon ? 'center' : esc_attr( $btn_just ); ?>;gap:8px;padding:<?php echo esc_attr( $pad ); ?>;<?php echo esc_attr( $wh ); ?>border-radius:<?php echo esc_attr( $radius ); ?>;text-decoration:none;font-weight:600;font-size:13px;background:<?php echo esc_attr( $bg ); ?>;color:<?php echo esc_attr( $fg ); ?>;border:1px solid <?php echo esc_attr( $bd ); ?>;box-sizing:border-box;">
						<?php
						echo wp_kses(
							self::get_icon_svg( $key, 16 ),
							array(
								'svg'  => array( 'xmlns' => true, 'width' => true, 'height' => true, 'viewbox' => true, 'aria-hidden' => true ),
								'path' => array( 'fill' => true, 'd' => true ),
							)
						);
						?>
						<?php if ( ! $is_icon ) : ?>
							<?php /* translators: %s: Social login provider name. */ ?>
							<span><?php echo esc_html( sprintf( __( 'Continue with %s', 'qora-login-guard' ), $meta['label'] ) ); ?></span>
						<?php endif; ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}

	public function handle_oauth_flow() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- OAuth2 callback & start parameters.
		if ( empty( $_GET['qora_lg_social'] ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- OAuth2 provider key.
		$provider  = sanitize_key( wp_unslash( $_GET['qora_lg_social'] ) );
		$providers = self::get_providers();
		$s         = qora_lg_get_settings();

		if ( ! isset( $providers[ $provider ] ) || empty( $s[ 'social_' . $provider . '_enabled' ] ) ) {
			wp_die( esc_html__( 'Social provider is not enabled.', 'qora-login-guard' ) );
		}

		$client_id     = $s[ 'social_' . $provider . '_id' ] ?? '';
		$client_secret = $s[ 'social_' . $provider . '_secret' ] ?? '';
		if ( empty( $client_id ) || empty( $client_secret ) ) {
			wp_die( esc_html__( 'Social provider API credentials are missing.', 'qora-login-guard' ) );
		}

		$meta         = $providers[ $provider ];
		if ( 'microsoft' === $provider ) {
			$ms_type = $s['social_microsoft_account_type'] ?? 'common';
			if ( in_array( $ms_type, array( 'organizations', 'common', 'consumers' ), true ) ) {
				$meta['auth_url']  = str_replace( '/common/', '/' . $ms_type . '/', $meta['auth_url'] );
				$meta['token_url'] = str_replace( '/common/', '/' . $ms_type . '/', $meta['token_url'] );
			}
		}
		$redirect_uri = self::get_redirect_uri( $provider );

		// Step 1: Redirect to provider OAuth consent screen.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- OAuth2 start flag.
		if ( isset( $_GET['qora_lg_action'] ) && 'start' === $_GET['qora_lg_action'] ) {
			$state         = wp_generate_password( 24, false );
			$verifier      = wp_generate_password( 48, false );
			$browser_token = wp_generate_password( 32, false );

			setcookie(
				'qora_lg_oauth_bind',
				$browser_token,
				array(
					'expires'  => time() + 10 * MINUTE_IN_SECONDS,
					'path'     => defined( 'COOKIEPATH' ) && COOKIEPATH ? COOKIEPATH : '/',
					'domain'   => defined( 'COOKIE_DOMAIN' ) ? COOKIE_DOMAIN : '',
					'secure'   => is_ssl(),
					'httponly' => true,
					'samesite' => 'Lax',
				)
			);

			set_transient(
				'qora_lg_oauth_' . $state,
				array(
					'provider'  => $provider,
					'verifier'  => $verifier,
					'bind_hash' => hash( 'sha256', $browser_token ),
				),
				10 * MINUTE_IN_SECONDS
			);

			$params = array(
				'client_id'     => $client_id,
				'redirect_uri'  => $redirect_uri,
				'response_type' => 'code',
				'scope'         => $meta['scope'],
				'state'         => $state,
			);
			if ( 'google' === $provider ) {
				$params['access_type'] = 'online';
				$params['prompt']      = 'select_account';
			}
			if ( 'twitter' === $provider ) {
				$params['code_challenge']        = $verifier;
				$params['code_challenge_method'] = 'plain';
			}

			// phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- External OAuth2 provider authorization URL.
			wp_redirect( add_query_arg( $params, $meta['auth_url'] ) );
			exit;
		}

		// Step 2: Handle OAuth callback.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- OAuth2 callback code & state.
		$code         = isset( $_GET['code'] ) ? sanitize_text_field( wp_unslash( $_GET['code'] ) ) : '';
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- OAuth2 callback state.
		$state        = isset( $_GET['state'] ) ? sanitize_text_field( wp_unslash( $_GET['state'] ) ) : '';
		$cookie_token = isset( $_COOKIE['qora_lg_oauth_bind'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['qora_lg_oauth_bind'] ) ) : '';

		// Clear browser-binding cookie immediately.
		setcookie(
			'qora_lg_oauth_bind',
			'',
			array(
				'expires'  => time() - HOUR_IN_SECONDS,
				'path'     => defined( 'COOKIEPATH' ) && COOKIEPATH ? COOKIEPATH : '/',
				'domain'   => defined( 'COOKIE_DOMAIN' ) ? COOKIE_DOMAIN : '',
				'secure'   => is_ssl(),
				'httponly' => true,
				'samesite' => 'Lax',
			)
		);

		$saved_auth = $state ? get_transient( 'qora_lg_oauth_' . $state ) : false;
		if ( $state ) {
			delete_transient( 'qora_lg_oauth_' . $state );
		}

		if (
			empty( $code ) ||
			empty( $state ) ||
			empty( $cookie_token ) ||
			! is_array( $saved_auth ) ||
			empty( $saved_auth['bind_hash'] ) ||
			( $saved_auth['provider'] ?? '' ) !== $provider ||
			! hash_equals( (string) $saved_auth['bind_hash'], hash( 'sha256', $cookie_token ) )
		) {
			wp_die( esc_html__( 'Invalid, expired, or unbound OAuth state.', 'qora-login-guard' ) );
		}

		$token_headers = array( 'Accept' => 'application/json' );
		$token_body    = array(
			'client_id'     => $client_id,
			'client_secret' => $client_secret,
			'code'          => $code,
			'redirect_uri'  => $redirect_uri,
			'grant_type'    => 'authorization_code',
		);
		if ( 'twitter' === $provider ) {
			// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- Required by X OAuth 2.0 Basic auth header.
			$token_headers['Authorization'] = 'Basic ' . base64_encode( $client_id . ':' . $client_secret );
			$token_body['code_verifier']    = $saved_auth['verifier'] ?? '';
		}

		$token_res = wp_remote_post(
			$meta['token_url'],
			array(
				'timeout' => 15,
				'headers' => $token_headers,
				'body'    => $token_body,
			)
		);

		if ( is_wp_error( $token_res ) ) {
			wp_die( esc_html( $token_res->get_error_message() ) );
		}
		$token_data   = json_decode( wp_remote_retrieve_body( $token_res ), true );
		$access_token = $token_data['access_token'] ?? '';
		if ( empty( $access_token ) ) {
			wp_die( esc_html__( 'Failed to obtain OAuth access token.', 'qora-login-guard' ) );
		}

		$user_headers = array(
			'Authorization' => 'Bearer ' . $access_token,
			'Accept'        => 'application/json',
			'User-Agent'    => 'QoraLoginGuard/' . QORA_LG_VERSION,
		);
		if ( 'twitch' === $provider ) {
			$user_headers['Client-Id'] = $client_id;
		}

		$user_res = wp_remote_get(
			$meta['user_url'],
			array(
				'timeout' => 15,
				'headers' => $user_headers,
			)
		);
		if ( is_wp_error( $user_res ) ) {
			wp_die( esc_html( $user_res->get_error_message() ) );
		}

		$profile = json_decode( wp_remote_retrieve_body( $user_res ), true );
		if ( 'twitch' === $provider && isset( $profile['data'][0] ) && is_array( $profile['data'][0] ) ) {
			$profile = $profile['data'][0];
		} elseif ( 'twitter' === $provider && isset( $profile['data'] ) && is_array( $profile['data'] ) ) {
			$profile = $profile['data'];
		}
		$ip_access = Qora_LG_Protection::verify_ip_access();
		if ( is_wp_error( $ip_access ) ) {
			wp_die( esc_html( $ip_access->get_error_message() ) );
		}

		$raw_em       = $profile['email'] ?? ( $profile['mail'] ?? ( $profile['userPrincipalName'] ?? '' ) );
		$email        = sanitize_email( $raw_em );
		$name         = sanitize_text_field( $profile['name'] ?? ( $profile['displayName'] ?? ( $profile['display_name'] ?? '' ) ) );
		$provider_uid = sanitize_text_field( (string) ( $profile['sub'] ?? ( $profile['id'] ?? '' ) ) );

		$email_verified = false;
		if ( in_array( $provider, array( 'google', 'linkedin', 'wordpress' ), true ) ) {
			$email_verified = ! empty( $profile['email_verified'] );
		} elseif ( 'discord' === $provider ) {
			$email_verified = ! empty( $profile['verified'] );
		}

		// GitHub: always require a primary, verified email from /user/emails.
		if ( 'github' === $provider ) {
			$email          = '';
			$email_verified = false;
			$emails_res     = wp_remote_get(
				'https://api.github.com/user/emails',
				array(
					'timeout' => 15,
					'headers' => array(
						'Authorization' => 'Bearer ' . $access_token,
						'Accept'        => 'application/json',
						'User-Agent'    => 'QoraLoginGuard/' . QORA_LG_VERSION,
					),
				)
			);
			if ( ! is_wp_error( $emails_res ) ) {
				$emails_list = json_decode( wp_remote_retrieve_body( $emails_res ), true );
				if ( is_array( $emails_list ) ) {
					foreach ( $emails_list as $e_item ) {
						if ( ! empty( $e_item['primary'] ) && ! empty( $e_item['verified'] ) && ! empty( $e_item['email'] ) ) {
							$email          = sanitize_email( $e_item['email'] );
							$email_verified = true;
							break;
						}
					}
				}
			}
		}

		if ( empty( $email ) || ! is_email( $email ) ) {
			wp_die( esc_html__( 'No verified email address was returned by the social provider.', 'qora-login-guard' ) );
		}

		if ( ( isset( $profile['email_verified'] ) && false === $profile['email_verified'] ) || ( isset( $profile['verified'] ) && false === $profile['verified'] ) ) {
			wp_die( esc_html__( 'Your email address is not verified with the social provider.', 'qora-login-guard' ) );
		}

		$user = false;
		if ( ! empty( $provider_uid ) ) {
			$matched = get_users(
				array(
					'meta_key'   => '_qora_lg_social_uid_' . $provider, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- OAuth provider UID lookup.
					'meta_value' => $provider_uid, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- OAuth provider UID lookup.
					'number'     => 1,
				)
			);
			if ( ! empty( $matched[0] ) && $matched[0] instanceof WP_User ) {
				$user = $matched[0];
			}
		}

		if ( ! $user ) {
			$existing = get_user_by( 'email', $email );
			if ( $existing ) {
				if ( ! $email_verified ) {
					wp_die( esc_html__( 'Cannot sign in to an existing account without a verified email confirmation from the social provider.', 'qora-login-guard' ) );
				}
				$user = $existing;
			}
		}

		if ( ! $user ) {
			if ( empty( $s['social_register_new'] ) ) {
				wp_die( esc_html__( 'No account matches this email address, and automatic registration is disabled.', 'qora-login-guard' ) );
			}
			if ( ! $email_verified ) {
				wp_die( esc_html__( 'Cannot register a new account without a verified email confirmation from the social provider.', 'qora-login-guard' ) );
			}
			$base_login = sanitize_user( current( explode( '@', $email ) ), true );
			$username   = $base_login ?: 'user';
			$i          = 1;
			while ( username_exists( $username ) ) {
				$username = $base_login . $i;
				++$i;
			}
			$allowed_roles = array( 'subscriber', 'customer' );
			$raw_role      = ! empty( $s['social_default_role'] ) ? sanitize_key( $s['social_default_role'] ) : 'subscriber';
			$role          = in_array( $raw_role, $allowed_roles, true ) ? $raw_role : 'subscriber';
			$user_id       = wp_insert_user(
				array(
					'user_login'   => $username,
					'user_pass'    => wp_generate_password( 24, true, true ),
					'user_email'   => $email,
					'display_name' => $name ? $name : $username,
					'role'         => $role,
				)
			);
			if ( is_wp_error( $user_id ) ) {
				wp_die( esc_html( $user_id->get_error_message() ) );
			}
			update_user_meta( $user_id, '_qora_lg_social_user', $provider );
			$user = get_user_by( 'id', $user_id );
		}

		if ( Qora_LG_Auth::user_requires_2fa( $user ) ) {
			wp_die( esc_html__( 'Two-factor authentication is enabled for this account. Please sign in using the standard login form with your 2FA code.', 'qora-login-guard' ) );
		}

		$ip_user_access = Qora_LG_Protection::verify_ip_access( $user->user_login );
		if ( is_wp_error( $ip_user_access ) ) {
			wp_die( esc_html( $ip_user_access->get_error_message() ) );
		}

		if ( ! empty( $provider_uid ) ) {
			update_user_meta( $user->ID, '_qora_lg_social_uid_' . $provider, $provider_uid );
		}

		wp_set_current_user( $user->ID );
		wp_set_auth_cookie( $user->ID, true );
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Standard WordPress core login hook.
		do_action( 'wp_login', $user->user_login, $user );

		wp_safe_redirect( admin_url() );
		exit;
	}
}
