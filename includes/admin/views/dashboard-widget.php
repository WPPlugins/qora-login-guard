<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

call_user_func( static function () {
	global $wpdb;
$table   = $wpdb->prefix . 'qora_lg_logs';
$today   = gmdate( 'Y-m-d 00:00:00' );
$week    = gmdate( 'Y-m-d H:i:s', time() - 7 * DAY_IN_SECONDS );
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Read custom plugin login logs table.
$cnt_day = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM %i WHERE created_at >= %s', $table, $today ) );
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Read custom plugin login logs table.
$cnt_7d  = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM %i WHERE created_at >= %s', $table, $week ) );
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Read custom plugin login logs table.
$events  = $wpdb->get_results( $wpdb->prepare( 'SELECT id, ip, username, status, created_at FROM %i ORDER BY id DESC LIMIT 12', $table ) );
?>
<div class="qora-lg-dash-widget">
	<div style="font-size:12px;color:#4b5563;padding-bottom:10px;border-bottom:1px solid #e5e7eb;margin-bottom:10px;">
		<span class="dashicons dashicons-chart-bar" style="font-size:15px;width:15px;height:15px;color:#d4af37;vertical-align:text-bottom;"></span>
		<strong><?php echo esc_html( number_format_i18n( $cnt_day ) ); ?></strong> <?php esc_html_e( 'events logged today', 'qora-login-guard' ); ?>
		&nbsp;&middot;&nbsp;
		<strong><?php echo esc_html( number_format_i18n( $cnt_7d ) ); ?></strong> <?php esc_html_e( 'events last 7 days', 'qora-login-guard' ); ?>
	</div>

	<?php if ( empty( $events ) ) : ?>
		<p style="color:#6b7280;margin:10px 0;"><?php esc_html_e( 'No login activity recorded yet.', 'qora-login-guard' ); ?></p>
	<?php else : ?>
		<div style="margin-bottom:10px;">
			<input type="search" id="qora_lg_dash_filter" class="widefat" placeholder="<?php esc_attr_e( 'Filter by IP, username or status...', 'qora-login-guard' ); ?>" />
		</div>
		<ul id="qora_lg_dash_list" style="margin:0;padding:0;list-style:none;max-height:340px;overflow-y:auto;">
			<?php foreach ( $events as $ev ) : ?>
				<?php
				$initial = $ev->username ? strtoupper( substr( $ev->username, 0, 1 ) ) : '';
				$avatar  = $initial
					? '<span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:#212121;color:#d4af37;font-weight:700;font-size:12px;">' . esc_html( $initial ) . '</span>'
					: '<span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:#e5e7eb;color:#6b7280;" class="dashicons dashicons-admin-users"></span>';
				$ts      = strtotime( $ev->created_at . ' UTC' );
				$ago     = $ts ? human_time_diff( $ts, time() ) . ' ' . __( 'ago', 'qora-login-guard' ) : $ev->created_at;
				$st      = strtolower( (string) $ev->status );
				$badge_s = 'background:#f3f4f6;color:#374151;';
				$desc    = __( 'Login event', 'qora-login-guard' );
				if ( 'success' === $st ) {
					$badge_s = 'background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;';
					$desc    = __( 'Logged in successfully', 'qora-login-guard' );
				} elseif ( 'failed' === $st ) {
					$badge_s = 'background:#fef3c7;color:#92400e;border:1px solid #fde68a;';
					$desc    = __( 'Failed login attempt', 'qora-login-guard' );
				} elseif ( 'locked' === $st ) {
					$badge_s = 'background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;';
					$desc    = __( 'IP locked out (brute force)', 'qora-login-guard' );
				} elseif ( 0 === strpos( $st, 'country_' ) ) {
					$badge_s = 'background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;';
					/* translators: %s: Two-letter ISO country code. */
					$desc    = sprintf( __( 'Blocked by country (%s)', 'qora-login-guard' ), strtoupper( substr( $st, 8 ) ) );
				} elseif ( 'mail_err' === $st ) {
					$badge_s = 'background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;';
					$desc    = __( 'Email alert delivery failed', 'qora-login-guard' );
				}
				$who = $ev->username ? $ev->username : __( 'Anonymous web user', 'qora-login-guard' );
				?>
				<li class="qora-lg-dash-item" data-search="<?php echo esc_attr( strtolower( $who . ' ' . $ev->ip . ' ' . $st . ' ' . $desc ) ); ?>" style="display:flex;align-items:flex-start;gap:10px;padding:8px 0;border-bottom:1px solid #f3f4f6;">
					<div style="flex:0 0 28px;margin-top:2px;"><?php echo wp_kses_post( $avatar ); ?></div>
					<div style="flex:1 1 auto;min-width:0;font-size:12px;line-height:1.45;">
						<div>
							<strong style="color:#1d4ed8;"><?php echo esc_html( $who ); ?></strong>
							<span style="color:#6b7280;">&middot; <?php echo esc_html( $ago ); ?> &middot; <code><?php echo esc_html( $ev->ip ); ?></code></span>
						</div>
						<div style="margin-top:2px;color:#111827;">
							<?php echo esc_html( $desc ); ?>
							<span style="display:inline-block;margin-left:4px;padding:1px 6px;border-radius:4px;font-size:10px;font-weight:700;<?php echo esc_attr( $badge_s ); ?>">
								<?php echo esc_html( strtoupper( $st ) ); ?>
							</span>
						</div>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<div style="margin-top:12px;padding-top:8px;border-top:1px solid #e5e7eb;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:6px;font-size:12px;">
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=qora-login-guard&tab=logs' ) ); ?>" style="font-weight:600;text-decoration:none;">
			<?php esc_html_e( 'View full activity log →', 'qora-login-guard' ); ?>
		</a>
		<span style="color:#6b7280;"><?php esc_html_e( 'Tip: Export CSV under Login Logs & Analytics.', 'qora-login-guard' ); ?></span>
	</div>
</div>
<?php } );
