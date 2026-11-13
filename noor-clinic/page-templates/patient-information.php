<?php
/**
 * Template Name: Patient Information
 *
 * Page content (how to prepare, what to bring, arrival, payment) followed by the general FAQs.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$noor_faqs = function_exists( 'noor_get_faqs' ) ? noor_get_faqs() : array();
	$noor_faqs = array_values(
		array_filter(
			$noor_faqs,
			function ( $faq ) {
				return ! absint( get_post_meta( $faq->ID, '_noor_faq_service', true ) );
			}
		)
	);
	noor_page_hero( get_the_title(), __( 'How to prepare for your visit, what to bring, and answers to common questions.', 'noor-clinic-theme' ) );
	?>
	<section class="section">
		<div class="container">
			<div class="content entry-content">
				<?php
				if ( '' === trim( get_the_content() ) ) {
					noor_preview_note( __( 'Add clinic-approved visit instructions here: how to prepare, what to bring, arrival guidance and payment information.', 'noor-clinic-theme' ) );
				}
				the_content();
				?>
			</div>
		</div>
	</section>
	<?php if ( $noor_faqs ) : ?>
		<section class="section section--pale" aria-labelledby="pi-faqs-title">
			<div class="container">
				<div class="content">
					<h2 id="pi-faqs-title"><?php esc_html_e( 'Common questions', 'noor-clinic-theme' ); ?></h2>
					<?php noor_faq_list( $noor_faqs, false ); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
