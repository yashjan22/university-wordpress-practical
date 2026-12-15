<?php
/**
 * Click Tracking Helper Functions
 *
 * @package University_Programs
 */

// Helper function to generate tracking attributes
function program_track_attr( $event_type, $label, $section_name, $ui_component ) {
    // Build the tracking payload
    $tracking_data = array(
        'type'         => 'click',
        'event'        => sanitize_key( $event_type ), // 'link' or 'button'
        'content_data' => array(
            'sectionName' => sanitize_text_field( $section_name ),
            'uiComponent' => sanitize_text_field( $ui_component ),
        ),
    );

    // Add label based on event type
    if ( 'link' === $event_type ) {
        $tracking_data['link'] = array( 'label' => sanitize_key( $label ) );
    } elseif ( 'button' === $event_type ) {
        $tracking_data['button'] = array( 'label' => sanitize_key( $label ) );
    }

    // Return properly escaped data-track attribute
    return 'data-track="' . esc_attr( wp_json_encode( $tracking_data ) ) . '"';
}

// Get tracking log directory
function university_programs_get_log_dir() {
    $upload_dir = wp_upload_dir();
    $log_dir = $upload_dir['basedir'] . '/logs';

    // Allow filtering the log directory
    $log_dir = apply_filters( 'university_programs_log_directory', $log_dir );

    return $log_dir;
}

// Get tracking log file path
function university_programs_get_log_file() {
    $log_dir = university_programs_get_log_dir();

    // Use daily log files for rotation
    $date = gmdate( 'Y-m-d' );
    $log_file = $log_dir . '/tracking-' . $date . '.log';

    // Allow filtering the log file path
    $log_file = apply_filters( 'university_programs_log_file', $log_file );

    return $log_file;
}

// Create log directory if it doesn't exist
function university_programs_create_log_dir() {
    $log_dir = university_programs_get_log_dir();

    if ( ! file_exists( $log_dir ) ) {
        wp_mkdir_p( $log_dir );

        // Create .htaccess to deny direct access
        $htaccess_file = $log_dir . '/.htaccess';
        if ( ! file_exists( $htaccess_file ) ) {
            $htaccess_content = "Order Deny,Allow\nDeny from all";
            file_put_contents( $htaccess_file, $htaccess_content );
        }

        // Create index.php to prevent directory listing
        $index_file = $log_dir . '/index.php';
        if ( ! file_exists( $index_file ) ) {
            file_put_contents( $index_file, '<?php // Silence is golden' );
        }
    }
}

// Write tracking event to log file
function university_programs_write_to_log( $payload ) {
    // Ensure log directory exists
    university_programs_create_log_dir();

    $log_file = university_programs_get_log_file();

    // Build log entry with server-added fields
    $log_entry = array(
        'timestamp' => gmdate( 'c' ), // ISO 8601 format
        'page_url'  => isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( $_SERVER['HTTP_REFERER'] ) : '',
        'payload'   => $payload,
    );

    // Convert to JSON (single line)
    $json_line = wp_json_encode( $log_entry, JSON_UNESCAPED_SLASHES ) . "\n";

    // Write to file with exclusive lock
    $file_handle = fopen( $log_file, 'a' );
    if ( $file_handle ) {
        if ( flock( $file_handle, LOCK_EX ) ) {
            fwrite( $file_handle, $json_line );
            flock( $file_handle, LOCK_UN );
        }
        fclose( $file_handle );
        return true;
    }

    return false;
}

// Validate tracking payload
function university_programs_validate_payload( $payload ) {
    // Check required fields
    if ( ! isset( $payload['type'] ) || 'click' !== $payload['type'] ) {
        return false;
    }

    if ( ! isset( $payload['event'] ) || ! in_array( $payload['event'], array( 'link', 'button' ), true ) ) {
        return false;
    }

    // Validate event-specific fields
    if ( 'link' === $payload['event'] ) {
        if ( ! isset( $payload['link']['label'] ) || empty( $payload['link']['label'] ) ) {
            return false;
        }
    } elseif ( 'button' === $payload['event'] ) {
        if ( ! isset( $payload['button']['label'] ) || empty( $payload['button']['label'] ) ) {
            return false;
        }
    }

    // Validate content_data
    if ( ! isset( $payload['content_data'] ) || ! is_array( $payload['content_data'] ) ) {
        return false;
    }

    if ( ! isset( $payload['content_data']['sectionName'] ) || ! isset( $payload['content_data']['uiComponent'] ) ) {
        return false;
    }

    return true;
}

// Sanitize tracking payload
function university_programs_sanitize_payload( $payload ) {
    $sanitized = array(
        'type'  => 'click',
        'event' => sanitize_key( $payload['event'] ),
    );

    // Sanitize event-specific fields
    if ( 'link' === $payload['event'] && isset( $payload['link'] ) ) {
        $sanitized['link'] = array(
            'label' => sanitize_key( $payload['link']['label'] ),
        );
    } elseif ( 'button' === $payload['event'] && isset( $payload['button'] ) ) {
        $sanitized['button'] = array(
            'label' => sanitize_key( $payload['button']['label'] ),
        );
    }

    // Sanitize content_data
    if ( isset( $payload['content_data'] ) ) {
        $sanitized['content_data'] = array(
            'sectionName' => sanitize_text_field( $payload['content_data']['sectionName'] ),
            'uiComponent' => sanitize_text_field( $payload['content_data']['uiComponent'] ),
        );
    }

    return $sanitized;
}

// Clean up old log files (bonus feature)
function university_programs_cleanup_old_logs() {
    $log_dir = university_programs_get_log_dir();

    if ( ! is_dir( $log_dir ) ) {
        return;
    }

    $files = glob( $log_dir . '/tracking-*.log' );
    $retention_days = 30;
    $cutoff_time = time() - ( $retention_days * DAY_IN_SECONDS );

    foreach ( $files as $file ) {
        if ( filemtime( $file ) < $cutoff_time ) {
            wp_delete_file( $file );
        }
    }
}

// Schedule log cleanup (bonus feature)
function university_programs_schedule_log_cleanup() {
    if ( ! wp_next_scheduled( 'university_programs_cleanup_logs' ) ) {
        wp_schedule_event( time(), 'daily', 'university_programs_cleanup_logs' );
    }
}
add_action( 'wp', 'university_programs_schedule_log_cleanup' );
add_action( 'university_programs_cleanup_logs', 'university_programs_cleanup_old_logs' );

// Get sample log entries for README
function university_programs_get_sample_logs( $limit = 10 ) {
    $log_file = university_programs_get_log_file();

    if ( ! file_exists( $log_file ) ) {
        return array();
    }

    $lines = file( $log_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES );

    if ( ! $lines ) {
        return array();
    }

    // Get last N lines
    $sample_lines = array_slice( $lines, -$limit );

    return $sample_lines;
}