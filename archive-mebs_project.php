<?php
/** Project archive. @package Mebs_Construction */
get_header();
if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'archive' ) ) {
	get_footer();
	return;
}
?>
<main id="main-content">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'eyebrow' => __( 'Project gallery', 'mebs-construction' ), 'title' => __( 'Construction progress, documented on site.', 'mebs-construction' ), 'text' => __( 'Verified project imagery is shown where available. Add complete project names, scopes, and case studies from the WordPress dashboard.', 'mebs-construction' ) ) ); ?>
	<section class="section"><div class="wrap"><div class="project-grid">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); get_template_part( 'template-parts/project-card' ); endwhile; the_posts_pagination(); else :
		get_template_part( 'template-parts/project-card', null, array( 'title' => __( 'Tugas construction progress', 'mebs-construction' ), 'type' => __( 'Structural works', 'mebs-construction' ), 'location' => __( 'Tugas, Bohol', 'mebs-construction' ), 'image' => MEBS_URI . '/assets/images/mebs-foundation-work.webp', 'width' => 1200, 'height' => 1600, 'alt' => __( 'Foundation reinforcement work by MEBS Construction in Tugas, Bohol', 'mebs-construction' ), 'url' => home_url( '/contact/' ) ) );
		get_template_part( 'template-parts/project-card', null, array( 'title' => __( 'On-site project team', 'mebs-construction' ), 'type' => __( 'Construction progress', 'mebs-construction' ), 'location' => __( 'Tugas, Bohol', 'mebs-construction' ), 'image' => MEBS_URI . '/assets/images/mebs-team-tugas.webp', 'width' => 1600, 'height' => 1200, 'alt' => __( 'MEBS Construction team on a project site in Tugas, Bohol', 'mebs-construction' ), 'url' => home_url( '/contact/' ) ) );
	endif; ?>
	</div></div></section>
	<?php get_template_part( 'template-parts/cta' ); ?>
</main>
<?php get_footer(); ?>
