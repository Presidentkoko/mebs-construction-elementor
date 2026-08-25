<?php
/** Cinematic front page. @package Mebs_Construction */
get_header();
$elementor_rendered = mebs_render_elementor_singular();
if ( $elementor_rendered ) {
	get_footer();
	return;
}
$hero_primary_url = mebs_setting( 'hero_cta_url', '/contact/' );
$hero_secondary_url = mebs_setting( 'hero_alt_url', '/projects/' );
?>
<main id="main-content">
	<section class="hero blueprint-grid" data-hero>
		<div class="hero__light hero__light--one" aria-hidden="true"></div>
		<div class="hero__light hero__light--two" aria-hidden="true"></div>
		<div class="hero__particles" aria-hidden="true" data-particles></div>
		<div class="wrap hero__grid">
			<div class="hero__copy">
				<p class="eyebrow hero-reveal"><?php echo esc_html( mebs_setting( 'hero_eyebrow', 'Engineering vision into reality.' ) ); ?></p>
				<h1 class="hero-reveal"><?php echo esc_html( mebs_setting( 'hero_title', 'Built with purpose. Engineered for confidence.' ) ); ?></h1>
				<p class="hero__lead hero-reveal"><?php echo esc_html( mebs_setting( 'hero_text', 'From the first line on a plan to the final structure, MEBS brings architectural thinking and engineering discipline together.' ) ); ?></p>
				<div class="hero__actions hero-reveal">
					<a class="button magnetic" href="<?php echo esc_url( str_starts_with( $hero_primary_url, '/' ) ? home_url( $hero_primary_url ) : $hero_primary_url ); ?>"><?php echo esc_html( mebs_setting( 'hero_cta', 'Plan your project' ) ); ?><?php echo mebs_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<a class="button button--ghost" href="<?php echo esc_url( str_starts_with( $hero_secondary_url, '/' ) ? home_url( $hero_secondary_url ) : $hero_secondary_url ); ?>"><?php echo esc_html( mebs_setting( 'hero_alt_cta', 'View project work' ) ); ?></a>
				</div>
				<div class="hero__trust hero-reveal"><span class="signal"><i></i><?php esc_html_e( 'Now accepting project inquiries', 'mebs-construction' ); ?></span><span><?php esc_html_e( 'Cebu · Davao · Southern Leyte', 'mebs-construction' ); ?></span></div>
			</div>
			<div class="hero-structure" data-depth-scene aria-hidden="true">
				<div class="structure-halo"></div>
				<div class="structure-grid structure-grid--back"></div>
				<div class="tower tower--left"><i></i><i></i><i></i><i></i><i></i><i></i></div>
				<div class="tower tower--center"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
				<div class="tower tower--right"><i></i><i></i><i></i><i></i><i></i></div>
				<div class="structure-grid structure-grid--front"></div>
				<div class="dimension dimension--x">24.8 M</div>
				<div class="dimension dimension--y">± 0.000</div>
				<div class="hero-badge"><strong>30</strong><span><?php esc_html_e( 'years combined engineering + architectural experience', 'mebs-construction' ); ?></span></div>
			</div>
		</div>
		<div class="hero__scroll" aria-hidden="true"><span></span><?php esc_html_e( 'Scroll to explore', 'mebs-construction' ); ?></div>
	</section>

	<section class="section intro-section">
		<div class="wrap intro-grid">
			<div class="intro-grid__label reveal"><p class="eyebrow"><?php esc_html_e( 'MEBS Construction', 'mebs-construction' ); ?></p><span class="vertical-rule"></span></div>
			<div class="reveal">
				<h2><?php echo esc_html( mebs_setting( 'intro_heading', 'A coordinated team for the decisions that shape your build.' ) ); ?></h2>
			</div>
			<div class="intro-grid__body reveal">
				<p><?php esc_html_e( 'MEBS Construction presents 30 years of combined engineering and architectural experience. The team helps owners move from planning and design into safe, practical construction.', 'mebs-construction' ); ?></p>
				<a class="text-link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Meet MEBS', 'mebs-construction' ); ?><?php echo mebs_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		</div>
	</section>

	<section class="section section--dark services-section" id="services">
		<div class="wrap">
			<div class="section-heading reveal"><div><p class="eyebrow"><?php esc_html_e( 'Capabilities', 'mebs-construction' ); ?></p><h2><?php echo esc_html( mebs_setting( 'services_heading', 'One clear path from idea to structure.' ) ); ?></h2></div><p><?php esc_html_e( 'Focused support for home builders and property investors—from early coordination through work on site.', 'mebs-construction' ); ?></p></div>
			<div class="service-grid">
				<?php
				$services = new WP_Query( array( 'post_type' => 'mebs_service', 'posts_per_page' => 4, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'no_found_rows' => true ) );
				if ( $services->have_posts() ) {
					$index = 1;
					while ( $services->have_posts() ) { $services->the_post(); get_template_part( 'template-parts/service-card', null, array( 'index' => $index++ ) ); }
					wp_reset_postdata();
				} else {
					foreach ( mebs_default_services() as $service ) { get_template_part( 'template-parts/service-card', null, array( 'title' => $service['title'], 'text' => $service['text'], 'number' => $service['number'], 'url' => home_url( '/services/' ) ) ); }
				}
				?>
			</div>
		</div>
	</section>

	<section class="section proof-section">
		<div class="wrap proof-grid">
			<div class="proof-image parallax-media reveal"><img src="<?php echo esc_url( MEBS_URI . '/assets/images/mebs-foundation-work.webp' ); ?>" alt="<?php esc_attr_e( 'MEBS Construction crew installing reinforced foundation work in Tugas, Bohol', 'mebs-construction' ); ?>" width="1200" height="1600" loading="lazy" decoding="async"><span class="image-coordinate">09°47′50″N / 124°29′13″E</span></div>
			<div class="proof-copy reveal">
				<p class="eyebrow"><?php esc_html_e( 'Why build with MEBS', 'mebs-construction' ); ?></p>
				<h2><?php esc_html_e( 'Confidence is built into the process—not added at the end.', 'mebs-construction' ); ?></h2>
				<div class="proof-list">
					<div><span>01</span><h3><?php esc_html_e( 'Integrated thinking', 'mebs-construction' ); ?></h3><p><?php esc_html_e( 'Architecture, engineering, materials, and construction decisions are considered as connected parts of one project.', 'mebs-construction' ); ?></p></div>
					<div><span>02</span><h3><?php esc_html_e( 'Practical communication', 'mebs-construction' ); ?></h3><p><?php esc_html_e( 'Clear project conversations help owners understand the next decision and the work happening on site.', 'mebs-construction' ); ?></p></div>
					<div><span>03</span><h3><?php esc_html_e( 'Local reach', 'mebs-construction' ); ?></h3><p><?php esc_html_e( 'Locations and service areas listed across Cebu, Davao, and Eastern Visayas support regional project inquiries.', 'mebs-construction' ); ?></p></div>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--concrete process-section blueprint-grid">
		<div class="wrap">
			<div class="section-heading reveal"><div><p class="eyebrow"><?php esc_html_e( 'The process', 'mebs-construction' ); ?></p><h2><?php echo esc_html( mebs_setting( 'process_heading', 'A build moves better when every stage is clear.' ) ); ?></h2></div></div>
			<ol class="process-track">
				<li class="reveal"><span>01</span><h3><?php esc_html_e( 'Discover', 'mebs-construction' ); ?></h3><p><?php esc_html_e( 'Project goals, site, timeline, and available documents.', 'mebs-construction' ); ?></p></li>
				<li class="reveal"><span>02</span><h3><?php esc_html_e( 'Define', 'mebs-construction' ); ?></h3><p><?php esc_html_e( 'Scope, design direction, engineering needs, and next steps.', 'mebs-construction' ); ?></p></li>
				<li class="reveal"><span>03</span><h3><?php esc_html_e( 'Coordinate', 'mebs-construction' ); ?></h3><p><?php esc_html_e( 'Materials, schedule, site readiness, and project communication.', 'mebs-construction' ); ?></p></li>
				<li class="reveal"><span>04</span><h3><?php esc_html_e( 'Construct', 'mebs-construction' ); ?></h3><p><?php esc_html_e( 'Disciplined site execution with documented progress.', 'mebs-construction' ); ?></p></li>
			</ol>
		</div>
	</section>

	<section class="section projects-section">
		<div class="wrap">
			<div class="section-heading reveal"><div><p class="eyebrow"><?php esc_html_e( 'Selected work', 'mebs-construction' ); ?></p><h2><?php echo esc_html( mebs_setting( 'projects_heading', 'Progress you can see. Work you can trust.' ) ); ?></h2></div><a class="text-link" href="<?php echo esc_url( get_post_type_archive_link( 'mebs_project' ) ?: home_url( '/projects/' ) ); ?>"><?php esc_html_e( 'View all projects', 'mebs-construction' ); ?><?php echo mebs_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></div>
			<div class="project-grid project-grid--featured">
				<?php
				$projects = new WP_Query( array( 'post_type' => 'mebs_project', 'posts_per_page' => 4, 'no_found_rows' => true ) );
				if ( $projects->have_posts() ) {
					while ( $projects->have_posts() ) { $projects->the_post(); get_template_part( 'template-parts/project-card' ); }
					wp_reset_postdata();
				} else {
					get_template_part( 'template-parts/project-card', null, array( 'title' => __( 'Tugas construction progress', 'mebs-construction' ), 'type' => __( 'Structural works', 'mebs-construction' ), 'location' => __( 'Tugas, Bohol', 'mebs-construction' ), 'image' => MEBS_URI . '/assets/images/mebs-foundation-work.webp', 'width' => 1200, 'height' => 1600, 'alt' => __( 'MEBS team working on reinforced foundation construction in Tugas, Bohol', 'mebs-construction' ), 'url' => home_url( '/projects/' ) ) );
					get_template_part( 'template-parts/project-card', null, array( 'title' => __( 'On-site project team', 'mebs-construction' ), 'type' => __( 'Construction progress', 'mebs-construction' ), 'location' => __( 'Tugas, Bohol', 'mebs-construction' ), 'image' => MEBS_URI . '/assets/images/mebs-team-tugas.webp', 'width' => 1600, 'height' => 1200, 'alt' => __( 'MEBS Construction project team at a Tugas, Bohol job site', 'mebs-construction' ), 'url' => home_url( '/projects/' ) ) );
				}
				?>
			</div>
		</div>
	</section>

	<?php if ( mebs_setting( 'social_proof_enabled', true ) ) : ?>
	<section class="section section--dark social-proof">
		<div class="wrap social-proof__grid">
			<div class="reveal"><p class="eyebrow"><?php esc_html_e( 'Verified on Facebook', 'mebs-construction' ); ?></p><div class="review-score"><strong>100%</strong><span><?php esc_html_e( 'recommend MEBS', 'mebs-construction' ); ?><small><?php esc_html_e( 'Based on 22 public Facebook reviews at the time this site was prepared.', 'mebs-construction' ); ?></small></span></div></div>
			<div class="review-cards reveal">
				<blockquote><p>“<?php esc_html_e( 'Professional, reliable, and easy to work with.', 'mebs-construction' ); ?>”</p><cite><?php esc_html_e( 'Public Facebook reviewer', 'mebs-construction' ); ?></cite></blockquote>
				<blockquote><p>“<?php esc_html_e( 'The crew prepared the yard and poured concrete in two days.', 'mebs-construction' ); ?>”</p><cite><?php esc_html_e( 'Public Facebook reviewer', 'mebs-construction' ); ?></cite></blockquote>
				<a class="text-link" href="<?php echo esc_url( mebs_setting( 'facebook_url', 'https://www.facebook.com/profile.php?id=61554116499354' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'See the source on Facebook', 'mebs-construction' ); ?><?php echo mebs_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="section faq-preview">
		<div class="wrap faq-layout">
			<div class="reveal"><p class="eyebrow"><?php esc_html_e( 'Common questions', 'mebs-construction' ); ?></p><h2><?php echo esc_html( mebs_setting( 'faq_heading', 'Questions before the first drawing.' ) ); ?></h2><a class="text-link" href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>"><?php esc_html_e( 'Read all FAQs', 'mebs-construction' ); ?><?php echo mebs_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></div>
			<div class="accordion" data-accordion>
				<?php
				$faqs = new WP_Query( array( 'post_type' => 'mebs_faq', 'posts_per_page' => 4, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'no_found_rows' => true ) );
				if ( $faqs->have_posts() ) {
					while ( $faqs->have_posts() ) { $faqs->the_post(); ?>
						<details class="reveal"><summary><?php the_title(); ?><span aria-hidden="true"></span></summary><div><?php the_content(); ?></div></details>
					<?php }
					wp_reset_postdata();
				} else {
					foreach ( mebs_default_faqs() as $faq ) { ?><details class="reveal"><summary><?php echo esc_html( $faq['question'] ); ?><span aria-hidden="true"></span></summary><div><p><?php echo esc_html( $faq['answer'] ); ?></p></div></details><?php }
				}
				?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/cta' ); ?>
</main>
<?php get_footer(); ?>
