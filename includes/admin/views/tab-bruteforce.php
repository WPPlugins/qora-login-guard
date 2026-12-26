<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

call_user_func( static function ( $s ) {
	$c_enabled = ! empty( $s['country_enabled'] );
$c_prov    = $s['country_provider'] ?? 'ipapi';
$c_act     = $s['country_action'] ?? 'block';
$c_codes   = is_array( $s['country_codes'] ?? null ) ? $s['country_codes'] : array();
$countries = array(
	'AF' => 'Afghanistan', 'AL' => 'Albania', 'DZ' => 'Algeria', 'AD' => 'Andorra', 'AR' => 'Argentina',
	'AM' => 'Armenia', 'AU' => 'Australia', 'AT' => 'Austria', 'AZ' => 'Azerbaijan', 'BY' => 'Belarus',
	'BE' => 'Belgium', 'BR' => 'Brazil', 'BG' => 'Bulgaria', 'CA' => 'Canada', 'CL' => 'Chile',
	'CN' => 'China', 'CO' => 'Colombia', 'HR' => 'Croatia', 'CY' => 'Cyprus', 'CZ' => 'Czechia',
	'DK' => 'Denmark', 'EG' => 'Egypt', 'EE' => 'Estonia', 'FI' => 'Finland', 'FR' => 'France',
	'GE' => 'Georgia', 'DE' => 'Germany', 'GR' => 'Greece', 'HK' => 'Hong Kong', 'HU' => 'Hungary',
	'IN' => 'India', 'ID' => 'Indonesia', 'IR' => 'Iran', 'IQ' => 'Iraq', 'IE' => 'Ireland',
	'IL' => 'Israel', 'IT' => 'Italy', 'JP' => 'Japan', 'KZ' => 'Kazakhstan', 'KE' => 'Kenya',
	'KR' => 'South Korea', 'LV' => 'Latvia', 'LT' => 'Lithuania', 'LU' => 'Luxembourg', 'MY' => 'Malaysia',
	'MX' => 'Mexico', 'MD' => 'Moldova', 'NL' => 'Netherlands', 'NZ' => 'New Zealand', 'NG' => 'Nigeria',
	'NO' => 'Norway', 'PK' => 'Pakistan', 'PE' => 'Peru', 'PH' => 'Philippines', 'PL' => 'Poland',
	'PT' => 'Portugal', 'RO' => 'Romania', 'RU' => 'Russia', 'SA' => 'Saudi Arabia', 'RS' => 'Serbia',
	'SG' => 'Singapore', 'SK' => 'Slovakia', 'SI' => 'Slovenia', 'ZA' => 'South Africa', 'ES' => 'Spain',
	'SE' => 'Sweden', 'CH' => 'Switzerland', 'TW' => 'Taiwan', 'TH' => 'Thailand', 'TR' => 'Turkey',
	'UA' => 'Ukraine', 'AE' => 'United Arab Emirates', 'GB' => 'United Kingdom', 'US' => 'United States',
	'UZ' => 'Uzbekistan', 'VN' => 'Vietnam',
);
if ( ! empty( $c_codes ) ) {
	$selected_countries   = array();
	$unselected_countries = array();
	foreach ( $countries as $cc_code => $cc_name ) {
		if ( in_array( $cc_code, $c_codes, true ) ) {
			$selected_countries[ $cc_code ] = $cc_name;
		} else {
			$unselected_countries[ $cc_code ] = $cc_name;
		}
	}
	$countries = $selected_countries + $unselected_countries;
}
?>
<div class="card qora-lg-card">
	<h2><?php esc_html_e( 'Brute Force & IP Protection', 'qora-login-guard' ); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row"><?php esc_html_e( 'Brute Force Protection', 'qora-login-guard' ); ?></th>
			<td>
				<label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[bf_enabled]" value="1" <?php checked( 1, $s['bf_enabled'] ); ?> /> <?php esc_html_e( 'Enable IP lockout after failed login attempts', 'qora-login-guard' ); ?></label>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Thresholds', 'qora-login-guard' ); ?></th>
			<td>
				<p><input type="number" class="small-text" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[max_retries]" value="<?php echo esc_attr( $s['max_retries'] ); ?>" min="1" /> <?php esc_html_e( 'Max failed retries before lockout', 'qora-login-guard' ); ?></p>
				<p><input type="number" class="small-text" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[lockout_minutes]" value="<?php echo esc_attr( $s['lockout_minutes'] ); ?>" min="1" /> <?php esc_html_e( 'Lockout duration (minutes)', 'qora-login-guard' ); ?></p>
				<p><input type="number" class="small-text" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[max_lockouts]" value="<?php echo esc_attr( $s['max_lockouts'] ); ?>" min="1" /> <?php esc_html_e( 'Lockouts before extended ban', 'qora-login-guard' ); ?></p>
				<p><input type="number" class="small-text" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[extended_hours]" value="<?php echo esc_attr( $s['extended_hours'] ); ?>" min="1" /> <?php esc_html_e( 'Extended lockout (hours)', 'qora-login-guard' ); ?></p>
				<p><input type="number" class="small-text" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[max_concurrent]" value="<?php echo esc_attr( $s['max_concurrent'] ); ?>" min="0" /> <?php esc_html_e( 'Max concurrent sessions per user (0 = unlimited)', 'qora-login-guard' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="qora_lg_autoban"><?php esc_html_e( 'Username Auto-Blacklist', 'qora-login-guard' ); ?></label></th>
			<td>
				<textarea class="regular-text code" rows="3" id="qora_lg_autoban" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[auto_ban_usernames]"><?php echo esc_textarea( $s['auto_ban_usernames'] ); ?></textarea>
				<p class="description"><?php esc_html_e( 'Non-existent usernames (one per line) that immediately ban the attacker IP.', 'qora-login-guard' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Trusted IP Access', 'qora-login-guard' ); ?></th>
			<td>
				<label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[trusted_only]" value="1" <?php checked( 1, $s['trusted_only'] ); ?> /> <strong><?php esc_html_e( 'Allow ONLY Whitelisted IPs to log in', 'qora-login-guard' ); ?></strong></label>
				<p class="description"><?php esc_html_e( 'Manage Whitelist and Blacklist IP ranges in the dedicated sections below.', 'qora-login-guard' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Instant Alerts (Email & Telegram)', 'qora-login-guard' ); ?></th>
			<td>
				<p><label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[notify_admin_email]" value="1" <?php checked( 1, $s['notify_admin_email'] ); ?> /> <?php esc_html_e( 'Send Email alerts on lockouts & admin logins', 'qora-login-guard' ); ?></label></p>
				<p><input type="email" class="regular-text" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[notify_email_address]" value="<?php echo esc_attr( $s['notify_email_address'] ); ?>" placeholder="<?php esc_attr_e( 'Alert Email (optional — defaults to Site Admin Email)', 'qora-login-guard' ); ?>" /></p>
				<p><input type="text" class="regular-text" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[telegram_bot_token]" value="<?php echo esc_attr( $s['telegram_bot_token'] ); ?>" placeholder="<?php esc_attr_e( 'Telegram Bot Token (optional)', 'qora-login-guard' ); ?>" /></p>
				<p class="description" style="margin:-4px 0 8px;"><?php esc_html_e( 'Create a bot & get token via', 'qora-login-guard' ); ?> <a href="https://t.me/BotFather" target="_blank" rel="noopener">@BotFather ↗</a></p>
				<p><input type="text" class="regular-text" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[telegram_chat_id]" value="<?php echo esc_attr( $s['telegram_chat_id'] ); ?>" placeholder="<?php esc_attr_e( 'Telegram Chat ID (optional)', 'qora-login-guard' ); ?>" /></p>
				<p class="description" style="margin:-4px 0 0;"><?php esc_html_e( 'Get your Chat ID via', 'qora-login-guard' ); ?> <a href="https://t.me/userinfobot" target="_blank" rel="noopener">@userinfobot ↗</a> <?php esc_html_e( '(and press Start in your new bot).', 'qora-login-guard' ); ?></p>
			</td>
		</tr>
	</table>
</div>

<div class="card qora-lg-card">
	<h2><?php esc_html_e( 'Block / Allow Country (GeoIP API)', 'qora-login-guard' ); ?></h2>
	<p class="description"><?php esc_html_e( 'No heavy local GeoIP database required. Uses Cloudflare CF-IPCountry header automatically when available, or a cached free GeoIP API (24h). Whitelisted IPs always bypass Country Blocking.', 'qora-login-guard' ); ?></p>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row"><?php esc_html_e( 'Enable Country Blocking', 'qora-login-guard' ); ?></th>
			<td>
				<label><input type="checkbox" id="qora_lg_country_en" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[country_enabled]" value="1" <?php checked( 1, $c_enabled ? 1 : 0 ); ?> /> <?php esc_html_e( 'Enable Country Block / Allow rules on login', 'qora-login-guard' ); ?></label>
			</td>
		</tr>
		<tr class="qora-lg-country-row" <?php echo $c_enabled ? '' : 'style="display:none;"'; ?>>
			<th scope="row"><label for="qora_lg_country_prov"><?php esc_html_e( 'GeoIP API Provider', 'qora-login-guard' ); ?></label></th>
			<td>
				<select id="qora_lg_country_prov" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[country_provider]">
					<option value="ipapi" <?php selected( 'ipapi', $c_prov ); ?>><?php esc_html_e( 'ipapi.co (Free, no key required)', 'qora-login-guard' ); ?></option>
					<option value="ip-api" <?php selected( 'ip-api', $c_prov ); ?>><?php esc_html_e( 'ip-api.com (Free, HTTP only)', 'qora-login-guard' ); ?></option>
					<option value="custom" <?php selected( 'custom', $c_prov ); ?>><?php esc_html_e( 'Custom URL', 'qora-login-guard' ); ?></option>
				</select>
			</td>
		</tr>
		<tr class="qora-lg-country-row qora-lg-country-custom" <?php echo ( $c_enabled && 'custom' === $c_prov ) ? '' : 'style="display:none;"'; ?>>
			<th scope="row"><label for="qora_lg_country_url"><?php esc_html_e( 'Custom GeoIP URL', 'qora-login-guard' ); ?></label></th>
			<td>
				<input type="url" class="large-text code" id="qora_lg_country_url" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[country_custom_url]" value="<?php echo esc_attr( $s['country_custom_url'] ?? '' ); ?>" placeholder="https://example.com/geo?ip={ip}" />
				<p class="description"><?php esc_html_e( 'Use {ip} placeholder. Expects 2-letter ISO code or JSON with country / countryCode.', 'qora-login-guard' ); ?></p>
			</td>
		</tr>
		<tr class="qora-lg-country-row" <?php echo $c_enabled ? '' : 'style="display:none;"'; ?>>
			<th scope="row"><?php esc_html_e( 'Logging', 'qora-login-guard' ); ?></th>
			<td>
				<label><input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[country_log]" value="1" <?php checked( 1, ! empty( $s['country_log'] ) ? 1 : 0 ); ?> /> <?php esc_html_e( 'Log blocked country login requests', 'qora-login-guard' ); ?></label>
			</td>
		</tr>
		<tr class="qora-lg-country-row" <?php echo $c_enabled ? '' : 'style="display:none;"'; ?>>
			<th scope="row"><label for="qora_lg_country_act"><?php esc_html_e( 'Select Action', 'qora-login-guard' ); ?></label></th>
			<td>
				<select id="qora_lg_country_act" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[country_action]">
					<option value="block" <?php selected( 'block', $c_act ); ?>><?php esc_html_e( 'Block selected countries', 'qora-login-guard' ); ?></option>
					<option value="allow" <?php selected( 'allow', $c_act ); ?>><?php esc_html_e( 'Allow ONLY selected countries', 'qora-login-guard' ); ?></option>
				</select>
			</td>
		</tr>
		<tr class="qora-lg-country-row" <?php echo $c_enabled ? '' : 'style="display:none;"'; ?>>
			<th scope="row"><?php esc_html_e( 'Select Countries', 'qora-login-guard' ); ?></th>
			<td>
				<div style="margin-bottom:6px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
					<input type="search" id="qora_lg_country_search" class="regular-text" placeholder="<?php esc_attr_e( 'Search Countries...', 'qora-login-guard' ); ?>" />
					<?php if ( ! empty( $c_codes ) ) : ?>
						<?php /* translators: %d: Number of selected countries. */ ?>
						<span class="description"><strong><?php echo esc_html( sprintf( __( 'Selected: %d', 'qora-login-guard' ), count( $c_codes ) ) ); ?></strong></span>
					<?php endif; ?>
				</div>
				<div id="qora_lg_country_list" class="qora-lg-country-list">
					<?php foreach ( $countries as $cc_code => $cc_name ) : ?>
						<label class="qora-lg-country-item" data-name="<?php echo esc_attr( strtolower( $cc_name . ' ' . $cc_code ) ); ?>">
							<input type="checkbox" name="<?php echo esc_attr( QORA_LG_OPTION ); ?>[country_codes][]" value="<?php echo esc_attr( $cc_code ); ?>" <?php checked( in_array( $cc_code, $c_codes, true ) ); ?> />
							<?php echo esc_html( $cc_name . ' (' . $cc_code . ')' ); ?>
						</label>
					<?php endforeach; ?>
				</div>
			</td>
		</tr>
	</table>
</div>
<?php }, $s );
