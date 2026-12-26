<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

call_user_func( static function ( $s ) {
	$ctype = $s['captcha_type'] ?? 'disabled';
$site_val   = ! empty( $s['captcha_site_key'] ) ? $s['captcha_site_key'] : ( $s['turnstile_site_key'] ?? '' );
$secret_val = ! empty( $s['captcha_secret_key'] ) ? $s['captcha_secret_key'] : ( $s['turnstile_secret'] ?? '' );
$rver       = $s['recaptcha_version'] ?? 'v2_checkbox';
$ctheme     = $s['captcha_theme'] ?? 'light';
$csize      = $s['captcha_size'] ?? 'normal';
$rdom       = $s['recaptcha_domain'] ?? 'google.com';
$m_ops      = (array) ( $s['math_ops'] ?? array( 'add', 'sub' ) );
?>
<div class="card qora-lg-card">
	<h2><?php esc_html_e( 'Bot Protection & Captcha Settings', 'qora-login-guard' ); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row"><?php esc_html_e( 'Invisible Honeypot', 'qora-login-guard' ); ?></th>
			<td>
				<label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[honeypot_enabled]" value="1" <?php checked( 1, $s['honeypot_enabled'] ); ?> /> <?php esc_html_e( 'Enable Invisible Honeypot on Login / Register / Reset forms', 'qora-login-guard' ); ?></label>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="qora_lg_captcha_type"><?php esc_html_e( 'Captcha Status', 'qora-login-guard' ); ?></label></th>
			<td>
				<select id="qora_lg_captcha_type" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[captcha_type]">
					<option value="disabled" <?php selected( 'disabled', $ctype ); ?>><?php esc_html_e( 'Disabled', 'qora-login-guard' ); ?></option>
					<option value="google" <?php selected( 'google', $ctype ); ?>><?php esc_html_e( 'Google reCAPTCHA', 'qora-login-guard' ); ?></option>
					<option value="math" <?php selected( 'math', $ctype ); ?>><?php esc_html_e( 'Math Captcha (No API Keys)', 'qora-login-guard' ); ?></option>
					<option value="hcaptcha" <?php selected( 'hcaptcha', $ctype ); ?>><?php esc_html_e( 'hCaptcha', 'qora-login-guard' ); ?></option>
					<option value="turnstile" <?php selected( 'turnstile', $ctype ); ?>><?php esc_html_e( 'Cloudflare Turnstile', 'qora-login-guard' ); ?></option>
				</select>
			</td>
		</tr>
		<tr class="qora-lg-cap-google">
			<th scope="row"><?php esc_html_e( 'reCAPTCHA Type', 'qora-login-guard' ); ?></th>
			<td>
				<p><label><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[recaptcha_version]" value="v3" <?php checked( 'v3', $rver ); ?> /> <?php esc_html_e( 'reCAPTCHA v3', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[recaptcha_version]" value="v2_checkbox" <?php checked( 'v2_checkbox', $rver ); ?> /> <?php esc_html_e( 'reCAPTCHA v2 - Checkbox', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="radio" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[recaptcha_version]" value="v2_invisible" <?php checked( 'v2_invisible', $rver ); ?> /> <?php esc_html_e( 'reCAPTCHA v2 - Invisible', 'qora-login-guard' ); ?></label></p>
			</td>
		</tr>
		<tr class="qora-lg-cap-keys">
			<th scope="row"><label for="qora_lg_cap_site"><?php esc_html_e( 'Site Key', 'qora-login-guard' ); ?></label></th>
			<td>
				<input type="text" class="regular-text" id="qora_lg_cap_site" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[captcha_site_key]" value="<?php echo esc_attr( $site_val ); ?>" />
				<p class="description qora-lg-key-link" data-for="google">
					<?php esc_html_e( 'Get the Site Key and Secret Key from', 'qora-login-guard' ); ?>
					<a href="https://www.google.com/recaptcha/admin" target="_blank" rel="noopener">Google reCAPTCHA ↗</a>
				</p>
				<p class="description qora-lg-key-link" data-for="hcaptcha">
					<?php esc_html_e( 'Get the Site Key and Secret Key from', 'qora-login-guard' ); ?>
					<a href="https://dashboard.hcaptcha.com/" target="_blank" rel="noopener">hCaptcha ↗</a>
				</p>
				<p class="description qora-lg-key-link" data-for="turnstile">
					<?php esc_html_e( 'Get the Site Key and Secret Key from', 'qora-login-guard' ); ?>
					<?php // phpcs:ignore PluginCheck.CodeAnalysis.Offloading.OffloadedContent -- External Cloudflare Turnstile dashboard link. ?>
					<a href="https://dash.cloudflare.com/sign-up?to=/:account/turnstile" target="_blank" rel="noopener">Cloudflare Turnstile ↗</a>
				</p>
			</td>
		</tr>
		<tr class="qora-lg-cap-keys">
			<th scope="row"><label for="qora_lg_cap_sec"><?php esc_html_e( 'Secret Key', 'qora-login-guard' ); ?></label></th>
			<td>
				<input type="text" class="regular-text" id="qora_lg_cap_sec" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[captcha_secret_key]" value="<?php echo esc_attr( $secret_val ); ?>" />
			</td>
		</tr>
		<tr class="qora-lg-cap-keys">
			<th scope="row"><?php esc_html_e( 'Theme & Size', 'qora-login-guard' ); ?></th>
			<td>
				<select name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[captcha_theme]">
					<option value="light" <?php selected( 'light', $ctheme ); ?>><?php esc_html_e( 'Light', 'qora-login-guard' ); ?></option>
					<option value="dark" <?php selected( 'dark', $ctheme ); ?>><?php esc_html_e( 'Dark', 'qora-login-guard' ); ?></option>
					<option value="auto" <?php selected( 'auto', $ctheme ); ?>><?php esc_html_e( 'Auto', 'qora-login-guard' ); ?></option>
				</select>
				&nbsp;
				<select name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[captcha_size]">
					<option value="normal" <?php selected( 'normal', $csize ); ?>><?php esc_html_e( 'Normal', 'qora-login-guard' ); ?></option>
					<option value="compact" <?php selected( 'compact', $csize ); ?>><?php esc_html_e( 'Compact', 'qora-login-guard' ); ?></option>
					<option value="flexible" <?php selected( 'flexible', $csize ); ?>><?php esc_html_e( 'Flexible', 'qora-login-guard' ); ?></option>
				</select>
			</td>
		</tr>
		<tr class="qora-lg-cap-google">
			<th scope="row"><?php esc_html_e( 'reCAPTCHA Domain', 'qora-login-guard' ); ?></th>
			<td>
				<select name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[recaptcha_domain]">
					<option value="google.com" <?php selected( 'google.com', $rdom ); ?>>google.com (Default)</option>
					<option value="recaptcha.net" <?php selected( 'recaptcha.net', $rdom ); ?>>recaptcha.net</option>
				</select>
			</td>
		</tr>
		<tr class="qora-lg-cap-math">
			<th scope="row"><?php esc_html_e( 'Mathematical Operations', 'qora-login-guard' ); ?></th>
			<td>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[math_ops][]" value="add" <?php checked( in_array( 'add', $m_ops, true ) ); ?> /> <?php esc_html_e( 'Addition (+)', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[math_ops][]" value="sub" <?php checked( in_array( 'sub', $m_ops, true ) ); ?> /> <?php esc_html_e( 'Subtraction (-)', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[math_ops][]" value="mul" <?php checked( in_array( 'mul', $m_ops, true ) ); ?> /> <?php esc_html_e( 'Multiplication (×)', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[math_ops][]" value="div" <?php checked( in_array( 'div', $m_ops, true ) ); ?> /> <?php esc_html_e( 'Division (÷)', 'qora-login-guard' ); ?></label></p>
				<p class="description"><?php esc_html_e( 'The mathematical operations to use for Math Captcha.', 'qora-login-guard' ); ?></p>
			</td>
		</tr>
		<tr class="qora-lg-cap-math">
			<th scope="row"><label for="qora_lg_math_ttl"><?php esc_html_e( 'Captcha Time (seconds)', 'qora-login-guard' ); ?></label></th>
			<td>
				<input type="number" class="small-text" id="qora_lg_math_ttl" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[math_ttl]" value="<?php echo esc_attr( $s['math_ttl'] ?? 300 ); ?>" min="30" max="3600" />
				<p class="description"><?php esc_html_e( 'Enter the number of seconds a user has to enter the captcha value.', 'qora-login-guard' ); ?></p>
			</td>
		</tr>
		<tr class="qora-lg-cap-active">
			<th scope="row"><?php esc_html_e( 'Show Captcha On', 'qora-login-guard' ); ?></th>
			<td>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[captcha_on_login]" value="1" <?php checked( 1, $s['captcha_on_login'] ); ?> /> <?php esc_html_e( 'Login Form', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[captcha_on_lostpw]" value="1" <?php checked( 1, $s['captcha_on_lostpw'] ); ?> /> <?php esc_html_e( 'Lost Password Form', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[captcha_on_register]" value="1" <?php checked( 1, $s['captcha_on_register'] ); ?> /> <?php esc_html_e( 'Registration Form', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[captcha_on_comment]" value="1" <?php checked( 1, $s['captcha_on_comment'] ); ?> /> <?php esc_html_e( 'Comment Form', 'qora-login-guard' ); ?></label></p>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[captcha_on_woo]" value="1" <?php checked( 1, $s['captcha_on_woo'] ); ?> /> <?php esc_html_e( 'WooCommerce Login / Register / Checkout', 'qora-login-guard' ); ?></label></p>
				<p style="margin-top:10px;"><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[captcha_hide_logged_in]" value="1" <?php checked( 1, $s['captcha_hide_logged_in'] ); ?> /> <?php esc_html_e( 'Hide CAPTCHA for logged-in users', 'qora-login-guard' ); ?></label></p>
			</td>
		</tr>
	</table>
</div>
<?php }, $s );
