<?php
/**
 * Doctor profile.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$noor_id       = get_the_ID();
	$noor_spec     = noor_specialty_names( $noor_id );
	$noor_qual     = get_post_meta( $noor_id, '_noor_qualifications', true );
	$noor_location = get_post_meta( $noor_id, '_noor_location', true );
	$noor_schedule = function_exists( 'noor_get_doctor_schedule' ) ? noor_get_doctor_schedule( $noor_id ) : array();
	$noor_services = function_exists( 'noor_get_doctor_service_ids' ) ? noor_get_doctor_service_ids( $noor_id ) : array();
	noor_page_hero( get_the_title(), $noor_spec );
	?>
	<section class="section">
		<div class="container layout-side">
			<div>
				<div class="doctor-head block">
					<div class="doctor-head__photo">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php /* translators: %s: doctor name */ the_post_thumbnail( 'noor-portrait', array( 'alt' => sprintf( __( 'Photo of %s', 'noor-clinic-theme' ), get_the_title() ) ) ); ?>
						<?php elseif ( noor_is_preview() ) : ?>
							<div class="ph"><?php esc_html_e( 'Approved doctor photo needed', 'noor-clinic-theme' ); ?></div>
						<?php endif; ?>
					</div>
					<div>
						<dl class="meta-list">
							<?php if ( $noor_spec ) : ?>
								<dt><?php esc_html_e( 'Specialty', 'noor-clinic-theme' ); ?></dt><dd><?php echo esc_html( $noor_spec ); ?></dd>
							<?php endif; ?>
							<?php if ( $noor_qual ) : ?>
								<dt><?php esc_html_e( 'Qualifications', 'noor-clinic-theme' ); ?></dt><dd><?php echo esc_html( $noor_qual ); ?></dd>
							<?php endif; ?>
							<?php if ( $noor_location ) : ?>
								<dt><?php esc_html_e( 'Practice location', 'noor-clinic-theme' ); ?></dt><dd><?php echo esc_html( $noor_location ); ?></dd>
							<?php endif; ?>
						</dl>
						<div class="entry-content">
							<?php the_content(); ?>
						</div>
					</div>
				</div>

				<?php if ( $noor_services ) : ?>
					<div class="block">
						<h2><?php esc_html_e( 'Services', 'noor-clinic-theme' ); ?></h2>
						<ul class="link-list">
							<?php foreach ( $noor_services as $noor_service_id ) : ?>
								<li><a class="chip" href="<?php echo esc_url( get_permalink( $noor_service_id ) ); ?>"><?php echo esc_html( get_the_title( $noor_service_id ) ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>

			<aside class="side-card" aria-labelledby="schedule-title">
				<h2 id="schedule-title"><?php esc_html_e( 'Consultation schedule', 'noor-clinic-theme' ); ?></h2>
				<?php if ( $noor_schedule ) : ?>
					<ul class="hours-list">
						<?php foreach ( $noor_schedule as $noor_row ) : ?>
							<li><span><?php echo esc_html( $noor_row[0] ); ?></span><span><?php echo esc_html( $noor_row[1] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="muted"><?php esc_html_e( 'Please contact reception for this doctor\'s consultation times.', 'noor-clinic-theme' ); ?></p>
				<?php endif; ?>
				<p class="muted" style="font-size:14px;margin:12px 0 0"><?php esc_html_e( 'Times can change. Reception confirms your appointment with you.', 'noor-clinic-theme' ); ?></p>
				<a class="btn btn--cta" href="<?php echo esc_url( noor_appointment_url( array( 'doctor' => $noor_id ) ) ); ?>" data-noor-action="request"><?php esc_html_e( 'Request an Appointment', 'noor-clinic-theme' ); ?></a>
				<?php if ( noor_opt( 'phone' ) ) : ?>
					<a class="btn btn--outline" href="<?php echo esc_url( noor_clinic_tel_href() ); ?>" data-noor-action="call"><?php esc_html_e( 'Call the Clinic', 'noor-clinic-theme' ); ?></a>
				<?php endif; ?>
			</aside>
		</div>
	</section>
	<?php
endwhile;

get_footer();
