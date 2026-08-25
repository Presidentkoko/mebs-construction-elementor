<?php
/** Site footer. @package Mebs_Construction */
$phone = mebs_setting( 'phone', '+63 917 878 5184' );
$email = mebs_setting( 'email', 'randy.mebs@gmail.com' );
?>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div class="footer-brand">
			<a class="brand brand--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="brand__symbol">M<span>e</span>BS</span><span class="brand__descriptor">Construction</span></a>
			<p><?php esc_html_e( 'Architectural thinking and engineering discipline, brought together for construction projects across the Philippines.', 'mebs-construction' ); ?></p>
			<div class="footer-social">
				<a href="<?php echo esc_url( mebs_setting( 'facebook_url', 'https://www.facebook.com/profile.php?id=61554116499354' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'MEBS Construction on Facebook', 'mebs-construction' ); ?>"><?php echo mebs_icon( 'facebook' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<a href="<?php echo esc_url( mebs_setting( 'whatsapp_url', 'https://wa.me/639178785184' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Message MEBS on WhatsApp', 'mebs-construction' ); ?>"><?php echo mebs_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		</div>
		<div>
			<h2><?php esc_html_e( 'Navigate', 'mebs-construction' ); ?></h2>
			<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => 'mebs_fallback_menu' ) ); ?>
		</div>
		<div>
			<h2><?php esc_html_e( 'Contact', 'mebs-construction' ); ?></h2>
			<ul class="footer-contact">
				<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo mebs_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $phone ); ?></a></li>
				<li><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo mebs_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( antispambot( $email ) ); ?></a></li>
				<li><?php echo mebs_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( mebs_setting( 'primary_address', '11C Avenir, Archbishop Reyes, Lahug, Cebu City, Philippines 6000' ) ); ?></span></li>
			</ul>
		</div>
		<?php if ( is_active_sidebar( 'footer-column' ) ) : ?><div><?php dynamic_sidebar( 'footer-column' ); ?></div><?php endif; ?>
	</div>
	<div class="wrap footer-bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ?: 'MEBS Construction' ); ?>. <?php esc_html_e( 'All rights reserved.', 'mebs-construction' ); ?></p>
		<a href="<?php echo esc_url( get_privacy_policy_url() ?: home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'mebs-construction' ); ?></a>
	</div>
</footer>
<nav class="mobile-actions" aria-label="<?php esc_attr_e( 'Quick contact', 'mebs-construction' ); ?>">
	<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo mebs_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Call', 'mebs-construction' ); ?></span></a>
	<a href="<?php echo esc_url( mebs_setting( 'messenger_url', 'https://www.facebook.com/messages/t/61554116499354/' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo mebs_icon( 'facebook' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Messenger', 'mebs-construction' ); ?></span></a>
	<a href="<?php echo esc_url( mebs_setting( 'whatsapp_url', 'https://wa.me/639178785184' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo mebs_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'WhatsApp', 'mebs-construction' ); ?></span></a>
</nav>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
