<?php
/**
 * Enqueue scripts and styles
 */

function volunteer_enqueue_assets() {
    
    // Enqueue Google Fonts
    wp_enqueue_style(
        'volunteer-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
        array(),
        null
    );
    
    // CSS Variables (load first)
    wp_enqueue_style(
        'volunteer-variables',
        VOLUNTEER_THEME_URI . '/assets/css/utilities/variables.css',
        array(),
        VOLUNTEER_THEME_VERSION
    );
    
    // CSS Reset
    wp_enqueue_style(
        'volunteer-reset',
        VOLUNTEER_THEME_URI . '/assets/css/utilities/reset.css',
        array('volunteer-variables'),
        VOLUNTEER_THEME_VERSION
    );
    
    // Main stylesheet
    wp_enqueue_style(
        'volunteer-main',
        VOLUNTEER_THEME_URI . '/assets/css/main.css',
        array('volunteer-reset'),
        VOLUNTEER_THEME_VERSION
    );
    
    // Component styles
    wp_enqueue_style(
        'volunteer-components',
        VOLUNTEER_THEME_URI . '/assets/css/components/header.css',
        array('volunteer-main'),
        VOLUNTEER_THEME_VERSION
    );
    
    // Responsive styles (load last)
    wp_enqueue_style(
        'volunteer-responsive',
        VOLUNTEER_THEME_URI . '/assets/css/utilities/responsive.css',
        array('volunteer-components'),
        VOLUNTEER_THEME_VERSION
    );
    
    // Main JavaScript
    wp_enqueue_script(
        'volunteer-main',
        VOLUNTEER_THEME_URI . '/assets/js/main.js',
        array('jquery'),
        VOLUNTEER_THEME_VERSION,
        true // Load in footer
    );
    
    // Pass PHP data to JavaScript
    wp_localize_script('volunteer-main', 'volunteerData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('volunteer-nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'volunteer_enqueue_assets');

/**
 * Enqueue admin styles (optional)
 */
function volunteer_admin_assets($hook) {
    if ('post.php' === $hook || 'post-new.php' === $hook) {
        wp_enqueue_style(
            'volunteer-admin',
            VOLUNTEER_THEME_URI . '/assets/css/admin.css',
            array(),
            VOLUNTEER_THEME_VERSION
        );
    }
}
add_action('admin_enqueue_scripts', 'volunteer_admin_assets');