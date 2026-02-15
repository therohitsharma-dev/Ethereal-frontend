<?php
/**
 * Ethereal Spa functions and definitions
 */

function ethereal_spa_scripts() {
    // Enqueue Google Fonts
    wp_enqueue_style( 'ethereal-google-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400;1,600&family=Pinyon+Script&display=swap', array(), null );

    // Enqueue Font Awesome
    wp_enqueue_style( 'ethereal-font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1' );

    // Enqueue Main Styles
    wp_enqueue_style( 'ethereal-main-style', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0' );

    // Enqueue Theme Stylesheet
    wp_enqueue_style( 'ethereal-style', get_stylesheet_uri() );

    // Enqueue Scripts (GSAP, Lenis, Main)
    wp_enqueue_script( 'lenis', 'https://unpkg.com/@studio-freight/lenis@1.0.42/dist/lenis.min.js', array(), '1.0.42', true );
    wp_enqueue_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', true );
    wp_enqueue_script( 'gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array('gsap'), '3.12.5', true );

    // Main Script - Note: module type is not standard in WP enqueues without filter, 
    // but for now we'll enqueue it. We might need to add a filter to add type="module".
    wp_enqueue_script( 'ethereal-main-script', get_template_directory_uri() . '/assets/js/main.js', array('gsap', 'gsap-scrolltrigger', 'lenis'), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'ethereal_spa_scripts' );

// Add type="module" to the main script
function ethereal_add_module_type( $tag, $handle, $src ) {
    if ( 'ethereal-main-script' === $handle ) {
        $tag = '<script type="module" src="' . esc_url( $src ) . '"></script>';
    }
    return $tag;
}
add_filter( 'script_loader_tag', 'ethereal_add_module_type', 10, 3 );

function ethereal_spa_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Switch default core markup for search form, comment form, and comments to output valid HTML5.
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );
    
    // Register Nav Menu
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'ethereal-spa' ),
    ) );
}
add_action( 'after_setup_theme', 'ethereal_spa_setup' );
?>
