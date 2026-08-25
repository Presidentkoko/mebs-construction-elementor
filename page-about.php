<?php
/** Template Name: About MEBS */
get_header();
$elementor_rendered = mebs_render_elementor_singular();
if ( $elementor_rendered ) {
	get_footer();
	return;
}
?>
<main id="main-content">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'eyebrow' => __( 'About MEBS', 'mebs-construction' ), 'title' => __( 'Engineering experience. Architectural perspective. One construction partner.', 'mebs-construction' ), 'text' => __( 'MEBS Construction brings 30 years of combined engineering and architectural experience to the decisions that shape every build.', 'mebs-construction' ) ) ); ?>
	<section class="section"><div class="wrap split-content">
		<div class="reveal"><p class="eyebrow"><?php esc_html_e( 'Built around coordination', 'mebs-construction' ); ?></p><h2><?php esc_html_e( 'Good construction begins long before concrete is poured.', 'mebs-construction' ); ?></h2></div>
		<div class="rich-text reveal"><p><?php esc_html_e( 'MEBS works at the intersection of planning, design, engineering, materials, and construction. That combined perspective helps project owners approach a home or investment property with clearer decisions from the ground up.', 'mebs-construction' ); ?></p><p><?php esc_html_e( 'The company serves project inquiries through locations listed in Cebu City, Davao City, and Maasin City, with service areas across Eastern Visayas.', 'mebs-construction' ); ?></p></div>
	</div></section>
	<section class="section section--dark"><div class="wrap proof-grid proof-grid--reverse">
		<div class="proof-copy reveal"><p class="eyebrow"><?php esc_html_e( 'On the ground', 'mebs-construction' ); ?></p><h2><?php esc_html_e( 'A team that shows the work.', 'mebs-construction' ); ?></h2><p><?php esc_html_e( 'MEBS regularly shares active site progress, structural work, and project education through its public Facebook page. The image shown here is from documented work in Tugas, Bohol.', 'mebs-construction' ); ?></p><a class="button button--ghost" href="<?php echo esc_url( mebs_setting( 'facebook_url', 'https://www.facebook.com/profile.php?id=61554116499354' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Facebook updates', 'mebs-construction' ); ?></a></div>
		<div class="proof-image parallax-media reveal"><img src="<?php echo esc_url( MEBS_URI . '/assets/images/mebs-team-tugas.webp' ); ?>" alt="<?php esc_attr_e( 'MEBS Construction team at an active project site in Tugas, Bohol', 'mebs-construction' ); ?>" width="1600" height="1200" loading="lazy" decoding="async"></div>
	</div></section>
	<section class="section"><div class="wrap"><div class="section-heading reveal"><div><p class="eyebrow"><?php esc_html_e( 'What guides the work', 'mebs-construction' ); ?></p><h2><?php esc_html_e( 'Clear principles for complex projects.', 'mebs-construction' ); ?></h2></div></div><div class="values-grid"><article class="service-card reveal"><span>01</span><h3><?php esc_html_e( 'Plan with purpose', 'mebs-construction' ); ?></h3><p><?php esc_html_e( 'Define the use, constraints, and priorities before costly site decisions begin.', 'mebs-construction' ); ?></p></article><article class="service-card reveal"><span>02</span><h3><?php esc_html_e( 'Build safe and smart', 'mebs-construction' ); ?></h3><p><?php esc_html_e( 'Keep structural thinking, materials, and constructability visible throughout the project.', 'mebs-construction' ); ?></p></article><article class="service-card reveal"><span>03</span><h3><?php esc_html_e( 'Communicate the work', 'mebs-construction' ); ?></h3><p><?php esc_html_e( 'Make project progress and next decisions easier for owners to understand.', 'mebs-construction' ); ?></p></article></div></div></section>
	<?php get_template_part( 'template-parts/cta' ); ?>
</main>
<?php get_footer(); ?>
