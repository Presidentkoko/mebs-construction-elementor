<?php
/** Blog index fallback. @package Mebs_Construction */
get_header();
?>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'archive' ) ) : ?>
<main id="main-content">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'eyebrow' => __( 'Updates', 'mebs-construction' ), 'title' => is_home() ? __( 'Project notes and construction insights.', 'mebs-construction' ) : get_the_archive_title(), 'text' => get_the_archive_description() ) ); ?>
	<section class="section"><div class="wrap posts-grid">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?><article <?php post_class( 'post-card reveal' ); ?>><?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?><p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'mebs-construction' ); ?><?php echo mebs_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></article><?php endwhile; the_posts_pagination(); else : ?><p><?php esc_html_e( 'No updates have been published yet.', 'mebs-construction' ); ?></p><?php endif; ?>
	</div></section>
</main>
<?php endif; ?>
<?php get_footer(); ?>
