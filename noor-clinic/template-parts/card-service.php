<?php
/**
 * Service card. Expects the global post to be a service.
 */

defined( 'ABSPATH' ) || exit;
?>
<a class="service-card" href="<?php the_permalink(); ?>">
	<span class="service-card__icon">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<?php echo noor_icon( 'cross' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
	</span>
	<h3><?php the_title(); ?></h3>
	<?php if ( has_excerpt() ) : ?>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	<?php endif; ?>
	<span class="more"><?php esc_html_e( 'Learn more', 'noor-clinic-theme' ); ?><span class="screen-reader-text"> <?php /* translators: %s: service name */ echo esc_html( sprintf( __( 'about %s', 'noor-clinic-theme' ), get_the_title() ) ); ?></span></span>
</a>
