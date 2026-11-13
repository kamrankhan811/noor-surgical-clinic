<?php
/**
 * Doctor card. Expects the global post to be a doctor.
 */

defined( 'ABSPATH' ) || exit;

$noor_spec = noor_specialty_names( get_the_ID() );
$noor_qual = get_post_meta( get_the_ID(), '_noor_qualifications', true );
?>
<article class="doctor-card">
	<a class="doctor-card__photo" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'noor-portrait', array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
		<?php elseif ( noor_is_preview() ) : ?>
			<span class="ph"><?php esc_html_e( 'Approved doctor photo needed', 'noor-clinic-theme' ); ?></span>
		<?php endif; ?>
	</a>
	<div>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( $noor_spec ) : ?>
			<p class="doctor-card__spec"><?php echo esc_html( $noor_spec ); ?></p>
		<?php endif; ?>
		<?php if ( $noor_qual ) : ?>
			<p class="doctor-card__qual"><?php echo esc_html( $noor_qual ); ?></p>
		<?php endif; ?>
		<div class="btn-row">
			<a class="btn btn--cta btn--sm" href="<?php echo esc_url( noor_appointment_url( array( 'doctor' => get_the_ID() ) ) ); ?>" data-noor-action="request">
				<?php esc_html_e( 'Request appointment', 'noor-clinic-theme' ); ?>
				<span class="screen-reader-text"><?php /* translators: %s: doctor name */ echo esc_html( sprintf( __( 'with %s', 'noor-clinic-theme' ), get_the_title() ) ); ?></span>
			</a>
			<a class="text-link" href="<?php the_permalink(); ?>">
				<?php esc_html_e( 'View profile', 'noor-clinic-theme' ); ?>
				<span class="screen-reader-text"><?php /* translators: %s: doctor name */ echo esc_html( sprintf( __( 'of %s', 'noor-clinic-theme' ), get_the_title() ) ); ?></span>
			</a>
		</div>
	</div>
</article>
