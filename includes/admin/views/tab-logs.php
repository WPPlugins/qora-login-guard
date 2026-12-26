<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

call_user_func( static function () {
	global $wpdb;
$table = $wpdb->prefix . 'qora_lg_logs';
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Read custom plugin login logs table.
$total = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM %i', $table ) );
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Read custom plugin login logs table.
$success = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM %i WHERE status = %s', $table, 'success' ) );
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Read custom plugin login logs table.
$failed = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM %i WHERE status = %s', $table, 'failed' ) );
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Read custom plugin login logs table.
$locked = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM %i WHERE status = %s', $table, 'locked' ) );
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Read custom plugin login logs table.
$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM %i ORDER BY id DESC LIMIT 50', $table ) );
?>
<div class="qora-lg-kpi-grid">
	<div class="card qora-lg-kpi-card">
		<div class="qora-lg-kpi-label"><?php esc_html_e( 'Total Events', 'qora-login-guard' ); ?></div>
		<div class="qora-lg-kpi-val"><?php echo esc_html( number_format_i18n( $total ) ); ?></div>
	</div>
	<div class="card qora-lg-kpi-card">
		<div class="qora-lg-kpi-label"><?php esc_html_e( 'Successful Logins', 'qora-login-guard' ); ?></div>
		<div class="qora-lg-kpi-val" style="color:#10b981;"><?php echo esc_html( number_format_i18n( $success ) ); ?></div>
	</div>
	<div class="card qora-lg-kpi-card">
		<div class="qora-lg-kpi-label"><?php esc_html_e( 'Failed Attempts', 'qora-login-guard' ); ?></div>
		<div class="qora-lg-kpi-val" style="color:#d4af37;"><?php echo esc_html( number_format_i18n( $failed ) ); ?></div>
	</div>
	<div class="card qora-lg-kpi-card">
		<div class="qora-lg-kpi-label"><?php esc_html_e( 'IP Lockouts', 'qora-login-guard' ); ?></div>
		<div class="qora-lg-kpi-val" style="color:#ef4444;"><?php echo esc_html( number_format_i18n( $locked ) ); ?></div>
	</div>
</div>

<div class="card qora-lg-card">
	<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
		<div>
			<h2 style="margin:0;"><?php esc_html_e( 'Login Activity Logs', 'qora-login-guard' ); ?> (<?php echo esc_html( number_format_i18n( $total ) ); ?>)</h2>
			<p class="description" style="margin:4px 0 0;"><?php esc_html_e( 'Stored 100% locally in your WordPress database.', 'qora-login-guard' ); ?> (<code><?php echo esc_html( $table ); ?></code>)</p>
		</div>
		<div style="display:flex;gap:8px;">
			<a class="button qora-lg-btn-gold" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=qora_lg_export_logs' ), 'qora_lg_export_logs' ) ); ?>">
				<?php esc_html_e( 'Export CSV', 'qora-login-guard' ); ?>
			</a>
			<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=qora_lg_clear_logs' ), 'qora_lg_clear_logs' ) ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Clear all login logs?', 'qora-login-guard' ) ); ?>');">
				<?php esc_html_e( 'Clear Logs', 'qora-login-guard' ); ?>
			</a>
		</div>
	</div>

	<table class="widefat striped">
		<thead>
			<tr>
				<th>ID</th>
				<th><?php esc_html_e( 'IP Address', 'qora-login-guard' ); ?></th>
				<th><?php esc_html_e( 'Username', 'qora-login-guard' ); ?></th>
				<th><?php esc_html_e( 'Status', 'qora-login-guard' ); ?></th>
				<th><?php esc_html_e( 'User Agent', 'qora-login-guard' ); ?></th>
				<th><?php esc_html_e( 'Timestamp (UTC)', 'qora-login-guard' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php if ( empty( $rows ) ) : ?>
				<tr><td colspan="6"><?php esc_html_e( 'No login events recorded yet.', 'qora-login-guard' ); ?></td></tr>
			<?php else : ?>
				<?php foreach ( $rows as $r ) : ?>
					<tr>
						<td><?php echo esc_html( $r->id ); ?></td>
						<td><code><?php echo esc_html( $r->ip ); ?></code></td>
						<td><?php echo esc_html( $r->username ); ?></td>
						<td><strong><?php echo esc_html( strtoupper( $r->status ) ); ?></strong></td>
						<td><?php echo esc_html( $r->user_agent ); ?></td>
						<td><?php echo esc_html( $r->created_at ); ?></td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>
</div>
<?php } );
