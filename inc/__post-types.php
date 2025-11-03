<?php
/**
 * Custom Post Types
 *
 * @package pichina
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Register custom post types
 */
function pichina_register_post_types() {
    // Services Post Type
    $services_labels = array(
        'name'                  => _x('Services', 'Post type general name', 'pichina'),
        'singular_name'         => _x('Service', 'Post type singular name', 'pichina'),
        'menu_name'             => _x('Services', 'Admin Menu text', 'pichina'),
        'name_admin_bar'        => _x('Service', 'Add New on Toolbar', 'pichina'),
        'add_new'               => __('Add New', 'pichina'),
        'add_new_item'          => __('Add New Service', 'pichina'),
        'new_item'              => __('New Service', 'pichina'),
        'edit_item'             => __('Edit Service', 'pichina'),
        'view_item'             => __('View Service', 'pichina'),
        'all_items'             => __('Services', 'pichina'),
        'search_items'          => __('Search Services', 'pichina'),
        'parent_item_colon'     => __('Parent Services:', 'pichina'),
        'not_found'             => __('No services found.', 'pichina'),
        'not_found_in_trash'    => __('No services found in Trash.', 'pichina'),
        'featured_image'        => _x('Service Image', 'Overrides the "Featured Image" phrase for this post type.', 'pichina'),
        'set_featured_image'    => _x('Set service image', 'Overrides the "Set featured image" phrase for this post type.', 'pichina'),
        'remove_featured_image' => _x('Remove service image', 'Overrides the "Remove featured image" phrase for this post type.', 'pichina'),
        'use_featured_image'    => _x('Use as service image', 'Overrides the "Use as featured image" phrase for this post type.', 'pichina'),
        'archives'              => _x('Service archives', 'The post type archive label used in nav menus.', 'pichina'),
        'insert_into_item'      => _x('Insert into service', 'Overrides the "Insert into post" phrase (used when inserting media into a post).', 'pichina'),
        'uploaded_to_this_item' => _x('Uploaded to this service', 'Overrides the "Uploaded to this post" phrase (used when viewing media attached to a post).', 'pichina'),
        'filter_items_list'     => _x('Filter services list', 'Screen reader text for the filter links.', 'pichina'),
        'items_list_navigation' => _x('Services list navigation', 'Screen reader text for the pagination.', 'pichina'),
        'items_list'            => _x('Services list', 'Screen reader text for the items list.', 'pichina'),
    );

    $services_args = array(
        'labels'             => $services_labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => 'pichina-general-settings',
        'query_var'          => true,
        'rewrite'            => array('slug' => 'services'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-admin-tools',
        'supports'           => array(
            'title',           // Post title
            'editor',          // Post content
            'thumbnail',       // Featured images
            'excerpt',         // Post excerpts
            'custom-fields',   // Custom fields
            'revisions',       // Post revisions
        ),
        'show_in_rest'       => true, // Enable Gutenberg editor
        'rest_base'          => 'services',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
    );

    register_post_type('services', $services_args);

    // Advantages Post Type
    $advantages_labels = array(
        'name'                  => _x('Advantages', 'Post type general name', 'pichina'),
        'singular_name'         => _x('Advantage', 'Post type singular name', 'pichina'),
        'menu_name'             => _x('Advantages', 'Admin Menu text', 'pichina'),
        'name_admin_bar'        => _x('Advantage', 'Add New on Toolbar', 'pichina'),
        'add_new'               => __('Add New', 'pichina'),
        'add_new_item'          => __('Add New Advantage', 'pichina'),
        'new_item'              => __('New Advantage', 'pichina'),
        'edit_item'             => __('Edit Advantage', 'pichina'),
        'view_item'             => __('View Advantage', 'pichina'),
        'all_items'             => __('Advantages', 'pichina'),
        'search_items'          => __('Search Advantages', 'pichina'),
        'parent_item_colon'     => __('Parent Advantages:', 'pichina'),
        'not_found'             => __('No advantages found.', 'pichina'),
        'not_found_in_trash'    => __('No advantages found in Trash.', 'pichina'),
        'featured_image'        => _x('Advantage Image', 'Overrides the "Featured Image" phrase for this post type.', 'pichina'),
        'set_featured_image'    => _x('Set advantage image', 'Overrides the "Set featured image" phrase for this post type.', 'pichina'),
        'remove_featured_image' => _x('Remove advantage image', 'Overrides the "Remove featured image" phrase for this post type.', 'pichina'),
        'use_featured_image'    => _x('Use as advantage image', 'Overrides the "Use as featured image" phrase for this post type.', 'pichina'),
        'archives'              => _x('Advantage archives', 'The post type archive label used in nav menus.', 'pichina'),
        'insert_into_item'      => _x('Insert into advantage', 'Overrides the "Insert into post" phrase.', 'pichina'),
        'uploaded_to_this_item' => _x('Uploaded to this advantage', 'Overrides the "Uploaded to this post" phrase.', 'pichina'),
        'filter_items_list'     => _x('Filter advantages list', 'Screen reader text for the filter links.', 'pichina'),
        'items_list_navigation' => _x('Advantages list navigation', 'Screen reader text for the pagination.', 'pichina'),
        'items_list'            => _x('Advantages list', 'Screen reader text for the items list.', 'pichina'),
    );

    $advantages_args = array(
        'labels'             => $advantages_labels,
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => 'pichina-general-settings',
        'query_var'          => true,
        'rewrite'            => array('slug' => 'advantages'),
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 21,
        'menu_icon'          => 'dashicons-thumbs-up',
        'supports'           => array(
            'title',
            'editor',
            'thumbnail',
        ),
        'show_in_rest'       => true,
        'rest_base'          => 'advantages',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
    );

    register_post_type('advantages', $advantages_args);

    // FAQ Post Type
    $faq_labels = array(
        'name'                  => _x('FAQs', 'Post type general name', 'pichina'),
        'singular_name'         => _x('FAQ', 'Post type singular name', 'pichina'),
        'menu_name'             => _x('FAQs', 'Admin Menu text', 'pichina'),
        'name_admin_bar'        => _x('FAQ', 'Add New on Toolbar', 'pichina'),
        'add_new'               => __('Add New', 'pichina'),
        'add_new_item'          => __('Add New FAQ', 'pichina'),
        'new_item'              => __('New FAQ', 'pichina'),
        'edit_item'             => __('Edit FAQ', 'pichina'),
        'view_item'             => __('View FAQ', 'pichina'),
        'all_items'             => __('FAQs', 'pichina'),
        'search_items'          => __('Search FAQs', 'pichina'),
        'parent_item_colon'     => __('Parent FAQs:', 'pichina'),
        'not_found'             => __('No FAQs found.', 'pichina'),
        'not_found_in_trash'    => __('No FAQs found in Trash.', 'pichina'),
        'archives'              => _x('FAQ archives', 'The post type archive label used in nav menus.', 'pichina'),
        'insert_into_item'      => _x('Insert into FAQ', 'Overrides the "Insert into post" phrase.', 'pichina'),
        'uploaded_to_this_item' => _x('Uploaded to this FAQ', 'Overrides the "Uploaded to this post" phrase.', 'pichina'),
        'filter_items_list'     => _x('Filter FAQs list', 'Screen reader text for the filter links.', 'pichina'),
        'items_list_navigation' => _x('FAQs list navigation', 'Screen reader text for the pagination.', 'pichina'),
        'items_list'            => _x('FAQs list', 'Screen reader text for the items list.', 'pichina'),
    );

    $faq_args = array(
        'labels'             => $faq_labels,
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => 'pichina-general-settings',
        'query_var'          => true,
        'rewrite'            => array('slug' => 'faqs'),
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 22,
        'menu_icon'          => 'dashicons-editor-help',
        'supports'           => array(
            'title',
            'editor',
        ),
        'show_in_rest'       => true,
        'rest_base'          => 'faqs',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
    );

    register_post_type('faq', $faq_args);

    // Flush rewrite rules only on theme activation
    if (get_option('pichina_flush_rewrite_rules') !== 'done') {
        flush_rewrite_rules();
        update_option('pichina_flush_rewrite_rules', 'done');
    }
}
add_action('init', 'pichina_register_post_types');

/**
 * Helper function to get services
 */
function pichina_get_services($args = array()) {
    $default_args = array(
        'post_type' => 'services',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $args = wp_parse_args($args, $default_args);

    return get_posts($args);
}

/**
 * Helper function to get service data for template use
 */
function pichina_get_service_data($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    return array(
        'id' => $post_id,
        'title' => get_the_title($post_id),
        'content' => get_the_content(null, false, $post_id),
        'excerpt' => get_the_excerpt($post_id),
        'thumbnail' => get_post_thumbnail_id($post_id),
        'permalink' => get_permalink($post_id),
    );
}