<?php
/**
 * REST API Endpoints
 *
 * @package University_Programs
 */

// Register REST API routes
function university_programs_register_rest_routes() {
    // Click tracking endpoint
    register_rest_route(
        'programs/v1',
        '/track',
        array(
            'methods'             => 'POST',
            'callback'            => 'university_programs_track_click',
            'permission_callback' => '__return_true', // Public endpoint with strict validation
            'args'                => array(
                'type'         => array(
                    'required'          => true,
                    'type'              => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'event'        => array(
                    'required'          => true,
                    'type'              => 'string',
                    'sanitize_callback' => 'sanitize_key',
                ),
                'link'         => array(
                    'type' => 'object',
                ),
                'button'       => array(
                    'type' => 'object',
                ),
                'content_data' => array(
                    'required' => true,
                    'type'     => 'object',
                ),
            ),
        )
    );

    // Get programs by type
    register_rest_route(
        'programs/v1',
        '/list',
        array(
            'methods'             => 'GET',
            'callback'            => 'university_programs_rest_get_programs',
            'permission_callback' => '__return_true',
            'args'                => array(
                'program_type' => array(
                    'type'              => 'string',
                    'sanitize_callback' => 'sanitize_key',
                ),
                'per_page'     => array(
                    'type'              => 'integer',
                    'default'           => 20,
                    'sanitize_callback' => 'absint',
                ),
            ),
        )
    );
}
add_action( 'rest_api_init', 'university_programs_register_rest_routes' );

// Track click handler
function university_programs_track_click( WP_REST_Request $request ) {
    // Get the payload
    $payload = array(
        'type'         => $request->get_param( 'type' ),
        'event'        => $request->get_param( 'event' ),
        'content_data' => $request->get_param( 'content_data' ),
    );

    // Add event-specific fields
    if ( 'link' === $payload['event'] ) {
        $link = $request->get_param( 'link' );
        if ( $link ) {
            $payload['link'] = $link;
        }
    } elseif ( 'button' === $payload['event'] ) {
        $button = $request->get_param( 'button' );
        if ( $button ) {
            $payload['button'] = $button;
        }
    }

    // Validate payload
    if ( ! university_programs_validate_payload( $payload ) ) {
        return new WP_Error(
            'invalid_payload',
            __( 'Invalid tracking payload.', 'university-programs' ),
            array( 'status' => 400 )
        );
    }

    // Sanitize payload
    $sanitized_payload = university_programs_sanitize_payload( $payload );

    // Write to log file
    $success = university_programs_write_to_log( $sanitized_payload );

    if ( ! $success ) {
        return new WP_Error(
            'log_write_failed',
            __( 'Failed to write to log file.', 'university-programs' ),
            array( 'status' => 500 )
        );
    }

    return rest_ensure_response( array(
        'success' => true,
        'message' => __( 'Event tracked successfully.', 'university-programs' ),
    ) );
}

// Get programs REST handler
function university_programs_rest_get_programs( WP_REST_Request $request ) {
    $program_type = $request->get_param( 'program_type' );
    $per_page = $request->get_param( 'per_page' );

    $args = array(
        'post_type'      => 'program',
        'post_status'    => 'publish',
        'posts_per_page' => $per_page,
        'orderby'        => 'title',
        'order'          => 'ASC',
    );

    // Filter by program type if specified
    if ( $program_type && 'all' !== $program_type ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'program-type',
                'field'    => 'slug',
                'terms'    => $program_type,
            ),
        );
    }

    $query = new WP_Query( $args );
    $programs = array();

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $post_id = get_the_ID();

            // Get program types
            $types = wp_get_post_terms( $post_id, 'program-type' );
            $type_names = array();
            foreach ( $types as $type ) {
                $type_names[] = $type->name;
            }

            // Get meta fields
            $academic_year = get_post_meta( $post_id, 'academic_year', true );
            $duration = get_post_meta( $post_id, 'duration', true );

            // Get featured image
            $featured_image = '';
            if ( has_post_thumbnail( $post_id ) ) {
                $featured_image = get_the_post_thumbnail_url( $post_id, 'program-card' );
            }

            $programs[] = array(
                'id'            => $post_id,
                'title'         => get_the_title(),
                'excerpt'       => get_the_excerpt(),
                'permalink'     => get_permalink(),
                'featured_image' => $featured_image,
                'program_types' => $type_names,
                'academic_year' => $academic_year,
                'duration'      => $duration,
            );
        }
        wp_reset_postdata();
    }

    return rest_ensure_response( array(
        'success'  => true,
        'programs' => $programs,
        'total'    => $query->found_posts,
    ) );
}