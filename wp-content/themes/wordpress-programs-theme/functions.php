<?php
/**
 * University Programs Theme Functions
 *
 * @package University_Programs
 */

// Define theme version
define( 'UNIVERSITY_PROGRAMS_VERSION', '1.0.1' );

// Theme setup
function university_programs_setup() {
    // Add theme support
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/css/editor-style.css' );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'university-programs' ),
        'footer'  => __( 'Footer Menu', 'university-programs' ),
    ) );

    // Set thumbnail sizes
    add_image_size( 'program-card', 400, 300, true ); // For program cards
    add_image_size( 'program-featured', 1200, 600, true ); // For single program featured image
}
add_action( 'after_setup_theme', 'university_programs_setup' );

// Enqueue scripts and styles
function university_programs_scripts() {
    // Theme style
    wp_enqueue_style( 'university-programs-style', get_stylesheet_uri(), array(), UNIVERSITY_PROGRAMS_VERSION );

    // Custom theme styles
    wp_enqueue_style( 'university-programs-main', get_template_directory_uri() . '/assets/css/main.css', array(), UNIVERSITY_PROGRAMS_VERSION );

    wp_enqueue_style( 'university-programs-montserrat', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap', array(), null );

    if ( is_front_page() || is_tax( 'program-type' ) || is_post_type_archive( 'program' ) ) {
        wp_enqueue_style( 'university-programs-home', get_template_directory_uri() . '/assets/css/home.css', array( 'university-programs-style', 'university-programs-main' ), UNIVERSITY_PROGRAMS_VERSION );
    }

    if ( is_front_page() ) {
        wp_enqueue_script( 'university-programs-home', get_template_directory_uri() . '/assets/js/home.js', array(), UNIVERSITY_PROGRAMS_VERSION, true );
    }

    if ( is_front_page() || is_singular( 'program' ) ) {
        wp_enqueue_style( 'university-programs-interest-form', get_template_directory_uri() . '/assets/css/interest-form.css', array(), UNIVERSITY_PROGRAMS_VERSION );
        wp_enqueue_script( 'university-programs-interest-form', get_template_directory_uri() . '/assets/js/interest-form.js', array(), UNIVERSITY_PROGRAMS_VERSION, true );
        wp_localize_script( 'university-programs-interest-form', 'universityInterestFormData', array(
            'endpoint' => esc_url_raw( rest_url( 'programs/v1/interest' ) ),
            'nonceEndpoint' => esc_url_raw( rest_url( 'programs/v1/interest/nonce' ) ),
            'nonce'    => wp_create_nonce( 'university_interest_form' ),
        ) );
    }

    if ( is_tax( 'program-type' ) || is_post_type_archive( 'program' ) ) {
        wp_enqueue_style( 'university-programs-taxonomy', get_template_directory_uri() . '/assets/css/programme-taxonomy.css', array( 'university-programs-home' ), UNIVERSITY_PROGRAMS_VERSION );
    }

    // Enqueue WordPress Interactivity API
    wp_enqueue_script( 'wp-interactivity' );

    // Main theme JS
    wp_enqueue_script( 'university-programs-main', get_template_directory_uri() . '/assets/js/main.js', array( 'wp-interactivity' ), UNIVERSITY_PROGRAMS_VERSION, true );

    // Localize script for tracking endpoint
    wp_localize_script( 'university-programs-main', 'programsData', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'rest_url' => rest_url( 'programs/v1/track' ),
        'nonce'    => wp_create_nonce( 'programs_tracking_nonce' ),
    ) );

    // Admin metabox scripts only in admin
    if ( is_admin() ) {
        wp_enqueue_script( 'programs-admin-metabox', get_template_directory_uri() . '/build/index.js', array( 'wp-element', 'wp-api-fetch', 'wp-i18n', 'wp-components', 'wp-data' ), UNIVERSITY_PROGRAMS_VERSION, true );
        wp_enqueue_style( 'programs-admin-metabox', get_template_directory_uri() . '/build/style-index.css', array( 'wp-components' ), UNIVERSITY_PROGRAMS_VERSION );
    }
}
add_action( 'wp_enqueue_scripts', 'university_programs_scripts' );
add_action( 'admin_enqueue_scripts', 'university_programs_scripts' );

// Include CPT and taxonomy registration
require_once get_template_directory() . '/inc/cpt-taxonomy.php';

// Include custom meta fields
require_once get_template_directory() . '/inc/meta-fields.php';

// Include click tracking system
require_once get_template_directory() . '/inc/tracking.php';

// Include REST API endpoints
require_once get_template_directory() . '/inc/rest-api.php';
require_once get_template_directory() . '/inc/interest-form.php';

// Register block patterns (optional)
function university_programs_register_block_patterns() {
    if ( function_exists( 'register_block_pattern' ) ) {
        register_block_pattern(
            'university-programs/program-grid',
            array(
                'title'       => __( 'Program Grid', 'university-programs' ),
                'description' => __( 'A grid layout for displaying program cards.', 'university-programs' ),
                'content'     => '<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
                <div class="wp-block-group">
                    <!-- wp:paragraph -->
                    <p>Program grid will be rendered here.</p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->',
                'categories'  => array( 'layout' ),
                'keywords'    => array( 'programs', 'grid', 'education' ),
            )
        );
    }
}
add_action( 'init', 'university_programs_register_block_patterns' );

// Add body classes for program pages
function university_programs_body_classes( $classes ) {
    if ( is_post_type_archive( 'program' ) ) {
        $classes[] = 'program-archive';
    }
    if ( is_singular( 'program' ) ) {
        $classes[] = 'single-program';
    }
    return $classes;
}
add_filter( 'body_class', 'university_programs_body_classes' );

// Helper function to get program types
function university_programs_get_types() {
    return array(
        'undergraduate' => __( 'Undergraduate', 'university-programs' ),
        'postgraduate'  => __( 'Postgraduate', 'university-programs' ),
    );
}

// Helper function to get program card HTML
function university_programs_get_card_html( $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }

    if ( ! $post_id ) {
        return '';
    }

    $post = get_post( $post_id );
    if ( ! $post || 'program' !== $post->post_type ) {
        return '';
    }

    // Include the template part
    ob_start();
    get_template_part( 'template-parts/program-card', null, array( 'post_id' => $post_id ) );
    return ob_get_clean();
}

// Add shortcode for program card
function university_programs_card_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'post_id' => null,
    ), $atts, 'program_card' );

    return university_programs_get_card_html( $atts['post_id'] );
}
add_shortcode( 'program_card', 'university_programs_card_shortcode' );

// Activation hook for rewrite flush
function university_programs_activate() {
    // Register CPT and taxonomy (this will happen on init)
    // Flush rewrite rules
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'university_programs_activate' );

// Deactivation hook
function university_programs_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'university_programs_deactivate' );
