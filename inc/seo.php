<?php
/** Lightweight SEO, Open Graph, and verified LocalBusiness schema. @package Mebs_Construction */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mebs_meta_description() {
	if ( is_singular() && has_excerpt() ) {
		return wp_strip_all_tags( get_the_excerpt() );
	}
	return mebs_setting( 'meta_description', 'MEBS Construction combines architectural and engineering experience for residential, apartment, and structural construction projects in the Philippines.' );
}

function mebs_output_meta() {
	if ( is_admin() || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$description = wp_trim_words( mebs_meta_description(), 30, '' );
	$image = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( get_queried_object_id(), 'large' ) : MEBS_URI . '/assets/images/mebs-foundation-work.webp';
	$type = is_singular( 'post' ) ? 'article' : 'website';
	echo "\n" . '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) ) ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'mebs_output_meta', 2 );

function mebs_output_schema() {
	if ( ! is_front_page() || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => array( 'LocalBusiness', 'GeneralContractor' ),
		'name' => get_bloginfo( 'name' ) ?: 'MEBS Construction',
		'description' => mebs_meta_description(),
		'url' => home_url( '/' ),
		'telephone' => mebs_setting( 'phone', '+63 917 878 5184' ),
		'email' => mebs_setting( 'email', 'randy.mebs@gmail.com' ),
		'image' => MEBS_URI . '/assets/images/mebs-foundation-work.webp',
		'address' => array(
			'@type' => 'PostalAddress',
			'streetAddress' => '11C Avenir, Archbishop Reyes, Lahug',
			'addressLocality' => 'Cebu City',
			'postalCode' => '6000',
			'addressCountry' => 'PH',
		),
		'areaServed' => array_map( 'trim', explode( ',', mebs_setting( 'service_areas', 'Maasin, Tacloban City, Carigara, Javier, Kananga, Hilongos, Sogod' ) ) ),
		'sameAs' => array_filter( array( mebs_setting( 'facebook_url', '' ) ) ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'mebs_output_schema', 20 );
