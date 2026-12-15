<?php
/**
 * Custom Meta Fields Registration
 *
 * @package University_Programs
 */

// Register meta fields for program CPT
function university_programs_register_meta_fields() {
    // Academic Year
    register_post_meta(
        'program',
        'academic_year',
        array(
            'show_in_rest'  => true,
            'single'        => true,
            'type'          => 'string',
            'description'   => __( 'Academic year for the program (e.g., 2025-26)', 'university-programs' ),
            'auth_callback' => function() {
                return current_user_can( 'edit_posts' );
            },
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    // Duration
    register_post_meta(
        'program',
        'duration',
        array(
            'show_in_rest'  => true,
            'single'        => true,
            'type'          => 'string',
            'description'   => __( 'Duration of the program (e.g., 3 Years)', 'university-programs' ),
            'auth_callback' => function() {
                return current_user_can( 'edit_posts' );
            },
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    // Content Sections (repeater)
    register_post_meta(
        'program',
        'content_sections',
        array(
            'show_in_rest'  => array(
                'schema' => array(
                    'type'  => 'array',
                    'items' => array(
                        'type'       => 'object',
                        'properties' => array(
                            'title'       => array(
                                'type' => 'string',
                            ),
                            'description' => array(
                                'type' => 'string',
                            ),
                            'image'       => array(
                                'type' => 'integer',
                            ),
                        ),
                    ),
                ),
            ),
            'single'        => true,
            'type'          => 'array',
            'description'   => __( 'Content sections with title, description, and optional image', 'university-programs' ),
            'auth_callback' => function() {
                return current_user_can( 'edit_posts' );
            },
            'sanitize_callback' => 'university_programs_sanitize_content_sections',
        )
    );
}
add_action( 'init', 'university_programs_register_meta_fields' );

// Sanitize content sections
function university_programs_sanitize_content_sections( $sections ) {
    if ( ! is_array( $sections ) ) {
        return array();
    }

    $sanitized = array();
    foreach ( $sections as $section ) {
        if ( ! is_array( $section ) ) {
            continue;
        }

        $sanitized[] = array(
            'title'       => isset( $section['title'] ) ? sanitize_text_field( $section['title'] ) : '',
            'description' => isset( $section['description'] ) ? sanitize_textarea_field( $section['description'] ) : '',
            'image'       => isset( $section['image'] ) ? absint( $section['image'] ) : 0,
        );
    }

    return $sanitized;
}

// Add custom metabox for React admin UI
function university_programs_add_meta_boxes() {
    add_meta_box(
        'university_programs_details',
        __( 'Program Details', 'university-programs' ),
        'university_programs_render_metabox',
        'program',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'university_programs_add_meta_boxes' );

// Render metabox with fallback to PHP-based UI
function university_programs_render_metabox( $post ) {
    // Add nonce for security
    wp_nonce_field( 'university_programs_save_meta', 'university_programs_meta_nonce' );

    // Get existing meta values
    $academic_year = get_post_meta( $post->ID, 'academic_year', true );
    $duration = get_post_meta( $post->ID, 'duration', true );
    $content_sections = get_post_meta( $post->ID, 'content_sections', true );

    if ( ! is_array( $content_sections ) || empty( $content_sections ) ) {
        $content_sections = array( array( 'title' => '', 'description' => '', 'image' => 0 ) );
    }

    // Try to load React metabox if build exists
    $build_js = get_template_directory() . '/build/index.js';
    $build_css = get_template_directory() . '/build/style-index.css';

    if ( file_exists( $build_js ) && file_exists( $build_css ) ) {
        // The React editor uses the native WordPress Media Library.
        wp_enqueue_media();

        // React build exists - use React UI
        wp_enqueue_script( 'programs-admin-metabox', get_template_directory_uri() . '/build/index.js', array( 'wp-element', 'wp-api-fetch', 'wp-i18n', 'wp-components', 'wp-data' ), UNIVERSITY_PROGRAMS_VERSION, true );
        wp_enqueue_style( 'programs-admin-metabox', get_template_directory_uri() . '/build/style-index.css', array( 'wp-components' ), UNIVERSITY_PROGRAMS_VERSION );

        wp_localize_script( 'programs-admin-metabox', 'programMetaData', array(
            'postId'          => $post->ID,
            'academicYear'    => $academic_year,
            'duration'        => $duration,
            'contentSections' => $content_sections,
            'nonce'           => wp_create_nonce( 'wp_rest' ),
            'restUrl'         => rest_url(),
        ) );

        echo '<div id="program-meta-root"></div>';
        echo '<div class="program-meta-loading" style="padding: 20px; text-align: center;">';
        echo '<p>' . esc_html__( 'Loading program details editor...', 'university-programs' ) . '</p>';
        echo '</div>';
    } else {
        // Fallback: Use traditional PHP-based metabox
        university_programs_render_php_metabox( $post, $academic_year, $duration, $content_sections );
    }
}

// Render PHP-based metabox (fallback when React build not available)
function university_programs_render_php_metabox( $post, $academic_year, $duration, $content_sections ) {
    ?>
    <div class="program-metabox-php">
        <p class="description">
            <?php esc_html_e( 'Enter the program details below. These fields will be displayed on the frontend.', 'university-programs' ); ?>
        </p>

        <div class="metabox-field">
            <label for="academic_year"><?php esc_html_e( 'Academic Year', 'university-programs' ); ?></label>
            <input type="text" id="academic_year" name="academic_year" value="<?php echo esc_attr( $academic_year ); ?>" placeholder="e.g., 2025-26" class="widefat" />
            <p class="description"><?php esc_html_e( 'Enter the academic year (e.g., 2025-26)', 'university-programs' ); ?></p>
        </div>

        <div class="metabox-field">
            <label for="duration"><?php esc_html_e( 'Duration', 'university-programs' ); ?></label>
            <input type="text" id="duration" name="duration" value="<?php echo esc_attr( $duration ); ?>" placeholder="e.g., 3 Years" class="widefat" />
            <p class="description"><?php esc_html_e( 'Enter the program duration', 'university-programs' ); ?></p>
        </div>

        <div class="metabox-field content-sections-field">
            <label><?php esc_html_e( 'Content Sections', 'university-programs' ); ?></label>
            <div id="content-sections-container">
                <?php
                $section_counter = 0;
                foreach ( $content_sections as $section ) :
                    $section_counter++;
                    ?>
                    <div class="content-section-row" data-section-index="<?php echo esc_attr( $section_counter ); ?>">
                        <div class="section-header">
                            <span class="section-title-display"><?php echo esc_html( $section['title'] ? $section['title'] : 'Section ' . $section_counter ); ?></span>
                            <button type="button" class="button-link-delete remove-section" aria-label="<?php esc_attr_e( 'Remove section', 'university-programs' ); ?>">×</button>
                        </div>
                        <div class="section-fields">
                            <label>
                                <?php esc_html_e( 'Title', 'university-programs' ); ?>
                                <input type="text" name="content_sections[<?php echo esc_attr( $section_counter ); ?>][title]" value="<?php echo esc_attr( isset( $section['title'] ) ? $section['title'] : '' ); ?>" class="widefat section-title-input" />
                            </label>
                            <label>
                                <?php esc_html_e( 'Description', 'university-programs' ); ?>
                                <textarea name="content_sections[<?php echo esc_attr( $section_counter ); ?>][description]" rows="3" class="widefat"><?php echo esc_textarea( isset( $section['description'] ) ? $section['description'] : '' ); ?></textarea>
                            </label>
                            <label>
                                <?php esc_html_e( 'Image ID (optional)', 'university-programs' ); ?>
                                <input type="number" name="content_sections[<?php echo esc_attr( $section_counter ); ?>][image]" value="<?php echo esc_attr( isset( $section['image'] ) ? $section['image'] : 0 ); ?>" class="widefat" min="0" />
                                <p class="description"><?php esc_html_e( 'Enter WordPress media library image ID', 'university-programs' ); ?></p>
                            </label>
                        </div>
                    </div>
                    <?php
                endforeach;
                ?>
            </div>
            <button type="button" id="add-content-section" class="button button-secondary">
                <?php esc_html_e( 'Add Section', 'university-programs' ); ?>
            </button>
            <p class="description"><?php esc_html_e( 'Add content sections with titles, descriptions, and optional images.', 'university-programs' ); ?></p>
        </div>
    </div>

    <style>
    .program-metabox-php .metabox-field {
        margin-bottom: 20px;
    }
    .program-metabox-php label {
        display: block;
        font-weight: 600;
        margin-bottom: 5px;
    }
    .program-metabox-php .description {
        color: #666;
        font-style: italic;
    }
    .content-section-row {
        border: 1px solid #ddd;
        border-radius: 4px;
        margin-bottom: 10px;
        background: #f9f9f9;
    }
    .content-section-row .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        background: #eee;
        border-bottom: 1px solid #ddd;
    }
    .content-section-row .section-title-display {
        font-weight: 600;
    }
    .content-section-row .section-fields {
        padding: 10px;
    }
    .content-section-row .section-fields label {
        margin-bottom: 10px;
    }
    .button-link-delete {
        color: #a00;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 20px;
        line-height: 1;
    }
    .button-link-delete:hover {
        color: #dc3232;
    }
    </style>

    <script>
    jQuery(document).ready(function($) {
        var sectionCount = <?php echo esc_js( $section_counter ); ?>;

        // Update section title display on input change
        $('#content-sections-container').on('input', '.section-title-input', function() {
            var title = $(this).val();
            var display = $(this).closest('.section-fields').prev('.section-header').find('.section-title-display');
            display.text(title || 'Untitled Section');
        });

        // Add new section
        $('#add-content-section').on('click', function() {
            sectionCount++;
            var html = '<div class="content-section-row" data-section-index="' + sectionCount + '">' +
                '<div class="section-header">' +
                    '<span class="section-title-display">Section ' + sectionCount + '</span>' +
                    '<button type="button" class="button-link-delete remove-section" aria-label="Remove section">×</button>' +
                '</div>' +
                '<div class="section-fields">' +
                    '<label>Title<input type="text" name="content_sections[' + sectionCount + '][title]" class="widefat section-title-input" /></label>' +
                    '<label>Description<textarea name="content_sections[' + sectionCount + '][description]" rows="3" class="widefat"></textarea></label>' +
                    '<label>Image ID (optional)<input type="number" name="content_sections[' + sectionCount + '][image]" value="0" class="widefat" min="0" /><p class="description">Enter WordPress media library image ID</p></label>' +
                '</div>' +
            '</div>';
            $('#content-sections-container').append(html);
        });

        // Remove section
        $('#content-sections-container').on('click', '.remove-section', function() {
            if ($('.content-section-row').length > 1) {
                $(this).closest('.content-section-row').remove();
            } else {
                alert('<?php echo esc_js( __( 'At least one section is required', 'university-programs' ) ); ?>');
            }
        });
    });
    </script>
    <?php
}

// Save meta box data (handles both React and PHP metabox)
function university_programs_save_meta_box( $post_id ) {
    // Check if nonce is set
    if ( ! isset( $_POST['university_programs_meta_nonce'] ) ) {
        return;
    }

    // Verify nonce
    if ( ! wp_verify_nonce( $_POST['university_programs_meta_nonce'], 'university_programs_save_meta' ) ) {
        return;
    }

    // Check if autosave
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    // Check user permissions
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Save Academic Year
    if ( isset( $_POST['academic_year'] ) ) {
        update_post_meta( $post_id, 'academic_year', sanitize_text_field( $_POST['academic_year'] ) );
    }

    // Save Duration
    if ( isset( $_POST['duration'] ) ) {
        update_post_meta( $post_id, 'duration', sanitize_text_field( $_POST['duration'] ) );
    }

    // Save Content Sections (from PHP metabox)
    if ( isset( $_POST['content_sections'] ) && is_array( $_POST['content_sections'] ) ) {
        $sections = array();
        foreach ( $_POST['content_sections'] as $section ) {
            if ( ! empty( $section['title'] ) || ! empty( $section['description'] ) ) {
                $sections[] = array(
                    'title'       => sanitize_text_field( $section['title'] ),
                    'description' => sanitize_textarea_field( $section['description'] ),
                    'image'       => isset( $section['image'] ) ? absint( $section['image'] ) : 0,
                );
            }
        }
        if ( ! empty( $sections ) ) {
            update_post_meta( $post_id, 'content_sections', $sections );
        }
    }
}
add_action( 'save_post_program', 'university_programs_save_meta_box' );

// Add REST API support for saving meta
function university_programs_rest_save_meta( $request ) {
    $post_id = $request->get_param( 'post_id' );
    $academic_year = $request->get_param( 'academic_year' );
    $duration = $request->get_param( 'duration' );
    $content_sections = $request->get_param( 'content_sections' );

    // The REST cookie authentication layer validates X-WP-Nonce before this
    // callback. Keep the capability check here as a second permission guard.
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return new WP_Error( 'rest_forbidden', __( 'You do not have permission to edit this post.', 'university-programs' ), array( 'status' => 403 ) );
    }

    // Verify post type
    $post = get_post( $post_id );
    if ( ! $post || 'program' !== $post->post_type ) {
        return new WP_Error( 'rest_invalid_post', __( 'Invalid post ID or post type.', 'university-programs' ), array( 'status' => 404 ) );
    }

    // Validate and sanitize values before writing them to post meta.
    if ( null !== $academic_year ) {
        $academic_year = sanitize_text_field( $academic_year );
        if ( strlen( $academic_year ) > 32 ) {
            return new WP_Error( 'rest_invalid_academic_year', __( 'Academic year is too long.', 'university-programs' ), array( 'status' => 400 ) );
        }
        update_post_meta( $post_id, 'academic_year', $academic_year );
    }

    if ( null !== $duration ) {
        $duration = sanitize_text_field( $duration );
        if ( strlen( $duration ) > 64 ) {
            return new WP_Error( 'rest_invalid_duration', __( 'Duration is too long.', 'university-programs' ), array( 'status' => 400 ) );
        }
        update_post_meta( $post_id, 'duration', $duration );
    }

    if ( null !== $content_sections ) {
        if ( ! is_array( $content_sections ) || count( $content_sections ) > 50 ) {
            return new WP_Error( 'rest_invalid_content_sections', __( 'Content sections must be a list of no more than 50 items.', 'university-programs' ), array( 'status' => 400 ) );
        }
        $sanitized_sections = university_programs_sanitize_content_sections( $content_sections );
        foreach ( $sanitized_sections as $section ) {
            if ( strlen( $section['title'] ) > 120 || strlen( $section['description'] ) > 5000 ) {
                return new WP_Error( 'rest_invalid_content_section', __( 'A content section is too long.', 'university-programs' ), array( 'status' => 400 ) );
            }
        }
        update_post_meta( $post_id, 'content_sections', $sanitized_sections );
    }

    return rest_ensure_response( array(
        'success' => true,
        'message' => __( 'Program details saved successfully.', 'university-programs' ),
    ) );
}

// Register REST route for saving meta
function university_programs_register_meta_routes() {
    register_rest_route(
        'programs/v1',
        '/meta/save',
        array(
            'methods'             => 'POST',
            'callback'            => 'university_programs_rest_save_meta',
            'permission_callback' => function() {
                return current_user_can( 'edit_posts' );
            },
            'args'                => array(
                'post_id'          => array(
                    'required'          => true,
                    'type'              => 'integer',
                    'sanitize_callback' => 'absint',
                ),
                'academic_year'    => array(
                    'type'              => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'duration'         => array(
                    'type'              => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'content_sections' => array(
                    'type' => 'array',
                ),
            ),
        )
    );
}
add_action( 'rest_api_init', 'university_programs_register_meta_routes' );
