<?php
/**
 * Noor Clinic theme functions.
 *
 * The theme handles presentation only. Doctors, services, clinic settings and appointment
 * requests live in the Noor Clinic Core plugin, so they survive a theme change.
 */

defined( 'ABSPATH' ) || exit;

define( 'NOOR_THEME_VERSION', '1.0.0' );

require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/customizer.php';

function noor_theme_setup() {
	load_theme_textdomain( 'noor-clinic-theme', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'noor-card', 720, 405, true );
	add_image_size( 'noor-portrait', 540, 640, true );

	register_nav_menus(
		array(
			'primary' => __( 'Main menu (navy bar)', 'noor-clinic-theme' ),
			'utility' => __( 'Patient links (top bar)', 'noor-clinic-theme' ),
			'footer'  => __( 'Footer menu', 'noor-clinic-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'noor_theme_setup' );

function noor_theme_assets() {
	wp_enqueue_style( 'noor-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'noor-style', get_stylesheet_uri(), array(), NOOR_THEME_VERSION );

	$cta = sanitize_hex_color( get_theme_mod( 'noor_cta_color', '#1857c8' ) );
	if ( $cta && '#1857c8' !== strtolower( $cta ) ) {
		wp_add_inline_style( 'noor-style', ':root{--cta:' . $cta . ';}' );
	}

	wp_enqueue_script( 'noor-site', get_template_directory_uri() . '/assets/js/site.js', array(), NOOR_THEME_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'wp_enqueue_scripts', 'noor_theme_assets' );

function noor_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'noor_resource_hints', 10, 2 );

function noor_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'noor_excerpt_length' );

function noor_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'noor_excerpt_more' );

/**
 * Admin notice when the companion plugin is missing.
 */
function noor_plugin_notice() {
	if ( function_exists( 'noor_clinic' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>' . esc_html__( 'The Noor Clinic theme needs the "Noor Clinic Core" plugin for doctors, services, clinic details and appointment requests. Please install and activate it.', 'noor-clinic-theme' ) . '</p></div>';
}
add_action( 'admin_notices', 'noor_plugin_notice' );

/**
 * Keep staging and preview copies out of search results is handled in Settings > Reading.
 * Here we only make sure the appointment confirmation address is never indexed.
 */
function noor_robots( $robots ) {
	if ( isset( $_GET['appt'] ) || isset( $_GET['doctor'] ) || isset( $_GET['service'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$robots['noindex'] = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'noor_robots' );
