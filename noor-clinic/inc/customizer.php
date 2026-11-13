<?php
/**
 * Customizer: homepage text, images, section switches and the appointment button colour.
 * Appearance > Customize > Noor Clinic.
 */

defined( 'ABSPATH' ) || exit;

function noor_home_defaults() {
	return array(
		'noor_hero_heading'  => __( 'Plan Your Visit to Noor Surgical Clinic', 'noor-clinic-theme' ),
		'noor_hero_text'     => __( 'Find the service you need, choose a doctor, and send an appointment request. Our reception team will contact you to confirm a time.', 'noor-clinic-theme' ),
		'noor_about_heading' => __( 'About Noor Surgical Clinic', 'noor-clinic-theme' ),
		'noor_about_text'    => '',
		'noor_about_points'  => '',
		'noor_call_text'     => __( 'Not sure which doctor to see? Call reception and we will guide you.', 'noor-clinic-theme' ),
	);
}

function noor_home_sections() {
	return array(
		'request'  => __( 'Appointment form card', 'noor-clinic-theme' ),
		'about'    => __( 'About', 'noor-clinic-theme' ),
		'services' => __( 'Services', 'noor-clinic-theme' ),
		'call'     => __( 'Call band', 'noor-clinic-theme' ),
		'doctors'  => __( 'Doctors', 'noor-clinic-theme' ),
		'steps'    => __( 'How appointments work', 'noor-clinic-theme' ),
		'faqs'     => __( 'Patient questions', 'noor-clinic-theme' ),
		'articles' => __( 'Health articles', 'noor-clinic-theme' ),
	);
}

/**
 * Read a homepage text setting with its default.
 */
function noor_mod( $key ) {
	$defaults = noor_home_defaults();
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

function noor_show_section( $key ) {
	return (bool) get_theme_mod( 'noor_show_' . $key, true );
}

function noor_sanitize_checkbox( $value ) {
	return (bool) $value;
}

function noor_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'noor_panel',
		array(
			'title'    => __( 'Noor Clinic', 'noor-clinic-theme' ),
			'priority' => 20,
		)
	);

	$wp_customize->add_section(
		'noor_hero',
		array(
			'title' => __( 'Homepage: hero', 'noor-clinic-theme' ),
			'panel' => 'noor_panel',
		)
	);
	$wp_customize->add_section(
		'noor_about',
		array(
			'title' => __( 'Homepage: about', 'noor-clinic-theme' ),
			'panel' => 'noor_panel',
		)
	);
	$wp_customize->add_section(
		'noor_sections',
		array(
			'title'       => __( 'Homepage: sections', 'noor-clinic-theme' ),
			'description' => __( 'Switch homepage sections on or off. A section with no content is hidden from the public automatically.', 'noor-clinic-theme' ),
			'panel'       => 'noor_panel',
		)
	);
	$wp_customize->add_section(
		'noor_colors',
		array(
			'title' => __( 'Button colour', 'noor-clinic-theme' ),
			'panel' => 'noor_panel',
		)
	);

	$text_fields = array(
		'noor_hero_heading'  => array( 'noor_hero', __( 'Heading', 'noor-clinic-theme' ), 'text' ),
		'noor_hero_text'     => array( 'noor_hero', __( 'Introduction', 'noor-clinic-theme' ), 'textarea' ),
		'noor_about_heading' => array( 'noor_about', __( 'Heading', 'noor-clinic-theme' ), 'text' ),
		'noor_about_text'    => array( 'noor_about', __( 'Introduction (clinic approved)', 'noor-clinic-theme' ), 'textarea' ),
		'noor_about_points'  => array( 'noor_about', __( 'Confirmed facilities, one per line', 'noor-clinic-theme' ), 'textarea' ),
		'noor_call_text'     => array( 'noor_sections', __( 'Call band text', 'noor-clinic-theme' ), 'text' ),
	);
	$defaults    = noor_home_defaults();
	foreach ( $text_fields as $key => $field ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'textarea' === $field[2] ? 'sanitize_textarea_field' : 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'section' => $field[0],
				'label'   => $field[1],
				'type'    => $field[2],
			)
		);
	}

	foreach ( array( 'noor_hero_image' => array( 'noor_hero', __( 'Hero photo (clinic or doctor)', 'noor-clinic-theme' ) ), 'noor_about_image' => array( 'noor_about', __( 'About photo', 'noor-clinic-theme' ) ) ) as $key => $field ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				$key,
				array(
					'section'   => $field[0],
					'label'     => $field[1],
					'mime_type' => 'image',
				)
			)
		);
	}

	foreach ( noor_home_sections() as $key => $label ) {
		$wp_customize->add_setting(
			'noor_show_' . $key,
			array(
				'default'           => true,
				'sanitize_callback' => 'noor_sanitize_checkbox',
			)
		);
		$wp_customize->add_control(
			'noor_show_' . $key,
			array(
				'section' => 'noor_sections',
				'label'   => $label,
				'type'    => 'checkbox',
			)
		);
	}

	$wp_customize->add_setting(
		'noor_cta_color',
		array(
			'default'           => '#1857c8',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'noor_cta_color',
			array(
				'section'     => 'noor_colors',
				'label'       => __( 'Appointment button colour', 'noor-clinic-theme' ),
				'description' => __( 'Keep enough contrast with white text. The default blue passes WCAG AA.', 'noor-clinic-theme' ),
			)
		)
	);
}
add_action( 'customize_register', 'noor_customize_register' );
