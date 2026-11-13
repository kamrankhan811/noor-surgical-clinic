<?php
/**
 * Structured data and a basic meta description.
 * Both switch off automatically when Rank Math or Yoast SEO is active, so the site never
 * outputs two competing versions. Only facts that are visible on the page are included.
 */

defined( 'ABSPATH' ) || exit;

function noor_seo_plugin_active() {
	return (bool) apply_filters( 'noor_seo_plugin_active', defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' ) );
}

function noor_meta_description_text() {
	if ( is_front_page() ) {
		$text = get_bloginfo( 'description' );
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$text = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	} elseif ( is_post_type_archive( 'noor_doctor' ) ) {
		$text = sprintf( /* translators: %s: clinic name */ __( 'Doctors at %s: specialties, qualifications and consultation schedules.', 'noor-clinic' ), noor_clinic( 'clinic_name' ) );
	} elseif ( is_post_type_archive( 'noor_service' ) ) {
		$text = sprintf( /* translators: %s: clinic name */ __( 'Services offered at %s, with what to expect and which doctors to see.', 'noor-clinic' ), noor_clinic( 'clinic_name' ) );
	} else {
		$text = '';
	}
	return wp_html_excerpt( trim( preg_replace( '/\s+/', ' ', (string) $text ) ), 155, '…' );
}

function noor_output_head_meta() {
	if ( noor_seo_plugin_active() ) {
		return;
	}
	$description = noor_meta_description_text();
	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	if ( is_singular() && has_post_thumbnail() ) {
		echo '<meta property="og:image" content="' . esc_url( get_the_post_thumbnail_url( null, 'large' ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'noor_output_head_meta', 5 );

function noor_schema_clinic_node() {
	$node = array(
		'@type' => 'MedicalClinic',
		'@id'   => home_url( '/#clinic' ),
		'name'  => noor_clinic( 'clinic_name' ),
		'url'   => home_url( '/' ),
	);
	if ( noor_clinic( 'phone' ) ) {
		$node['telephone'] = noor_clinic( 'phone' );
	}
	if ( noor_clinic( 'address' ) ) {
		$node['address'] = array_filter(
			array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => noor_clinic( 'address' ),
				'addressLocality' => noor_clinic( 'city' ),
			)
		);
	}
	if ( noor_clinic( 'directions_url' ) ) {
		$node['hasMap'] = noor_clinic( 'directions_url' );
	}
	$same_as = array_values( array_filter( array( noor_clinic( 'facebook' ), noor_clinic( 'instagram' ), noor_clinic( 'youtube' ) ) ) );
	if ( $same_as ) {
		$node['sameAs'] = $same_as;
	}
	return $node;
}

function noor_output_schema() {
	if ( noor_seo_plugin_active() ) {
		return;
	}
	$graph = array();

	if ( is_front_page() || is_page_template( 'page-templates/contact.php' ) ) {
		$graph[] = noor_schema_clinic_node();
	}

	if ( is_singular( 'noor_doctor' ) ) {
		$id   = get_queried_object_id();
		$node = array(
			'@type'    => 'Physician',
			'name'     => get_the_title( $id ),
			'url'      => get_permalink( $id ),
			'worksFor' => array( '@id' => home_url( '/#clinic' ) ),
		);
		if ( has_post_thumbnail( $id ) ) {
			$node['image'] = get_the_post_thumbnail_url( $id, 'large' );
		}
		$terms = get_the_terms( $id, 'noor_specialty' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$node['medicalSpecialty'] = wp_list_pluck( $terms, 'name' );
		}
		$graph[] = $node;
	}

	if ( is_singular( 'post' ) ) {
		$id   = get_queried_object_id();
		$node = array(
			'@type'         => 'Article',
			'headline'      => get_the_title( $id ),
			'datePublished' => get_the_date( 'c', $id ),
			'dateModified'  => get_the_modified_date( 'c', $id ),
			'mainEntityOfPage' => get_permalink( $id ),
			'publisher'     => array( '@id' => home_url( '/#clinic' ) ),
		);
		$reviewer = get_post_meta( $id, '_noor_reviewer', true );
		if ( $reviewer ) {
			$node['reviewedBy'] = array(
				'@type' => 'Person',
				'name'  => $reviewer,
			);
		}
		if ( has_post_thumbnail( $id ) ) {
			$node['image'] = get_the_post_thumbnail_url( $id, 'large' );
		}
		$graph[] = $node;
	}

	if ( function_exists( 'noor_breadcrumb_items' ) && ! is_front_page() ) {
		$items = array();
		foreach ( noor_breadcrumb_items() as $index => $crumb ) {
			$item = array(
				'@type'    => 'ListItem',
				'position' => $index + 1,
				'name'     => $crumb[0],
			);
			if ( $crumb[1] ) {
				$item['item'] = $crumb[1];
			}
			$items[] = $item;
		}
		if ( count( $items ) > 1 ) {
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $items,
			);
		}
	}

	if ( $graph ) {
		echo '<script type="application/ld+json">' . wp_json_encode(
			array(
				'@context' => 'https://schema.org',
				'@graph'   => $graph,
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'noor_output_schema', 20 );
