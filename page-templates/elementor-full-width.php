<?php
/**
 * Template Name: Elementor Full Width
 * Template Post Type: page
 *
 * @package Mebs_Construction
 */

get_header();
?>
<main id="main-content" class="elementor-full-width-content">
	<?php
	while ( have_posts() ) {
		the_post();
		the_content();
	}
	?>
</main>
<?php get_footer(); ?>
