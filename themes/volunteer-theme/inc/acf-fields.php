<?php
/**
 * ACF Field Groups Configuration
 */

if (!function_exists('acf_add_local_field_group')) {
    return;
}

/**
 * Register ACF Options Page
 */
if (function_exists('acf_add_options_page')) {
    
    acf_add_options_page(array(
        'page_title' => __('Theme Settings', 'volunteer-theme'),
        'menu_title' => __('Theme Settings', 'volunteer-theme'),
        'menu_slug'  => 'theme-settings',
        'capability' => 'edit_posts',
        'icon_url'   => 'dashicons-admin-generic',
        'position'   => 60,
    ));
    
    acf_add_options_sub_page(array(
        'page_title'  => __('Header Settings', 'volunteer-theme'),
        'menu_title'  => __('Header', 'volunteer-theme'),
        'parent_slug' => 'theme-settings',
    ));
    
    acf_add_options_sub_page(array(
        'page_title'  => __('Footer Settings', 'volunteer-theme'),
        'menu_title'  => __('Footer', 'volunteer-theme'),
        'parent_slug' => 'theme-settings',
    ));
}

/**
 * ACF Field Group: Itinerary Day Fields
 */
acf_add_local_field_group(array(
    'key'    => 'group_itinerary_day',
    'title'  => __('Day Information', 'volunteer-theme'),
    'fields' => array(
        array(
            'key'           => 'field_day_number',
            'label'         => __('Day Number', 'volunteer-theme'),
            'name'          => 'day_number',
            'type'          => 'number',
            'required'      => 1,
            'min'           => 1,
            'max'           => 100,
            'default_value' => '',
            'placeholder'   => __('Enter day number (e.g., 1)', 'volunteer-theme'),
        ),
        array(
            'key'           => 'field_day_title',
            'label'         => __('Day Title', 'volunteer-theme'),
            'name'          => 'day_title',
            'type'          => 'text',
            'required'      => 1,
            'maxlength'     => 100,
            'placeholder'   => __('e.g., Arrival & Orientation', 'volunteer-theme'),
        ),
        array(
            'key'           => 'field_day_summary',
            'label'         => __('Day Summary', 'volunteer-theme'),
            'name'          => 'day_summary',
            'type'          => 'textarea',
            'required'      => 1,
            'rows'          => 4,
            'maxlength'     => 500,
            'placeholder'   => __('Brief description of the day activities', 'volunteer-theme'),
        ),
        array(
            'key'           => 'field_day_image',
            'label'         => __('Day Image', 'volunteer-theme'),
            'name'          => 'day_image',
            'type'          => 'image',
            'required'      => 1,
            'return_format' => 'array',
            'preview_size'  => 'medium',
            'library'       => 'all',
            'mime_types'    => 'jpg,jpeg,png,webp',
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'post_type',
                'operator' => '==',
                'value'    => 'itinerary_day',
            ),
        ),
    ),
    'menu_order'            => 0,
    'position'              => 'acf_after_title',
    'style'                 => 'default',
    'label_placement'       => 'top',
    'instruction_placement' => 'label',
));

/**
 * ACF Field Group: Header Settings
 */
acf_add_local_field_group(array(
    'key'    => 'group_header_settings',
    'title'  => __('Header Configuration', 'volunteer-theme'),
    'fields' => array(
        array(
            'key'           => 'field_site_logo',
            'label'         => __('Site Logo', 'volunteer-theme'),
            'name'          => 'site_logo',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'thumbnail',
        ),
        array(
            'key'        => 'field_phone_primary',
            'label'      => __('Primary Phone', 'volunteer-theme'),
            'name'       => 'phone_primary',
            'type'       => 'text',
            'placeholder' => '113 × 56',
        ),
        array(
            'key'        => 'field_menu_items',
            'label'      => __('Menu Items', 'volunteer-theme'),
            'name'       => 'menu_items',
            'type'       => 'repeater',
            'layout'     => 'table',
            'button_label' => __('Add Menu Item', 'volunteer-theme'),
            'sub_fields' => array(
                array(
                    'key'   => 'field_menu_text',
                    'label' => __('Text', 'volunteer-theme'),
                    'name'  => 'menu_text',
                    'type'  => 'text',
                ),
                array(
                    'key'   => 'field_menu_link',
                    'label' => __('Link', 'volunteer-theme'),
                    'name'  => 'menu_link',
                    'type'  => 'url',
                ),
            ),
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'options_page',
                'operator' => '==',
                'value'    => 'acf-options-header',
            ),
        ),
    ),
));

/**
 * ACF Field Group: Footer Settings
 */
acf_add_local_field_group(array(
    'key'    => 'group_footer_settings',
    'title'  => __('Footer Configuration', 'volunteer-theme'),
    'fields' => array(
        array(
            'key'           => 'field_footer_logo',
            'label'         => __('Footer Logo', 'volunteer-theme'),
            'name'          => 'footer_logo',
            'type'          => 'image',
            'return_format' => 'array',
        ),
        array(
            'key'   => 'field_footer_email',
            'label' => __('Contact Email', 'volunteer-theme'),
            'name'  => 'footer_email',
            'type'  => 'email',
        ),
        array(
            'key'   => 'field_footer_phone',
            'label' => __('Contact Phone', 'volunteer-theme'),
            'name'  => 'footer_phone',
            'type'  => 'text',
        ),
        array(
            'key'          => 'field_social_links',
            'label'        => __('Social Media Links', 'volunteer-theme'),
            'name'         => 'social_links',
            'type'         => 'repeater',
            'layout'       => 'table',
            'button_label' => __('Add Social Link', 'volunteer-theme'),
            'sub_fields'   => array(
                array(
                    'key'     => 'field_social_platform',
                    'label'   => __('Platform', 'volunteer-theme'),
                    'name'    => 'platform',
                    'type'    => 'select',
                    'choices' => array(
                        'facebook'  => 'Facebook',
                        'instagram' => 'Instagram',
                        'tiktok'    => 'TikTok',
                        'youtube'   => 'YouTube',
                        'twitter'   => 'Twitter',
                    ),
                ),
                array(
                    'key'   => 'field_social_url',
                    'label' => __('URL', 'volunteer-theme'),
                    'name'  => 'url',
                    'type'  => 'url',
                ),
            ),
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'options_page',
                'operator' => '==',
                'value'    => 'acf-options-footer',
            ),
        ),
    ),
));