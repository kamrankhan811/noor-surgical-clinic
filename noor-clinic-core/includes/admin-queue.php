<?php
/**
 * Reception queue: a private admin screen where staff find and update appointment requests.
 */

defined( 'ABSPATH' ) || exit;

function noor_appt_count( $status = '' ) {
	global $wpdb;
	$table = noor_appt_table();
	if ( $status ) {
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE status = %s", $status ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}
	return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

function noor_appt_admin_menu() {
	$new   = noor_appt_count( 'new' );
	$label = __( 'Appointments', 'noor-clinic' );
	if ( $new ) {
		$label .= ' <span class="awaiting-mod"><span class="pending-count">' . number_format_i18n( $new ) . '</span></span>';
	}
	add_menu_page(
		__( 'Appointment requests', 'noor-clinic' ),
		$label,
		'noor_manage_appointments',
		'noor-appointments',
		'noor_appt_queue_page',
		'dashicons-calendar-alt',
		2
	);
}
add_action( 'admin_menu', 'noor_appt_admin_menu' );

function noor_appt_handle_update() {
	if ( ! current_user_can( 'noor_manage_appointments' ) ) {
		wp_die( esc_html__( 'You are not allowed to update appointment requests.', 'noor-clinic' ), 403 );
	}
	check_admin_referer( 'noor_appt_update' );

	$id     = isset( $_POST['appt_id'] ) ? absint( $_POST['appt_id'] ) : 0;
	$status = isset( $_POST['appt_status'] ) ? sanitize_key( $_POST['appt_status'] ) : '';
	$notes  = isset( $_POST['appt_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['appt_notes'] ) ) : '';
	$back   = isset( $_POST['appt_back'] ) ? sanitize_key( $_POST['appt_back'] ) : '';
	$result = 'error';

	if ( $id && array_key_exists( $status, noor_appt_statuses() ) ) {
		global $wpdb;
		$updated = $wpdb->update(
			noor_appt_table(),
			array(
				'status'     => $status,
				'notes'      => $notes,
				'updated_at' => current_time( 'mysql', true ),
				'updated_by' => get_current_user_id(),
			),
			array( 'id' => $id ),
			array( '%s', '%s', '%s', '%d' ),
			array( '%d' )
		);
		if ( false !== $updated ) {
			$result = 'updated';
		}
	}

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'   => 'noor-appointments',
				'status' => $back,
				'noor'   => $result,
			),
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_post_noor_appt_update', 'noor_appt_handle_update' );

function noor_appt_handle_delete() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Only an administrator can delete appointment requests.', 'noor-clinic' ), 403 );
	}
	check_admin_referer( 'noor_appt_delete' );
	$id = isset( $_POST['appt_id'] ) ? absint( $_POST['appt_id'] ) : 0;
	if ( $id ) {
		global $wpdb;
		$wpdb->delete( noor_appt_table(), array( 'id' => $id ), array( '%d' ) );
	}
	wp_safe_redirect(
		add_query_arg(
			array(
				'page' => 'noor-appointments',
				'noor' => 'deleted',
			),
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_post_noor_appt_delete', 'noor_appt_handle_delete' );

function noor_appt_queue_page() {
	if ( ! current_user_can( 'noor_manage_appointments' ) ) {
		return;
	}
	global $wpdb;
	$table    = noor_appt_table();
	$statuses = noor_appt_statuses();
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$status   = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : 'new';
	$status   = ( 'all' === $status || isset( $statuses[ $status ] ) ) ? $status : 'new';
	$paged    = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
	$notice   = isset( $_GET['noor'] ) ? sanitize_key( $_GET['noor'] ) : '';
	// phpcs:enable
	$per_page = 30;
	$offset   = ( $paged - 1 ) * $per_page;

	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	if ( 'all' === $status ) {
		$total = noor_appt_count();
		$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} ORDER BY created_at DESC LIMIT %d OFFSET %d", $per_page, $offset ) );
	} else {
		$total = noor_appt_count( $status );
		$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} WHERE status = %s ORDER BY created_at DESC LIMIT %d OFFSET %d", $status, $per_page, $offset ) );
	}
	// phpcs:enable
	$base = admin_url( 'admin.php?page=noor-appointments' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Appointment requests', 'noor-clinic' ); ?></h1>
		<p><?php esc_html_e( 'Contact each patient to confirm availability, then update the status. A request is an appointment only after you confirm it with the patient.', 'noor-clinic' ); ?></p>

		<?php if ( 'updated' === $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Request updated.', 'noor-clinic' ); ?></p></div>
		<?php elseif ( 'deleted' === $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Request deleted.', 'noor-clinic' ); ?></p></div>
		<?php elseif ( 'error' === $notice ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'The request could not be updated. Please try again.', 'noor-clinic' ); ?></p></div>
		<?php endif; ?>

		<ul class="subsubsub">
			<?php
			$tabs  = array_merge( $statuses, array( 'all' => __( 'All', 'noor-clinic' ) ) );
			$links = array();
			foreach ( $tabs as $key => $label ) {
				$count   = 'all' === $key ? noor_appt_count() : noor_appt_count( $key );
				$links[] = sprintf(
					'<li><a href="%s" %s>%s <span class="count">(%s)</span></a>',
					esc_url( add_query_arg( 'status', $key, $base ) ),
					$status === $key ? 'class="current" aria-current="page"' : '',
					esc_html( $label ),
					esc_html( number_format_i18n( $count ) )
				);
			}
			echo implode( ' |</li>', $links ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</ul>

		<table class="wp-list-table widefat striped" style="margin-top:12px">
			<thead>
				<tr>
					<th scope="col" style="width:13%"><?php esc_html_e( 'Received', 'noor-clinic' ); ?></th>
					<th scope="col" style="width:16%"><?php esc_html_e( 'Patient', 'noor-clinic' ); ?></th>
					<th scope="col" style="width:13%"><?php esc_html_e( 'Mobile', 'noor-clinic' ); ?></th>
					<th scope="col" style="width:16%"><?php esc_html_e( 'Doctor or service', 'noor-clinic' ); ?></th>
					<th scope="col" style="width:14%"><?php esc_html_e( 'Preferred time', 'noor-clinic' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Status and notes', 'noor-clinic' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( ! $rows ) : ?>
					<tr><td colspan="6"><?php esc_html_e( 'No requests here.', 'noor-clinic' ); ?></td></tr>
				<?php endif; ?>
				<?php foreach ( (array) $rows as $row ) : ?>
					<?php
					if ( $row->doctor_id ) {
						$target = get_the_title( $row->doctor_id );
					} elseif ( $row->service_id ) {
						$target = get_the_title( $row->service_id );
					} else {
						$target = __( 'Help me choose', 'noor-clinic' );
					}
					$tel = preg_replace( '/[^0-9+]/', '', $row->mobile );
					?>
					<tr>
						<td><?php echo esc_html( get_date_from_gmt( $row->created_at, get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) ); ?></td>
						<td><strong><?php echo esc_html( $row->patient_name ); ?></strong></td>
						<td><a href="<?php echo esc_url( 'tel:' . $tel ); ?>"><?php echo esc_html( $row->mobile ); ?></a></td>
						<td><?php echo esc_html( $target ); ?></td>
						<td><?php echo esc_html( $row->preferred ? $row->preferred : '-' ); ?></td>
						<td>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:flex;flex-wrap:wrap;gap:6px;align-items:flex-start">
								<input type="hidden" name="action" value="noor_appt_update">
								<input type="hidden" name="appt_id" value="<?php echo (int) $row->id; ?>">
								<input type="hidden" name="appt_back" value="<?php echo esc_attr( $status ); ?>">
								<?php wp_nonce_field( 'noor_appt_update', '_wpnonce', true, true ); ?>
								<label class="screen-reader-text" for="appt-status-<?php echo (int) $row->id; ?>"><?php esc_html_e( 'Status', 'noor-clinic' ); ?></label>
								<select name="appt_status" id="appt-status-<?php echo (int) $row->id; ?>">
									<?php foreach ( $statuses as $key => $label ) : ?>
										<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $row->status, $key ); ?>><?php echo esc_html( $label ); ?></option>
									<?php endforeach; ?>
								</select>
								<label class="screen-reader-text" for="appt-notes-<?php echo (int) $row->id; ?>"><?php esc_html_e( 'Notes', 'noor-clinic' ); ?></label>
								<textarea name="appt_notes" id="appt-notes-<?php echo (int) $row->id; ?>" rows="1" style="flex:1 1 160px" placeholder="<?php esc_attr_e( 'Scheduling notes', 'noor-clinic' ); ?>"><?php echo esc_textarea( $row->notes ); ?></textarea>
								<button type="submit" class="button button-primary"><?php esc_html_e( 'Save', 'noor-clinic' ); ?></button>
							</form>
							<?php if ( current_user_can( 'manage_options' ) ) : ?>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:4px">
									<input type="hidden" name="action" value="noor_appt_delete">
									<input type="hidden" name="appt_id" value="<?php echo (int) $row->id; ?>">
									<?php wp_nonce_field( 'noor_appt_delete', '_wpnonce', true, true ); ?>
									<button type="submit" class="button-link" style="color:#b32d2e" onclick="return confirm('<?php echo esc_js( __( 'Delete this request permanently?', 'noor-clinic' ) ); ?>')"><?php esc_html_e( 'Delete', 'noor-clinic' ); ?></button>
								</form>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<?php
		$pages = (int) ceil( $total / $per_page );
		if ( $pages > 1 ) {
			echo '<div class="tablenav"><div class="tablenav-pages">';
			echo wp_kses_post(
				paginate_links(
					array(
						'base'    => add_query_arg( 'paged', '%#%', add_query_arg( 'status', $status, $base ) ),
						'format'  => '',
						'current' => $paged,
						'total'   => $pages,
					)
				)
			);
			echo '</div></div>';
		}
		?>
		<p class="description"><?php esc_html_e( 'Keep notes to scheduling only. Do not record medical details here.', 'noor-clinic' ); ?></p>
	</div>
	<?php
}
