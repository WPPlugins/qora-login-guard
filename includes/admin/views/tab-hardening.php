<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="card qora-lg-card">
	<h2><?php esc_html_e( 'Hide Login URL & Hardening', 'qora-login-guard' ); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row"><label for="qora_lg_slug"><?php esc_html_e( 'New Login Slug', 'qora-login-guard' ); ?></label></th>
			<td>
				<code><?php echo esc_html( home_url( '/' ) ); ?></code>
				<input type="text" class="regular-text" id="qora_lg_slug" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[custom_login_slug]" value="<?php echo esc_attr( $s['custom_login_slug'] ); ?>" placeholder="my-secret-login" />
				<p class="description"><?php esc_html_e( 'Set blank to reset to the original wp-login.php URL.', 'qora-login-guard' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Access Secretly Only', 'qora-login-guard' ); ?></th>
			<td>
				<label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[login_secretly_only]" value="1" <?php checked( 1, $s['login_secretly_only'] ); ?> /> <?php esc_html_e( 'Do not expose the New Login Slug in WordPress login links', 'qora-login-guard' ); ?></label>
				<p class="description"><?php esc_html_e( 'If set, all Login URLs will still point to wp-login.php and users must access the New Login Slug by typing it in the browser.', 'qora-login-guard' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Hide WP Admin', 'qora-login-guard' ); ?></th>
			<td>
				<label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[hide_wp_admin]" value="1" <?php checked( 1, $s['hide_wp_admin'] ); ?> /> <?php esc_html_e( 'Block unauthenticated access to /wp-admin', 'qora-login-guard' ); ?></label>
				<p class="description"><?php esc_html_e( 'If the user is not logged in, they will not be able to access the wp-admin URL.', 'qora-login-guard' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="qora_lg_redir"><?php esc_html_e( 'Redirect URL', 'qora-login-guard' ); ?></label></th>
			<td>
				<code><?php echo esc_html( home_url( '/' ) ); ?></code>
				<input type="text" class="regular-text" id="qora_lg_redir" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[wp_admin_redirect_slug]" value="<?php echo esc_attr( $s['wp_admin_redirect_slug'] ); ?>" placeholder="" />
				<p class="description"><?php esc_html_e( 'Which page should be shown when someone tries to access wp-admin when it is hidden. Default: HomePage.', 'qora-login-guard' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'WordPress Hardening', 'qora-login-guard' ); ?></th>
			<td>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[disable_xmlrpc]" value="1" <?php checked( 1, $s['disable_xmlrpc'] ); ?> /> <?php esc_html_e( 'Disable XML-RPC', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[disable_pingbacks]" value="1" <?php checked( 1, $s['disable_pingbacks'] ); ?> /> <?php esc_html_e( 'Disable Pingbacks', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[block_user_enum]" value="1" <?php checked( 1, $s['block_user_enum'] ); ?> /> <?php esc_html_e( 'Block User Enumeration (?author=1 & REST /wp/v2/users)', 'qora-login-guard' ); ?></label></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Login Page Branding', 'qora-login-guard' ); ?></th>
			<td>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[branding_enabled]" value="1" <?php checked( 1, $s['branding_enabled'] ); ?> /> <?php esc_html_e( 'Enable custom branding on login page', 'qora-login-guard' ); ?></label></p>
				<p><input type="url" class="regular-text" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[branding_logo_url]" value="<?php echo esc_attr( $s['branding_logo_url'] ); ?>" placeholder="<?php esc_attr_e( 'Logo URL (optional)', 'qora-login-guard' ); ?>" /></p>
				<p>
					<input type="color" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[branding_bg_color]" value="<?php echo esc_attr( $s['branding_bg_color'] ); ?>" /> <?php esc_html_e( 'Background', 'qora-login-guard' ); ?>
					&nbsp;&nbsp;
					<input type="color" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[branding_accent]" value="<?php echo esc_attr( $s['branding_accent'] ); ?>" /> <?php esc_html_e( 'Button Accent', 'qora-login-guard' ); ?>
				</p>
			</td>
		</tr>
	</table>
</div>
