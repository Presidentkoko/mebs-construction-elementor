<?php
/** Template Name: Privacy Policy */
get_header();
$elementor_rendered = mebs_render_elementor_singular();
if ( $elementor_rendered ) {
	get_footer();
	return;
}
?>
<main id="main-content">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'eyebrow' => __( 'Privacy', 'mebs-construction' ), 'title' => __( 'Privacy Policy', 'mebs-construction' ), 'text' => __( 'A clear summary of how website inquiry information is handled.', 'mebs-construction' ) ) ); ?>
	<section class="section"><article class="wrap legal-content reveal">
		<p><strong><?php esc_html_e( 'Owner review required:', 'mebs-construction' ); ?></strong> <?php esc_html_e( 'This starter policy describes the theme’s contact form but must be reviewed and completed by the business owner before launch.', 'mebs-construction' ); ?></p>
		<h2><?php esc_html_e( 'Information collected', 'mebs-construction' ); ?></h2><p><?php esc_html_e( 'When you submit a project inquiry, this website may collect your name, email, phone number, project type, project location, and message.', 'mebs-construction' ); ?></p>
		<h2><?php esc_html_e( 'How information is used', 'mebs-construction' ); ?></h2><p><?php esc_html_e( 'Inquiry details are used to respond to your request and discuss relevant services. The form sends the information to the business email configured in WordPress.', 'mebs-construction' ); ?></p>
		<h2><?php esc_html_e( 'Security and spam prevention', 'mebs-construction' ); ?></h2><p><?php esc_html_e( 'The form uses a WordPress security token, server-side validation, a hidden spam field, and short-term rate limiting. No method of internet transmission is completely secure.', 'mebs-construction' ); ?></p>
		<h2><?php esc_html_e( 'Cookies and analytics', 'mebs-construction' ); ?></h2><p><?php esc_html_e( 'This theme does not add advertising or analytics cookies by default. WordPress, hosting, or later plugins may add cookies; update this policy when those services are enabled.', 'mebs-construction' ); ?></p>
		<h2><?php esc_html_e( 'Your choices', 'mebs-construction' ); ?></h2><p><?php esc_html_e( 'Contact MEBS using the published business email to ask about personal information submitted through this website. Add the business’s approved retention and deletion process before launch.', 'mebs-construction' ); ?></p>
		<h2><?php esc_html_e( 'Contact', 'mebs-construction' ); ?></h2><p><a href="mailto:<?php echo esc_attr( antispambot( mebs_setting( 'email', 'randy.mebs@gmail.com' ) ) ); ?>"><?php echo esc_html( antispambot( mebs_setting( 'email', 'randy.mebs@gmail.com' ) ) ); ?></a></p>
	</article></section>
</main>
<?php get_footer(); ?>
