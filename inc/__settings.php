<?php
// Enqueue styles for admin
add_action('admin_enqueue_scripts', 'pichina_admin_styles');
function pichina_admin_styles($hook) {
    wp_enqueue_style('pichina-admin', get_template_directory_uri() . '/assets/css/admin.css', array(), '1.0');
}

// Register top-level menu
add_action('admin_menu', 'pichina_settings_menu');
function pichina_settings_menu() {
    // Top-level menu
    add_menu_page(
        'Theme Settings',           // page_title
        'Theme Settings',           // menu_title
        'edit_posts',                    // capability
        'pichina-general-settings',   // menu_slug
        null,                            // callback
        'dashicons-admin-generic',       // icon_url
        2                                // position
    );

    // General Settings subpage (default)
    add_submenu_page(
        'pichina-general-settings',
        'General Settings',
        'General',
        'edit_posts',
        'pichina-general-settings',
        'pichina_general_settings_page',
        1
    );

    // Social Share subpage
    add_submenu_page(
        'pichina-general-settings',
        'Social Share Settings',
        'Social Share',
        'edit_posts',
        'pichina-social-share',
        'pichina_social_share_settings_page',
        10
    );
}

// Add a non-clickable label/separator for post types under Theme Settings
add_action('admin_menu', 'pichina_settings_menu_add_cpt_separator', 98);
function pichina_settings_menu_add_cpt_separator() {
    add_submenu_page(
        'pichina-general-settings',
        __('Post Types', 'pichina'),
        __('Post Types', 'pichina'),
        'edit_posts',
        'pichina-separator-post-types',
        '__return_null',
        99
    );
}

// Reorder Theme Settings submenu: General, Social, Post Types (separator), then CPT list links
add_action('admin_menu', 'pichina_reorder_theme_settings_submenu', 200);
function pichina_reorder_theme_settings_submenu() {
    global $submenu;

    $parent = 'pichina-general-settings';
    if (!isset($submenu[$parent]) || !is_array($submenu[$parent])) {
        return;
    }

    $core_items = array();
    $cpt_items = array();
    $separator_item = null;

    foreach ($submenu[$parent] as $item) {
        $slug = isset($item[2]) ? $item[2] : '';

        // Remove "Add New" items for CPTs under Theme Settings
        if (strpos($slug, 'post-new.php?post_type=') === 0) {
            continue;
        }

        if ($slug === 'pichina-separator-post-types') {
            $separator_item = $item;
            continue;
        }

        if (strpos($slug, 'edit.php?post_type=') === 0) {
            $cpt_items[] = $item;
            continue;
        }

        $core_items[] = $item;
    }

    if (!$separator_item) {
        $separator_item = array(
            __('Post Types', 'pichina'),
            'edit_posts',
            'pichina-separator-post-types',
            __('Post Types', 'pichina'),
        );
    }

    $submenu[$parent] = array_merge($core_items, array($separator_item), $cpt_items);
}

// Register settings for General Settings
require_once get_template_directory() . '/inc/settings-pages/general.php';

// Social Share Settings page
require_once get_template_directory() . '/inc/settings-pages/social-share.php';