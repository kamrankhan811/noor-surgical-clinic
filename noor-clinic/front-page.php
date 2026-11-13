<?php
/**
 * Homepage. Sections follow the approved design. A section with no content is hidden from
 * the public; signed-in editors see a note that explains what is missing.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$noor_preview  = noor_is_preview();
$noor_phone    = noor_opt( 'phone' );
$noor_dir      = noor_opt( 'directions_url' );
$noor_hero_img = wp_get_attachment_image_url( (int) get_theme_mod( 'noor_hero_image', 0 ), 'full' );

$noor_services = get_posts(
	array(
		'post_type'      => 'noor_service',
		'posts_per_page' => 6,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);
$noor_doctors  = get_posts(
	array(
		'post_type'      => 'noor_doctor',
		'posts_per_page' => 4,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);
$noor_articles = get_posts(
	array(
		'post_type'      => 'post',
		'posts_per_page' => 3,
	)
);
$noor_faqs     = function_exists( 'noor_get_faqs' ) ? noor_get_faqs( array( 'home' => true, 'limit' => 6 ) ) : array();
?>

<section class="hero<?php echo $noor_hero_img ? '' : ' hero--plain'; ?>"<?php echo $noor_hero_img ? ' style="background-image:url(' . esc_url( $noor_hero_img ) . ')"' : ''; ?>>
	<div class="container">
		<div class="hero__inner">
			<h1><?php echo esc_html( noor_mod( 'noor_hero_heading' ) ); ?></h1>
			<?php if ( noor_mod( 'noor_hero_text' ) ) : ?>
				<p><?php echo esc_html( noor_mod( 'noor_hero_text' ) ); ?></p>
			<?php endif; ?>
			<div class="btn-row">
				<a class="btn btn--cta btn--lg" href="<?php echo esc_url( noor_show_section( 'request' ) ? '#appointment-form' : noor_appointment_url() ); ?>" data-noor-action="request"><?php esc_html_e( 'Request an Appointment', 'noor-clinic-theme' ); ?></a>
				<?php if ( $noor_dir ) : ?>
					<a class="btn btn--white btn--lg" href="<?php echo esc_url( $noor_dir ); ?>" rel="noopener" data-noor-action="directions"><?php echo noor_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Get Directions', 'noor-clinic-theme' ); ?></a>
				<?php elseif ( $noor_phone ) : ?>
					<a class="btn btn--white btn--lg" href="<?php echo esc_url( noor_clinic_tel_href( $noor_phone ) ); ?>" data-noor-action="call"><?php echo noor_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Call the Clinic', 'noor-clinic-theme' ); ?></a>
				<?php endif; ?>
			</div>
			<?php if ( ! $noor_hero_img ) : ?>
				<?php noor_preview_note( __( 'Add a clinic or doctor photo in Appearance > Customize > Noor Clinic > Homepage: hero.', 'noor-clinic-theme' ) ); ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php if ( noor_show_section( 'request' ) ) : ?>
	<section aria-labelledby="request-title">
		<div class="container request-wrap">
			<div class="request-card">
				<div class="request-card__intro">
					<h2 id="request-title"><?php echo wp_kses( __( 'Request an appointment in <span>one minute</span>', 'noor-clinic-theme' ), array( 'span' => array() ) ); ?></h2>
					<p><?php esc_html_e( 'This is a request. Reception will contact you to confirm availability.', 'noor-clinic-theme' ); ?></p>
				</div>
				<?php echo noor_form( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</section>
<?php else : ?>
	<div style="height:32px"></div>
<?php endif; ?>

<?php
$noor_about_text   = noor_mod( 'noor_about_text' );
$noor_about_points = noor_lines( noor_mod( 'noor_about_points' ) );
$noor_about_img    = (int) get_theme_mod( 'noor_about_image', 0 );
if ( noor_show_section( 'about' ) && ( $noor_about_text || $noor_preview ) ) :
	?>
	<section class="section" style="padding-top:16px" aria-labelledby="about-title">
		<div class="container split">
			<div class="about-media">
				<?php if ( $noor_about_img ) : ?>
					<?php echo wp_get_attachment_image( $noor_about_img, 'large', false, array( 'loading' => 'lazy' ) ); ?>
				<?php elseif ( $noor_preview ) : ?>
					<div class="ph"><?php esc_html_e( 'Approved clinic photo needed', 'noor-clinic-theme' ); ?></div>
				<?php endif; ?>
				<?php if ( noor_hours_list() ) : ?>
					<div class="hours-card"<?php echo ( $noor_about_img || $noor_preview ) ? '' : ' style="margin:0"'; ?>>
						<h3><?php esc_html_e( 'Clinic hours', 'noor-clinic-theme' ); ?></h3>
						<?php echo noor_hours_list(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<p><?php esc_html_e( 'Doctor consultation times are on each doctor\'s profile.', 'noor-clinic-theme' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
			<div>
				<span class="eyebrow"><?php esc_html_e( 'About us', 'noor-clinic-theme' ); ?></span>
				<h2 id="about-title"><?php echo esc_html( noor_mod( 'noor_about_heading' ) ); ?></h2>
				<?php if ( $noor_about_text ) : ?>
					<?php echo wp_kses_post( wpautop( esc_html( $noor_about_text ) ) ); ?>
				<?php else : ?>
					<p><?php echo noor_tbc( __( 'Clinic introduction', 'noor-clinic-theme' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
				<?php if ( $noor_about_points ) : ?>
					<ul class="check-list">
						<?php foreach ( $noor_about_points as $noor_point ) : ?>
							<li><?php echo noor_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $noor_point ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<a class="text-link" href="<?php echo esc_url( noor_page_url( 'about' ) ); ?>"><?php esc_html_e( 'More about the clinic', 'noor-clinic-theme' ); ?></a>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( noor_show_section( 'services' ) && ( $noor_services || $noor_preview ) ) : ?>
	<section class="section section--pale" aria-labelledby="services-title">
		<div class="container">
			<div class="section-head section-head--center">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'Our specialties', 'noor-clinic-theme' ); ?></span>
					<h2 id="services-title"><?php esc_html_e( 'Services', 'noor-clinic-theme' ); ?></h2>
				</div>
				<p class="lead"><?php esc_html_e( 'Check whether the clinic offers the care you need. Each service has its own page with what to expect and which doctors to see.', 'noor-clinic-theme' ); ?></p>
			</div>
			<?php if ( $noor_services ) : ?>
				<div class="grid grid--3 grid--services-home">
					<?php
					foreach ( $noor_services as $post ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						setup_postdata( $post );
						get_template_part( 'template-parts/card', 'service' );
					}
					wp_reset_postdata();
					?>
				</div>
				<p class="center" style="margin:32px 0 0"><a class="btn btn--outline" href="<?php echo esc_url( get_post_type_archive_link( 'noor_service' ) ); ?>"><?php esc_html_e( 'View all services', 'noor-clinic-theme' ); ?></a></p>
			<?php else : ?>
				<p class="center"><?php noor_preview_note( __( 'No services published yet. Add approved services under Services > Add New. The public does not see this section until then.', 'noor-clinic-theme' ) ); ?></p>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( noor_show_section( 'call' ) && $noor_phone ) : ?>
	<section class="call-band" aria-label="<?php esc_attr_e( 'Call reception', 'noor-clinic-theme' ); ?>">
		<div class="container">
			<?php echo noor_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<p><?php echo esc_html( noor_mod( 'noor_call_text' ) ); ?></p>
			<a href="<?php echo esc_url( noor_clinic_tel_href( $noor_phone ) ); ?>" data-noor-action="call"><?php echo esc_html( $noor_phone ); ?></a>
		</div>
	</section>
<?php endif; ?>

<?php if ( noor_show_section( 'doctors' ) && ( $noor_doctors || $noor_preview ) ) : ?>
	<section class="section" aria-labelledby="doctors-title">
		<div class="container">
			<div class="section-head">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'Our team', 'noor-clinic-theme' ); ?></span>
					<h2 id="doctors-title"><?php esc_html_e( 'Meet our doctors', 'noor-clinic-theme' ); ?></h2>
				</div>
				<?php if ( $noor_doctors ) : ?>
					<a class="btn btn--blue" href="<?php echo esc_url( get_post_type_archive_link( 'noor_doctor' ) ); ?>"><?php esc_html_e( 'View all doctors', 'noor-clinic-theme' ); ?></a>
				<?php endif; ?>
			</div>
			<?php if ( $noor_doctors ) : ?>
				<div class="grid grid--4">
					<?php
					foreach ( $noor_doctors as $post ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						setup_postdata( $post );
						get_template_part( 'template-parts/card', 'doctor' );
					}
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<?php noor_preview_note( __( 'No doctors published yet. Add them under Doctors > Add New. The public does not see this section until then.', 'noor-clinic-theme' ) ); ?>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( noor_show_section( 'steps' ) ) : ?>
	<section class="section section--navy" aria-labelledby="steps-title">
		<div class="container">
			<div class="section-head">
				<div>
					<h2 id="steps-title"><?php esc_html_e( 'How appointments work', 'noor-clinic-theme' ); ?></h2>
					<p style="margin:10px 0 0;max-width:640px"><?php esc_html_e( 'You send a request, and reception confirms the time with you. Your appointment is booked once the clinic confirms it.', 'noor-clinic-theme' ); ?></p>
				</div>
			</div>
			<?php get_template_part( 'template-parts/steps' ); ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( noor_show_section( 'faqs' ) && ( $noor_faqs || $noor_preview ) ) : ?>
	<section class="section" aria-labelledby="faqs-title">
		<div class="container faq-layout">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Before you visit', 'noor-clinic-theme' ); ?></span>
				<h2 id="faqs-title"><?php esc_html_e( 'Patient questions', 'noor-clinic-theme' ); ?></h2>
				<p class="lead"><?php esc_html_e( 'Quick answers about hours, appointments, directions and what to bring.', 'noor-clinic-theme' ); ?></p>
				<a class="text-link" href="<?php echo esc_url( noor_page_url( 'patient-information' ) ); ?>"><?php esc_html_e( 'All patient information', 'noor-clinic-theme' ); ?></a>
			</div>
			<div>
				<?php
				if ( $noor_faqs ) {
					noor_faq_list( $noor_faqs );
				} else {
					noor_preview_note( __( 'No questions marked for the homepage yet. Add them under FAQs and tick "Show on the homepage".', 'noor-clinic-theme' ) );
				}
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( noor_show_section( 'articles' ) && $noor_articles ) : ?>
	<section class="section section--pale" aria-labelledby="articles-title">
		<div class="container">
			<div class="section-head">
				<div>
					<h2 id="articles-title"><?php esc_html_e( 'Health articles', 'noor-clinic-theme' ); ?></h2>
					<p class="lead" style="margin:10px 0 0"><?php esc_html_e( 'Patient education reviewed by the clinic\'s doctors.', 'noor-clinic-theme' ); ?></p>
				</div>
				<a class="text-link" href="<?php echo esc_url( noor_articles_url() ); ?>"><?php esc_html_e( 'View all articles', 'noor-clinic-theme' ); ?></a>
			</div>
			<div class="grid grid--3">
				<?php
				foreach ( $noor_articles as $post ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					setup_postdata( $post );
					get_template_part( 'template-parts/card', 'post' );
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
