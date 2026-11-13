<?php
/**
 * First-time setup: creates the standard pages, sets the homepage and article address,
 * and builds the menus. It never overwrites a page or menu that already exists.
 */

defined( 'ABSPATH' ) || exit;

function noor_setup_pages() {
	return array(
		'home'                => array( __( 'Home', 'noor-clinic' ), '', '' ),
		'about'               => array( __( 'About', 'noor-clinic' ), '', '' ),
		'appointments'        => array( __( 'Appointments', 'noor-clinic' ), 'page-templates/appointments.php', '' ),
		'patient-information' => array( __( 'Patient Information', 'noor-clinic' ), 'page-templates/patient-information.php', '' ),
		'health-articles'     => array( __( 'Health Articles', 'noor-clinic' ), '', '' ),
		'contact'             => array( __( 'Contact', 'noor-clinic' ), 'page-templates/contact.php', '' ),
		'privacy-policy'      => array( __( 'Privacy Policy', 'noor-clinic' ), '', '' ),
	);
}

function noor_run_setup() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Only an administrator can run setup.', 'noor-clinic' ), 403 );
	}
	check_admin_referer( 'noor_run_setup' );

	$ids = array();
	foreach ( noor_setup_pages() as $slug => $def ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$ids[ $slug ] = $page->ID;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'privacy-policy' === $slug ? 'draft' : 'publish',
				'post_title'   => $def[0],
				'post_name'    => $slug,
				'post_content' => '',
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$ids[ $slug ] = $id;
			if ( $def[1] ) {
				update_post_meta( $id, '_wp_page_template', $def[1] );
			}
		}
	}

	if ( ! empty( $ids['home'] ) && ! empty( $ids['health-articles'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
		update_option( 'page_for_posts', $ids['health-articles'] );
	}
	if ( ! empty( $ids['privacy-policy'] ) && ! get_option( 'wp_page_for_privacy_policy' ) ) {
		update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );
	}

	// Articles live at /health-articles/{slug}/.
	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/health-articles/%postname%/' );

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$menus     = array(
		'primary' => array(
			__( 'Main Menu', 'noor-clinic' ),
			array(
				array( __( 'Services', 'noor-clinic' ), home_url( '/services/' ) ),
				array( __( 'Doctors', 'noor-clinic' ), home_url( '/doctors/' ) ),
				'about',
				'appointments',
			),
		),
		'utility' => array(
			__( 'Patient Links', 'noor-clinic' ),
			array( 'patient-information', 'health-articles', 'contact' ),
		),
		'footer'  => array(
			__( 'Footer Menu', 'noor-clinic' ),
			array(
				'about',
				array( __( 'Services', 'noor-clinic' ), home_url( '/services/' ) ),
				array( __( 'Doctors', 'noor-clinic' ), home_url( '/doctors/' ) ),
				'patient-information',
				'health-articles',
				'contact',
				'privacy-policy',
			),
		),
	);
	foreach ( $menus as $location => $menu ) {
		if ( ! empty( $locations[ $location ] ) || wp_get_nav_menu_object( $menu[0] ) ) {
			continue;
		}
		$menu_id = wp_create_nav_menu( $menu[0] );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		foreach ( $menu[1] as $item ) {
			if ( is_array( $item ) ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'  => $item[0],
						'menu-item-url'    => $item[1],
						'menu-item-type'   => 'custom',
						'menu-item-status' => 'publish',
					)
				);
			} elseif ( ! empty( $ids[ $item ] ) ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-object-id' => $ids[ $item ],
						'menu-item-object'    => 'page',
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					)
				);
			}
		}
		$locations[ $location ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );

	noor_register_content_types();
	flush_rewrite_rules();

	wp_safe_redirect( admin_url( 'admin.php?page=noor-clinic&noor_setup=1' ) );
	exit;
}
add_action( 'admin_post_noor_run_setup', 'noor_run_setup' );
