<?php
/**
 * Site header: utility bar, logo with contact blocks, and the navy menu bar.
 */

defined( 'ABSPATH' ) || exit;

$noor_phone   = noor_opt( 'phone' );
$noor_address = noor_opt( 'address' );
$noor_hours   = noor_hours_summary();
$noor_city    = noor_opt( 'city' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'noor-clinic-theme' ); ?></a>

<div class="utility">
	<div class="container">
		<span>
			<?php
			if ( $noor_city ) {
				/* translators: %s: city */
				echo esc_html( sprintf( __( 'Surgical care in %s', 'noor-clinic-theme' ), $noor_city ) );
			} else {
				echo noor_tbc( __( 'City', 'noor-clinic-theme' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</span>
		<nav aria-label="<?php esc_attr_e( 'Patient links', 'noor-clinic-theme' ); ?>">
			<?php noor_menu( 'utility' ); ?>
		</nav>
	</div>
</div>

<header class="masthead">
	<div class="container">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'medium', false, array( 'class' => 'custom-logo', 'alt' => get_bloginfo( 'name' ) ) ); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/noor-mark.png' ); ?>" width="64" height="55" alt="">
				<span class="brand__text">
					<span class="brand__name">Noor</span>
					<span class="brand__sub">Surgical Clinic</span>
				</span>
			<?php endif; ?>
		</a>

		<div class="info-blocks">
			<?php if ( $noor_address || noor_is_preview() ) : ?>
				<div class="info-block">
					<span class="info-block__icon"><?php echo noor_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><strong><?php esc_html_e( 'Address', 'noor-clinic-theme' ); ?></strong><span><?php echo $noor_address ? esc_html( $noor_address ) : noor_tbc( __( 'Address', 'noor-clinic-theme' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></span>
				</div>
			<?php endif; ?>
			<?php if ( $noor_phone ) : ?>
				<a class="info-block" href="<?php echo esc_url( noor_clinic_tel_href( $noor_phone ) ); ?>" data-noor-action="call">
					<span class="info-block__icon"><?php echo noor_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><strong><?php esc_html_e( 'Call reception', 'noor-clinic-theme' ); ?></strong><span><?php echo esc_html( $noor_phone ); ?></span></span>
				</a>
			<?php elseif ( noor_is_preview() ) : ?>
				<div class="info-block">
					<span class="info-block__icon"><?php echo noor_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><strong><?php esc_html_e( 'Call reception', 'noor-clinic-theme' ); ?></strong><span><?php echo noor_tbc( __( 'Phone', 'noor-clinic-theme' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></span>
				</div>
			<?php endif; ?>
			<?php if ( $noor_hours || noor_is_preview() ) : ?>
				<div class="info-block">
					<span class="info-block__icon"><?php echo noor_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><strong><?php esc_html_e( 'Clinic hours', 'noor-clinic-theme' ); ?></strong><span><?php echo $noor_hours ? esc_html( $noor_hours ) : noor_tbc( __( 'Hours', 'noor-clinic-theme' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></span>
				</div>
			<?php endif; ?>
		</div>
	</div>
</header>

<div class="navbar">
	<div class="container">
		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-menu" data-noor-menu-toggle>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'noor-clinic-theme' ); ?></span>
			<?php echo noor_icon( 'menu', 'icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
		<nav id="site-menu" aria-label="<?php esc_attr_e( 'Main', 'noor-clinic-theme' ); ?>">
			<?php noor_menu( 'primary' ); ?>
		</nav>
		<a class="btn btn--cta" href="<?php echo esc_url( noor_appointment_url() ); ?>" data-noor-action="request"><?php esc_html_e( 'Request an Appointment', 'noor-clinic-theme' ); ?></a>
	</div>
</div>

<main id="main">
