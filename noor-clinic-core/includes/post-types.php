<?php
/**
 * Content types: Doctors, Services, FAQs, the Specialty taxonomy, and their edit-screen fields.
 * Doctors and services are linked both ways through the doctor's "_noor_service" meta rows.
 */

defined( 'ABSPATH' ) || exit;

function noor_register_content_types() {
	register_post_type(
		'noor_service',
		array(
			'labels'       => array(
				'name'          => __( 'Services', 'noor-clinic' ),
				'singular_name' => __( 'Service', 'noor-clinic' ),
				'add_new_item'  => __( 'Add New Service', 'noor-clinic' ),
				'edit_item'     => __( 'Edit Service', 'noor-clinic' ),
				'all_items'     => __( 'All Services', 'noor-clinic' ),
			),
			'public'       => true,
			'has_archive'  => 'services',
			'rewrite'      => array(
				'slug'       => 'services',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-heart',
			'menu_position' => 5,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);

	register_post_type(
		'noor_doctor',
		array(
			'labels'       => array(
				'name'          => __( 'Doctors', 'noor-clinic' ),
				'singular_name' => __( 'Doctor', 'noor-clinic' ),
				'add_new_item'  => __( 'Add New Doctor', 'noor-clinic' ),
				'edit_item'     => __( 'Edit Doctor', 'noor-clinic' ),
				'all_items'     => __( 'All Doctors', 'noor-clinic' ),
				'featured_image' => __( 'Doctor photo', 'noor-clinic' ),
				'set_featured_image' => __( 'Set doctor photo', 'noor-clinic' ),
			),
			'public'       => true,
			'has_archive'  => 'doctors',
			'rewrite'      => array(
				'slug'       => 'doctors',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-businessperson',
			'menu_position' => 6,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);

	register_post_type(
		'noor_faq',
		array(
			'labels'              => array(
				'name'          => __( 'FAQs', 'noor-clinic' ),
				'singular_name' => __( 'FAQ', 'noor-clinic' ),
				'add_new_item'  => __( 'Add New FAQ', 'noor-clinic' ),
				'edit_item'     => __( 'Edit FAQ', 'noor-clinic' ),
				'all_items'     => __( 'All FAQs', 'noor-clinic' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_rest'        => true,
			'exclude_from_search' => true,
			'menu_icon'           => 'dashicons-editor-help',
			'menu_position'       => 7,
			'supports'            => array( 'title', 'editor', 'page-attributes' ),
		)
	);

	register_taxonomy(
		'noor_specialty',
		array( 'noor_doctor', 'noor_service' ),
		array(
			'labels'            => array(
				'name'          => __( 'Specialties', 'noor-clinic' ),
				'singular_name' => __( 'Specialty', 'noor-clinic' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'specialty',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'noor_register_content_types' );

/* ---------- Relations ---------- */

/**
 * Published service IDs linked to a doctor.
 */
function noor_get_doctor_service_ids( $doctor_id ) {
	$ids = array_filter( array_map( 'absint', (array) get_post_meta( $doctor_id, '_noor_service', false ) ) );
	return array_values(
		array_filter(
			$ids,
			function ( $id ) {
				return 'publish' === get_post_status( $id );
			}
		)
	);
}

/**
 * Published doctor IDs linked to a service.
 */
function noor_get_service_doctor_ids( $service_id ) {
	return get_posts(
		array(
			'post_type'      => 'noor_doctor',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
			'meta_query'     => array(
				array(
					'key'   => '_noor_service',
					'value' => (string) absint( $service_id ),
				),
			),
		)
	);
}

/**
 * A doctor's consultation schedule as rows of array( day, time ).
 */
function noor_get_doctor_schedule( $doctor_id ) {
	$rows = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) get_post_meta( $doctor_id, '_noor_schedule', true ) ) as $line ) {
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
 * FAQs. Pass a service ID for that service's questions, 0 for general ones.
 */
function noor_get_faqs( $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'service' => 0,
			'home'    => false,
			'limit'   => -1,
		)
	);
	$query = array(
		'post_type'      => 'noor_faq',
		'post_status'    => 'publish',
		'posts_per_page' => (int) $args['limit'],
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	);
	if ( $args['home'] ) {
		$query['meta_query'] = array(
			array(
				'key'   => '_noor_faq_home',
				'value' => '1',
			),
		);
	} elseif ( $args['service'] ) {
		$query['meta_query'] = array(
			array(
				'key'   => '_noor_faq_service',
				'value' => (string) absint( $args['service'] ),
			),
		);
	}
	return get_posts( $query );
}

/* ---------- Edit-screen fields ---------- */

function noor_add_meta_boxes() {
	add_meta_box( 'noor_doctor_details', __( 'Doctor details', 'noor-clinic' ), 'noor_doctor_meta_box', 'noor_doctor', 'normal', 'high' );
	add_meta_box( 'noor_service_details', __( 'Service details', 'noor-clinic' ), 'noor_service_meta_box', 'noor_service', 'normal', 'high' );
	add_meta_box( 'noor_faq_details', __( 'Where this question appears', 'noor-clinic' ), 'noor_faq_meta_box', 'noor_faq', 'side' );
	add_meta_box( 'noor_article_review', __( 'Clinical review', 'noor-clinic' ), 'noor_article_meta_box', 'post', 'side' );
}
add_action( 'add_meta_boxes', 'noor_add_meta_boxes' );

function noor_field_row( $label, $html, $help = '' ) {
	echo '<p style="margin:14px 0 4px"><strong>' . esc_html( $label ) . '</strong></p>';
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts by the callers below.
	if ( $help ) {
		echo '<p class="description">' . esc_html( $help ) . '</p>';
	}
}

function noor_post_checklist( $name, $post_type, $selected ) {
	$items = get_posts(
		array(
			'post_type'      => $post_type,
			'post_status'    => array( 'publish', 'draft', 'pending', 'future' ),
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	if ( ! $items ) {
		return '<p><em>' . esc_html__( 'None added yet.', 'noor-clinic' ) . '</em></p>';
	}
	$html = '<div style="max-height:180px;overflow:auto;border:1px solid #dcdcde;padding:8px 12px">';
	foreach ( $items as $item ) {
		$html .= sprintf(
			'<label style="display:block;margin:4px 0"><input type="checkbox" name="%1$s[]" value="%2$d" %3$s> %4$s</label>',
			esc_attr( $name ),
			$item->ID,
			checked( in_array( $item->ID, $selected, true ), true, false ),
			esc_html( get_the_title( $item ) )
		);
	}
	return $html . '</div>';
}

function noor_doctor_meta_box( $post ) {
	wp_nonce_field( 'noor_save_meta', 'noor_meta_nonce' );
	echo '<p>' . esc_html__( 'The title is the doctor\'s name, the main editor holds the approved biography, and the featured image is the doctor\'s photo.', 'noor-clinic' ) . '</p>';
	noor_field_row(
		__( 'Qualifications', 'noor-clinic' ),
		'<input type="text" class="widefat" name="noor_qualifications" value="' . esc_attr( get_post_meta( $post->ID, '_noor_qualifications', true ) ) . '">',
		__( 'For example: MBBS, FCPS (Surgery).', 'noor-clinic' )
	);
	noor_field_row(
		__( 'Practice location', 'noor-clinic' ),
		'<input type="text" class="widefat" name="noor_location" value="' . esc_attr( get_post_meta( $post->ID, '_noor_location', true ) ) . '">'
	);
	noor_field_row(
		__( 'Consultation schedule', 'noor-clinic' ),
		'<textarea class="widefat" rows="4" name="noor_schedule">' . esc_textarea( get_post_meta( $post->ID, '_noor_schedule', true ) ) . '</textarea>',
		__( 'One line per row, in the form: Monday | 5:00 pm to 8:00 pm', 'noor-clinic' )
	);
	$selected = array_map( 'absint', (array) get_post_meta( $post->ID, '_noor_service', false ) );
	noor_field_row( __( 'Services this doctor provides', 'noor-clinic' ), noor_post_checklist( 'noor_services', 'noor_service', $selected ) );
}

function noor_service_meta_box( $post ) {
	wp_nonce_field( 'noor_save_meta', 'noor_meta_nonce' );
	echo '<p>' . esc_html__( 'The main editor describes what the service covers. The excerpt is the short card text.', 'noor-clinic' ) . '</p>';
	noor_field_row(
		__( 'Who can book a consultation', 'noor-clinic' ),
		'<textarea class="widefat" rows="3" name="noor_who">' . esc_textarea( get_post_meta( $post->ID, '_noor_who', true ) ) . '</textarea>'
	);
	noor_field_row(
		__( 'What to expect', 'noor-clinic' ),
		'<textarea class="widefat" rows="4" name="noor_expect">' . esc_textarea( get_post_meta( $post->ID, '_noor_expect', true ) ) . '</textarea>'
	);
	$selected = array_map( 'absint', noor_get_service_doctor_ids_any_status( $post->ID ) );
	noor_field_row( __( 'Doctors who provide this service', 'noor-clinic' ), noor_post_checklist( 'noor_doctors', 'noor_doctor', $selected ) );
}

function noor_get_service_doctor_ids_any_status( $service_id ) {
	return get_posts(
		array(
			'post_type'      => 'noor_doctor',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'   => '_noor_service',
					'value' => (string) absint( $service_id ),
				),
			),
		)
	);
}

function noor_faq_meta_box( $post ) {
	wp_nonce_field( 'noor_save_meta', 'noor_meta_nonce' );
	echo '<p>' . esc_html__( 'The title is the question and the editor holds the answer.', 'noor-clinic' ) . '</p>';
	printf(
		'<p><label><input type="checkbox" name="noor_faq_home" value="1" %s> %s</label></p>',
		checked( get_post_meta( $post->ID, '_noor_faq_home', true ), '1', false ),
		esc_html__( 'Show on the homepage', 'noor-clinic' )
	);
	$current  = absint( get_post_meta( $post->ID, '_noor_faq_service', true ) );
	$services = get_posts(
		array(
			'post_type'      => 'noor_service',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	echo '<p><label for="noor_faq_service"><strong>' . esc_html__( 'Related service', 'noor-clinic' ) . '</strong></label><br>';
	echo '<select name="noor_faq_service" id="noor_faq_service" class="widefat"><option value="0">' . esc_html__( 'General (Patient Information page)', 'noor-clinic' ) . '</option>';
	foreach ( $services as $service ) {
		printf( '<option value="%d" %s>%s</option>', $service->ID, selected( $current, $service->ID, false ), esc_html( get_the_title( $service ) ) );
	}
	echo '</select></p>';
}

function noor_article_meta_box( $post ) {
	wp_nonce_field( 'noor_save_meta', 'noor_meta_nonce' );
	printf(
		'<p><label for="noor_reviewer"><strong>%s</strong></label><br><input type="text" class="widefat" id="noor_reviewer" name="noor_reviewer" value="%s"></p>',
		esc_html__( 'Reviewed by', 'noor-clinic' ),
		esc_attr( get_post_meta( $post->ID, '_noor_reviewer', true ) )
	);
	printf(
		'<p><label for="noor_review_date"><strong>%s</strong></label><br><input type="date" class="widefat" id="noor_review_date" name="noor_review_date" value="%s"></p>',
		esc_html__( 'Review date', 'noor-clinic' ),
		esc_attr( get_post_meta( $post->ID, '_noor_review_date', true ) )
	);
	printf(
		'<p><label for="noor_references"><strong>%s</strong></label><br><textarea class="widefat" rows="4" id="noor_references" name="noor_references">%s</textarea><span class="description">%s</span></p>',
		esc_html__( 'References', 'noor-clinic' ),
		esc_textarea( get_post_meta( $post->ID, '_noor_references', true ) ),
		esc_html__( 'One reference per line.', 'noor-clinic' )
	);
}

function noor_save_meta( $post_id, $post ) {
	if ( ! isset( $_POST['noor_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['noor_meta_nonce'] ), 'noor_save_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text = function ( $field ) {
		return isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	};
	$area = function ( $field ) {
		return isset( $_POST[ $field ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $field ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	};
	$ids  = function ( $field ) {
		return isset( $_POST[ $field ] ) ? array_filter( array_map( 'absint', (array) wp_unslash( $_POST[ $field ] ) ) ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	};

	switch ( $post->post_type ) {
		case 'noor_doctor':
			update_post_meta( $post_id, '_noor_qualifications', $text( 'noor_qualifications' ) );
			update_post_meta( $post_id, '_noor_location', $text( 'noor_location' ) );
			update_post_meta( $post_id, '_noor_schedule', $area( 'noor_schedule' ) );
			delete_post_meta( $post_id, '_noor_service' );
			foreach ( $ids( 'noor_services' ) as $service_id ) {
				add_post_meta( $post_id, '_noor_service', (string) $service_id );
			}
			break;

		case 'noor_service':
			update_post_meta( $post_id, '_noor_who', $area( 'noor_who' ) );
			update_post_meta( $post_id, '_noor_expect', $area( 'noor_expect' ) );
			$wanted  = $ids( 'noor_doctors' );
			$current = array_map( 'absint', noor_get_service_doctor_ids_any_status( $post_id ) );
			foreach ( array_diff( $current, $wanted ) as $doctor_id ) {
				delete_post_meta( $doctor_id, '_noor_service', (string) $post_id );
			}
			foreach ( array_diff( $wanted, $current ) as $doctor_id ) {
				if ( 'noor_doctor' === get_post_type( $doctor_id ) ) {
					add_post_meta( $doctor_id, '_noor_service', (string) $post_id );
				}
			}
			break;

		case 'noor_faq':
			update_post_meta( $post_id, '_noor_faq_home', isset( $_POST['noor_faq_home'] ) ? '1' : '0' );
			update_post_meta( $post_id, '_noor_faq_service', (string) absint( $text( 'noor_faq_service' ) ) );
			break;

		case 'post':
			update_post_meta( $post_id, '_noor_reviewer', $text( 'noor_reviewer' ) );
			$date = $text( 'noor_review_date' );
			update_post_meta( $post_id, '_noor_review_date', preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ? $date : '' );
			update_post_meta( $post_id, '_noor_references', $area( 'noor_references' ) );
			break;
	}
}
add_action( 'save_post', 'noor_save_meta', 10, 2 );

/**
 * Order the public doctor and service lists by the "Order" field, then by title.
 */
function noor_order_archives( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( array( 'noor_doctor', 'noor_service' ) ) || $query->is_tax( 'noor_specialty' ) ) {
		$query->set( 'orderby', 'menu_order title' );
		$query->set( 'order', 'ASC' );
		$query->set( 'posts_per_page', 60 );
	}
}
add_action( 'pre_get_posts', 'noor_order_archives' );
