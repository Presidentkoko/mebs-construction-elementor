<?php
/** Custom post types. @package Mebs_Construction */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mebs_register_content_types() {
	$types = array(
		'mebs_service'     => array( 'singular' => __( 'Service', 'mebs-construction' ), 'plural' => __( 'Services', 'mebs-construction' ), 'slug' => 'services', 'icon' => 'dashicons-hammer' ),
		'mebs_project'     => array( 'singular' => __( 'Project', 'mebs-construction' ), 'plural' => __( 'Projects', 'mebs-construction' ), 'slug' => 'projects', 'icon' => 'dashicons-building' ),
		'mebs_testimonial' => array( 'singular' => __( 'Testimonial', 'mebs-construction' ), 'plural' => __( 'Testimonials', 'mebs-construction' ), 'slug' => 'testimonials', 'icon' => 'dashicons-format-quote' ),
		'mebs_faq'         => array( 'singular' => __( 'FAQ', 'mebs-construction' ), 'plural' => __( 'FAQs', 'mebs-construction' ), 'slug' => 'faqs', 'icon' => 'dashicons-editor-help' ),
	);

	foreach ( $types as $type => $data ) {
		register_post_type(
			$type,
			array(
				'labels' => array(
					'name'          => $data['plural'],
					'singular_name' => $data['singular'],
					'add_new_item'  => sprintf( __( 'Add New %s', 'mebs-construction' ), $data['singular'] ),
					'edit_item'     => sprintf( __( 'Edit %s', 'mebs-construction' ), $data['singular'] ),
				),
				'public'       => true,
				'has_archive'  => in_array( $type, array( 'mebs_service', 'mebs_project' ), true ),
				'show_in_rest' => true,
				'menu_icon'    => $data['icon'],
				'rewrite'      => array( 'slug' => $data['slug'], 'with_front' => false ),
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			)
		);
	}
}
add_action( 'init', 'mebs_register_content_types' );

function mebs_flush_rewrites() {
	mebs_register_content_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'mebs_flush_rewrites' );
