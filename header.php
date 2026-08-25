<?php
/** Site header. @package Mebs_Construction */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'mebs-construction' ); ?></a>
<?php if ( ! mebs_is_elementor_editing() ) : ?>
	<div class="site-loader" aria-hidden="true"><span class="site-loader__mark">MEBS</span><span class="site-loader__line"></span></div>
	<div class="cursor" aria-hidden="true"></div>
<?php endif; ?>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) : ?>
<header class="site-header" data-site-header>
	<div class="wrap site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'MEBS Construction' ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="brand__symbol">M<span>e</span>BS</span><span class="brand__descriptor">Construction</span>
			<?php endif; ?>
		</a>
		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-menu"><span></span><span></span><span class="screen-reader-text"><?php esc_html_e( 'Toggle navigation', 'mebs-construction' ); ?></span></button>
		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'mebs-construction' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => 'mebs_fallback_menu',
				)
			);
			?>
		</nav>
		<a class="button button--small header-cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Start a project', 'mebs-construction' ); ?><?php echo mebs_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
	</div>
</header>
<?php endif; ?>
<?php
function mebs_fallback_menu() {
	$items = array(
		__( 'About', 'mebs-construction' ) => home_url( '/about/' ),
		__( 'Services', 'mebs-construction' ) => get_post_type_archive_link( 'mebs_service' ) ?: home_url( '/services/' ),
		__( 'Projects', 'mebs-construction' ) => get_post_type_archive_link( 'mebs_project' ) ?: home_url( '/projects/' ),
		__( 'FAQs', 'mebs-construction' ) => home_url( '/faqs/' ),
		__( 'Contact', 'mebs-construction' ) => home_url( '/contact/' ),
	);
	echo '<ul id="primary-menu" class="menu">';
	foreach ( $items as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
