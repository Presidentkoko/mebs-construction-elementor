<?php
/** Comments template. @package Mebs_Construction */
if ( post_password_required() ) { return; }
?><section class="comments-area wrap"><?php if ( have_comments() ) : ?><h2><?php comments_number( __( 'No comments', 'mebs-construction' ), __( 'One comment', 'mebs-construction' ), __( '% comments', 'mebs-construction' ) ); ?></h2><ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true ) ); ?></ol><?php the_comments_pagination(); endif; ?><?php comment_form(); ?></section>
