<?php
/**
 * Theme Setup and Configuration
 */

if (!function_exists('volunteer_theme_setup')) {
    function volunteer_theme_setup() {
        
        // Make theme available for translation
        load_theme_textdomain('volunteer-theme', VOLUNTEER_THEME_DIR . '/languages');
        
        // Add default posts and comments RSS feed links to head
        add_theme_support('automatic-feed-links');
        
        // Let WordPress manage the document title
        add_theme_support('title-tag');
        
        // Enable support for Post Thumbnails
        add_theme_support('post-thumbnails');
        
        // Set post thumbnail size
        set_post_thumbnail_size(800, 600, true);
        
        // Add custom image sizes
        add_image_size('day-image', 400, 300, true);
        add_image_size('hero-image', 1920, 800, true);
        
        // Register navigation menus
        register_nav_menus(array(
            'primary' => __('Primary Menu', 'volunteer-theme'),
            'footer'  => __('Footer Menu', 'volunteer-theme'),
        ));
        
        // Switch default core markup to output valid HTML5
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'script',
            'style',
        ));
        
        // Add theme support for custom logo
        add_theme_support('custom-logo', array(
            'height'      => 100,
            'width'       => 400,
            'flex-height' => true,
            'flex-width'  => true,
        ));
    }
}
add_action('after_setup_theme', 'volunteer_theme_setup');