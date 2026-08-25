<?php
/**
 * Theme bootstrap.
 *
 * @package Mebs_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MEBS_VERSION', '1.1.2' );
define( 'MEBS_DIR', get_template_directory() );
define( 'MEBS_URI', get_template_directory_uri() );

require_once MEBS_DIR . '/inc/content-types.php';
require_once MEBS_DIR . '/inc/meta-boxes.php';
require_once MEBS_DIR . '/inc/customizer.php';
require_once MEBS_DIR . '/inc/contact-form.php';
require_once MEBS_DIR . '/inc/seo.php';
require_once MEBS_DIR . '/inc/elementor.php';

/** Set up theme features and menus. */
function mebs_setup() {
	load_theme_textdomain( 'mebs-construction', MEBS_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 320, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'elementor' );
	add_editor_style( 'assets/css/editor.css' );
	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'mebs-construction' ),
			'footer'  => __( 'Footer Navigation', 'mebs-construction' ),
		)
	);
	add_image_size( 'mebs-project', 1200, 900, true );
}
add_action( 'after_setup_theme', 'mebs_setup' );

/** Enqueue only local, lightweight front-end assets. */
function mebs_assets() {
	if ( 'elementor_canvas' === get_page_template_slug() ) {
		return;
	}

	wp_enqueue_style( 'mebs-main', MEBS_URI . '/assets/css/main.css', array(), MEBS_VERSION );
	wp_enqueue_script( 'mebs-main', MEBS_URI . '/assets/js/main.js', array(), MEBS_VERSION, true );
	wp_script_add_data( 'mebs-main', 'strategy', 'defer' );
	wp_localize_script(
		'mebs-main',
		'MEBS',
		array(
			'reducedMotion' => false,
			'homeUrl'       => esc_url_raw( home_url( '/' ) ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'mebs_assets' );

/** Register widget-ready footer areas. */
function mebs_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer Column', 'mebs-construction' ),
			'id'            => 'footer-column',
			'before_widget' => '<section class="footer-widget">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="footer-widget__title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'mebs_widgets_init' );

/** Return a theme setting with a safe default. */
function mebs_setting( $key, $default = '' ) {
	return get_theme_mod( 'mebs_' . $key, $default );
}

/** SVG icon set kept inline to avoid a third-party icon dependency. */
function mebs_icon( $name ) {
	$icons = array(
		'arrow'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h13M13 6l6 6-6 6"/></svg>',
		'phone'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3H4a1 1 0 0 0-1 1c0 9.4 7.6 17 17 17a1 1 0 0 0 1-1v-3l-4-1-1.2 2c-4.4-1.8-8-5.4-9.8-9.8L8 7 7 3Z"/></svg>',
		'pin'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s7-7 7-13a7 7 0 1 0-14 0c0 6 7 13 7 13Z"/><circle cx="12" cy="9" r="2"/></svg>',
		'mail'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>',
		'whatsapp' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11.5a8 8 0 0 1-11.8 7L4 20l1.5-4A8 8 0 1 1 20 11.5Z"/><path d="M8.7 7.6c.2-.4.4-.4.7-.4h.4l1 2.3-.8 1c.6 1.4 1.7 2.5 3.2 3.2l1-.9 2.2 1c.2.1.3.3.2.6-.2 1.1-1.2 2-2.4 2-3.2-.2-6.5-3-7.1-6.4-.2-1 .4-2 1.6-2.4Z"/></svg>',
		'facebook' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8h3V4h-3c-3 0-5 2-5 5v3H6v4h3v6h4v-6h3l1-4h-4V9c0-.6.4-1 1-1Z"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/** Default content appears until editors publish dashboard content. */
function mebs_default_services() {
	return array(
		array( 'title' => __( 'Design & Planning', 'mebs-construction' ), 'text' => __( 'Translate your goals into a coordinated architectural and engineering plan before construction begins.', 'mebs-construction' ), 'number' => '01' ),
		array( 'title' => __( 'Residential Construction', 'mebs-construction' ), 'text' => __( 'Build a safe, thoughtfully planned home with clear attention to structure, materials, and site execution.', 'mebs-construction' ), 'number' => '02' ),
		array( 'title' => __( 'Apartment Construction', 'mebs-construction' ), 'text' => __( 'Develop an apartment concept for long-term property investment with planning and construction under one team.', 'mebs-construction' ), 'number' => '03' ),
		array( 'title' => __( 'Structural Works', 'mebs-construction' ), 'text' => __( 'Site and structural work delivered with practical engineering oversight and documented progress.', 'mebs-construction' ), 'number' => '04' ),
	);
}

function mebs_default_faqs() {
	return array(
		array( 'question' => __( 'How do we begin a construction inquiry?', 'mebs-construction' ), 'answer' => __( 'Share your project type, preferred location, target timeline, and any drawings you already have. The MEBS team can then arrange the appropriate next conversation.', 'mebs-construction' ) ),
		array( 'question' => __( 'Can MEBS help before construction starts?', 'mebs-construction' ), 'answer' => __( 'Yes. The company presents planning, design, engineering, and construction as a coordinated process. Confirm the exact scope required for your site during consultation.', 'mebs-construction' ) ),
		array( 'question' => __( 'What areas does MEBS serve?', 'mebs-construction' ), 'answer' => __( 'The Facebook page lists Cebu City, Maasin, Tacloban City, Carigara, Javier, Kananga, Hilongos, and Sogod, with additional office information for Davao City.', 'mebs-construction' ) ),
		array( 'question' => __( 'Is a project price available online?', 'mebs-construction' ), 'answer' => __( 'Project pricing depends on the site, scope, design, materials, and timeline. Request a project consultation for an appropriate assessment; no unverified price is shown on this site.', 'mebs-construction' ) ),
	);
}

/** Render breadcrumb navigation on internal pages. */
function mebs_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	echo '<nav class="breadcrumbs wrap" aria-label="' . esc_attr__( 'Breadcrumb', 'mebs-construction' ) . '">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'mebs-construction' ) . '</a><span aria-hidden="true">/</span>';
	if ( is_singular( array( 'mebs_service', 'mebs_project' ) ) ) {
		$type = get_post_type_object( get_post_type() );
		echo '<a href="' . esc_url( get_post_type_archive_link( get_post_type() ) ) . '">' . esc_html( $type->labels->name ) . '</a><span aria-hidden="true">/</span>';
	}
	echo '<span aria-current="page">' . esc_html( wp_get_document_title() ) . '</span></nav>';
}
