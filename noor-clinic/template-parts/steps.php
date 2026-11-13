<?php
/**
 * The three appointment steps. Pass array( 'light' => true ) for the light version.
 */

defined( 'ABSPATH' ) || exit;

$noor_light = ! empty( $args['light'] );
?>
<ol class="steps<?php echo $noor_light ? ' steps--light' : ''; ?>">
	<li>
		<span class="steps__num" aria-hidden="true">1</span>
		<h3><?php esc_html_e( 'Choose a doctor or service', 'noor-clinic-theme' ); ?></h3>
		<span><?php esc_html_e( 'Not sure which one? Pick "Help me choose" and reception will guide you.', 'noor-clinic-theme' ); ?></span>
	</li>
	<li>
		<span class="steps__num" aria-hidden="true">2</span>
		<h3><?php esc_html_e( 'Send a request', 'noor-clinic-theme' ); ?></h3>
		<span><?php esc_html_e( 'Give your name and mobile number. You can add a preferred day or time.', 'noor-clinic-theme' ); ?></span>
	</li>
	<li>
		<span class="steps__num" aria-hidden="true">3</span>
		<h3><?php esc_html_e( 'Receive confirmation from the clinic', 'noor-clinic-theme' ); ?></h3>
		<span><?php esc_html_e( 'Reception contacts you on your mobile to confirm availability.', 'noor-clinic-theme' ); ?></span>
	</li>
</ol>
