<?php
/**
 * Service detail.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$noor_id      = get_the_ID();
	$noor_who     = get_post_meta( $noor_id, '_noor_who', true );
	$noor_expect  = get_post_meta( $noor_id, '_noor_expect', true );
	$noor_doctors = function_exists( 'noor_get_service_doctor_ids' ) ? noor_get_service_doctor_ids( $noor_id ) : array();
	$noor_faqs    = function_exists( 'noor_get_faqs' ) ? noor_get_faqs( array( 'service' => $noor_id ) ) : array();
	noor_page_hero( get_the_title(), has_excerpt() ? get_the_excerpt() : '' );
	?>
	<section class="section">
		<div class="container layout-side">
			<div>
				<div class="block">
					<h2><?php esc_html_e( 'What this service covers', 'noor-clinic-theme' ); ?></h2>
					<div class="entry-content">
						<?php
						if ( '' === trim( get_the_content() ) ) {
							noor_preview_note( __( 'Add the clinic-approved description in the editor.', 'noor-clinic-theme' ) );
						}
						the_content();
						?>
					</div>
				</div>
				<?php if ( $noor_who ) : ?>
					<div class="block">
						<h2><?php esc_html_e( 'Who can book a consultation', 'noor-clinic-theme' ); ?></h2>
						<?php echo wp_kses_post( wpautop( esc_html( $noor_who ) ) ); ?>
					</div>
				<?php endif; ?>
				<?php if ( $noor_expect ) : ?>
					<div class="block">
						<h2><?php esc_html_e( 'What to expect', 'noor-clinic-theme' ); ?></h2>
						<?php echo wp_kses_post( wpautop( esc_html( $noor_expect ) ) ); ?>
					</div>
				<?php endif; ?>
				<?php if ( $noor_faqs ) : ?>
					<div class="block">
						<h2><?php esc_html_e( 'Common questions', 'noor-clinic-theme' ); ?></h2>
						<?php noor_faq_list( $noor_faqs, false ); ?>
					</div>
				<?php endif; ?>
			</div>

			<aside class="side-card" aria-labelledby="book-title">
				<h2 id="book-title"><?php esc_html_e( 'Request a consultation', 'noor-clinic-theme' ); ?></h2>
				<p class="muted"><?php esc_html_e( 'Send a request and reception will contact you to confirm availability.', 'noor-clinic-theme' ); ?></p>
				<a class="btn btn--cta" href="<?php echo esc_url( noor_appointment_url( array( 'service' => $noor_id ) ) ); ?>" data-noor-action="request"><?php esc_html_e( 'Request an Appointment', 'noor-clinic-theme' ); ?></a>
				<?php if ( noor_opt( 'phone' ) ) : ?>
					<a class="btn btn--outline" href="<?php echo esc_url( noor_clinic_tel_href() ); ?>" data-noor-action="call"><?php esc_html_e( 'Call the Clinic', 'noor-clinic-theme' ); ?></a>
				<?php endif; ?>
			</aside>
		</div>
	</section>

	<?php if ( $noor_doctors ) : ?>
		<section class="section section--pale" aria-labelledby="service-doctors-title">
			<div class="container">
				<div class="section-head">
					<h2 id="service-doctors-title"><?php esc_html_e( 'Doctors for this service', 'noor-clinic-theme' ); ?></h2>
				</div>
				<div class="grid grid--4">
					<?php
					foreach ( $noor_doctors as $noor_doctor_id ) {
						$post = get_post( $noor_doctor_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						setup_postdata( $post );
						get_template_part( 'template-parts/card', 'doctor' );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
