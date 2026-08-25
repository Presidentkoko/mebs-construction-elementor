<?php
/** Small native meta-box layer; no ACF dependency. @package Mebs_Construction */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mebs_add_meta_boxes() {
	add_meta_box( 'mebs_service_details', __( 'Service Details', 'mebs-construction' ), 'mebs_service_meta_box', 'mebs_service', 'normal', 'default' );
	add_meta_box( 'mebs_project_details', __( 'Project Details', 'mebs-construction' ), 'mebs_project_meta_box', 'mebs_project', 'normal', 'default' );
	add_meta_box( 'mebs_testimonial_details', __( 'Testimonial Source', 'mebs-construction' ), 'mebs_testimonial_meta_box', 'mebs_testimonial', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'mebs_add_meta_boxes' );

function mebs_meta_field( $post, $key, $label, $type = 'text', $description = '' ) {
	$value = get_post_meta( $post->ID, '_mebs_' . $key, true );
	printf( '<p><label for="mebs_%1$s"><strong>%2$s</strong></label><br>', esc_attr( $key ), esc_html( $label ) );
	printf( '<input class="widefat" type="%1$s" id="mebs_%2$s" name="mebs_%2$s" value="%3$s">', esc_attr( $type ), esc_attr( $key ), esc_attr( $value ) );
	if ( $description ) {
		echo '<span class="description">' . esc_html( $description ) . '</span>';
	}
	echo '</p>';
}

function mebs_service_meta_box( $post ) {
	wp_nonce_field( 'mebs_save_meta', 'mebs_meta_nonce' );
	mebs_meta_field( $post, 'eyebrow', __( 'Short label', 'mebs-construction' ) );
	mebs_meta_field( $post, 'cta_label', __( 'CTA label', 'mebs-construction' ) );
}

function mebs_project_meta_box( $post ) {
	wp_nonce_field( 'mebs_save_meta', 'mebs_meta_nonce' );
	mebs_meta_field( $post, 'location', __( 'Location', 'mebs-construction' ) );
	mebs_meta_field( $post, 'project_type', __( 'Project type', 'mebs-construction' ) );
	mebs_meta_field( $post, 'status', __( 'Status', 'mebs-construction' ), 'text', __( 'Use only a verified project status.', 'mebs-construction' ) );
}

function mebs_testimonial_meta_box( $post ) {
	wp_nonce_field( 'mebs_save_meta', 'mebs_meta_nonce' );
	mebs_meta_field( $post, 'reviewer_role', __( 'Reviewer context', 'mebs-construction' ) );
	mebs_meta_field( $post, 'source_url', __( 'Public source URL', 'mebs-construction' ), 'url' );
}

function mebs_save_meta( $post_id ) {
	if ( ! isset( $_POST['mebs_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mebs_meta_nonce'] ) ), 'mebs_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$fields = array( 'eyebrow', 'cta_label', 'location', 'project_type', 'status', 'reviewer_role', 'source_url' );
	foreach ( $fields as $field ) {
		if ( ! isset( $_POST[ 'mebs_' . $field ] ) ) {
			continue;
		}
		$value = 'source_url' === $field ? esc_url_raw( wp_unslash( $_POST[ 'mebs_' . $field ] ) ) : sanitize_text_field( wp_unslash( $_POST[ 'mebs_' . $field ] ) );
		update_post_meta( $post_id, '_mebs_' . $field, $value );
	}
}
add_action( 'save_post', 'mebs_save_meta' );
