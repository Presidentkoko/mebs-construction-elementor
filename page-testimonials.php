<?php
/** Template Name: Testimonials */
get_header();
$elementor_rendered = mebs_render_elementor_singular();
if ( $elementor_rendered ) {
	get_footer();
	return;
}
$reviews = new WP_Query( array( 'post_type' => 'mebs_testimonial', 'posts_per_page' => -1 ) );
?>
<main id="main-content">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'eyebrow' => __( 'Client feedback', 'mebs-construction' ), 'title' => __( 'Public feedback, presented with its source.', 'mebs-construction' ), 'text' => __( 'MEBS had a 100% recommendation indicator from 22 public Facebook reviews when this theme was prepared.', 'mebs-construction' ) ) ); ?>
	<section class="section"><div class="wrap testimonial-grid">
	<?php if ( $reviews->have_posts() ) : while ( $reviews->have_posts() ) : $reviews->the_post(); $source = get_post_meta( get_the_ID(), '_mebs_source_url', true ); ?>
		<blockquote class="testimonial-card reveal"><div class="quote-mark">“</div><div><?php the_content(); ?></div><footer><strong><?php the_title(); ?></strong><?php if ( $source ) : ?><a href="<?php echo esc_url( $source ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View public source', 'mebs-construction' ); ?></a><?php endif; ?></footer></blockquote>
	<?php endwhile; wp_reset_postdata(); else : ?>
		<blockquote class="testimonial-card reveal"><div class="quote-mark">“</div><p><?php esc_html_e( 'Professional, reliable, and easy to work with.', 'mebs-construction' ); ?></p><footer><strong><?php esc_html_e( 'Public Facebook reviewer', 'mebs-construction' ); ?></strong><a href="<?php echo esc_url( mebs_setting( 'facebook_url', '' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Facebook reviews', 'mebs-construction' ); ?></a></footer></blockquote>
		<blockquote class="testimonial-card reveal"><div class="quote-mark">“</div><p><?php esc_html_e( 'The crew prepared the yard and poured concrete in two days.', 'mebs-construction' ); ?></p><footer><strong><?php esc_html_e( 'Public Facebook reviewer', 'mebs-construction' ); ?></strong><a href="<?php echo esc_url( mebs_setting( 'facebook_url', '' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Facebook reviews', 'mebs-construction' ); ?></a></footer></blockquote>
	<?php endif; ?>
	</div></section>
	<?php get_template_part( 'template-parts/cta' ); ?>
</main>
<?php get_footer(); ?>
