<?php
/** Secure native contact/quotation form handler. @package Mebs_Construction */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mebs_contact_redirect( $status ) {
	$url = wp_get_referer() ? wp_get_referer() : home_url( '/contact/' );
	wp_safe_redirect( add_query_arg( 'contact-status', $status, remove_query_arg( 'contact-status', $url ) ) . '#project-inquiry' );
	exit;
}

function mebs_handle_contact_form() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
		mebs_contact_redirect( 'invalid' );
	}
	if ( ! isset( $_POST['mebs_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mebs_contact_nonce'] ) ), 'mebs_contact_submit' ) ) {
		mebs_contact_redirect( 'security' );
	}
	if ( ! empty( $_POST['company_website'] ) ) {
		mebs_contact_redirect( 'success' );
	}

	$ip_hash = hash_hmac( 'sha256', sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) ), wp_salt( 'nonce' ) );
	$rate_key = 'mebs_contact_' . substr( $ip_hash, 0, 32 );
	if ( get_transient( $rate_key ) ) {
		mebs_contact_redirect( 'rate' );
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$type    = sanitize_text_field( wp_unslash( $_POST['project_type'] ?? '' ) );
	$location= sanitize_text_field( wp_unslash( $_POST['location'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$consent = ! empty( $_POST['consent'] );

	if ( strlen( $name ) < 2 || ! is_email( $email ) || strlen( $message ) < 20 || ! $consent ) {
		mebs_contact_redirect( 'invalid' );
	}

	$recipient = sanitize_email( mebs_setting( 'email', get_option( 'admin_email' ) ) );
	if ( ! is_email( $recipient ) ) {
		$recipient = get_option( 'admin_email' );
	}
	$subject = sprintf( __( 'New project inquiry from %s', 'mebs-construction' ), $name );
	$body = implode( "\n", array(
		'Name: ' . $name,
		'Email: ' . $email,
		'Phone: ' . $phone,
		'Project type: ' . $type,
		'Location: ' . $location,
		'',
		'Message:',
		$message,
	) );
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
	set_transient( $rate_key, 1, MINUTE_IN_SECONDS );
	mebs_contact_redirect( wp_mail( $recipient, $subject, $body, $headers ) ? 'success' : 'mail' );
}
add_action( 'admin_post_mebs_contact', 'mebs_handle_contact_form' );
add_action( 'admin_post_nopriv_mebs_contact', 'mebs_handle_contact_form' );

function mebs_contact_notice() {
	$status = sanitize_key( wp_unslash( $_GET['contact-status'] ?? '' ) );
	$messages = array(
		'success'  => array( 'success', __( 'Thank you. Your project inquiry has been sent.', 'mebs-construction' ) ),
		'invalid'  => array( 'error', __( 'Please check the required fields and try again.', 'mebs-construction' ) ),
		'security' => array( 'error', __( 'Your session expired. Refresh the page and try again.', 'mebs-construction' ) ),
		'rate'     => array( 'error', __( 'Please wait a minute before sending another inquiry.', 'mebs-construction' ) ),
		'mail'     => array( 'error', __( 'The form could not send email. Please call, WhatsApp, or email MEBS directly.', 'mebs-construction' ) ),
	);
	if ( isset( $messages[ $status ] ) ) {
		printf( '<div class="form-notice form-notice--%1$s" role="status">%2$s</div>', esc_attr( $messages[ $status ][0] ), esc_html( $messages[ $status ][1] ) );
	}
}
