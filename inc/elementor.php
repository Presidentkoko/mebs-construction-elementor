<?php
/**
 * Elementor compatibility and Theme Builder locations.
 *
 * @package Mebs_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Register all Elementor Pro core locations. */
function mebs_register_elementor_locations( $elementor_theme_manager ) {
	$elementor_theme_manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'mebs_register_elementor_locations' );

/** Detect Elementor editor or preview requests without requiring the plugin. */
function mebs_is_elementor_editing() {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\\Elementor\\Plugin' ) ) {
		return false;
	}

	$plugin = \Elementor\Plugin::$instance;
	$editor = isset( $plugin->editor ) && $plugin->editor->is_edit_mode();
	$preview = isset( $plugin->preview ) && $plugin->preview->is_preview_mode();

	return $editor || $preview;
}

/** Determine whether a post was authored with Elementor. */
function mebs_is_built_with_elementor( $post_id = 0 ) {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\\Elementor\\Plugin' ) ) {
		return false;
	}

	$post_id = $post_id ?: get_queried_object_id();
	if ( ! $post_id ) {
		return false;
	}

	$document = \Elementor\Plugin::$instance->documents->get( $post_id );
	return $document && $document->is_built_with_elementor();
}

/**
 * Render a Theme Builder single location or Elementor-authored page content.
 *
 * @return bool True when Elementor handled the singular content.
 */
function mebs_render_elementor_singular() {
	if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) {
		return true;
	}

	if ( ! is_singular() || ! mebs_is_built_with_elementor() ) {
		return false;
	}

	echo '<main id="main-content" class="elementor-full-width-content">';
	while ( have_posts() ) {
		the_post();
		the_content();
	}
	echo '</main>';

	return true;
}
