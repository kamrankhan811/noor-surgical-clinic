<?php
/**
 * Doctors directory, also used for a single specialty. The specialty filter appears
 * once the roster has more than one specialty.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$noor_is_tax = is_tax( 'noor_specialty' );
noor_page_hero(
	$noor_is_tax ? single_term_title( '', false ) : __( 'Our doctors', 'noor-clinic-theme' ),
	__( 'See each doctor\'s specialty, qualifications and consultation schedule, then request an appointment with the doctor you choose.', 'noor-clinic-theme' )
);

$noor_terms = get_terms(
	array(
		'taxonomy'   => 'noor_specialty',
		'hide_empty' => true,
	)
);
$noor_terms = is_wp_error( $noor_terms ) ? array() : $noor_terms;
?>
<section class="section">
	<div class="container">
		<?php if ( count( $noor_terms ) > 1 ) : ?>
			<nav class="filter-row" aria-label="<?php esc_attr_e( 'Filter doctors by specialty', 'noor-clinic-theme' ); ?>">
				<a class="chip<?php echo $noor_is_tax ? '' : ' is-current'; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'noor_doctor' ) ); ?>"<?php echo $noor_is_tax ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'All specialties', 'noor-clinic-theme' ); ?></a>
				<?php foreach ( $noor_terms as $noor_term ) : ?>
					<a class="chip<?php echo is_tax( 'noor_specialty', $noor_term->term_id ) ? ' is-current' : ''; ?>" href="<?php echo esc_url( get_term_link( $noor_term ) ); ?>"<?php echo is_tax( 'noor_specialty', $noor_term->term_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $noor_term->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php
		$noor_found = false;
		if ( have_posts() ) :
			?>
			<div class="grid grid--4">
				<?php
				while ( have_posts() ) {
					the_post();
					if ( 'noor_doctor' !== get_post_type() ) {
						continue;
					}
					$noor_found = true;
					get_template_part( 'template-parts/card', 'doctor' );
				}
				?>
			</div>
		<?php endif; ?>
		<?php if ( ! $noor_found ) : ?>
			<p><?php esc_html_e( 'Doctor profiles will appear here soon. Please call the clinic for current consultation times.', 'noor-clinic-theme' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
