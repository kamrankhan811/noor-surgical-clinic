<?php
/**
 * Health article.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$noor_reviewer = get_post_meta( get_the_ID(), '_noor_reviewer', true );
	$noor_reviewed = get_post_meta( get_the_ID(), '_noor_review_date', true );
	$noor_refs     = noor_lines( get_post_meta( get_the_ID(), '_noor_references', true ) );
	noor_page_hero( get_the_title() );
	?>
	<article class="section">
		<div class="container">
			<div class="content">
				<p class="article-meta">
					<?php if ( $noor_reviewer ) : ?>
						<span><?php /* translators: %s: reviewer name */ echo esc_html( sprintf( __( 'Reviewed by %s', 'noor-clinic-theme' ), $noor_reviewer ) ); ?></span>
					<?php else : ?>
						<span><?php /* translators: %s: author name */ echo esc_html( sprintf( __( 'Written by %s', 'noor-clinic-theme' ), get_the_author() ) ); ?></span>
					<?php endif; ?>
					<?php if ( $noor_reviewed ) : ?>
						<span><?php /* translators: %s: date */ echo esc_html( sprintf( __( 'Last reviewed %s', 'noor-clinic-theme' ), date_i18n( get_option( 'date_format' ), strtotime( $noor_reviewed ) ) ) ); ?></span>
					<?php else : ?>
						<span><?php /* translators: %s: date */ echo esc_html( sprintf( __( 'Published %s', 'noor-clinic-theme' ), get_the_date() ) ); ?></span>
					<?php endif; ?>
				</p>
				<?php if ( has_post_thumbnail() ) : ?>
					<p><?php the_post_thumbnail( 'large', array( 'style' => 'border-radius:16px' ) ); ?></p>
				<?php endif; ?>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
				<p class="disclaimer"><?php esc_html_e( 'This article is general information. It does not replace advice from a doctor who has examined you.', 'noor-clinic-theme' ); ?></p>
				<?php if ( $noor_refs ) : ?>
					<div class="references">
						<h2><?php esc_html_e( 'References', 'noor-clinic-theme' ); ?></h2>
						<ol>
							<?php foreach ( $noor_refs as $noor_ref ) : ?>
								<li><?php echo wp_kses_post( make_clickable( esc_html( $noor_ref ) ) ); ?></li>
							<?php endforeach; ?>
						</ol>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</article>

	<?php
	$noor_related = get_posts(
		array(
			'post_type'      => 'post',
			'posts_per_page' => 3,
			'post__not_in'   => array( get_the_ID() ),
			'category__in'   => wp_get_post_categories( get_the_ID() ),
		)
	);
	if ( $noor_related ) :
		?>
		<section class="section section--pale" aria-labelledby="related-title">
			<div class="container">
				<div class="section-head">
					<h2 id="related-title"><?php esc_html_e( 'Related articles', 'noor-clinic-theme' ); ?></h2>
					<a class="text-link" href="<?php echo esc_url( get_post_type_archive_link( 'noor_service' ) ); ?>"><?php esc_html_e( 'See clinic services', 'noor-clinic-theme' ); ?></a>
				</div>
				<div class="grid grid--3">
					<?php
					foreach ( $noor_related as $post ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						setup_postdata( $post );
						get_template_part( 'template-parts/card', 'post' );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
