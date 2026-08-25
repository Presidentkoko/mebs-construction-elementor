<?php
/** Default page template. @package Mebs_Construction */
get_header();
$elementor_rendered = mebs_render_elementor_singular();
if ( $elementor_rendered ) {
	get_footer();
	return;
}
?>
<main id="main-content">
	<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/page-hero', null, array( 'title' => get_the_title(), 'text' => has_excerpt() ? get_the_excerpt() : '' ) ); ?>
	<section class="section"><article class="wrap entry-content reveal"><?php the_content(); wp_link_pages(); ?></article></section>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
