<?php
/** Single content template. @package Mebs_Construction */
get_header();
$elementor_rendered = mebs_render_elementor_singular();
if ( $elementor_rendered ) {
	get_footer();
	return;
}
?>
<main id="main-content">
	<?php while ( have_posts() ) : the_post(); ?>
	<?php get_template_part( 'template-parts/page-hero', null, array( 'eyebrow' => get_post_type_object( get_post_type() )->labels->singular_name ?? __( 'MEBS Construction', 'mebs-construction' ), 'title' => get_the_title(), 'text' => has_excerpt() ? get_the_excerpt() : '' ) ); ?>
	<article class="section single-entry"><div class="wrap narrow-content">
		<?php if ( has_post_thumbnail() ) : ?><div class="single-entry__image"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></div><?php endif; ?>
		<div class="entry-content reveal"><?php the_content(); wp_link_pages(); ?></div>
	</div></article>
	<?php endwhile; ?>
	<?php get_template_part( 'template-parts/cta' ); ?>
</main>
<?php get_footer(); ?>
