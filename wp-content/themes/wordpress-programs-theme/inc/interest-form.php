<?php
/** Register-your-interest form delivery. */

function university_programs_configure_smtp( $phpmailer ) {
    if ( ! defined( 'UNIVERSITY_SMTP_USER' ) || ! defined( 'UNIVERSITY_SMTP_PASS' ) ) {
        return;
    }

    $phpmailer->isSMTP();
    $phpmailer->Host       = defined( 'UNIVERSITY_SMTP_HOST' ) ? UNIVERSITY_SMTP_HOST : 'smtp.gmail.com';
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Port       = defined( 'UNIVERSITY_SMTP_PORT' ) ? UNIVERSITY_SMTP_PORT : 587;
    $phpmailer->SMTPSecure = defined( 'UNIVERSITY_SMTP_ENCRYPTION' ) ? UNIVERSITY_SMTP_ENCRYPTION : 'tls';
    $phpmailer->Username   = UNIVERSITY_SMTP_USER;
    $phpmailer->Password   = UNIVERSITY_SMTP_PASS;
    $phpmailer->From       = UNIVERSITY_SMTP_USER;
    $phpmailer->FromName   = 'University of Aberdeen Mumbai';
}
add_action( 'phpmailer_init', 'university_programs_configure_smtp' );

function university_programs_smtp_from_email( $from_email ) {
	return defined( 'UNIVERSITY_SMTP_USER' ) && is_email( UNIVERSITY_SMTP_USER ) ? UNIVERSITY_SMTP_USER : $from_email;
}
add_filter( 'wp_mail_from', 'university_programs_smtp_from_email' );

function university_programs_smtp_from_name( $from_name ) {
	return defined( 'UNIVERSITY_SMTP_USER' ) && is_email( UNIVERSITY_SMTP_USER ) ? 'University of Aberdeen Mumbai' : $from_name;
}
add_filter( 'wp_mail_from_name', 'university_programs_smtp_from_name' );

function university_programs_register_interest_route() {
	register_rest_route( 'programs/v1', '/interest/nonce', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'university_programs_interest_nonce',
		'permission_callback' => '__return_true',
	) );

    register_rest_route( 'programs/v1', '/interest', array(
        'methods'             => WP_REST_Server::CREATABLE,
        'callback'            => 'university_programs_submit_interest',
        'permission_callback' => '__return_true',
    ) );
}
add_action( 'rest_api_init', 'university_programs_register_interest_route' );

function university_programs_interest_nonce() {
	$response = rest_ensure_response( array( 'nonce' => wp_create_nonce( 'university_interest_form' ) ) );
	$response->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
	return $response;
}

function university_programs_submit_interest( WP_REST_Request $request ) {
    $nonce = sanitize_text_field( (string) $request->get_param( 'nonce' ) );
    if ( ! wp_verify_nonce( $nonce, 'university_interest_form' ) ) {
        return new WP_Error( 'invalid_nonce', __( 'The form session expired. Please refresh and try again.', 'university-programs' ), array( 'status' => 403 ) );
    }

    $fields = array(
        'enquiry'   => sanitize_text_field( (string) $request->get_param( 'enquiry' ) ),
        'level'     => sanitize_text_field( (string) $request->get_param( 'level' ) ),
        'programme' => sanitize_text_field( (string) $request->get_param( 'programme' ) ),
        'firstName' => sanitize_text_field( (string) $request->get_param( 'firstName' ) ),
        'lastName'  => sanitize_text_field( (string) $request->get_param( 'lastName' ) ),
        'country'   => sanitize_text_field( (string) $request->get_param( 'country' ) ),
        'city'      => sanitize_text_field( (string) $request->get_param( 'city' ) ),
        'phone'     => sanitize_text_field( (string) $request->get_param( 'phone' ) ),
        'email'     => sanitize_email( (string) $request->get_param( 'email' ) ),
    );

    foreach ( $fields as $value ) {
        if ( '' === $value ) {
            return new WP_Error( 'missing_field', __( 'Please complete all required fields.', 'university-programs' ), array( 'status' => 400 ) );
        }
    }
    if ( ! is_email( $fields['email'] ) ) {
        return new WP_Error( 'invalid_email', __( 'Please enter a valid email address.', 'university-programs' ), array( 'status' => 400 ) );
    }

    $recipient = defined( 'UNIVERSITY_SMTP_RECIPIENT' ) ? UNIVERSITY_SMTP_RECIPIENT : UNIVERSITY_SMTP_USER;
    $message   = "A new enquiry was submitted on the University of Aberdeen Mumbai website.\n\n";
    foreach ( $fields as $label => $value ) {
        $message .= ucfirst( $label ) . ': ' . $value . "\n";
    }
    $headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $fields['firstName'] . ' ' . $fields['lastName'] . ' <' . $fields['email'] . '>' );

    if ( ! is_email( $recipient ) || ! wp_mail( $recipient, 'New register-your-interest enquiry', $message, $headers ) ) {
        return new WP_Error( 'mail_failed', __( 'We could not send your enquiry. Please try again later.', 'university-programs' ), array( 'status' => 500 ) );
    }

    return rest_ensure_response( array( 'success' => true ) );
}
