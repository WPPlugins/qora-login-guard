<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Qora_LG_Admin_IP {

	public function __construct() {
		add_action( 'admin_post_qora_lg_add_ip', array( $this, 'handle_add_ip' ) );
		add_action( 'admin_post_qora_lg_delete_ip', array( $this, 'handle_delete_ip' ) );
		add_action( 'admin_post_qora_lg_clear_ips', array( $this, 'handle_clear_ips' ) );
		add_action( 'admin_post_qora_lg_export_ips', array( $this, 'handle_export_ips' ) );
		add_action( 'admin_post_qora_lg_import_ips', array( $this, 'handle_import_ips' ) );
	}

	private function is_valid_ip_or_cidr( $value ) {
		if ( filter_var( $value, FILTER_VALIDATE_IP ) ) {
			return true;
		}
		if ( false !== strpos( $value, '/' ) ) {
			list( $subnet, $mask ) = array_pad( explode( '/', $value, 2 ), 2, '' );
			if ( filter_var( $subnet, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) && is_numeric( $mask ) ) {
				$m = (int) $mask;
				return $m >= 0 && $m <= 32;
			}
		}
		return false;
	}

	public function handle_add_ip() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'qora-login-guard' ) );
		}
		check_admin_referer( 'qora_lg_add_ip' );

		$type  = ( isset( $_POST['ip_list_type'] ) && 'blacklist' === $_POST['ip_list_type'] ) ? 'blacklist' : 'whitelist';
		$start = isset( $_POST['start_ip'] ) ? sanitize_text_field( wp_unslash( $_POST['start_ip'] ) ) : '';
		$end   = isset( $_POST['end_ip'] ) ? sanitize_text_field( wp_unslash( $_POST['end_ip'] ) ) : '';
		$start = trim( $start );
		$end   = trim( $end );

		if ( empty( $start ) || ! $this->is_valid_ip_or_cidr( $start ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=qora-login-guard&tab=bruteforce&ip_msg=invalid&ip_type=' . $type ) );
			exit;
		}
		if ( ! empty( $end ) && ! filter_var( $end, FILTER_VALIDATE_IP ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=qora-login-guard&tab=bruteforce&ip_msg=invalid&ip_type=' . $type ) );
			exit;
		}

		$rule     = ! empty( $end ) ? ( $start . '-' . $end ) : $start;
		$s        = qora_lg_get_settings();
		$key      = $type . '_ips';
		$date_key = $type . '_dates';
		$lines    = array_filter( array_map( 'trim', explode( "\n", (string) ( $s[ $key ] ?? '' ) ) ) );

		if ( ! in_array( $rule, $lines, true ) ) {
			$lines[] = $rule;
		}
		$s[ $key ] = implode( "\n", $lines );
		if ( ! isset( $s[ $date_key ] ) || ! is_array( $s[ $date_key ] ) ) {
			$s[ $date_key ] = array();
		}
		$s[ $date_key ][ $rule ] = gmdate( 'd/m/Y' );
		update_option( QORA_LG_OPTION, $s );

		wp_safe_redirect( admin_url( 'admin.php?page=qora-login-guard&tab=bruteforce&ip_msg=added&ip_type=' . $type ) );
		exit;
	}

	public function handle_delete_ip() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'qora-login-guard' ) );
		}
		check_admin_referer( 'qora_lg_delete_ip' );

		$type = ( isset( $_GET['ip_type'] ) && 'blacklist' === $_GET['ip_type'] ) ? 'blacklist' : 'whitelist';
		$rule = isset( $_GET['rule'] ) ? sanitize_text_field( wp_unslash( $_GET['rule'] ) ) : '';

		$s         = qora_lg_get_settings();
		$key       = $type . '_ips';
		$date_key  = $type . '_dates';
		$lines     = array_filter( array_map( 'trim', explode( "\n", (string) ( $s[ $key ] ?? '' ) ) ) );
		$lines     = array_values( array_diff( $lines, array( $rule ) ) );
		$s[ $key ] = implode( "\n", $lines );

		if ( isset( $s[ $date_key ][ $rule ] ) ) {
			unset( $s[ $date_key ][ $rule ] );
		}
		update_option( QORA_LG_OPTION, $s );

		wp_safe_redirect( admin_url( 'admin.php?page=qora-login-guard&tab=bruteforce&ip_msg=deleted&ip_type=' . $type ) );
		exit;
	}

	public function handle_clear_ips() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'qora-login-guard' ) );
		}
		check_admin_referer( 'qora_lg_clear_ips' );

		$type = ( isset( $_GET['ip_type'] ) && 'blacklist' === $_GET['ip_type'] ) ? 'blacklist' : 'whitelist';
		$s    = qora_lg_get_settings();

		$s[ $type . '_ips' ]   = '';
		$s[ $type . '_dates' ] = array();
		update_option( QORA_LG_OPTION, $s );

		wp_safe_redirect( admin_url( 'admin.php?page=qora-login-guard&tab=bruteforce&ip_msg=cleared&ip_type=' . $type ) );
		exit;
	}

	public function handle_export_ips() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'qora-login-guard' ) );
		}
		check_admin_referer( 'qora_lg_export_ips' );

		$type  = ( isset( $_GET['ip_type'] ) && 'blacklist' === $_GET['ip_type'] ) ? 'blacklist' : 'whitelist';
		$s     = qora_lg_get_settings();
		$lines = array_filter( array_map( 'trim', explode( "\n", (string) ( $s[ $type . '_ips' ] ?? '' ) ) ) );
		$dates = is_array( $s[ $type . '_dates' ] ?? null ) ? $s[ $type . '_dates' ] : array();

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=qora-lg-' . $type . '-' . gmdate( 'Y-m-d' ) . '.csv' );

		$format_csv = static function ( $fields ) {
			$escaped = array();
			foreach ( $fields as $val ) {
				$str = (string) $val;
				if ( '' !== $str && preg_match( '/^\s*[=+\-@\t\r]/', $str ) ) {
					$str = "'" . $str;
				}
				$escaped[] = '"' . str_replace( '"', '""', $str ) . '"';
			}
			return implode( ',', $escaped ) . "\r\n";
		};

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain text/csv download stream.
		echo $format_csv( array( 'Start IP', 'End IP', 'Date' ) );
		foreach ( $lines as $rule ) {
			if ( false !== strpos( $rule, '-' ) ) {
				list( $start, $end ) = array_map( 'trim', explode( '-', $rule, 2 ) );
			} else {
				$start = $rule;
				$end   = '';
			}
			$date = $dates[ $rule ] ?? '';
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain text/csv download stream.
			echo $format_csv( array( $start, $end, $date ) );
		}
		exit;
	}

	public function handle_import_ips() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'qora-login-guard' ) );
		}
		check_admin_referer( 'qora_lg_import_ips' );

		$type = ( isset( $_POST['ip_list_type'] ) && 'blacklist' === $_POST['ip_list_type'] ) ? 'blacklist' : 'whitelist';

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Validated via is_uploaded_file and WP_Filesystem.
		if ( empty( $_FILES['qora_lg_csv']['tmp_name'] ) || ! is_uploaded_file( $_FILES['qora_lg_csv']['tmp_name'] ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=qora-login-guard&tab=bruteforce&ip_msg=invalid&ip_type=' . $type ) );
			exit;
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		WP_Filesystem();
		global $wp_filesystem;
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Temporary uploaded file path.
		$raw = $wp_filesystem ? $wp_filesystem->get_contents( $_FILES['qora_lg_csv']['tmp_name'] ) : '';
		if ( empty( $raw ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=qora-login-guard&tab=bruteforce&ip_msg=invalid&ip_type=' . $type ) );
			exit;
		}

		$s        = qora_lg_get_settings();
		$key      = $type . '_ips';
		$date_key = $type . '_dates';
		$lines    = array_filter( array_map( 'trim', explode( "\n", (string) ( $s[ $key ] ?? '' ) ) ) );
		if ( ! isset( $s[ $date_key ] ) || ! is_array( $s[ $date_key ] ) ) {
			$s[ $date_key ] = array();
		}

		$rows = preg_split( '/\r\n|\r|\n/', $raw );
		foreach ( $rows as $idx => $row_str ) {
			$row_str = trim( $row_str );
			if ( '' === $row_str ) {
				continue;
			}
			$cols  = str_getcsv( $row_str );
			$start = isset( $cols[0] ) ? trim( $cols[0] ) : '';
			$end   = isset( $cols[1] ) ? trim( $cols[1] ) : '';
			$date  = isset( $cols[2] ) ? trim( $cols[2] ) : '';

			if ( 0 === $idx && false !== stripos( $start, 'start' ) ) {
				continue;
			}
			if ( ! $this->is_valid_ip_or_cidr( $start ) ) {
				continue;
			}
			if ( '' !== $end && ! filter_var( $end, FILTER_VALIDATE_IP ) ) {
				$end = '';
			}
			$rule = '' !== $end ? ( $start . '-' . $end ) : $start;
			if ( ! in_array( $rule, $lines, true ) ) {
				$lines[] = $rule;
			}
			$s[ $date_key ][ $rule ] = '' !== $date ? sanitize_text_field( $date ) : gmdate( 'd/m/Y' );
		}

		$s[ $key ] = implode( "\n", $lines );
		update_option( QORA_LG_OPTION, $s );

		wp_safe_redirect( admin_url( 'admin.php?page=qora-login-guard&tab=bruteforce&ip_msg=imported&ip_type=' . $type ) );
		exit;
	}

	public static function render_card( $type, $s ) {
		$is_bl      = ( 'blacklist' === $type );
		$title      = $is_bl ? __( 'Blacklist IP', 'qora-login-guard' ) : __( 'Whitelist IP', 'qora-login-guard' );
		$subtitle   = $is_bl ? __( 'Enter the IP you want to blacklist from login.', 'qora-login-guard' ) : __( 'Enter the IP you want to whitelist for login.', 'qora-login-guard' );
		$add_label  = $is_bl ? __( 'Add Blacklist IP Range', 'qora-login-guard' ) : __( 'Add Whitelist IP Range', 'qora-login-guard' );
		$del_label  = $is_bl ? __( 'Delete All Blacklist IP Range(s)', 'qora-login-guard' ) : __( 'Delete All Whitelist IP Range(s)', 'qora-login-guard' );
		$empty_text = $is_bl ? __( 'No Blacklist IPs. You will see blacklisted IP ranges here.', 'qora-login-guard' ) : __( 'No Whitelist IPs. You will see whitelisted IP ranges here.', 'qora-login-guard' );

		$lines      = array_filter( array_map( 'trim', explode( "\n", (string) ( $s[ $type . '_ips' ] ?? '' ) ) ) );
		$dates      = is_array( $s[ $type . '_dates' ] ?? null ) ? $s[ $type . '_dates' ] : array();
		$my_ip      = qora_lg_get_ip();
		$start_id   = 'qora_lg_start_ip_' . $type;
		$csv_id     = 'qora_lg_csv_' . $type;
		$clear_url  = wp_nonce_url( admin_url( 'admin-post.php?action=qora_lg_clear_ips&ip_type=' . $type ), 'qora_lg_clear_ips' );
		$export_url = wp_nonce_url( admin_url( 'admin-post.php?action=qora_lg_export_ips&ip_type=' . $type ), 'qora_lg_export_ips' );
		?>
		<div class="card qora-lg-card">
			<h2><?php echo esc_html( $title ); ?></h2>
			<p class="description" style="margin-bottom:12px;">
				<?php echo esc_html( $subtitle ); ?>
				<?php if ( ! $is_bl && $my_ip ) : ?>
					<button type="button" class="button button-small" style="margin-left:8px;" onclick="document.getElementById('<?php echo esc_attr( $start_id ); ?>').value='<?php echo esc_js( $my_ip ); ?>';">
						<?php
						/* translators: %s: Client IP address. */
						echo esc_html( sprintf( __( 'Use My IP (%s)', 'qora-login-guard' ), $my_ip ) );
						?>
					</button>
				<?php endif; ?>
			</p>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-bottom:12px;">
				<input type="hidden" name="action" value="qora_lg_add_ip" />
				<input type="hidden" name="ip_list_type" value="<?php echo esc_attr( $type ); ?>" />
				<?php wp_nonce_field( 'qora_lg_add_ip' ); ?>

				<table class="form-table" role="presentation" style="margin-top:0;">
					<tr>
						<th scope="row"><label for="<?php echo esc_attr( $start_id ); ?>"><?php esc_html_e( 'Start IP', 'qora-login-guard' ); ?></label></th>
						<td>
							<input type="text" class="regular-text code" id="<?php echo esc_attr( $start_id ); ?>" name="start_ip" placeholder="192.168.1.1" required />
							<span class="description" style="margin-left:6px;"><?php esc_html_e( 'Start IP of the range or CIDR (e.g. 192.168.1.0/24)', 'qora-login-guard' ); ?></span>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="qora_lg_end_ip_<?php echo esc_attr( $type ); ?>"><?php esc_html_e( 'End IP (Optional)', 'qora-login-guard' ); ?></label></th>
						<td>
							<input type="text" class="regular-text code" id="qora_lg_end_ip_<?php echo esc_attr( $type ); ?>" name="end_ip" placeholder="192.168.1.255" />
							<span class="description" style="margin-left:6px;"><?php esc_html_e( 'End IP of the range.', 'qora-login-guard' ); ?></span>
							<p class="description"><?php esc_html_e( 'If you want to add a single IP or CIDR, leave this field blank.', 'qora-login-guard' ); ?></p>
						</td>
					</tr>
				</table>

				<div class="qora-lg-ip-actions">
					<button type="submit" class="button qora-lg-btn-gold">
						<?php echo esc_html( $add_label ); ?>
					</button>
					<div class="qora-lg-flex-row">
						<a href="<?php echo esc_url( $clear_url ); ?>" class="button" onclick="return confirm('<?php echo esc_js( __( 'Delete all IP rules in this list?', 'qora-login-guard' ) ); ?>');">
							<?php echo esc_html( $del_label ); ?>
						</a>
						<label class="button" style="cursor:pointer;">
							<?php esc_html_e( 'Import CSV', 'qora-login-guard' ); ?>
							<input type="file" accept=".csv,text/csv" style="display:none;" onchange="if(this.files.length){const f=document.getElementById('<?php echo esc_attr( $csv_id ); ?>');f.querySelector('input[type=file]').files=this.files;f.submit();}" />
						</label>
						<a href="<?php echo esc_url( $export_url ); ?>" class="button">
							<?php esc_html_e( 'Export CSV', 'qora-login-guard' ); ?>
						</a>
					</div>
				</div>
			</form>

			<form id="<?php echo esc_attr( $csv_id ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" style="display:none;">
				<input type="hidden" name="action" value="qora_lg_import_ips" />
				<input type="hidden" name="ip_list_type" value="<?php echo esc_attr( $type ); ?>" />
				<?php wp_nonce_field( 'qora_lg_import_ips' ); ?>
				<input type="file" name="qora_lg_csv" />
			</form>

			<table class="widefat fixed striped" style="margin-top:12px;">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Start IP', 'qora-login-guard' ); ?></th>
						<th><?php esc_html_e( 'End IP', 'qora-login-guard' ); ?></th>
						<th><?php esc_html_e( 'Date (DD/MM/YYYY)', 'qora-login-guard' ); ?></th>
						<th style="width:110px;"><?php esc_html_e( 'Options', 'qora-login-guard' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $lines ) ) : ?>
						<tr>
							<td colspan="4"><?php echo esc_html( $empty_text ); ?></td>
						</tr>
					<?php else : ?>
						<?php foreach ( $lines as $rule ) : ?>
							<?php
							if ( false !== strpos( $rule, '-' ) ) {
								list( $start_ip, $end_ip ) = array_map( 'trim', explode( '-', $rule, 2 ) );
							} else {
								$start_ip = $rule;
								$end_ip   = '—';
							}
							$date_str = $dates[ $rule ] ?? '—';
							$del_url  = wp_nonce_url(
								admin_url( 'admin-post.php?action=qora_lg_delete_ip&ip_type=' . $type . '&rule=' . rawurlencode( $rule ) ),
								'qora_lg_delete_ip'
							);
							?>
							<tr>
								<td><code><?php echo esc_html( $start_ip ); ?></code></td>
								<td><code><?php echo esc_html( $end_ip ); ?></code></td>
								<td><?php echo esc_html( $date_str ); ?></td>
								<td>
									<a href="<?php echo esc_url( $del_url ); ?>" class="button button-small qora-lg-btn-danger">
										<?php esc_html_e( 'Delete', 'qora-login-guard' ); ?>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}
}
