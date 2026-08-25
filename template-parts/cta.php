<?php
/** Closing conversion section. @package Mebs_Construction */
?>
<section class="closing-cta blueprint-grid">
	<div class="wrap closing-cta__inner reveal">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Build with confidence', 'mebs-construction' ); ?></p>
			<h2><?php echo esc_html( mebs_setting( 'cta_heading', 'Your next project starts with a clear conversation.' ) ); ?></h2>
			<p><?php echo esc_html( mebs_setting( 'cta_text', 'Tell us what you want to build, where the site is, and what stage you are at.' ) ); ?></p>
		</div>
		<div class="closing-cta__actions">
			<a class="button magnetic" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Request a consultation', 'mebs-construction' ); ?><?php echo mebs_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a class="text-link" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', mebs_setting( 'phone', '+63 917 878 5184' ) ) ); ?>"><?php esc_html_e( 'Or call +63 917 878 5184', 'mebs-construction' ); ?></a>
		</div>
	</div>
</section>
