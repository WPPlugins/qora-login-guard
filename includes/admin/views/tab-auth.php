<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="card qora-lg-card">
	<h2><?php esc_html_e( '2FA & Passwordless Login', 'qora-login-guard' ); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row"><?php esc_html_e( 'Authentication Methods', 'qora-login-guard' ); ?></th>
			<td>
				<p>
					<label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[twofa_app_enabled]" value="1" <?php checked( 1, $s['twofa_app_enabled'] ); ?> /> <?php esc_html_e( 'Enable Authenticator App 2FA (TOTP)', 'qora-login-guard' ); ?></label>
					— <a href="<?php echo esc_url( admin_url( 'profile.php#qora-lg-2fa' ) ); ?>"><?php esc_html_e( 'Configure in User Profile →', 'qora-login-guard' ); ?></a>
				</p>
				<p class="description" style="margin:-4px 0 10px 24px;"><?php esc_html_e( 'You can also embed user 2FA setup on any frontend/mobile page using shortcode:', 'qora-login-guard' ); ?> <code>[qora_2fa_settings]</code></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[twofa_email_enabled]" value="1" <?php checked( 1, $s['twofa_email_enabled'] ); ?> /> <?php esc_html_e( 'Enable Email 6-digit 2FA', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[enforce_admin_2fa]" value="1" <?php checked( 1, $s['enforce_admin_2fa'] ); ?> /> <?php esc_html_e( 'Enforce Email 2FA for all Administrators', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[passwordless_enabled]" value="1" <?php checked( 1, $s['passwordless_enabled'] ); ?> /> <?php esc_html_e( 'Enable Passwordless Magic Link Login', 'qora-login-guard' ); ?></label></p>
			</td>
		</tr>
	</table>
</div>
