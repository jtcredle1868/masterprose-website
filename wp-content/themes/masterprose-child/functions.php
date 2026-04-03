<?php
/**
 * Master Prose Child Theme - functions.php
 *
 * Registers the child theme, loads Google Fonts (Playfair Display,
 * IBM Plex Sans, IBM Plex Serif), and enqueues the child stylesheet
 * after the Astra parent theme styles.
 *
 * NO custom code editing is needed beyond this file.
 * All visual customization is handled via:
 *   - Appearance → Customize (Astra settings)
 *   - Elementor page builder
 *   - The child theme's style.css
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Enqueue parent Astra styles + child theme styles + Google Fonts
 */
add_action( 'wp_enqueue_scripts', 'masterprose_child_enqueue_styles' );
function masterprose_child_enqueue_styles() {

    // 1. Parent Astra theme stylesheet
    wp_enqueue_style(
        'astra-theme-css',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme( 'astra' )->get( 'Version' )
    );

    // 2. Child theme stylesheet (loads after parent — overrides everything)
    wp_enqueue_style(
        'masterprose-child-css',
        get_stylesheet_uri(),
        array( 'astra-theme-css' ),
        wp_get_theme()->get( 'Version' )
    );

    // 3. Google Fonts — Playfair Display + IBM Plex Sans + IBM Plex Serif
    wp_enqueue_style(
        'masterprose-google-fonts',
        'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Serif:wght@400;500&family=Playfair+Display:wght@600;700&display=swap',
        array(),
        null
    );
}

/**
 * Add preconnect hints for Google Fonts (improves page speed score)
 */
add_action( 'wp_head', 'masterprose_preconnect_fonts', 1 );
function masterprose_preconnect_fonts() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}

/**
 * Register widget areas / sidebars used in footer
 */
add_action( 'widgets_init', 'masterprose_register_sidebars' );
function masterprose_register_sidebars() {
    register_sidebar( array(
        'name'          => __( 'Footer Column 1 — Brand', 'masterprose-child' ),
        'id'            => 'footer-col-1',
        'description'   => 'Logo, tagline, and social links.',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Column 2 — Quick Links', 'masterprose-child' ),
        'id'            => 'footer-col-2',
        'description'   => 'Navigation links.',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Column 3 — Contact', 'masterprose-child' ),
        'id'            => 'footer-col-3',
        'description'   => 'Contact info and newsletter.',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );
}

/**
 * Register custom navigation menus
 */
add_action( 'after_setup_theme', 'masterprose_register_menus' );
function masterprose_register_menus() {
    register_nav_menus( array(
        'primary'     => __( 'Primary Navigation', 'masterprose-child' ),
        'footer-nav'  => __( 'Footer Navigation',  'masterprose-child' ),
    ) );
}

/**
 * Add custom body classes for template-specific styling
 * Usage: In Elementor, add a CSS class to the page body via
 *        Page Settings → Body Class → "mp-light-page" for parchment pages
 */
add_filter( 'body_class', 'masterprose_body_classes' );
function masterprose_body_classes( $classes ) {
    if ( is_home() || is_front_page() ) {
        $classes[] = 'mp-home';
    }
    if ( is_singular( 'post' ) ) {
        $classes[] = 'mp-blog-single mp-light-page';
    }
    if ( is_page( 'about' ) || is_page( 'founders' ) || is_page( 'history' ) ) {
        $classes[] = 'mp-light-page';
    }
    return $classes;
}

/**
 * Customize the default Astra Customizer color defaults
 * so the live preview starts with Master Prose colors.
 */
add_filter( 'astra_theme_defaults', 'masterprose_astra_defaults' );
function masterprose_astra_defaults( $defaults ) {
    // Global colors
    $defaults['link-color']              = '#f59e0b';
    $defaults['link-h-color']            = '#d97706';
    $defaults['text-color']              = '#f0f0f8';
    $defaults['heading-color']           = '#f0f0f8';
    $defaults['footer-color']            = '#9898b8';
    $defaults['footer-bg-color']         = '#0c0c14';

    // Header
    $defaults['header-bg-color']         = 'rgba(12,12,20,0.95)';
    $defaults['site-title-color']        = '#f0f0f8';
    $defaults['site-description-color']  = '#9898b8';

    return $defaults;
}

/**
 * Remove Astra's default Google Font loading
 * (we load our own via masterprose_child_enqueue_styles above)
 */
add_filter( 'astra_google_fonts_url', '__return_empty_string' );

/**
 * Set default thumbnail size for blog cards
 */
add_theme_support( 'post-thumbnails' );
add_image_size( 'mp-blog-card',    680, 400, true  );
add_image_size( 'mp-blog-feature', 1200, 600, true );
add_image_size( 'mp-app-hero',     1400, 700, true );
