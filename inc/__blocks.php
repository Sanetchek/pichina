<?php
/**
 * Custom Gutenberg Blocks
 *
 * @package pichina
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register custom Gutenberg blocks
 */
function pichina_register_blocks() {
    // Register Inspection Process block
    $block_path = get_template_directory() . '/blocks/inspection-process';

    if (file_exists($block_path . '/block.json')) {
        register_block_type($block_path, array(
            'render_callback' => 'pichina_render_inspection_process_block'
        ));

    } else {
        // Fallback registration if block.json is not found
        register_block_type('pichina/inspection-process', array(
            'editor_script' => 'pichina-inspection-process-editor',
            'style' => 'pichina-inspection-process-style',
            'render_callback' => 'pichina_render_inspection_process_block'
        ));

    }

    // Register QC Features block
    $qc_features_path = get_template_directory() . '/blocks/qc-features';

    if (file_exists($qc_features_path . '/block.json')) {
        register_block_type($qc_features_path, array(
            'render_callback' => 'pichina_render_qc_features_block'
        ));

    } else {
        // Fallback registration if block.json is not found
        register_block_type('pichina/qc-features', array(
            'editor_script' => 'pichina-qc-features-editor',
            'style' => 'pichina-qc-features-style',
            'render_callback' => 'pichina_render_qc_features_block'
        ));

    }

    // Register Client Approval block
    $client_approval_path = get_template_directory() . '/blocks/client-approval';

    if (file_exists($client_approval_path . '/block.json')) {
        register_block_type($client_approval_path, array(
            'render_callback' => 'pichina_render_client_approval_block'
        ));

    } else {
        // Fallback registration if block.json is not found
        register_block_type('pichina/client-approval', array(
            'editor_script' => 'pichina-client-approval-editor',
            'style' => 'pichina-client-approval-style',
            'render_callback' => 'pichina_render_client_approval_block'
        ));

    }
}
add_action('init', 'pichina_register_blocks');

/**
 * Add custom block category
 */
function pichina_block_categories($categories, $post) {
    return array_merge(
        $categories,
        array(
            array(
                'slug'  => 'pichina',
                'title' => __('Pichina Blocks', 'pichina'),
                'icon'  => 'admin-tools',
            ),
        )
    );
}
add_filter('block_categories_all', 'pichina_block_categories', 10, 2);

/**
 * Enqueue block editor assets
 */
function pichina_block_editor_assets() {
    // Enqueue block editor script for inspection process block
    wp_enqueue_script(
        'pichina-inspection-process-editor',
        get_template_directory_uri() . '/blocks/inspection-process/edit-with-media.js',
        array(
            'wp-blocks',
            'wp-element',
            'wp-block-editor',
            'wp-components',
            'wp-i18n',
            'media-models'
        ),
        _S_VERSION,
        true
    );

    // Enqueue block editor script for QC features block
    wp_enqueue_script(
        'pichina-qc-features-editor',
        get_template_directory_uri() . '/blocks/qc-features/edit.js',
        array(
            'wp-blocks',
            'wp-element',
            'wp-block-editor',
            'wp-components',
            'wp-i18n'
        ),
        _S_VERSION,
        true
    );

    // Enqueue block editor script for Client Approval block
    wp_enqueue_script(
        'pichina-client-approval-editor',
        get_template_directory_uri() . '/blocks/client-approval/edit.js',
        array(
            'wp-blocks',
            'wp-element',
            'wp-block-editor',
            'wp-components',
            'wp-i18n',
            'media-models'
        ),
        _S_VERSION,
        true
    );

    // Enqueue block styles
    wp_enqueue_style(
        'pichina-inspection-process-style',
        get_template_directory_uri() . '/blocks/inspection-process/style.css',
        array(),
        _S_VERSION
    );

    wp_enqueue_style(
        'pichina-qc-features-style',
        get_template_directory_uri() . '/blocks/qc-features/style.css',
        array(),
        _S_VERSION
    );

    wp_enqueue_style(
        'pichina-client-approval-style',
        get_template_directory_uri() . '/blocks/client-approval/style.css',
        array(),
        _S_VERSION
    );

    // Add debug info
    wp_localize_script('pichina-inspection-process-editor', 'pichinaBlockDebug', array(
        'blockRegistered' => true,
        'blockPath' => get_template_directory_uri() . '/blocks/inspection-process/',
        'version' => _S_VERSION
    ));

    wp_localize_script('pichina-qc-features-editor', 'pichinaQCFeaturesDebug', array(
        'blockRegistered' => true,
        'blockPath' => get_template_directory_uri() . '/blocks/qc-features/',
        'version' => _S_VERSION
    ));
}
add_action('enqueue_block_editor_assets', 'pichina_block_editor_assets');

/**
 * Enqueue frontend block assets
 */
function pichina_block_assets() {
    wp_enqueue_style(
        'pichina-inspection-process-style',
        get_template_directory_uri() . '/blocks/inspection-process/style.css',
        array(),
        _S_VERSION
    );

    wp_enqueue_style(
        'pichina-qc-features-style',
        get_template_directory_uri() . '/blocks/qc-features/style.css',
        array(),
        _S_VERSION
    );

    wp_enqueue_style(
        'pichina-client-approval-style',
        get_template_directory_uri() . '/blocks/client-approval/style.css',
        array(),
        _S_VERSION
    );
}
add_action('wp_enqueue_scripts', 'pichina_block_assets');

/**
 * Render callback for inspection process block
 */
function pichina_render_inspection_process_block($attributes, $content) {
    // Get block attributes
    $title = isset($attributes['title']) ? $attributes['title'] : 'GOODS INSPECTION PROCESS (QC)';
    $description = isset($attributes['description']) ? $attributes['description'] : array();
    $button_text = isset($attributes['buttonText']) ? $attributes['buttonText'] : __('Back to services', 'pichina');
    $button_url = isset($attributes['buttonUrl']) ? $attributes['buttonUrl'] : '/services';
    $image_id = isset($attributes['imageId']) ? $attributes['imageId'] : 0;
    $image_alt = isset($attributes['imageAlt']) ? $attributes['imageAlt'] : '';
    $image_url = isset($attributes['imageUrl']) ? $attributes['imageUrl'] : '';
    $use_popup_close = isset($attributes['usePopupClose']) ? $attributes['usePopupClose'] : false;

    // Ensure description is an array
    if (is_string($description)) {
        $description = array($description);
    }

    // Start output buffering
    ob_start();

    // Include the template
    include get_template_directory() . '/blocks/inspection-process/index.php';

    // Return the output
    return ob_get_clean();
}

/**
 * Render callback for QC features block
 */
function pichina_render_qc_features_block($attributes, $content) {
    // Get block attributes
    $title = isset($attributes['title']) ? $attributes['title'] : 'KEY FEATURES OF OUR QC SERVICE';
    $intro_text = isset($attributes['introText']) ? $attributes['introText'] : array();
    $features = isset($attributes['features']) ? $attributes['features'] : array();

    // Ensure intro_text is an array
    if (is_string($intro_text)) {
        $intro_text = array_filter(array_map('trim', explode("\n", $intro_text)));
    }

    // Ensure features is an array
    if (!is_array($features)) {
        $features = array();
    }

    // Start output buffering
    ob_start();

    // Include the template
    include get_template_directory() . '/blocks/qc-features/index.php';

    // Return the output
    return ob_get_clean();
}

/**
 * Render callback for client approval block
 */
function pichina_render_client_approval_block($attributes, $content) {
    // Get block attributes
    $title = isset($attributes['title']) ? $attributes['title'] : 'FULL CLIENT APPROVAL BEFORE PROCEEDING';
    $description = isset($attributes['description']) ? $attributes['description'] : 'We do not proceed to shipping without written confirmation from the client on the inspection results. No surprises, no mistakes – full transparency.';
    $button_text = isset($attributes['buttonText']) ? $attributes['buttonText'] : __('Back to services', 'pichina');
    $button_url = isset($attributes['buttonUrl']) ? $attributes['buttonUrl'] : '/services';
    $image_id = isset($attributes['imageId']) ? $attributes['imageId'] : 0;
    $image_alt = isset($attributes['imageAlt']) ? $attributes['imageAlt'] : '';
    $image_url = isset($attributes['imageUrl']) ? $attributes['imageUrl'] : '';
    $image_side = isset($attributes['imageSide']) ? $attributes['imageSide'] : 'left';
    $use_popup_close = isset($attributes['usePopupClose']) ? $attributes['usePopupClose'] : false;

    // Start output buffering
    ob_start();

    // Include the template
    include get_template_directory() . '/blocks/client-approval/index.php';

    // Return the output
    return ob_get_clean();
}