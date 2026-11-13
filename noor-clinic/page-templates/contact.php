<?php
/**
 * Template Name: Contact
 *
 * Optional page content. The verified address, hours, contact channels, directions and map
 * come from Clinic Settings and are shown by the footer block directly below.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	noor_page_hero( get_the_title(), __( 'Find the clinic, check opening hours and choose how to reach us.', 'noor-clinic-theme' ) );
	if ( '' !== trim( get_the_content() ) ) :
		?>
		<section class="section" style="padding-bottom:0">
			<div class="container">
				<div class="content entry-content"><?php the_content(); ?></div>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
