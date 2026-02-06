<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme setup.
 */
function evangelical_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );

    register_nav_menus( array(
        'primary'        => esc_html__( 'Primary Menu', 'evangelical' ),
        'footer-explore' => esc_html__( 'Footer Explore', 'evangelical' ),
        'footer-about'   => esc_html__( 'Footer About', 'evangelical' ),
    ) );
}
add_action( 'after_setup_theme', 'evangelical_setup' );

/**
 * Enqueue styles and scripts.
 */
function evangelical_scripts() {
    // Google Fonts
    wp_enqueue_style(
        'evangelical-google-fonts',
        'https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap',
        array(),
        null
    );

    // Theme stylesheet
    wp_enqueue_style( 'evangelical-style', get_stylesheet_uri(), array( 'evangelical-google-fonts' ), wp_get_theme()->get( 'Version' ) );

    // Mobile navigation
    wp_enqueue_script( 'evangelical-navigation', get_template_directory_uri() . '/js/navigation.js', array(), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'evangelical_scripts' );

/**
 * Register widget area.
 */
function evangelical_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar', 'evangelical' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here.', 'evangelical' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'evangelical_widgets_init' );

/**
 * Estimate reading time for current post.
 */
function evangelical_reading_time() {
    $content    = get_post_field( 'post_content', get_the_ID() );
    $word_count = str_word_count( wp_strip_all_tags( $content ) );
    $minutes    = max( 1, ceil( $word_count / 250 ) );

    return sprintf(
        esc_html( _n( '%d min read', '%d min read', $minutes, 'evangelical' ) ),
        $minutes
    );
}

