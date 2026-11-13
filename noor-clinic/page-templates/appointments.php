<?php
/**
 * Template Name: Appointments
 *
 * Appointment request form, what happens next, and phone or WhatsApp alternatives.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$noor_whatsapp = function_exists( 'noor_clinic_whatsapp_url' ) ? noor_clinic_whatsapp_url() : '';
	noor_page_hero( get_the_title(), __( 'Send a request and reception will contact you to confirm availability. Your appointment is booked once the clinic confirms it.', 'noor-clinic-theme' ) );
	?>
	<section class="section">
		<div class="container layout-side">
			<div>
				<?php if ( '' !== trim( get_the_content() ) ) : ?>
					<div class="entry-content block"><?php the_content(); ?></div>
				<?php endif; ?>
				<?php echo noor_form( 'page' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<aside class="side-card" aria-labelledby="alt-title">
				<h2 id="alt-title"><?php esc_html_e( 'Prefer to talk to us?', 'noor-clinic-theme' ); ?></h2>
				<?php if ( noor_opt( 'phone' ) ) : ?>
					<p class="muted"><?php esc_html_e( 'Reception can take your request by phone during clinic hours.', 'noor-clinic-theme' ); ?></p>
					<a class="btn btn--outline" href="<?php echo esc_url( noor_clinic_tel_href() ); ?>" data-noor-action="call"><?php echo noor_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( noor_opt( 'phone' ) ); ?></a>
				<?php else : ?>
					<p><?php echo noor_tbc( __( 'Reception phone', 'noor-clinic-theme' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
				<?php if ( $noor_whatsapp ) : ?>
					<a class="btn btn--outline" href="<?php echo esc_url( $noor_whatsapp ); ?>" rel="noopener" data-noor-action="whatsapp"><?php echo noor_icon( 'chat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'WhatsApp the clinic', 'noor-clinic-theme' ); ?></a>
				<?php endif; ?>
				<p class="muted" style="font-size:14px;margin:16px 0 0"><?php esc_html_e( 'For a medical emergency, go to the nearest emergency department. Do not use this form.', 'noor-clinic-theme' ); ?></p>
			</aside>
		</div>
	</section>

	<section class="section section--pale" aria-labelledby="next-title">
		<div class="container">
			<div class="section-head"><h2 id="next-title"><?php esc_html_e( 'What happens after you send a request', 'noor-clinic-theme' ); ?></h2></div>
			<?php get_template_part( 'template-parts/steps', null, array( 'light' => true ) ); ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
