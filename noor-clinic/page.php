<?php
/**
 * Standard page: About, Privacy Policy and any other page.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	noor_page_hero( get_the_title() );
	?>
	<section class="section">
		<div class="container">
			<div class="content entry-content">
				<?php
				if ( '' === trim( get_the_content() ) ) {
					noor_preview_note( __( 'This page has no content yet. Edit the page to add clinic-approved text.', 'noor-clinic-theme' ) );
				}
				the_content();
				?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
