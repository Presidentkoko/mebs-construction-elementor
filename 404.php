<?php
/** 404 template. @package Mebs_Construction */
get_header();
if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) {
	get_footer();
	return;
}
?>
<main id="main-content" class="error-page blueprint-grid"><div class="wrap error-page__inner"><p class="eyebrow">404 / <?php esc_html_e( 'Off plan', 'mebs-construction' ); ?></p><h1><?php esc_html_e( 'This page is not part of the build.', 'mebs-construction' ); ?></h1><p><?php esc_html_e( 'The link may be outdated, or the page may have moved.', 'mebs-construction' ); ?></p><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Return home', 'mebs-construction' ); ?><?php echo mebs_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></div></main>
<?php get_footer(); ?>
