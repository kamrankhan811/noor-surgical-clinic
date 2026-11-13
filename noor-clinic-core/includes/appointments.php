<?php
/**
 * Appointment requests: private table, public request form, server-side validation,
 * spam protection, duplicate guard and a generic staff notification.
 *
 * Requests are stored in their own table. They are never exposed through the REST API,
 * never placed in a URL and never sent by email.
 */

defined( 'ABSPATH' ) || exit;

function noor_appt_table() {
	global $wpdb;
	return $wpdb->prefix . 'noor_appointments';
}

function noor_appt_statuses() {
	return array(
		'new'       => __( 'New', 'noor-clinic' ),
		'contacted' => __( 'Contacted', 'noor-clinic' ),
		'confirmed' => __( 'Confirmed', 'noor-clinic' ),
		'closed'    => __( 'Closed', 'noor-clinic' ),
	);
}

function noor_appt_install_table() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table   = noor_appt_table();
	$charset = $wpdb->get_charset_collate();
	dbDelta(
		"CREATE TABLE {$table} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			updated_by bigint(20) unsigned NOT NULL DEFAULT 0,
			patient_name varchar(120) NOT NULL,
			mobile varchar(40) NOT NULL,
			doctor_id bigint(20) unsigned NOT NULL DEFAULT 0,
			service_id bigint(20) unsigned NOT NULL DEFAULT 0,
			preferred varchar(160) NOT NULL DEFAULT '',
			status varchar(20) NOT NULL DEFAULT 'new',
			notes text NULL,
			PRIMARY KEY  (id),
			KEY status (status),
			KEY created_at (created_at)
		) {$charset};"
	);
}

/* ---------- Form state for the current page load ---------- */

function noor_appt_state( $set = null ) {
	static $state = array(
		'errors' => array(),
		'values' => array(),
	);
	if ( is_array( $set ) ) {
		$state = $set;
	}
	return $state;
}

/**
 * Address of the page the visitor is on, without query arguments.
 */
function noor_appt_current_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return get_permalink( get_queried_object_id() );
	}
	return home_url( '/' );
}

/* ---------- Submission ---------- */

function noor_appt_handle_submission() {
	if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) || ! isset( $_POST['noor_appt_submit'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- public form, protected by honeypot, timing and rate limit; nonces break on cached pages.
		return;
	}
	nocache_headers();

	$post    = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$success = add_query_arg( 'appt', 'received', noor_appt_current_url() ) . '#appointment-form';

	// Honeypot and timing: bots get a normal-looking success without a record.
	$elapsed = isset( $post['noor_elapsed'] ) ? absint( $post['noor_elapsed'] ) : null;
	if ( ! empty( $post['noor_website'] ) || ( null !== $elapsed && $elapsed > 0 && $elapsed < 2 ) ) {
		wp_safe_redirect( $success );
		exit;
	}

	$name      = isset( $post['noor_name'] ) ? trim( sanitize_text_field( $post['noor_name'] ) ) : '';
	$mobile    = isset( $post['noor_mobile'] ) ? trim( sanitize_text_field( $post['noor_mobile'] ) ) : '';
	$choice    = isset( $post['noor_choice'] ) ? sanitize_text_field( $post['noor_choice'] ) : 'help';
	$preferred = isset( $post['noor_preferred'] ) ? trim( sanitize_text_field( $post['noor_preferred'] ) ) : '';
	$errors    = array();

	$name_len = function_exists( 'mb_strlen' ) ? mb_strlen( $name ) : strlen( $name );
	if ( $name_len < 2 || $name_len > 120 ) {
		$errors['noor_name'] = __( 'Enter the patient\'s name.', 'noor-clinic' );
	}

	$digits = preg_replace( '/[\s\-().]/', '', $mobile );
	if ( ! preg_match( '/^\+?[0-9]{7,15}$/', $digits ) ) {
		$errors['noor_mobile'] = __( 'Enter a mobile number with 7 to 15 digits, for example 0300 1234567 or +92 300 1234567.', 'noor-clinic' );
	}

	if ( empty( $post['noor_privacy'] ) ) {
		$errors['noor_privacy'] = __( 'Tick the box to confirm before sending.', 'noor-clinic' );
	}

	$doctor_id  = 0;
	$service_id = 0;
	if ( preg_match( '/^d:(\d+)$/', $choice, $m ) && 'noor_doctor' === get_post_type( (int) $m[1] ) && 'publish' === get_post_status( (int) $m[1] ) ) {
		$doctor_id = (int) $m[1];
	} elseif ( preg_match( '/^s:(\d+)$/', $choice, $m ) && 'noor_service' === get_post_type( (int) $m[1] ) && 'publish' === get_post_status( (int) $m[1] ) ) {
		$service_id = (int) $m[1];
	} else {
		$choice = 'help';
	}
	$preferred = function_exists( 'mb_substr' ) ? mb_substr( $preferred, 0, 160 ) : substr( $preferred, 0, 160 );

	$values = array(
		'noor_name'      => $name,
		'noor_mobile'    => $mobile,
		'noor_choice'    => $choice,
		'noor_preferred' => $preferred,
	);

	if ( ! $errors ) {
		// Rate limit: at most 8 requests an hour from one address.
		$ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$rl_key  = 'noor_rl_' . md5( $ip . wp_salt() );
		$rl_hits = (int) get_transient( $rl_key );
		if ( $rl_hits >= 8 ) {
			$errors['form'] = __( 'Too many requests were sent from this connection. Please call the clinic instead.', 'noor-clinic' );
		} else {
			set_transient( $rl_key, $rl_hits + 1, HOUR_IN_SECONDS );
		}
	}

	if ( $errors ) {
		noor_appt_state(
			array(
				'errors' => $errors,
				'values' => $values,
			)
		);
		return;
	}

	// Duplicate guard: the same request within 10 minutes is recorded once.
	$dup_key = 'noor_dup_' . md5( strtolower( $name ) . '|' . $digits . '|' . $choice . '|' . wp_salt() );
	if ( get_transient( $dup_key ) ) {
		wp_safe_redirect( $success );
		exit;
	}

	global $wpdb;
	$now      = current_time( 'mysql', true );
	$inserted = $wpdb->insert(
		noor_appt_table(),
		array(
			'created_at'   => $now,
			'updated_at'   => $now,
			'patient_name' => $name,
			'mobile'       => $mobile,
			'doctor_id'    => $doctor_id,
			'service_id'   => $service_id,
			'preferred'    => $preferred,
			'status'       => 'new',
			'notes'        => '',
		),
		array( '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s' )
	);

	if ( ! $inserted ) {
		noor_appt_state(
			array(
				'errors' => array( 'form' => __( 'We could not record your request just now. Please try again, or call the clinic.', 'noor-clinic' ) ),
				'values' => $values,
			)
		);
		return;
	}

	set_transient( $dup_key, 1, 10 * MINUTE_IN_SECONDS );
	noor_appt_notify();

	wp_safe_redirect( $success );
	exit;
}
add_action( 'template_redirect', 'noor_appt_handle_submission' );

/**
 * Generic notification. The request is already saved, so a failed email loses nothing.
 */
function noor_appt_notify() {
	$to = noor_clinic( 'notify_email', get_option( 'admin_email' ) );
	if ( ! $to ) {
		return;
	}
	$subject = sprintf( /* translators: %s: site name */ __( '[%s] New appointment request', 'noor-clinic' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) );
	$body    = __( 'A new appointment request is waiting in the reception queue.', 'noor-clinic' ) . "\n\n" . admin_url( 'admin.php?page=noor-appointments' ) . "\n\n" . __( 'Patient details are not included in this email. Sign in to view them.', 'noor-clinic' );
	wp_mail( $to, $subject, $body );
}

/* ---------- Form ---------- */

/**
 * The appointment request form.
 *
 * @param array $args 'layout' => 'page' or 'card'.
 */
function noor_appointment_form( $args = array() ) {
	$args   = wp_parse_args( $args, array( 'layout' => 'page' ) );
	$state  = noor_appt_state();
	$errors = $state['errors'];
	$values = $state['values'];
	$uid    = 'page' === $args['layout'] ? 'ap' : 'ac';

	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['appt'] ) && 'received' === $_GET['appt'] && ! $errors ) {
		return '<div id="appointment-form" class="noor-form noor-form--' . esc_attr( $args['layout'] ) . '"><div class="noor-form__success" role="status" tabindex="-1"><strong>' . esc_html__( 'Your appointment request has been received.', 'noor-clinic' ) . '</strong> ' . esc_html__( 'The clinic will contact you to confirm availability.', 'noor-clinic' ) . '</div></div>';
	}

	$choice = isset( $values['noor_choice'] ) ? $values['noor_choice'] : 'help';
	if ( ! $values ) {
		if ( ! empty( $_GET['doctor'] ) && 'noor_doctor' === get_post_type( absint( $_GET['doctor'] ) ) ) {
			$choice = 'd:' . absint( $_GET['doctor'] );
		} elseif ( ! empty( $_GET['service'] ) && 'noor_service' === get_post_type( absint( $_GET['service'] ) ) ) {
			$choice = 's:' . absint( $_GET['service'] );
		} elseif ( is_singular( 'noor_doctor' ) ) {
			$choice = 'd:' . get_queried_object_id();
		} elseif ( is_singular( 'noor_service' ) ) {
			$choice = 's:' . get_queried_object_id();
		}
	}
	// phpcs:enable

	$list = function ( $type ) {
		return get_posts(
			array(
				'post_type'      => $type,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'menu_order title',
				'order'          => 'ASC',
			)
		);
	};
	$value = function ( $key ) use ( $values ) {
		return isset( $values[ $key ] ) ? $values[ $key ] : '';
	};
	$error = function ( $key ) use ( $errors, $uid ) {
		return isset( $errors[ $key ] ) ? '<span class="noor-form__error" id="' . esc_attr( $uid . '-' . $key ) . '-err">' . esc_html( $errors[ $key ] ) . '</span>' : '';
	};
	$aria  = function ( $key ) use ( $errors, $uid ) {
		return isset( $errors[ $key ] ) ? ' aria-invalid="true" aria-describedby="' . esc_attr( $uid . '-' . $key ) . '-err"' : '';
	};

	$privacy_url = get_privacy_policy_url();

	ob_start();
	?>
	<form id="appointment-form" class="noor-form noor-form--<?php echo esc_attr( $args['layout'] ); ?>" method="post" action="<?php echo esc_url( noor_appt_current_url() ); ?>#appointment-form" novalidate data-noor-form>
		<?php if ( $errors ) : ?>
			<div class="noor-form__alert" role="alert">
				<?php echo esc_html( isset( $errors['form'] ) ? $errors['form'] : __( 'Please check the highlighted fields and send again.', 'noor-clinic' ) ); ?>
			</div>
		<?php endif; ?>
		<div class="noor-form__grid">
			<p class="noor-form__field">
				<label for="<?php echo esc_attr( $uid ); ?>-name"><?php esc_html_e( 'Patient name', 'noor-clinic' ); ?> <span class="noor-form__req"><?php esc_html_e( '(required)', 'noor-clinic' ); ?></span></label>
				<input type="text" id="<?php echo esc_attr( $uid ); ?>-name" name="noor_name" value="<?php echo esc_attr( $value( 'noor_name' ) ); ?>" autocomplete="name" maxlength="120" required<?php echo $aria( 'noor_name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php echo $error( 'noor_name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</p>
			<p class="noor-form__field">
				<label for="<?php echo esc_attr( $uid ); ?>-mobile"><?php esc_html_e( 'Mobile number', 'noor-clinic' ); ?> <span class="noor-form__req"><?php esc_html_e( '(required)', 'noor-clinic' ); ?></span></label>
				<input type="tel" id="<?php echo esc_attr( $uid ); ?>-mobile" name="noor_mobile" value="<?php echo esc_attr( $value( 'noor_mobile' ) ); ?>" autocomplete="tel" maxlength="40" required<?php echo $aria( 'noor_mobile' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php echo $error( 'noor_mobile' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</p>
			<p class="noor-form__field">
				<label for="<?php echo esc_attr( $uid ); ?>-choice"><?php esc_html_e( 'Doctor or service', 'noor-clinic' ); ?> <span class="noor-form__opt"><?php esc_html_e( '(optional)', 'noor-clinic' ); ?></span></label>
				<select id="<?php echo esc_attr( $uid ); ?>-choice" name="noor_choice">
					<option value="help" <?php selected( $choice, 'help' ); ?>><?php esc_html_e( 'Help me choose', 'noor-clinic' ); ?></option>
					<?php $doctors = $list( 'noor_doctor' ); ?>
					<?php if ( $doctors ) : ?>
						<optgroup label="<?php esc_attr_e( 'Doctors', 'noor-clinic' ); ?>">
							<?php foreach ( $doctors as $doctor ) : ?>
								<option value="d:<?php echo (int) $doctor->ID; ?>" <?php selected( $choice, 'd:' . $doctor->ID ); ?>><?php echo esc_html( get_the_title( $doctor ) ); ?></option>
							<?php endforeach; ?>
						</optgroup>
					<?php endif; ?>
					<?php $services = $list( 'noor_service' ); ?>
					<?php if ( $services ) : ?>
						<optgroup label="<?php esc_attr_e( 'Services', 'noor-clinic' ); ?>">
							<?php foreach ( $services as $service ) : ?>
								<option value="s:<?php echo (int) $service->ID; ?>" <?php selected( $choice, 's:' . $service->ID ); ?>><?php echo esc_html( get_the_title( $service ) ); ?></option>
							<?php endforeach; ?>
						</optgroup>
					<?php endif; ?>
				</select>
			</p>
			<p class="noor-form__field">
				<label for="<?php echo esc_attr( $uid ); ?>-preferred"><?php esc_html_e( 'Preferred day or time', 'noor-clinic' ); ?> <span class="noor-form__opt"><?php esc_html_e( '(optional, a preference only)', 'noor-clinic' ); ?></span></label>
				<input type="text" id="<?php echo esc_attr( $uid ); ?>-preferred" name="noor_preferred" value="<?php echo esc_attr( $value( 'noor_preferred' ) ); ?>" maxlength="160">
			</p>
		</div>
		<p class="noor-form__hp" aria-hidden="true">
			<label for="<?php echo esc_attr( $uid ); ?>-website">Website</label>
			<input type="text" id="<?php echo esc_attr( $uid ); ?>-website" name="noor_website" value="" tabindex="-1" autocomplete="off">
		</p>
		<input type="hidden" name="noor_elapsed" value="0" data-noor-elapsed>
		<div class="noor-form__foot">
			<p class="noor-form__check">
				<input type="checkbox" id="<?php echo esc_attr( $uid ); ?>-privacy" name="noor_privacy" value="1" required<?php echo $aria( 'noor_privacy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<label for="<?php echo esc_attr( $uid ); ?>-privacy">
					<?php echo esc_html( noor_clinic( 'privacy_ack' ) ); ?>
					<?php if ( $privacy_url ) : ?>
						<a href="<?php echo esc_url( $privacy_url ); ?>"><?php esc_html_e( 'Privacy Policy', 'noor-clinic' ); ?></a>
					<?php endif; ?>
				</label>
				<?php echo $error( 'noor_privacy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</p>
			<button type="submit" name="noor_appt_submit" value="1" class="btn btn--cta"><?php esc_html_e( 'Send Appointment Request', 'noor-clinic' ); ?></button>
		</div>
		<p class="noor-form__note"><?php esc_html_e( 'This is a request. Reception will contact you to confirm availability.', 'noor-clinic' ); ?></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'noor_appointment_form', 'noor_appointment_form' );

/* ---------- Retention ---------- */

function noor_appt_daily_cleanup() {
	$days = absint( noor_clinic( 'retention_days', 0 ) );
	if ( $days < 1 ) {
		return;
	}
	global $wpdb;
	$table = noor_appt_table();
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$table} WHERE status = 'closed' AND updated_at < %s", gmdate( 'Y-m-d H:i:s', time() - $days * DAY_IN_SECONDS ) ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}
add_action( 'noor_daily_cleanup', 'noor_appt_daily_cleanup' );
