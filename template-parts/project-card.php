<?php
/** Project card. @package Mebs_Construction */
$location = $args['location'] ?? get_post_meta( get_the_ID(), '_mebs_location', true );
$type = $args['type'] ?? get_post_meta( get_the_ID(), '_mebs_project_type', true );
$image = $args['image'] ?? '';
?>
<article class="project-card reveal">
	<a class="project-card__media" href="<?php echo esc_url( $args['url'] ?? get_permalink() ); ?>">
		<?php if ( has_post_thumbnail() && empty( $image ) ) : ?>
			<?php the_post_thumbnail( 'mebs-project', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
		<?php elseif ( $image ) : ?>
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $args['alt'] ?? get_the_title() ); ?>" width="<?php echo esc_attr( $args['width'] ?? 1200 ); ?>" height="<?php echo esc_attr( $args['height'] ?? 900 ); ?>" loading="lazy" decoding="async">
		<?php else : ?>
			<div class="media-placeholder blueprint-grid" aria-label="<?php esc_attr_e( 'Project image pending', 'mebs-construction' ); ?>"><span><?php esc_html_e( 'Project imagery', 'mebs-construction' ); ?></span></div>
		<?php endif; ?>
		<span class="project-card__reveal" aria-hidden="true"></span>
	</a>
	<div class="project-card__meta"><span><?php echo esc_html( $type ?: __( 'Construction', 'mebs-construction' ) ); ?></span><span><?php echo esc_html( $location ?: __( 'Philippines', 'mebs-construction' ) ); ?></span></div>
	<h3><a href="<?php echo esc_url( $args['url'] ?? get_permalink() ); ?>"><?php echo esc_html( $args['title'] ?? get_the_title() ); ?></a></h3>
</article>
