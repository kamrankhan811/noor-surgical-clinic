<?php
/**
 * Services, grouped by specialty when specialties are in use.
 */

defined( 'ABSPATH' ) || exit;

get_header();
noor_page_hero( __( 'Services', 'noor-clinic-theme' ), __( 'Check whether the clinic offers the care you need. Each service page explains what to expect and which doctors to see.', 'noor-clinic-theme' ) );

$noor_groups  = array();
$noor_general = array();
while ( have_posts() ) {
	the_post();
	$noor_post_terms = get_the_terms( get_the_ID(), 'noor_specialty' );
	if ( $noor_post_terms && ! is_wp_error( $noor_post_terms ) ) {
		$noor_groups[ $noor_post_terms[0]->name ][] = get_post();
	} else {
		$noor_general[] = get_post();
	}
}
ksort( $noor_groups );
if ( $noor_general ) {
	$noor_groups[ $noor_groups ? __( 'Other services', 'noor-clinic-theme' ) : '' ] = $noor_general;
}
?>
<section class="section section--pale">
	<div class="container">
		<?php if ( ! $noor_groups ) : ?>
			<p><?php esc_html_e( 'Service details will appear here soon. Please call the clinic to ask about a service.', 'noor-clinic-theme' ); ?></p>
		<?php endif; ?>
		<?php foreach ( $noor_groups as $noor_group => $noor_items ) : ?>
			<div class="block">
				<?php if ( $noor_group ) : ?>
					<h2><?php echo esc_html( $noor_group ); ?></h2>
				<?php endif; ?>
				<div class="grid grid--3">
					<?php
					foreach ( $noor_items as $post ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						setup_postdata( $post );
						get_template_part( 'template-parts/card', 'service' );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
<?php
get_footer();
