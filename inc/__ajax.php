<?php

/**
 * AJAX handlers for the theme
 */

// Load SVG sprite via AJAX
function pichina_load_svg_sprite_ajax() {
    $sprite_path = get_template_directory() . '/assets/images/sprite.svg';
    if (file_exists($sprite_path)) {
        echo file_get_contents($sprite_path);
    } else {
        echo '<!-- SVG sprite not found -->';
    }
    wp_die();
}
add_action('wp_ajax_load_svg_sprite', 'pichina_load_svg_sprite_ajax');
add_action('wp_ajax_nopriv_load_svg_sprite', 'pichina_load_svg_sprite_ajax');

// Enqueue AJAX script for admin
function pichina_enqueue_admin_ajax() {
    if (is_admin()) {
        wp_localize_script('wp-blocks', 'pichina_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php')
        ));
    }
}
add_action('admin_enqueue_scripts', 'pichina_enqueue_admin_ajax');