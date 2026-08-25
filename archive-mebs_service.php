<?php
/** Service archive. @package Mebs_Construction */
get_header();
if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'archive' ) ) {
	get_footer();
	return;
}
?>
<main id="main-content">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'eyebrow' => __( 'Capabilities', 'mebs-construction' ), 'title' => __( 'Construction services shaped around the whole project.', 'mebs-construction' ), 'text' => __( 'Planning, design coordination, residential construction, apartment projects, and structural site work.', 'mebs-construction' ) ) ); ?>
	<section class="section"><div class="wrap"><div class="service-grid service-grid--archive">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); get_template_part( 'template-parts/service-card' ); endwhile; else : foreach ( mebs_default_services() as $service ) { get_template_part( 'template-parts/service-card', null, array( 'title' => $service['title'], 'text' => $service['text'], 'number' => $service['number'], 'url' => home_url( '/contact/' ) ) ); } endif; ?>
	</div></div></section>
	<?php get_template_part( 'template-parts/cta' ); ?>
</main>
<?php get_footer(); ?>
