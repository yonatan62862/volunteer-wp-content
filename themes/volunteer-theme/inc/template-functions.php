<?php
/**
 * Template Helper Functions
 */

/**
 * Get itinerary days ordered by day number
 *
 * @param int $posts_per_page Number of posts to retrieve (-1 for all)
 * @return WP_Query
 */
function volunteer_get_itinerary_days($posts_per_page = -1) {
    $args = array(
        'post_type'      => 'itinerary_day',
        'posts_per_page' => $posts_per_page,
        'orderby'        => 'meta_value_num',
        'meta_key'       => 'day_number',
        'order'          => 'ASC',
        'post_status'    => 'publish',
    );
    
    return new WP_Query($args);
}

/**
 * Display day card
 *
 * @param int|WP_Post $post Post ID or object
 * @return void
 */
function volunteer_display_day_card($post = null) {
    $post = get_post($post);
    
    if (!$post) {
        return;
    }
    
    // Get ACF fields
    $day_number  = get_field('day_number', $post->ID);
    $day_title   = get_field('day_title', $post->ID);
    $day_summary = get_field('day_summary', $post->ID);
    $day_image   = get_field('day_image', $post->ID);
    
    // Load template part
    set_query_var('day_number', $day_number);
    set_query_var('day_title', $day_title);
    set_query_var('day_summary', $day_summary);
    set_query_var('day_image', $day_image);
    
    get_template_part('template-parts/content', 'day');
}

/**
 * Get ACF option with fallback
 *
 * @param string $field_name ACF field name
 * @param mixed  $default    Default value
 * @return mixed
 */
function volunteer_get_option($field_name, $default = '') {
    $value = get_field($field_name, 'option');
    return $value ? $value : $default;
}

/**
 * Display social media links
 *
 * @return void
 */
function volunteer_social_links() {
    $social_links = volunteer_get_option('social_links', array());
    
    if (empty($social_links)) {
        return;
    }
    
    echo '<div class="social-links">';
    
    foreach ($social_links as $link) {
        $platform = esc_attr($link['platform']);
        $url      = esc_url($link['url']);
        
        printf(
            '<a href="%s" class="social-link social-link--%s" target="_blank" rel="noopener noreferrer" aria-label="%s">
                <i class="icon icon-%s"></i>
            </a>',
            $url,
            $platform,
            ucfirst($platform),
            $platform
        );
    }
    
    echo '</div>';
}

/**
 * Sanitize output
 *
 * @param string $text Text to sanitize
 * @return string
 */
function volunteer_sanitize_output($text) {
    return wp_kses_post(wpautop($text));
}

/**
 * Check if ACF is active
 *
 * @return bool
 */
function volunteer_is_acf_active() {
    return class_exists('ACF');
}

/**
 * Display error message if ACF is not active
 *
 * @return void
 */
function volunteer_acf_notice() {
    if (!volunteer_is_acf_active()) {
        echo '<div class="notice notice-error">
            <p>' . __('This theme requires Advanced Custom Fields plugin to be installed and activated.', 'volunteer-theme') . '</p>
        </div>';
    }
}
add_action('admin_notices', 'volunteer_acf_notice');