<?php
/**
 * Theme functions and definitions
 * BSK Education Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme version
define('BSK_THEME_VERSION', '1.2.3');

// Theme setup
function bsk_education_setup() {
    // Add theme support for post thumbnails
    add_theme_support('post-thumbnails');
    
    // Add theme support for title tag
    add_theme_support('title-tag');
    
    // Add theme support for custom logo
    add_theme_support('custom-logo');
    
    // Add theme support for HTML5
    add_theme_support('html5', array(
        'comment-list',
        'comment-form',
        'search-form',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'bsk_education_setup');

// Enqueue styles and scripts
function bsk_education_scripts() {
    wp_enqueue_style('bsk-education-style', get_stylesheet_uri(), array(), BSK_THEME_VERSION);
    wp_enqueue_script('bsk-education-script', get_template_directory_uri() . '/js/theme.js', array(), BSK_THEME_VERSION, true);
}
add_action('wp_enqueue_scripts', 'bsk_education_scripts');

// Register navigation menus
function bsk_education_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'bsk-education'),
        'footer' => __('Footer Menu', 'bsk-education'),
    ));
}
add_action('init', 'bsk_education_menus');