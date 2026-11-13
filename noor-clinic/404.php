<?php
/**
 * Page not found.
 */

defined( 'ABSPATH' ) || exit;

get_header();
noor_page_hero( __( 'Page not found', 'noor-clinic-theme' ) );
?>
<section class="section error-404">
	<div class="container">
		<p class="lead" style="margin:0 auto"><?php esc_html_e( 'The page you were looking for has moved or does not exist. These links will help you find what you need.', 'noor-clinic-theme' ); ?></p>
		<ul class="link-list">
			<li><a class="btn btn--outline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'noor-clinic-theme' ); ?></a></li>
			<li><a class="btn btn--outline" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'noor-clinic-theme' ); ?></a></li>
			<li><a class="btn btn--outline" href="<?php echo esc_url( home_url( '/doctors/' ) ); ?>"><?php esc_html_e( 'Doctors', 'noor-clinic-theme' ); ?></a></li>
			<li><a class="btn btn--outline" href="<?php echo esc_url( noor_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'noor-clinic-theme' ); ?></a></li>
		</ul>
	</div>
</section>
<?php
get_footer();
