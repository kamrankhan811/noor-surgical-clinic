<?php if(!defined('ABSPATH')) exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main">Skip to content</a>
<div class="topbar"><div class="container topbar-inner">
  <a href="<?php echo esc_url(nsc_phone_link()); ?>"><span aria-hidden="true">☎</span> <?php echo esc_html(nsc_detail('phone')); ?></a>
  <a href="mailto:<?php echo esc_attr(sanitize_email(nsc_detail('email'))); ?>"><span aria-hidden="true">✉</span> <?php echo esc_html(nsc_detail('email')); ?></a>
  <span class="top-address"><span aria-hidden="true">⌖</span> <?php echo esc_html(nsc_detail('address')); ?></span>
  <a class="top-social" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url(nsc_detail('facebook')); ?>">f <span>Facebook</span></a>
</div></div>
<header class="site-header" id="site-header"><div class="container nav-shell">
<a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Noor Surgical Clinic — homepage">
<?php if(has_custom_logo()){ echo wp_get_attachment_image(get_theme_mod('custom_logo'),'thumbnail',false,array('class'=>'brand-logo','alt'=>'Noor Surgical Clinic')); } else { ?><img class="brand-logo" src="<?php echo esc_url(nsc_asset('noor-logo-trimmed.png')); ?>" alt="Noor Surgical Clinic official logo" width="70" height="74"><?php } ?>
<span class="brand-name">Noor Surgical <strong>Clinic</strong></span></a>
<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open navigation"><span></span><span></span><span></span></button>
<nav class="primary-nav" id="primary-navigation" aria-label="Main navigation">
<?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'menu_class'=>'nav-list','fallback_cb'=>'nsc_fallback_menu','depth'=>2)); ?>
</nav><a class="nav-call" href="<?php echo esc_url(nsc_phone_link()); ?>" aria-label="Call Noor Surgical Clinic">Call Now <span aria-hidden="true">↗</span></a>
</div></header>
