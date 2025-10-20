<?php
function volunteer_theme_setup() {
  add_theme_support('title-tag');

  add_theme_support('post-thumbnails');

  register_nav_menus(array(
    'main_menu' => 'Main Menu',
  ));
}
add_action('after_setup_theme', 'volunteer_theme_setup');



function volunteer_site_files() {
    wp_enqueue_style('base', get_template_directory_uri() . '/css/base.css');
    wp_enqueue_style('top-nav', get_template_directory_uri() . '/css/top-nav.css');
    wp_enqueue_style('header', get_template_directory_uri() . '/css/header.css');
    wp_enqueue_style('itinerary', get_template_directory_uri() . '/css/itinerary.css');
    wp_enqueue_style('cta', get_template_directory_uri() . '/css/cta.css');
    wp_enqueue_style('footer', get_template_directory_uri() . '/css/footer.css');
    wp_enqueue_style('responsive', get_template_directory_uri() . '/css/responsive.css');
}
add_action('wp_enqueue_scripts', 'volunteer_site_files');





function volunteer_register_itinerary_post_type() {

  $labels = array(
    'name' => 'Itinerary Days',
    'singular_name' => 'Itinerary Day',
    'add_new' => 'Add New Day',
    'add_new_item' => 'Add New Itinerary Day',
    'edit_item' => 'Edit Itinerary Day',
    'new_item' => 'New Itinerary Day',
    'view_item' => 'View Itinerary Day',
    'search_items' => 'Search Itinerary Days',
    'not_found' => 'No itinerary days found',
    'not_found_in_trash' => 'No itinerary days found in Trash',
    'menu_name' => 'Itinerary Days'
  );

  $args = array(
    'labels' => $labels,
    'public' => true,
    'has_archive' => true,
    'menu_icon' => 'dashicons-calendar-alt', 
    'supports' => array('title', 'editor', 'thumbnail'),
    'rewrite' => array('slug' => 'itinerary-day'),
    'show_in_rest' => true, 
  );

  register_post_type('itinerary_day', $args);
}
add_action('init', 'volunteer_register_itinerary_post_type');



add_action('acf/init', 'register_theme_options_page');
function register_theme_options_page() {
  if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
      'page_title' => 'Theme Settings',
      'menu_title' => 'Theme Settings',
      'menu_slug'  => 'theme-general-settings',
      'capability' => 'edit_posts',
      'redirect'   => false
    ));
  }
}


function register_itinerary_taxonomies() {
  
  register_taxonomy(
    'itinerary_category',
    'itinerary_day',
    array(
      'label' => 'Itinerary Categories',
      'rewrite' => array('slug' => 'itinerary-category'),
      'hierarchical' => true, 
      'show_admin_column' => true,
      'show_ui' => true,
      'show_in_rest' => true, 
    )
  );

  register_taxonomy(
    'itinerary_region',
    'itinerary_day',
    array(
      'label' => 'Regions',
      'rewrite' => array('slug' => 'region'),
      'hierarchical' => true, 
      'show_admin_column' => true,
      'show_ui' => true,
      'show_in_rest' => true,
    )
  );
}
add_action('init', 'register_itinerary_taxonomies');

?>
