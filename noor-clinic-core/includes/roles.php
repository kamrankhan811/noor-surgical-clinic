<?php
/**
 * Roles: Clinic Editor (site content and clinic settings) and Reception (appointment queue only).
 */

defined( 'ABSPATH' ) || exit;

function noor_add_roles() {
	$editor = get_role( 'editor' );
	$caps   = $editor ? $editor->capabilities : array( 'read' => true );

	$caps['noor_manage_clinic'] = true;
	remove_role( 'noor_clinic_editor' );
	add_role( 'noor_clinic_editor', __( 'Clinic Editor', 'noor-clinic' ), $caps );

	remove_role( 'noor_reception' );
	add_role(
		'noor_reception',
		__( 'Reception', 'noor-clinic' ),
		array(
			'read'                     => true,
			'noor_manage_appointments' => true,
		)
	);

	$admin = get_role( 'administrator' );
	if ( $admin ) {
		$admin->add_cap( 'noor_manage_clinic' );
		$admin->add_cap( 'noor_manage_appointments' );
	}
}

/**
 * Send reception staff straight to the appointment queue after login.
 */
function noor_reception_login_redirect( $redirect_to, $requested, $user ) {
	if ( $user instanceof WP_User && in_array( 'noor_reception', (array) $user->roles, true ) ) {
		return admin_url( 'admin.php?page=noor-appointments' );
	}
	return $redirect_to;
}
add_filter( 'login_redirect', 'noor_reception_login_redirect', 10, 3 );
