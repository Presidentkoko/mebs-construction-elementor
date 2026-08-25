<?php
/** Theme Customizer controls for business-wide and homepage content. @package Mebs_Construction */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mebs_sanitize_checkbox( $checked ) {
	return (bool) $checked;
}

function mebs_customize_register( $wp_customize ) {
	$wp_customize->add_panel( 'mebs_business', array( 'title' => __( 'MEBS Business Settings', 'mebs-construction' ), 'priority' => 30 ) );

	$sections = array(
		'hero'    => __( 'Homepage Hero', 'mebs-construction' ),
		'content' => __( 'Homepage Sections', 'mebs-construction' ),
		'contact' => __( 'Contact & Locations', 'mebs-construction' ),
		'social'  => __( 'Social Links', 'mebs-construction' ),
		'seo'     => __( 'SEO & Sharing', 'mebs-construction' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( 'mebs_' . $id, array( 'title' => $title, 'panel' => 'mebs_business' ) );
	}

	$fields = array(
		'hero' => array(
			'hero_eyebrow'  => array( __( 'Hero eyebrow', 'mebs-construction' ), 'Engineering vision into reality.', 'text' ),
			'hero_title'    => array( __( 'Hero headline', 'mebs-construction' ), 'Built with purpose. Engineered for confidence.', 'text' ),
			'hero_text'     => array( __( 'Hero introduction', 'mebs-construction' ), 'From the first line on a plan to the final structure, MEBS brings architectural thinking and engineering discipline together.', 'textarea' ),
			'hero_cta'      => array( __( 'Primary CTA label', 'mebs-construction' ), 'Plan your project', 'text' ),
			'hero_cta_url'  => array( __( 'Primary CTA URL', 'mebs-construction' ), '/contact/', 'url' ),
			'hero_alt_cta'  => array( __( 'Secondary CTA label', 'mebs-construction' ), 'View project work', 'text' ),
			'hero_alt_url'  => array( __( 'Secondary CTA URL', 'mebs-construction' ), '/projects/', 'url' ),
		),
		'content' => array(
			'intro_heading'    => array( __( 'Introduction heading', 'mebs-construction' ), 'A coordinated team for the decisions that shape your build.', 'text' ),
			'services_heading' => array( __( 'Services heading', 'mebs-construction' ), 'One clear path from idea to structure.', 'text' ),
			'projects_heading' => array( __( 'Projects heading', 'mebs-construction' ), 'Progress you can see. Work you can trust.', 'text' ),
			'process_heading'  => array( __( 'Process heading', 'mebs-construction' ), 'A build moves better when every stage is clear.', 'text' ),
			'faq_heading'      => array( __( 'FAQ heading', 'mebs-construction' ), 'Questions before the first drawing.', 'text' ),
			'cta_heading'      => array( __( 'Closing CTA heading', 'mebs-construction' ), 'Your next project starts with a clear conversation.', 'text' ),
			'cta_text'         => array( __( 'Closing CTA text', 'mebs-construction' ), 'Tell us what you want to build, where the site is, and what stage you are at.', 'textarea' ),
		),
		'contact' => array(
			'phone'          => array( __( 'Phone', 'mebs-construction' ), '+63 917 878 5184', 'text' ),
			'email'          => array( __( 'Email', 'mebs-construction' ), 'randy.mebs@gmail.com', 'email' ),
			'hours'          => array( __( 'Business hours', 'mebs-construction' ), 'Always open', 'text' ),
			'primary_address'=> array( __( 'Primary address', 'mebs-construction' ), '11C Avenir, Archbishop Reyes, Lahug, Cebu City, Philippines 6000', 'textarea' ),
			'other_locations'=> array( __( 'Other office locations', 'mebs-construction' ), "3rd Floor, FTC Tower, Poblacion, Davao City\nBagtican, Maasin City, Southern Leyte", 'textarea' ),
			'service_areas'  => array( __( 'Service areas', 'mebs-construction' ), 'Maasin, Tacloban City, Carigara, Javier, Kananga, Hilongos, Sogod', 'textarea' ),
		),
		'social' => array(
			'facebook_url'  => array( __( 'Facebook URL', 'mebs-construction' ), 'https://www.facebook.com/profile.php?id=61554116499354', 'url' ),
			'messenger_url' => array( __( 'Messenger URL', 'mebs-construction' ), 'https://www.facebook.com/messages/t/61554116499354/', 'url' ),
			'whatsapp_url'  => array( __( 'WhatsApp URL', 'mebs-construction' ), 'https://wa.me/639178785184', 'url' ),
		),
		'seo' => array(
			'meta_description' => array( __( 'Default meta description', 'mebs-construction' ), 'MEBS Construction combines architectural and engineering experience for residential, apartment, and structural construction projects in the Philippines.', 'textarea' ),
		),
	);

	foreach ( $fields as $section => $items ) {
		foreach ( $items as $id => $field ) {
			$sanitize = 'url' === $field[2] ? 'esc_url_raw' : ( 'email' === $field[2] ? 'sanitize_email' : ( 'textarea' === $field[2] ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
			$wp_customize->add_setting( 'mebs_' . $id, array( 'default' => $field[1], 'sanitize_callback' => $sanitize, 'transport' => 'refresh' ) );
			$wp_customize->add_control( 'mebs_' . $id, array( 'label' => $field[0], 'section' => 'mebs_' . $section, 'type' => 'textarea' === $field[2] ? 'textarea' : ( in_array( $field[2], array( 'email', 'url' ), true ) ? $field[2] : 'text' ) ) );
		}
	}

	$wp_customize->add_setting( 'mebs_social_proof_enabled', array( 'default' => true, 'sanitize_callback' => 'mebs_sanitize_checkbox' ) );
	$wp_customize->add_control( 'mebs_social_proof_enabled', array( 'label' => __( 'Show verified Facebook review summary', 'mebs-construction' ), 'section' => 'mebs_content', 'type' => 'checkbox' ) );
}
add_action( 'customize_register', 'mebs_customize_register' );
