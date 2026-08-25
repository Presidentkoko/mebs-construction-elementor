<?php
/** Internal page hero. @package Mebs_Construction */
$eyebrow = $args['eyebrow'] ?? __( 'MEBS Construction', 'mebs-construction' );
$title   = $args['title'] ?? get_the_title();
$text    = $args['text'] ?? '';
?>
<section class="page-hero blueprint-grid">
	<div class="page-hero__beam" aria-hidden="true"></div>
	<div class="wrap page-hero__content reveal">
		<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<h1><?php echo esc_html( $title ); ?></h1>
		<?php if ( $text ) : ?><p class="page-hero__lead"><?php echo esc_html( $text ); ?></p><?php endif; ?>
	</div>
</section>
<?php mebs_breadcrumbs(); ?>
