<?php
/**
 * Plugin Name:       Noor Clinic Core
 * Description:       Doctors, services, FAQs, clinic settings and the appointment request queue for Noor Surgical Clinic. Keeps clinic content independent of the theme.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Noor Surgical Clinic
 * License:           GPL-2.0-or-later
 * Text Domain:       noor-clinic
 */

defined( 'ABSPATH' ) || exit;

define( 'NOOR_CORE_VERSION', '1.0.0' );
define( 'NOOR_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'NOOR_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once NOOR_CORE_DIR . 'includes/roles.php';
require_once NOOR_CORE_DIR . 'includes/settings.php';
require_once NOOR_CORE_DIR . 'includes/post-types.php';
require_once NOOR_CORE_DIR . 'includes/appointments.php';
require_once NOOR_CORE_DIR . 'includes/admin-queue.php';
require_once NOOR_CORE_DIR . 'includes/schema.php';
require_once NOOR_CORE_DIR . 'includes/setup.php';

register_activation_hook( __FILE__, 'noor_core_activate' );
register_deactivation_hook( __FILE__, 'noor_core_deactivate' );

/**
 * Runs once when the plugin is activated.
 */
function noor_core_activate() {
	noor_register_content_types();
	noor_appt_install_table();
	noor_add_roles();
	flush_rewrite_rules();
	if ( ! wp_next_scheduled( 'noor_daily_cleanup' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'noor_daily_cleanup' );
	}
}

/**
 * Deactivation keeps all data. It only stops the scheduled cleanup.
 */
function noor_core_deactivate() {
	wp_clear_scheduled_hook( 'noor_daily_cleanup' );
	flush_rewrite_rules();
}

/**
 * Create or upgrade the appointments table when the plugin version changes.
 */
function noor_core_maybe_upgrade() {
	if ( get_option( 'noor_core_version' ) !== NOOR_CORE_VERSION ) {
		noor_appt_install_table();
		noor_add_roles();
		update_option( 'noor_core_version', NOOR_CORE_VERSION );
	}
}
add_action( 'admin_init', 'noor_core_maybe_upgrade' );
