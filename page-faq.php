<?php
/** Template Name: Frequently Asked Questions */
get_header();
$elementor_rendered = mebs_render_elementor_singular();
if ( $elementor_rendered ) {
	get_footer();
	return;
}
$faqs = new WP_Query( array( 'post_type' => 'mebs_faq', 'posts_per_page' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ) );
?>
<main id="main-content">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'eyebrow' => __( 'Frequently asked questions', 'mebs-construction' ), 'title' => __( 'Useful answers before your project conversation.', 'mebs-construction' ), 'text' => __( 'Every site and scope is different. These answers help you prepare for a more productive first discussion.', 'mebs-construction' ) ) ); ?>
	<section class="section"><div class="wrap faq-page-grid"><aside class="reveal"><p class="eyebrow"><?php esc_html_e( 'Need a project-specific answer?', 'mebs-construction' ); ?></p><h2><?php esc_html_e( 'Tell us what you are planning.', 'mebs-construction' ); ?></h2><a class="button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Ask MEBS', 'mebs-construction' ); ?></a></aside><div class="accordion">
	<?php if ( $faqs->have_posts() ) : while ( $faqs->have_posts() ) : $faqs->the_post(); ?><details class="reveal"><summary><?php the_title(); ?><span aria-hidden="true"></span></summary><div><?php the_content(); ?></div></details><?php endwhile; wp_reset_postdata(); else : foreach ( mebs_default_faqs() as $faq ) : ?><details class="reveal"><summary><?php echo esc_html( $faq['question'] ); ?><span aria-hidden="true"></span></summary><div><p><?php echo esc_html( $faq['answer'] ); ?></p></div></details><?php endforeach; endif; ?>
	</div></div></section>
</main>
<?php get_footer(); ?>
