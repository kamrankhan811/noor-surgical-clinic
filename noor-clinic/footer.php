<?php
/**
 * Site footer: closing appointment panel, visit details (contacts, hours, map), footer menu
 * and the sticky action bar for phones.
 */

defined( 'ABSPATH' ) || exit;

$noor_phone     = noor_opt( 'phone' );
$noor_address   = noor_opt( 'address' );
$noor_landmark  = noor_opt( 'landmark' );
$noor_email     = noor_opt( 'email' );
$noor_dir       = noor_opt( 'directions_url' );
$noor_whatsapp  = function_exists( 'noor_clinic_whatsapp_url' ) ? noor_clinic_whatsapp_url() : '';
$noor_map       = function_exists( 'noor_clinic_map_embed' ) ? noor_clinic_map_embed() : '';
$noor_on_appt   = is_page_template( 'page-templates/appointments.php' );
$noor_socials   = array_filter(
	array(
		'Facebook'  => noor_opt( 'facebook' ),
		'Instagram' => noor_opt( 'instagram' ),
		'YouTube'   => noor_opt( 'youtube' ),
	)
);
?>
</main>

<section class="section" id="visit" aria-labelledby="visit-title">
	<div class="container">
		<?php if ( ! $noor_on_appt ) : ?>
			<div class="cta-panel">
				<div>
					<strong><?php esc_html_e( 'Ready to plan your visit?', 'noor-clinic-theme' ); ?></strong>
					<span>
						<?php esc_html_e( 'Send a request and reception will contact you to confirm.', 'noor-clinic-theme' ); ?>
						<?php if ( $noor_phone ) : ?>
							<?php esc_html_e( 'Or call:', 'noor-clinic-theme' ); ?>
							<a href="<?php echo esc_url( noor_clinic_tel_href( $noor_phone ) ); ?>" data-noor-action="call"><?php echo esc_html( $noor_phone ); ?></a>
						<?php endif; ?>
					</span>
				</div>
				<a class="btn btn--white btn--lg" href="<?php echo esc_url( noor_appointment_url() ); ?>" data-noor-action="request"><?php esc_html_e( 'Request an Appointment', 'noor-clinic-theme' ); ?></a>
			</div>
		<?php endif; ?>

		<div class="visit-grid">
			<div>
				<h2 id="visit-title"><?php esc_html_e( 'Our contacts', 'noor-clinic-theme' ); ?></h2>
				<ul class="contact-list">
					<?php if ( $noor_address || noor_is_preview() ) : ?>
						<li>
							<?php echo noor_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>
								<?php echo $noor_address ? nl2br( esc_html( $noor_address ) ) : noor_tbc( __( 'Address', 'noor-clinic-theme' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php if ( $noor_landmark ) : ?>
									<br><?php /* translators: %s: landmark */ echo esc_html( sprintf( __( 'Near %s', 'noor-clinic-theme' ), $noor_landmark ) ); ?>
								<?php endif; ?>
							</span>
						</li>
					<?php endif; ?>
					<?php if ( $noor_phone ) : ?>
						<li><?php echo noor_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="<?php echo esc_url( noor_clinic_tel_href( $noor_phone ) ); ?>" data-noor-action="call"><?php echo esc_html( $noor_phone ); ?></a></li>
					<?php elseif ( noor_is_preview() ) : ?>
						<li><?php echo noor_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo noor_tbc( __( 'Phone', 'noor-clinic-theme' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></li>
					<?php endif; ?>
					<?php if ( $noor_whatsapp ) : ?>
						<li><?php echo noor_icon( 'chat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="<?php echo esc_url( $noor_whatsapp ); ?>" rel="noopener" data-noor-action="whatsapp"><?php esc_html_e( 'WhatsApp the clinic', 'noor-clinic-theme' ); ?></a></li>
					<?php endif; ?>
					<?php if ( $noor_email ) : ?>
						<li><?php echo noor_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="<?php echo esc_url( 'mailto:' . antispambot( $noor_email ) ); ?>"><?php echo esc_html( antispambot( $noor_email ) ); ?></a></li>
					<?php endif; ?>
				</ul>
				<?php if ( $noor_dir ) : ?>
					<a class="btn btn--cta" href="<?php echo esc_url( $noor_dir ); ?>" rel="noopener" data-noor-action="directions"><?php esc_html_e( 'Get Directions', 'noor-clinic-theme' ); ?></a>
				<?php elseif ( noor_is_preview() ) : ?>
					<p><?php echo noor_tbc( __( 'Directions link', 'noor-clinic-theme' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
			</div>

			<div>
				<h2><?php esc_html_e( 'Clinic hours', 'noor-clinic-theme' ); ?></h2>
				<?php echo noor_hours_list(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( noor_opt( 'hours_note' ) ) : ?>
					<p class="muted" style="font-size:14px;margin-top:12px"><?php echo esc_html( noor_opt( 'hours_note' ) ); ?></p>
				<?php endif; ?>
				<p class="muted" style="font-size:14px;margin-top:12px"><?php esc_html_e( 'Doctor consultation times can differ from clinic hours. Check each doctor\'s profile.', 'noor-clinic-theme' ); ?></p>
			</div>

			<?php if ( $noor_map ) : ?>
				<div class="map-box" data-noor-map="<?php echo esc_url( $noor_map ); ?>">
					<span><?php esc_html_e( 'The map loads from Google only when you ask for it.', 'noor-clinic-theme' ); ?></span>
					<button type="button" class="btn btn--outline" data-noor-map-load><?php esc_html_e( 'Load map', 'noor-clinic-theme' ); ?></button>
				</div>
			<?php elseif ( noor_is_preview() ) : ?>
				<div class="map-box"><span><?php echo noor_tbc( __( 'Map embed address', 'noor-clinic-theme' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></div>
			<?php endif; ?>
		</div>
	</div>
</section>

<footer class="site-footer">
	<div class="container site-footer__main">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="brand__mark"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/noor-mark.png' ); ?>" width="40" height="34" alt="" loading="lazy"></span>
			<span class="brand__name"><?php echo esc_html( noor_opt( 'clinic_name', get_bloginfo( 'name' ) ) ); ?></span>
		</a>
		<nav aria-label="<?php esc_attr_e( 'Footer', 'noor-clinic-theme' ); ?>">
			<?php noor_menu( 'footer' ); ?>
		</nav>
	</div>
	<div class="site-footer__bottom">
		<div class="container">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( noor_opt( 'clinic_name', get_bloginfo( 'name' ) ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'noor-clinic-theme' ); ?></span>
			<?php if ( $noor_socials ) : ?>
				<ul aria-label="<?php esc_attr_e( 'Official social profiles', 'noor-clinic-theme' ); ?>">
					<?php foreach ( $noor_socials as $noor_label => $noor_url ) : ?>
						<li><a href="<?php echo esc_url( $noor_url ); ?>" rel="noopener me"><?php echo esc_html( $noor_label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</footer>

<div class="sticky-bar" role="region" aria-label="<?php esc_attr_e( 'Quick actions', 'noor-clinic-theme' ); ?>">
	<?php if ( $noor_phone ) : ?>
		<a class="btn btn--outline" href="<?php echo esc_url( noor_clinic_tel_href( $noor_phone ) ); ?>" data-noor-action="call"><?php echo noor_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Call', 'noor-clinic-theme' ); ?></a>
	<?php endif; ?>
	<?php if ( $noor_whatsapp ) : ?>
		<a class="btn btn--outline" href="<?php echo esc_url( $noor_whatsapp ); ?>" rel="noopener" data-noor-action="whatsapp"><?php echo noor_icon( 'chat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'WhatsApp', 'noor-clinic-theme' ); ?></span></a>
	<?php endif; ?>
	<a class="btn btn--cta" href="<?php echo esc_url( noor_appointment_url() ); ?>" data-noor-action="request"><?php esc_html_e( 'Request Appointment', 'noor-clinic-theme' ); ?></a>
</div>

<?php wp_footer(); ?>
</body>
</html>
