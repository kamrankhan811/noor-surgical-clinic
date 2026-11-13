<?php
/**
 * Article lists: Health Articles index, categories, tags, search and the general fallback.
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_search() ) {
	/* translators: %s: search words */
	$noor_title = sprintf( __( 'Search results for "%s"', 'noor-clinic-theme' ), get_search_query() );
} elseif ( is_home() ) {
	$noor_blog  = (int) get_option( 'page_for_posts' );
	$noor_title = $noor_blog ? get_the_title( $noor_blog ) : __( 'Health Articles', 'noor-clinic-theme' );
} else {
	$noor_title = wp_strip_all_tags( get_the_archive_title() );
}
noor_page_hero( $noor_title, is_home() ? __( 'Patient education reviewed by the clinic\'s doctors.', 'noor-clinic-theme' ) : '' );

$noor_cats = get_categories( array( 'hide_empty' => true ) );
?>
<section class="section">
	<div class="container">
		<?php if ( ( is_home() || is_category() ) && count( $noor_cats ) > 1 ) : ?>
			<nav class="filter-row" aria-label="<?php esc_attr_e( 'Article categories', 'noor-clinic-theme' ); ?>">
				<a class="chip<?php echo is_home() ? ' is-current' : ''; ?>" href="<?php echo esc_url( noor_articles_url() ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'All', 'noor-clinic-theme' ); ?></a>
				<?php foreach ( $noor_cats as $noor_cat ) : ?>
					<a class="chip<?php echo is_category( $noor_cat->term_id ) ? ' is-current' : ''; ?>" href="<?php echo esc_url( get_category_link( $noor_cat ) ); ?>"<?php echo is_category( $noor_cat->term_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $noor_cat->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="grid grid--3">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/card', 'post' );
				}
				?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing to show here yet.', 'noor-clinic-theme' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
