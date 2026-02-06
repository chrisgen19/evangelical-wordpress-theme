<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme setup.
 */
function evangelical_setup() {
    // Add title tag support
    add_theme_support( 'title-tag' );

    // Add post thumbnail support
    add_theme_support( 'post-thumbnails' );

    // Add custom logo support
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Add HTML5 support
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'evangelical' ),
    ) );
}
add_action( 'after_setup_theme', 'evangelical_setup' );

/**
 * Enqueue styles and scripts.
 */
function evangelical_scripts() {
    wp_enqueue_style( 'evangelical-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'evangelical_scripts' );

/**
 * Register widget area (sidebar).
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
