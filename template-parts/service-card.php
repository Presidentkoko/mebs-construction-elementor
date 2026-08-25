<?php
/** Service card. @package Mebs_Construction */
$title = $args['title'] ?? get_the_title();
$text = $args['text'] ?? ( has_excerpt() ? get_the_excerpt() : wp_trim_words( get_the_content(), 24 ) );
$number = $args['number'] ?? str_pad( (string) ( $args['index'] ?? 1 ), 2, '0', STR_PAD_LEFT );
$url = $args['url'] ?? ( get_the_ID() ? get_permalink() : home_url( '/contact/' ) );
?>
<article class="service-card tilt-card reveal">
	<span class="service-card__number"><?php echo esc_html( $number ); ?></span>
	<h3><?php echo esc_html( $title ); ?></h3>
	<p><?php echo esc_html( $text ); ?></p>
	<a class="text-link" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Explore service', 'mebs-construction' ); ?><?php echo mebs_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
</article>
