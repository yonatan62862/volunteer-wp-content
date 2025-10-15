<?php
/**
 * Register Custom Post Types
 */

function volunteer_register_post_types() {
    
    // Itinerary Days CPT
    $labels = array(
        'name'               => _x('Itinerary Days', 'post type general name', 'volunteer-theme'),
        'singular_name'      => _x('Itinerary Day', 'post type singular name', 'volunteer-theme'),
        'menu_name'          => _x('Itinerary', 'admin menu', 'volunteer-theme'),
        'add_new'            => _x('Add New Day', 'itinerary day', 'volunteer-theme'),
        'add_new_item'       => __('Add New Day', 'volunteer-theme'),
        'new_item'           => __('New Day', 'volunteer-theme'),
        'edit_item'          => __('Edit Day', 'volunteer-theme'),
        'view_item'          => __('View Day', 'volunteer-theme'),
        'all_items'          => __('All Days', 'volunteer-theme'),
        'search_items'       => __('Search Days', 'volunteer-theme'),
        'not_found'          => __('No days found', 'volunteer-theme'),
        'not_found_in_trash' => __('No days found in Trash', 'volunteer-theme'),
    );
    
    $args = array(
        'labels'             => $labels,
        'description'        => __('Volunteer itinerary days', 'volunteer-theme'),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-calendar-alt',
        'menu_position'      => 5,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'day'),
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'supports'           => array('title', 'thumbnail'),
        'show_in_rest'       => true, // Enable Gutenberg editor
    );
    
    register_post_type('itinerary_day', $args);
}
add_action('init', 'volunteer_register_post_types');

/**
 * Flush rewrite rules on theme activation
 */
function volunteer_rewrite_flush() {
    volunteer_register_post_types();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'volunteer_rewrite_flush');