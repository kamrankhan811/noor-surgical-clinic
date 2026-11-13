<?php
/**
 * Template helpers.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read a clinic setting from the companion plugin. Returns the default when the plugin is off.
 */
function noor_opt( $key, $default = '' ) {
	return function_exists( 'noor_clinic' ) ? noor_clinic( $key, $default ) : $default;
}

/**
 * True for signed-in staff who can edit content. They see "to be confirmed" markers
 * and placeholders; the public never does.
 */
function noor_is_preview() {
	return current_user_can( 'edit_posts' );
}

/**
 * Marker for a missing detail, visible to editors only.
 */
function noor_tbc( $label ) {
	return noor_is_preview() ? '<span class="tbc">' . esc_html( $label ) . ' ' . esc_html__( 'to be confirmed', 'noor-clinic-theme' ) . '</span>' : '';
}

function noor_preview_note( $text ) {
	if ( noor_is_preview() ) {
		echo '<p class="preview-note">' . esc_html( $text ) . '</p>';
	}
}

/**
 * Inline stroke icons. Decorative, so hidden from screen readers.
 */
function noor_icon( $name, $class = 'icon' ) {
	$paths = array(
		'pin'    => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'phone'  => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'clock'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'check'  => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.5 2.5L16 9.5"/>',
		'cross'  => '<path d="M9 4h6v5h5v6h-5v5H9v-5H4V9h5z"/>',
		'chat'   => '<path d="M4 5h16v11H9l-5 4z"/>',
		'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
		'menu'   => '<path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h16"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="' . esc_attr( $class ) . '" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $paths[ $name ] . '</svg>';
}

/**
 * Address of a standard page by slug.
 */
function noor_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Address of the appointment form, optionally with a doctor or service preselected.
 */
function noor_appointment_url( $args = array() ) {
	$url = noor_page_url( 'appointments' );
	$args = array_filter( array_map( 'absint', $args ) );
	return ( $args ? add_query_arg( $args, $url ) : $url ) . '#appointment-form';
}

function noor_articles_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/' );
}

/**
 * The form itself, or a plain message when the plugin is off.
 */
function noor_form( $layout = 'page' ) {
	if ( function_exists( 'noor_appointment_form' ) ) {
		return noor_appointment_form( array( 'layout' => $layout ) );
	}
	return noor_is_preview() ? '<p class="preview-note">' . esc_html__( 'Activate the Noor Clinic Core plugin to show the appointment form.', 'noor-clinic-theme' ) . '</p>' : '';
}

/**
 * Clinic hours list. Returns an empty string when no hours are set (editors see a marker).
 */
function noor_hours_list() {
	$rows = function_exists( 'noor_clinic_hours' ) ? noor_clinic_hours() : array();
	if ( ! $rows ) {
		return noor_is_preview() ? '<p>' . noor_tbc( __( 'Clinic hours', 'noor-clinic-theme' ) ) . '</p>' : '';
	}
	$html = '<ul class="hours-list">';
	foreach ( $rows as $row ) {
		$html .= '<li><span>' . esc_html( $row[0] ) . '</span><span>' . esc_html( $row[1] ) . '</span></li>';
	}
	return $html . '</ul>';
}

/**
 * First line of the clinic hours, for the compact header block.
 */
function noor_hours_summary() {
	$rows = function_exists( 'noor_clinic_hours' ) ? noor_clinic_hours() : array();
	if ( ! $rows ) {
		return '';
	}
	return trim( $rows[0][0] . ': ' . $rows[0][1], ': ' );
}

function noor_specialty_names( $post_id ) {
	$terms = get_the_terms( $post_id, 'noor_specialty' );
	return ( $terms && ! is_wp_error( $terms ) ) ? implode( ', ', wp_list_pluck( $terms, 'name' ) ) : '';
}

/**
 * Breadcrumb trail as rows of array( label, url ). The last row has an empty url.
 */
function noor_breadcrumb_items() {
	$items = array( array( __( 'Home', 'noor-clinic-theme' ), home_url( '/' ) ) );

	if ( is_singular( 'noor_doctor' ) || is_post_type_archive( 'noor_doctor' ) ) {
		$items[] = array( __( 'Doctors', 'noor-clinic-theme' ), is_singular() ? get_post_type_archive_link( 'noor_doctor' ) : '' );
	} elseif ( is_singular( 'noor_service' ) || is_post_type_archive( 'noor_service' ) ) {
		$items[] = array( __( 'Services', 'noor-clinic-theme' ), is_singular() ? get_post_type_archive_link( 'noor_service' ) : '' );
	} elseif ( is_tax( 'noor_specialty' ) ) {
		$items[] = array( __( 'Doctors', 'noor-clinic-theme' ), get_post_type_archive_link( 'noor_doctor' ) );
		$items[] = array( single_term_title( '', false ), '' );
	} elseif ( is_singular( 'post' ) || is_category() || is_tag() || is_home() ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		$items[] = array( $blog_id ? get_the_title( $blog_id ) : __( 'Health Articles', 'noor-clinic-theme' ), is_home() ? '' : noor_articles_url() );
		if ( is_category() || is_tag() ) {
			$items[] = array( single_term_title( '', false ), '' );
		}
	} elseif ( is_search() ) {
		$items[] = array( __( 'Search', 'noor-clinic-theme' ), '' );
	} elseif ( is_404() ) {
		$items[] = array( __( 'Page not found', 'noor-clinic-theme' ), '' );
	}

	if ( is_singular() && ! is_front_page() ) {
		$post = get_queried_object();
		if ( 'page' === $post->post_type && $post->post_parent ) {
			foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor ) {
				$items[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
			}
		}
		$items[] = array( get_the_title( $post ), '' );
	}
	return $items;
}

function noor_breadcrumbs() {
	$items = noor_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'noor-clinic-theme' ) . '"><ol>';
	foreach ( $items as $item ) {
		echo '<li>' . ( $item[1] ? '<a href="' . esc_url( $item[1] ) . '">' . esc_html( $item[0] ) . '</a>' : '<span aria-current="page">' . esc_html( $item[0] ) . '</span>' ) . '</li>';
	}
	echo '</ol></nav>';
}

/**
 * Navy title band used at the top of inner pages.
 */
function noor_page_hero( $title, $intro = '' ) {
	echo '<header class="page-hero"><div class="container">';
	noor_breadcrumbs();
	echo '<h1>' . esc_html( $title ) . '</h1>';
	if ( $intro ) {
		echo '<p>' . esc_html( $intro ) . '</p>';
	}
	echo '</div></header>';
}

/**
 * Fallback menus used until menus are assigned in Appearance > Menus.
 */
function noor_fallback_menu( $location ) {
	$links = array(
		'primary' => array(
			__( 'Services', 'noor-clinic-theme' )     => home_url( '/services/' ),
			__( 'Doctors', 'noor-clinic-theme' )      => home_url( '/doctors/' ),
			__( 'About', 'noor-clinic-theme' )        => noor_page_url( 'about' ),
			__( 'Appointments', 'noor-clinic-theme' ) => noor_page_url( 'appointments' ),
		),
		'utility' => array(
			__( 'Patient Information', 'noor-clinic-theme' ) => noor_page_url( 'patient-information' ),
			__( 'Health Articles', 'noor-clinic-theme' )     => noor_articles_url(),
			__( 'Contact', 'noor-clinic-theme' )             => noor_page_url( 'contact' ),
		),
		'footer'  => array(
			__( 'About', 'noor-clinic-theme' )               => noor_page_url( 'about' ),
			__( 'Services', 'noor-clinic-theme' )            => home_url( '/services/' ),
			__( 'Doctors', 'noor-clinic-theme' )             => home_url( '/doctors/' ),
			__( 'Patient Information', 'noor-clinic-theme' ) => noor_page_url( 'patient-information' ),
			__( 'Contact', 'noor-clinic-theme' )             => noor_page_url( 'contact' ),
		),
	);
	echo '<ul>';
	foreach ( $links[ $location ] as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

function noor_menu( $location ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => false,
				'items_wrap'     => '<ul>%3$s</ul>',
			)
		);
	} else {
		noor_fallback_menu( $location );
	}
}

/**
 * FAQ accordion from an array of FAQ posts. Native details/summary: keyboard accessible without script.
 */
function noor_faq_list( $faqs, $open_first = true ) {
	if ( ! $faqs ) {
		return;
	}
	echo '<div class="faq-list">';
	foreach ( $faqs as $index => $faq ) {
		echo '<details class="faq"' . ( $open_first && 0 === $index ? ' open' : '' ) . '><summary>' . esc_html( get_the_title( $faq ) ) . '</summary><div class="faq__answer">' . apply_filters( 'the_content', $faq->post_content ) . '</div></details>';
	}
	echo '</div>';
}

/**
 * Lines of a textarea setting as a clean array.
 */
function noor_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
}
