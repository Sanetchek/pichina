<?php
/**
 * Block Name: Client Approval
 *
 * Description: Display client approval section with image and text, with option to choose image side.
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Variables are passed from the render callback function
// $title, $description, $button_text, $button_url, $image_id, $image_alt, $image_url, $image_side, $use_popup_close

// Get wrapper attributes
$wrapper_attributes = get_block_wrapper_attributes([
    'class' => 'client-approval client-approval--image-' . $image_side
]);
?>

<div <?php echo $wrapper_attributes; ?>>
    <div class="client-approval__content">
        <div class="client-approval__visual">
            <?php if ($image_id) : ?>
                <?php
                if (function_exists('liteimage')) {
                    echo liteimage($image_id, [
                        'thumb' => [602, 602],
                        'args' => [
                            'alt' => $image_alt ?: $title,
                            'class' => 'client-approval__img',
                            'loading' => 'lazy',
                            'decoding' => 'async'
                        ],
                        'max' => [
                            '767' => [400, 400]
                        ]
                    ]);
                } else {
                    echo wp_get_attachment_image($image_id, 'large', false, [
                        'alt' => $image_alt ?: $title,
                        'class' => 'client-approval__img',
                        'loading' => 'lazy',
                        'decoding' => 'async'
                    ]);
                }
                ?>
            <?php endif; ?>
        </div>

        <div class="client-approval__text">
            <?php if ($title) : ?>
                <h2 class="client-approval__title"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>

            <?php if ($description) : ?>
                <div class="client-approval__description">
                    <p><?php echo wp_kses_post($description); ?></p>
                </div>
            <?php endif; ?>

            <?php if ($button_text) : ?>
                <div class="client-approval__button">
                    <?php if ($use_popup_close && !is_singular('services')) : ?>
                        <button type="button" class="button button-secondary client-approval__btn services-modal__close" data-popup-close>
                            <?php echo esc_html($button_text); ?>
                            <svg class="arrow-icon" width="16" height="16" role="img" aria-label="">
                                <use href="<?php echo esc_url(sprite(get_arrow_icon())); ?>"></use>
                            </svg>
                        </button>
                    <?php elseif ($button_url) : ?>
                        <a href="<?php echo esc_url($button_url); ?>" class="button button-secondary client-approval__btn">
                            <?php echo esc_html($button_text); ?>
                            <svg class="arrow-icon" width="16" height="16" role="img" aria-label="">
                                <use href="<?php echo esc_url(sprite(get_arrow_icon())); ?>"></use>
                            </svg>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>