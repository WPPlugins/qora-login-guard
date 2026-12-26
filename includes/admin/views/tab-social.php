<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

call_user_func( static function ( $s ) {
	$btn_layout = $s['social_button_layout'] ?? 'full';
$btn_shape  = $s['social_button_shape'] ?? 'square';
$cont_align = $s['social_container_align'] ?? 'center';
$btn_align  = $s['social_button_align'] ?? 'center';

$guides = array(
	'google'    => array(
		'Go to Google Cloud Console → APIs & Services.',
		'Create or select a project, then configure OAuth consent screen (Branding → Authorized domains: add your domain).',
		'Go to Clients (Credentials) → Create Client → Application type: Web application.',
		'Under Authorized redirect URIs, add the exact Redirect URI shown below.',
		'Click Create and copy the Client ID and Client Secret into Qora Login Guard.',
	),
	'facebook'  => array(
		'Go to Meta for Developers → My Apps → Create App (Consumer / Authenticate and request data from users).',
		'Add the Facebook Login product and choose Web platform.',
		'In Facebook Login → Settings, paste the exact Redirect URI into Valid OAuth Redirect URIs and save.',
		'Open App Settings → Basic and copy the App ID and App Secret into Qora Login Guard.',
	),
	'github'    => array(
		'Go to GitHub Developer Settings → OAuth Apps → New OAuth App.',
		'Enter your Application name and Homepage URL.',
		'Paste the exact Redirect URI into Authorization callback URL.',
		'Click Register application, generate a Client Secret, and copy Client ID & Secret here.',
	),
	'discord'   => array(
		'Go to Discord Developer Portal → Applications → New Application.',
		'Open OAuth2 → General and add the exact Redirect URI under Redirects.',
		'Copy the Client ID and Client Secret (reset secret if needed) into Qora Login Guard.',
	),
	'linkedin'  => array(
		'Go to LinkedIn Developers → Create App and link your LinkedIn Company Page.',
		'Open Products tab and add "Sign In with LinkedIn using OpenID Connect".',
		'Open Auth tab, add the exact Redirect URI under Authorized redirect URLs.',
		'Copy the Client ID and Primary Client Secret into Qora Login Guard.',
	),
	'microsoft' => array(
		'Go to Azure Portal → App registrations → New registration.',
		'Set Supported account types (e.g. Personal + Organizational) and add the exact Redirect URI (Web).',
		'Copy the Application (client) ID, then go to Certificates & secrets → New client secret and copy its Value.',
	),
	'wordpress' => array(
		'Go to WordPress.com Developer Apps → Create New Application.',
		'Fill in Name, Description, Website URL and paste the exact Redirect URI.',
		'Create the app and copy the Client ID and Client Secret into Qora Login Guard.',
	),
	'twitter'   => array(
		'Go to X Developer Portal → Projects & Apps → App Settings → User authentication settings.',
		'Enable OAuth 2.0 (Web App, Automated App or Bot) and add the exact Callback / Redirect URI.',
		'Copy the OAuth 2.0 Client ID and Client Secret into Qora Login Guard.',
	),
	'twitch'    => array(
		'Go to Twitch Developer Console → Applications → Register Your Application.',
		'Add the exact OAuth Redirect URL and choose Category: Website Integration.',
		'Copy the Client ID and generate a Client Secret, then paste them into Qora Login Guard.',
	),
);
?>
<div class="card qora-lg-card">
	<h2><?php esc_html_e( 'Social Login General Settings', 'qora-login-guard' ); ?></h2>
	<p class="description"><?php esc_html_e( 'Allow one-click OAuth2 login & registration. Shortcode: [qora_social_login]', 'qora-login-guard' ); ?></p>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row"><?php esc_html_e( 'Display & Registration', 'qora-login-guard' ); ?></th>
			<td>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_login_form]" value="1" <?php checked( 1, $s['social_login_form'] ); ?> /> <?php esc_html_e( 'Show Social Login buttons on Login Form', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_register_form]" value="1" <?php checked( 1, $s['social_register_form'] ); ?> /> <?php esc_html_e( 'Show Social Login buttons on Registration Form', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_woo_form]" value="1" <?php checked( 1, $s['social_woo_form'] ); ?> /> <?php esc_html_e( 'Show Social Login buttons on WooCommerce Login & Registration', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_comment_form]" value="1" <?php checked( 1, $s['social_comment_form'] ); ?> /> <?php esc_html_e( 'Show Social Login buttons on Comment Form', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_register_new]" value="1" <?php checked( 1, $s['social_register_new'] ); ?> /> <?php esc_html_e( 'Automatically create a new WordPress account if email does not exist', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_hide_admin_bar]" value="1" <?php checked( 1, $s['social_hide_admin_bar'] ); ?> /> <?php esc_html_e( 'Hide Admin Bar for social-registered users', 'qora-login-guard' ); ?></label></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Button Style', 'qora-login-guard' ); ?></th>
			<td>
				<label style="margin-right:16px;"><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_button_layout]" value="full" <?php checked( 'full', $btn_layout ); ?> /> <?php esc_html_e( 'Full Length', 'qora-login-guard' ); ?></label>
				<label><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_button_layout]" value="icon" <?php checked( 'icon', $btn_layout ); ?> /> <?php esc_html_e( 'Icon', 'qora-login-guard' ); ?></label>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Button Shape', 'qora-login-guard' ); ?></th>
			<td>
				<label style="margin-right:16px;"><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_button_shape]" value="square" <?php checked( 'square', $btn_shape ); ?> /> <?php esc_html_e( 'Square', 'qora-login-guard' ); ?></label>
				<label><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_button_shape]" value="pill" <?php checked( 'pill', $btn_shape ); ?> /> <?php esc_html_e( 'Pill / Circle', 'qora-login-guard' ); ?></label>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Container Alignment', 'qora-login-guard' ); ?></th>
			<td>
				<label style="margin-right:16px;"><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_container_align]" value="left" <?php checked( 'left', $cont_align ); ?> /> <?php esc_html_e( 'Left', 'qora-login-guard' ); ?></label>
				<label style="margin-right:16px;"><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_container_align]" value="center" <?php checked( 'center', $cont_align ); ?> /> <?php esc_html_e( 'Center', 'qora-login-guard' ); ?></label>
				<label><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_container_align]" value="right" <?php checked( 'right', $cont_align ); ?> /> <?php esc_html_e( 'Right', 'qora-login-guard' ); ?></label>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Button Alignment', 'qora-login-guard' ); ?></th>
			<td>
				<label style="margin-right:16px;"><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_button_align]" value="left" <?php checked( 'left', $btn_align ); ?> /> <?php esc_html_e( 'Left', 'qora-login-guard' ); ?></label>
				<label style="margin-right:16px;"><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_button_align]" value="center" <?php checked( 'center', $btn_align ); ?> /> <?php esc_html_e( 'Center', 'qora-login-guard' ); ?></label>
				<label><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_button_align]" value="right" <?php checked( 'right', $btn_align ); ?> /> <?php esc_html_e( 'Right', 'qora-login-guard' ); ?></label>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="qora_lg_social_role"><?php esc_html_e( 'Default Role', 'qora-login-guard' ); ?></label></th>
			<td>
				<select id="qora_lg_social_role" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_default_role]">
					<option value="subscriber" <?php selected( $s['social_default_role'] ?: 'subscriber', 'subscriber' ); ?>><?php esc_html_e( 'Subscriber', 'qora-login-guard' ); ?></option>
					<?php if ( get_role( 'customer' ) ) : ?>
						<option value="customer" <?php selected( $s['social_default_role'], 'customer' ); ?>><?php esc_html_e( 'Customer', 'qora-login-guard' ); ?></option>
					<?php endif; ?>
				</select>
			</td>
		</tr>
	</table>
</div>

<?php foreach ( Qora_LG_Social::get_providers() as $pk => $pm ) : ?>
	<?php
	$cur_style  = $s[ 'social_' . $pk . '_style' ] ?? 'default';
	$is_enabled = ! empty( $s[ 'social_' . $pk . '_enabled' ] );
	?>
	<div class="card qora-lg-card">
		<div class="qora-lg-card-head">
			<h3 class="qora-lg-provider-title">
				<?php
				echo wp_kses(
					Qora_LG_Social::get_icon_svg( $pk, 20 ),
					array(
						'svg'  => array( 'xmlns' => true, 'width' => true, 'height' => true, 'viewbox' => true, 'aria-hidden' => true ),
						'path' => array( 'fill' => true, 'd' => true ),
					)
				);
				?>
				<span><?php echo esc_html( $pm['label'] ); ?> OAuth2</span>
			</h3>
			<div style="display:flex;gap:8px;">
				<button type="button" class="button button-small qora-lg-open-guide" data-provider="<?php echo esc_attr( $pk ); ?>">
					<?php esc_html_e( 'How to Setup ?', 'qora-login-guard' ); ?>
				</button>
				<a href="<?php echo esc_url( $pm['docs_url'] ); ?>" target="_blank" rel="noopener" class="button button-small"><?php esc_html_e( 'Developer Console ↗', 'qora-login-guard' ); ?></a>
			</div>
		</div>
		<table class="form-table" role="presentation" style="margin-top:8px;">
			<tr>
				<th scope="row"><?php esc_html_e( 'Enable', 'qora-login-guard' ); ?></th>
				<td>
					<?php /* translators: %s: Social login provider name. */ ?>
					<label><input type="checkbox" class="qora-lg-social-toggle" data-provider="<?php echo esc_attr( $pk ); ?>" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_<?php echo esc_attr( $pk ); ?>_enabled]" value="1" <?php checked( 1, $is_enabled ? 1 : 0 ); ?> /> <?php echo esc_html( sprintf( __( 'Enable %s Login', 'qora-login-guard' ), $pm['label'] ) ); ?></label>
				</td>
			</tr>
			<tr class="qora-lg-social-fields-<?php echo esc_attr( $pk ); ?>" <?php echo $is_enabled ? '' : 'style="display:none;"'; ?>>
				<th scope="row"><?php esc_html_e( 'Client / App ID', 'qora-login-guard' ); ?></th>
				<td>
					<input type="text" class="regular-text" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_<?php echo esc_attr( $pk ); ?>_id]" value="<?php echo esc_attr( $s[ 'social_' . $pk . '_id' ] ); ?>" />
				</td>
			</tr>
			<tr class="qora-lg-social-fields-<?php echo esc_attr( $pk ); ?>" <?php echo $is_enabled ? '' : 'style="display:none;"'; ?>>
				<th scope="row"><?php esc_html_e( 'Client / App Secret', 'qora-login-guard' ); ?></th>
				<td>
					<input type="password" class="regular-text" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_<?php echo esc_attr( $pk ); ?>_secret]" value="<?php echo esc_attr( $s[ 'social_' . $pk . '_secret' ] ); ?>" autocomplete="off" />
				</td>
			</tr>
			<?php if ( 'microsoft' === $pk ) : ?>
				<?php $ms_acct = $s['social_microsoft_account_type'] ?? 'common'; ?>
				<tr class="qora-lg-social-fields-<?php echo esc_attr( $pk ); ?>" <?php echo $is_enabled ? '' : 'style="display:none;"'; ?>>
					<th scope="row"><?php esc_html_e( 'Account Type', 'qora-login-guard' ); ?></th>
					<td>
						<p><label><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_microsoft_account_type]" value="organizations" <?php checked( 'organizations', $ms_acct ); ?> /> <?php esc_html_e( 'Accounts in any Organizational directory', 'qora-login-guard' ); ?></label></p>
						<p><label><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_microsoft_account_type]" value="common" <?php checked( 'common', $ms_acct ); ?> /> <?php esc_html_e( 'Accounts in any Organizational directory and Personal Microsoft accounts', 'qora-login-guard' ); ?></label></p>
						<p><label><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_microsoft_account_type]" value="consumers" <?php checked( 'consumers', $ms_acct ); ?> /> <?php esc_html_e( 'Personal Microsoft accounts only', 'qora-login-guard' ); ?></label></p>
						<p class="description"><?php esc_html_e( 'Which type of accounts you want to allow to sign in.', 'qora-login-guard' ); ?></p>
					</td>
				</tr>
			<?php endif; ?>
			<?php if ( ! in_array( $pk, array( 'discord', 'wordpress', 'twitter', 'twitch', 'github' ), true ) ) : ?>
				<tr class="qora-lg-social-fields-<?php echo esc_attr( $pk ); ?>" <?php echo $is_enabled ? '' : 'style="display:none;"'; ?>>
					<th scope="row"><?php esc_html_e( 'Button Style', 'qora-login-guard' ); ?></th>
					<td>
						<label style="margin-right:14px;"><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_<?php echo esc_attr( $pk ); ?>_style]" value="default" <?php checked( 'default', $cur_style ); ?> /> <?php esc_html_e( 'Default', 'qora-login-guard' ); ?></label>
						<label style="margin-right:14px;"><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_<?php echo esc_attr( $pk ); ?>_style]" value="dark" <?php checked( 'dark', $cur_style ); ?> /> <?php esc_html_e( 'Dark', 'qora-login-guard' ); ?></label>
						<label style="margin-right:14px;"><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_<?php echo esc_attr( $pk ); ?>_style]" value="light" <?php checked( 'light', $cur_style ); ?> /> <?php esc_html_e( 'Light / Neutral', 'qora-login-guard' ); ?></label>
						<?php if ( 'facebook' === $pk ) : ?>
							<label><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[social_<?php echo esc_attr( $pk ); ?>_style]" value="bordered" <?php checked( 'bordered', $cur_style ); ?> /> <?php esc_html_e( 'Bordered', 'qora-login-guard' ); ?></label>
						<?php endif; ?>
					</td>
				</tr>
			<?php endif; ?>
		</table>

		<div id="qora-lg-guide-content-<?php echo esc_attr( $pk ); ?>" style="display:none;">
			<?php /* translators: %s: Social login provider name. */ ?>
			<h3 style="margin-top:0;color:#212121;"><?php echo esc_html( sprintf( __( 'Create %s App', 'qora-login-guard' ), $pm['label'] ) ); ?></h3>
			<ol style="padding-left:18px;line-height:1.6;color:#374151;">
				<?php foreach ( $guides[ $pk ] as $step ) : ?>
					<li><?php echo esc_html( $step ); ?></li>
				<?php endforeach; ?>
			</ol>
			<p style="margin:12px 0 4px;font-weight:600;"><?php esc_html_e( 'Authorized Redirect URI:', 'qora-login-guard' ); ?></p>
			<input type="text" class="large-text code" readonly value="<?php echo esc_attr( Qora_LG_Social::get_redirect_uri( $pk ) ); ?>" onclick="this.select();" />
			<p style="margin:14px 0 0;text-align:right;">
				<a href="<?php echo esc_url( $pm['docs_url'] ); ?>" target="_blank" rel="noopener" class="button qora-lg-btn-gold"><?php esc_html_e( 'Open Developer Console ↗', 'qora-login-guard' ); ?></a>
			</p>
		</div>
	</div>
<?php endforeach; ?>

<div id="qora-lg-guide-modal" class="qora-lg-guide-modal">
	<div class="qora-lg-guide-dialog">
		<button type="button" id="qora-lg-guide-close" class="qora-lg-guide-close" aria-label="Close">&times;</button>
		<div id="qora-lg-guide-body"></div>
	</div>
</div>
<?php }, $s );
