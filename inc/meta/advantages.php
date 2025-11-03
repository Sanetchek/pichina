<?php
/**
 * Advantages meta fields
 *
 * @package pichina
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Register REST-enabled meta for Advantages
 */
add_action('init', 'pichina_advantages_register_meta');
function pichina_advantages_register_meta() {
    register_post_meta(
        'advantages',
        'pichina_advantages_link',
        array(
            'type'              => 'string',
            'single'            => true,
            'sanitize_callback' => 'esc_url_raw',
            'show_in_rest'      => array(
                'schema' => array(
                    'type'   => 'string',
                    'format' => 'uri',
                ),
            ),
            'auth_callback'     => function() {
                return current_user_can('edit_posts');
            },
        )
    );

    // Text color boolean: false => Black (default), true => White
    register_post_meta(
        'advantages',
        'pichina_advantages_text_white',
        array(
            'type'              => 'boolean',
            'single'            => true,
            'sanitize_callback' => function($value) {
                return (bool) $value;
            },
            'show_in_rest'      => array(
                'schema' => array(
                    'type'    => 'boolean',
                    'default' => false,
                ),
            ),
            'auth_callback'     => function() {
                return current_user_can('edit_posts');
            },
        )
    );
}

/**
 * Add meta boxes for Advantages
 */
add_action('add_meta_boxes', 'pichina_advantages_add_meta_boxes');
function pichina_advantages_add_meta_boxes() {
    add_meta_box(
        'pichina_advantages_link_box',
        __('Link', 'pichina'),
        'pichina_advantages_render_link_meta_box',
        'advantages',
        'side',
        'default'
    );

    add_meta_box(
        'pichina_advantages_text_color_box',
        __('Text color', 'pichina'),
        'pichina_advantages_render_text_color_meta_box',
        'advantages',
        'side',
        'default'
    );
}

/**
 * Render Link meta box
 *
 * @param WP_Post $post
 */
function pichina_advantages_render_link_meta_box($post) {
    wp_nonce_field('pichina_advantages_link_save', 'pichina_advantages_link_nonce');

    $value = get_post_meta($post->ID, 'pichina_advantages_link', true);
    $value = is_string($value) ? $value : '';
    ?>
    <p>
        <label for="pichina_advantages_link" style="display:block;margin-bottom:6px;">
            <?php echo esc_html__('External link', 'pichina'); ?>
        </label>
        <input type="url"
               id="pichina_advantages_link"
               name="pichina_advantages_link"
               value="<?php echo esc_attr($value); ?>"
               placeholder="https://example.com"
               style="width:100%;" />
    </p>
    <?php
}

/**
 * Render Text Color meta box
 *
 * @param WP_Post $post
 */
function pichina_advantages_render_text_color_meta_box($post) {
    wp_nonce_field('pichina_advantages_text_color_save', 'pichina_advantages_text_color_nonce');

    $current = get_post_meta($post->ID, 'pichina_advantages_text_white', true);
    $current = (string) ( $current ? '1' : '0' );
    ?>
    <p>
        <span style="display:block;margin-bottom:6px;">
            <?php echo esc_html__('Text color', 'pichina'); ?>
        </span>

        <label style="display:block;margin-bottom:4px;">
            <input type="radio"
                   name="pichina_advantages_text_white"
                   value="0" <?php checked($current, '0'); ?> />
            <?php echo esc_html__('Black', 'pichina'); ?>
        </label>

        <label style="display:block;">
            <input type="radio"
                   name="pichina_advantages_text_white"
                   value="1" <?php checked($current, '1'); ?> />
            <?php echo esc_html__('White', 'pichina'); ?>
        </label>
    </p>
    <?php
}

/**
 * Save Link meta on Advantages
 *
 * @param int $post_id
 */
add_action('save_post_advantages', 'pichina_advantages_save_link_meta');
function pichina_advantages_save_link_meta($post_id) {
    // Nonce
    if (!isset($_POST['pichina_advantages_link_nonce']) ||
        !wp_verify_nonce($_POST['pichina_advantages_link_nonce'], 'pichina_advantages_link_save')) {
        return;
    }

    // Autosave/revisions
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Permission check
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save
    $new_value = isset($_POST['pichina_advantages_link']) ? esc_url_raw(wp_unslash($_POST['pichina_advantages_link'])) : '';

    if ($new_value === '' || $new_value === null) {
        delete_post_meta($post_id, 'pichina_advantages_link');
    } else {
        update_post_meta($post_id, 'pichina_advantages_link', $new_value);
    }
}

/**
 * Save Text Color meta on Advantages
 *
 * @param int $post_id
 */
add_action('save_post_advantages', 'pichina_advantages_save_text_color_meta');
function pichina_advantages_save_text_color_meta($post_id) {
    // Nonce
    if (!isset($_POST['pichina_advantages_text_color_nonce']) ||
        !wp_verify_nonce($_POST['pichina_advantages_text_color_nonce'], 'pichina_advantages_text_color_save')) {
        return;
    }

    // Autosave/revisions
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Permission check
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save
    $new_value = isset($_POST['pichina_advantages_text_white']) ? wp_unslash($_POST['pichina_advantages_text_white']) : '0';
    $new_value = ($new_value === '1') ? '1' : '0';

    if ($new_value === '0') {
        // Store as 0 (false). If you prefer to delete when false, replace with delete_post_meta.
        update_post_meta($post_id, 'pichina_advantages_text_white', '0');
    } else {
        update_post_meta($post_id, 'pichina_advantages_text_white', '1');
    }
}

