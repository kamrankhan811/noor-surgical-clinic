<?php
/**
 * Clinic Settings: one central place for phone numbers, address, hours and social links.
 * Every template reads these values, so one update reaches all pages.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions: key => array( label, type, help ).
 */
function noor_clinic_fields() {
	return array(
		'contact' => array(
			'title'  => __( 'Clinic and contact', 'noor-clinic' ),
			'fields' => array(
				'clinic_name'      => array( __( 'Clinic name', 'noor-clinic' ), 'text', '' ),
				'city'             => array( __( 'City', 'noor-clinic' ), 'text', '' ),
				'address'          => array( __( 'Complete address', 'noor-clinic' ), 'textarea', '' ),
				'landmark'         => array( __( 'Landmark', 'noor-clinic' ), 'text', __( 'Shown as "Near …".', 'noor-clinic' ) ),
				'phone'            => array( __( 'Reception phone', 'noor-clinic' ), 'text', __( 'Used for all Call buttons.', 'noor-clinic' ) ),
				'whatsapp'         => array( __( 'WhatsApp number', 'noor-clinic' ), 'text', __( 'International format, for example +923001234567.', 'noor-clinic' ) ),
				'whatsapp_staffed' => array( __( 'WhatsApp is a staffed channel', 'noor-clinic' ), 'checkbox', __( 'WhatsApp buttons appear only when this is ticked.', 'noor-clinic' ) ),
				'email'            => array( __( 'Public email', 'noor-clinic' ), 'text', '' ),
			),
		),
		'visit'   => array(
			'title'  => __( 'Hours and directions', 'noor-clinic' ),
			'fields' => array(
				'hours'          => array( __( 'Clinic hours', 'noor-clinic' ), 'textarea', __( 'One line per row, in the form: Monday to Friday | 9:00 am to 5:00 pm', 'noor-clinic' ) ),
				'hours_note'     => array( __( 'Holiday or hours note', 'noor-clinic' ), 'text', '' ),
				'directions_url' => array( __( 'Directions link', 'noor-clinic' ), 'url', __( 'Google Maps link to the clinic pin.', 'noor-clinic' ) ),
				'map_embed_url'  => array( __( 'Map embed URL', 'noor-clinic' ), 'url', __( 'Optional. The src address from Google Maps "Embed a map". The map loads only when a visitor clicks.', 'noor-clinic' ) ),
			),
		),
		'social'  => array(
			'title'  => __( 'Official social profiles', 'noor-clinic' ),
			'fields' => array(
				'facebook'  => array( 'Facebook', 'url', '' ),
				'instagram' => array( 'Instagram', 'url', '' ),
				'youtube'   => array( 'YouTube', 'url', '' ),
			),
		),
		'appts'   => array(
			'title'  => __( 'Appointment requests', 'noor-clinic' ),
			'fields' => array(
				'privacy_ack'    => array( __( 'Privacy acknowledgment wording', 'noor-clinic' ), 'text', __( 'Shown beside the tick box on the form. A link to the Privacy Policy page is added after it.', 'noor-clinic' ) ),
				'notify_email'   => array( __( 'Notification email', 'noor-clinic' ), 'text', __( 'Receives a generic "new request" notice with a link to the queue. No patient details are emailed.', 'noor-clinic' ) ),
				'retention_days' => array( __( 'Delete closed requests after (days)', 'noor-clinic' ), 'number', __( '0 keeps closed requests until deleted manually.', 'noor-clinic' ) ),
			),
		),
	);
}

function noor_clinic_defaults() {
	return array(
		'clinic_name'    => 'Noor Surgical Clinic',
		'privacy_ack'    => __( 'I agree that the clinic may contact me about this request.', 'noor-clinic' ),
		'retention_days' => 0,
	);
}

/**
 * Read one clinic setting.
 */
function noor_clinic( $key, $default = '' ) {
	$opts = wp_parse_args( (array) get_option( 'noor_clinic', array() ), noor_clinic_defaults() );
	return isset( $opts[ $key ] ) && '' !== $opts[ $key ] ? $opts[ $key ] : $default;
}

/**
 * Clinic hours as rows of array( label, hours ).
 */
function noor_clinic_hours() {
	$rows = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) noor_clinic( 'hours' ) ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts  = array_map( 'trim', explode( '|', $line, 2 ) );
		$rows[] = array( $parts[0], isset( $parts[1] ) ? $parts[1] : '' );
	}
	return $rows;
}

/**
 * tel: link for a phone number.
 */
function noor_clinic_tel_href( $phone = null ) {
	$phone = null === $phone ? noor_clinic( 'phone' ) : $phone;
	$clean = preg_replace( '/[^0-9+]/', '', (string) $phone );
	return $clean ? 'tel:' . $clean : '';
}

/**
 * WhatsApp link with a generic greeting, or an empty string when the channel is not staffed.
 */
function noor_clinic_whatsapp_url() {
	if ( ! noor_clinic( 'whatsapp_staffed' ) ) {
		return '';
	}
	$digits = preg_replace( '/[^0-9]/', '', (string) noor_clinic( 'whatsapp' ) );
	if ( ! $digits ) {
		return '';
	}
	$text = sprintf( /* translators: %s: clinic name */ __( 'Hello %s, I would like to request an appointment.', 'noor-clinic' ), noor_clinic( 'clinic_name' ) );
	return 'https://wa.me/' . $digits . '?text=' . rawurlencode( $text );
}

/**
 * Safe Google Maps embed address, or an empty string.
 */
function noor_clinic_map_embed() {
	$url = esc_url_raw( (string) noor_clinic( 'map_embed_url' ) );
	return 0 === strpos( $url, 'https://www.google.com/maps/embed' ) ? $url : '';
}

/* ---------- Admin page ---------- */

function noor_clinic_admin_menu() {
	add_menu_page(
		__( 'Clinic Settings', 'noor-clinic' ),
		__( 'Clinic', 'noor-clinic' ),
		'noor_manage_clinic',
		'noor-clinic',
		'noor_clinic_settings_page',
		'dashicons-plus-alt',
		3
	);
}
add_action( 'admin_menu', 'noor_clinic_admin_menu' );

function noor_clinic_register_setting() {
	register_setting( 'noor_clinic_group', 'noor_clinic', array( 'sanitize_callback' => 'noor_clinic_sanitize' ) );
}
add_action( 'admin_init', 'noor_clinic_register_setting' );

add_filter(
	'option_page_capability_noor_clinic_group',
	function () {
		return 'noor_manage_clinic';
	}
);

function noor_clinic_sanitize( $input ) {
	$input = (array) $input;
	$clean = array();
	foreach ( noor_clinic_fields() as $section ) {
		foreach ( $section['fields'] as $key => $def ) {
			$value = isset( $input[ $key ] ) ? wp_unslash( $input[ $key ] ) : '';
			switch ( $def[1] ) {
				case 'textarea':
					$clean[ $key ] = sanitize_textarea_field( $value );
					break;
				case 'url':
					$clean[ $key ] = esc_url_raw( trim( $value ) );
					break;
				case 'checkbox':
					$clean[ $key ] = $value ? 1 : 0;
					break;
				case 'number':
					$clean[ $key ] = absint( $value );
					break;
				default:
					$clean[ $key ] = sanitize_text_field( $value );
			}
		}
	}
	if ( ! empty( $clean['notify_email'] ) && ! is_email( $clean['notify_email'] ) ) {
		$clean['notify_email'] = '';
	}
	return $clean;
}

function noor_clinic_settings_page() {
	if ( ! current_user_can( 'noor_manage_clinic' ) ) {
		return;
	}
	$opts = wp_parse_args( (array) get_option( 'noor_clinic', array() ), noor_clinic_defaults() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Clinic Settings', 'noor-clinic' ); ?></h1>
		<p><?php esc_html_e( 'These details appear across the whole website. Leave a field empty to hide it on the public site.', 'noor-clinic' ); ?></p>
		<?php settings_errors(); ?>
		<?php if ( isset( $_GET['noor_setup'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'First-time setup finished: pages, menus and permalinks are in place.', 'noor-clinic' ); ?></p></div>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'noor_clinic_group' ); ?>
			<?php foreach ( noor_clinic_fields() as $section ) : ?>
				<h2><?php echo esc_html( $section['title'] ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					foreach ( $section['fields'] as $key => $def ) :
						$id    = 'noor_clinic_' . $key;
						$name  = 'noor_clinic[' . $key . ']';
						$value = isset( $opts[ $key ] ) ? $opts[ $key ] : '';
						?>
						<tr>
							<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $def[0] ); ?></label></th>
							<td>
								<?php if ( 'textarea' === $def[1] ) : ?>
									<textarea class="large-text" rows="4" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
								<?php elseif ( 'checkbox' === $def[1] ) : ?>
									<input type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( $value ); ?>>
								<?php else : ?>
									<input type="<?php echo 'number' === $def[1] ? 'number' : ( 'url' === $def[1] ? 'url' : 'text' ); ?>" class="regular-text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php echo 'number' === $def[1] ? 'min="0"' : ''; ?>>
								<?php endif; ?>
								<?php if ( $def[2] ) : ?>
									<p class="description"><?php echo esc_html( $def[2] ); ?></p>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endforeach; ?>
			<?php submit_button(); ?>
		</form>

		<?php if ( current_user_can( 'manage_options' ) ) : ?>
			<hr>
			<h2><?php esc_html_e( 'First-time setup', 'noor-clinic' ); ?></h2>
			<p><?php esc_html_e( 'Creates the standard pages (Home, About, Appointments, Patient Information, Health Articles, Contact, Privacy Policy), sets the homepage, the article address and the menus. Safe to run again: existing pages are kept.', 'noor-clinic' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="noor_run_setup">
				<?php wp_nonce_field( 'noor_run_setup' ); ?>
				<?php submit_button( __( 'Run first-time setup', 'noor-clinic' ), 'secondary' ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}
