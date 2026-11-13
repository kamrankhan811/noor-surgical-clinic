<?php
/**
 * Article card. Expects the global post to be a post.
 */

defined( 'ABSPATH' ) || exit;

$noor_cats     = get_the_category();
$noor_reviewer = get_post_meta( get_the_ID(), '_noor_reviewer', true );
?>
<a class="post-card" href="<?php the_permalink(); ?>">
	<div class="post-card__img">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'noor-card', array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
		<?php endif; ?>
	</div>
	<div class="post-card__body">
		<?php if ( $noor_cats ) : ?>
			<span class="post-card__cat"><?php echo esc_html( $noor_cats[0]->name ); ?></span>
		<?php endif; ?>
		<h3><?php the_title(); ?></h3>
		<span class="post-card__meta">
			<?php
			if ( $noor_reviewer ) {
				/* translators: %s: reviewer name */
				echo esc_html( sprintf( __( 'Reviewed by %s', 'noor-clinic-theme' ), $noor_reviewer ) );
			} else {
				echo esc_html( get_the_date() );
			}
			?>
		</span>
	</div>
</a>
