<?php
/** Template Name: Services */
get_header();
$elementor_rendered = mebs_render_elementor_singular();
if ( $elementor_rendered ) {
	get_footer();
	return;
}
$services = new WP_Query( array( 'post_type' => 'mebs_service', 'posts_per_page' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ) );
?>
<main id="main-content">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'eyebrow' => __( 'Capabilities', 'mebs-construction' ), 'title' => __( 'Construction services shaped around the whole project.', 'mebs-construction' ), 'text' => __( 'Planning, design coordination, residential construction, apartment projects, and structural site work.', 'mebs-construction' ) ) ); ?>
	<section class="section"><div class="wrap"><div class="service-grid service-grid--archive">
	<?php if ( $services->have_posts() ) : while ( $services->have_posts() ) : $services->the_post(); get_template_part( 'template-parts/service-card' ); endwhile; wp_reset_postdata(); else : foreach ( mebs_default_services() as $service ) { get_template_part( 'template-parts/service-card', null, array( 'title' => $service['title'], 'text' => $service['text'], 'number' => $service['number'], 'url' => home_url( '/contact/' ) ) ); } endif; ?>
	</div></div></section>
	<?php get_template_part( 'template-parts/cta' ); ?>
</main>
<?php get_footer(); ?>
