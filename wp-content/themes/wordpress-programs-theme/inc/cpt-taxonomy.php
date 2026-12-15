<?php
/**
 * Custom Post Type and Taxonomy Registration
 *
 * @package University_Programs
 */

// Register program CPT
function university_programs_register_cpt() {
    $labels = array(
        'name'                  => _x( 'Programs', 'Post type general name', 'university-programs' ),
        'singular_name'         => _x( 'Program', 'Post type singular name', 'university-programs' ),
        'menu_name'             => _x( 'Programs', 'Admin Menu text', 'university-programs' ),
        'name_admin_bar'        => _x( 'Program', 'Add New on Toolbar', 'university-programs' ),
        'add_new'               => __( 'Add New', 'university-programs' ),
        'add_new_item'          => __( 'Add New Program', 'university-programs' ),
        'new_item'              => __( 'New Program', 'university-programs' ),
        'edit_item'             => __( 'Edit Program', 'university-programs' ),
        'view_item'             => __( 'View Program', 'university-programs' ),
        'all_items'             => __( 'All Programs', 'university-programs' ),
        'search_items'          => __( 'Search Programs', 'university-programs' ),
        'parent_item_colon'     => __( 'Parent Programs:', 'university-programs' ),
        'not_found'             => __( 'No programs found.', 'university-programs' ),
        'not_found_in_trash'    => __( 'No programs found in Trash.', 'university-programs' ),
        'featured_image'        => _x( 'Program Cover Image', 'Overrides the "Featured Image" phrase', 'university-programs' ),
        'set_featured_image'    => _x( 'Set cover image', 'Overrides the "Set featured image" phrase', 'university-programs' ),
        'remove_featured_image' => _x( 'Remove cover image', 'Overrides the "Remove featured image" phrase', 'university-programs' ),
        'use_featured_image'    => _x( 'Use as cover image', 'Overrides the "Use as featured image" phrase', 'university-programs' ),
        'archives'              => _x( 'Program archives', 'The post type archive label used in nav menus', 'university-programs' ),
        'insert_into_item'      => _x( 'Insert into program', 'Overrides the "Insert into post"/"Insert into page" phrase', 'university-programs' ),
        'uploaded_to_this_item' => _x( 'Uploaded to this program', 'Overrides the "Uploaded to this post"/"Uploaded to this page" phrase', 'university-programs' ),
        'filter_items_list'     => _x( 'Filter programs list', 'Screen reader text for the filter links', 'university-programs' ),
        'items_list_navigation' => _x( 'Programs list navigation', 'Screen reader text for the pagination', 'university-programs' ),
        'items_list'            => _x( 'Programs list', 'Screen reader text for the items list', 'university-programs' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'programmes' ),
        'capability_type'    => 'post',
        'has_archive'        => 'programmes',
        'hierarchical'       => false,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-welcome-learn-more',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
        'show_in_rest'       => true,
        'rest_base'          => 'programs',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
    );

    register_post_type( 'program', $args );
}
add_action( 'init', 'university_programs_register_cpt' );

// Register program-type taxonomy
function university_programs_register_taxonomy() {
    $labels = array(
        'name'              => _x( 'Program Types', 'taxonomy general name', 'university-programs' ),
        'singular_name'     => _x( 'Program Type', 'taxonomy singular name', 'university-programs' ),
        'search_items'      => __( 'Search Program Types', 'university-programs' ),
        'all_items'         => __( 'All Program Types', 'university-programs' ),
        'parent_item'       => __( 'Parent Program Type', 'university-programs' ),
        'parent_item_colon' => __( 'Parent Program Type:', 'university-programs' ),
        'edit_item'         => __( 'Edit Program Type', 'university-programs' ),
        'update_item'       => __( 'Update Program Type', 'university-programs' ),
        'add_new_item'      => __( 'Add New Program Type', 'university-programs' ),
        'new_item_name'     => __( 'New Program Type Name', 'university-programs' ),
        'menu_name'         => __( 'Program Types', 'university-programs' ),
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'programmes' ),
        'show_in_rest'      => true,
        'rest_base'         => 'program-types',
        'rest_controller_class' => 'WP_REST_Terms_Controller',
    );

    register_taxonomy( 'program-type', array( 'program' ), $args );
}
add_action( 'init', 'university_programs_register_taxonomy' );

// Create default terms
function university_programs_create_default_terms() {
    // Check if terms already exist
    $undergraduate = term_exists( 'undergraduate', 'program-type' );
    $postgraduate = term_exists( 'postgraduate', 'program-type' );

    // Create Undergraduate term if doesn't exist
    if ( ! $undergraduate ) {
        wp_insert_term(
            'Undergraduate',
            'program-type',
            array(
                'slug'        => 'undergraduate',
                'description' => 'Undergraduate programs for bachelor\'s degrees',
            )
        );
    }

    // Create Postgraduate term if doesn't exist
    if ( ! $postgraduate ) {
        wp_insert_term(
            'Postgraduate',
            'program-type',
            array(
                'slug'        => 'postgraduate',
                'description' => 'Postgraduate programs for master\'s and doctoral degrees',
            )
        );
    }
}
add_action( 'init', 'university_programs_create_default_terms', 20 );

// Add custom rewrite rules for frontend routing
function university_programs_custom_rewrite_rules() {
    // All programs archive: /programmes
    add_rewrite_rule(
        '^programmes/?$',
        'index.php?post_type=program',
        'top'
    );

    // Program type archives: /programmes/undergraduate or /programmes/postgraduate
    add_rewrite_rule(
        '^programmes/(undergraduate|postgraduate)/?$',
        'index.php?program-type=$matches[1]',
        'top'
    );

    // Single program: /programmes/{program-slug}
    add_rewrite_rule(
        '^programmes/([^/]+)/?$',
        'index.php?program=$matches[1]',
        'top'
    );
}
add_action( 'init', 'university_programs_custom_rewrite_rules', 10, 0 );

// Flush rewrite rules on theme activation
function university_programs_flush_rewrites() {
    university_programs_register_cpt();
    university_programs_register_taxonomy();
    university_programs_custom_rewrite_rules();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'university_programs_flush_rewrites' );

// Create sample programs
function university_programs_create_sample_data() {
    // Check if sample data already exists
    $existing_programs = get_posts( array(
        'post_type'      => 'program',
        'posts_per_page' => 1,
        'post_status'    => 'any',
    ) );

    if ( ! empty( $existing_programs ) ) {
        return; // Sample data already exists
    }

    // Get term IDs
    $undergraduate_term = get_term_by( 'slug', 'undergraduate', 'program-type' );
    $postgraduate_term = get_term_by( 'slug', 'postgraduate', 'program-type' );

    if ( ! $undergraduate_term || ! $postgraduate_term ) {
        return; // Terms not created yet
    }

    // Undergraduate programs
    $undergraduate_programs = array(
        array(
            'title'        => 'Computer Science',
            'academic_year' => '2025-26',
            'duration'     => '3 Years',
            'excerpt'      => 'Learn programming, algorithms, and software development with hands-on projects.',
        ),
        array(
            'title'        => 'Business Administration',
            'academic_year' => '2025-26',
            'duration'     => '4 Years',
            'excerpt'      => 'Develop leadership and management skills for the modern business world.',
        ),
        array(
            'title'        => 'Mechanical Engineering',
            'academic_year' => '2025-26',
            'duration'     => '4 Years',
            'excerpt'      => 'Design and build mechanical systems with cutting-edge technology.',
        ),
        array(
            'title'        => 'Psychology',
            'academic_year' => '2025-26',
            'duration'     => '3 Years',
            'excerpt'      => 'Explore human behavior, cognition, and mental health.',
        ),
        array(
            'title'        => 'Graphic Design',
            'academic_year' => '2025-26',
            'duration'     => '3 Years',
            'excerpt'      => 'Create visual communications through art and technology.',
        ),
    );

    // Postgraduate programs
    $postgraduate_programs = array(
        array(
            'title'        => 'Master of Data Science',
            'academic_year' => '2025-26',
            'duration'     => '2 Years',
            'excerpt'      => 'Advanced analytics, machine learning, and big data technologies.',
        ),
        array(
            'title'        => 'MBA in Finance',
            'academic_year' => '2025-26',
            'duration'     => '2 Years',
            'excerpt'      => 'Strategic financial management and investment analysis.',
        ),
        array(
            'title'        => 'Master of Architecture',
            'academic_year' => '2025-26',
            'duration'     => '2 Years',
            'excerpt'      => 'Innovative design thinking and sustainable building practices.',
        ),
        array(
            'title'        => 'Master of Public Health',
            'academic_year' => '2025-26',
            'duration'     => '2 Years',
            'excerpt'      => 'Epidemiology, health policy, and global health challenges.',
        ),
        array(
            'title'        => 'PhD in Artificial Intelligence',
            'academic_year' => '2025-26',
            'duration'     => '4 Years',
            'excerpt'      => 'Research-focused program in AI, neural networks, and deep learning.',
        ),
    );

    // Create undergraduate programs
    foreach ( $undergraduate_programs as $program_data ) {
        $post_id = wp_insert_post( array(
            'post_title'   => $program_data['title'],
            'post_content' => 'This is a comprehensive ' . $program_data['title'] . ' program designed to provide students with both theoretical knowledge and practical skills. Students will engage in lectures, seminars, laboratory work, and real-world projects.',
            'post_excerpt' => $program_data['excerpt'],
            'post_status'  => 'publish',
            'post_type'    => 'program',
        ) );

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            // Set term
            wp_set_object_terms( $post_id, array( $undergraduate_term->term_id ), 'program-type' );

            // Add meta fields
            update_post_meta( $post_id, 'academic_year', $program_data['academic_year'] );
            update_post_meta( $post_id, 'duration', $program_data['duration'] );

            // Add sample content sections
            $content_sections = array(
                array(
                    'title'       => 'Program Overview',
                    'description' => 'This program provides a solid foundation in ' . $program_data['title'] . ' with emphasis on both theory and practice.',
                ),
                array(
                    'title'       => 'Career Opportunities',
                    'description' => 'Graduates can pursue careers in various industries including technology, healthcare, finance, and consulting.',
                ),
            );
            update_post_meta( $post_id, 'content_sections', $content_sections );
        }
    }

    // Create postgraduate programs
    foreach ( $postgraduate_programs as $program_data ) {
        $post_id = wp_insert_post( array(
            'post_title'   => $program_data['title'],
            'post_content' => 'This advanced ' . $program_data['title'] . ' program is designed for professionals and researchers seeking to deepen their expertise. The curriculum includes advanced coursework, research methodology, and capstone projects.',
            'post_excerpt' => $program_data['excerpt'],
            'post_status'  => 'publish',
            'post_type'    => 'program',
        ) );

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            // Set term
            wp_set_object_terms( $post_id, array( $postgraduate_term->term_id ), 'program-type' );

            // Add meta fields
            update_post_meta( $post_id, 'academic_year', $program_data['academic_year'] );
            update_post_meta( $post_id, 'duration', $program_data['duration'] );

            // Add sample content sections
            $content_sections = array(
                array(
                    'title'       => 'Program Overview',
                    'description' => 'This advanced program in ' . $program_data['title'] . ' prepares students for leadership roles and cutting-edge research.',
                ),
                array(
                    'title'       => 'Research Focus',
                    'description' => 'Students engage in original research contributing to the field through thesis or dissertation work.',
                ),
            );
            update_post_meta( $post_id, 'content_sections', $content_sections );
        }
    }
}
// Hook to run after theme is activated (can also be triggered manually)
add_action( 'after_switch_theme', 'university_programs_create_sample_data', 30 );