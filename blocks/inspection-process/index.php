<?php
/**
 * Block Name: Goods Inspection Process
 *
 * Description: Display the goods inspection process with text content and image.
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Variables are passed from the render callback function
// $title, $description, $button_text, $button_url, $image_id, $image_alt, $use_popup_close

// Get wrapper attributes
$wrapper_attributes = get_block_wrapper_attributes([
    'class' => 'inspection-process'
]);
?>

<div <?php echo $wrapper_attributes; ?>>
    <div class="inspection-process__content">
        <div class="inspection-process__text">
            <?php if ($title) : ?>
                <h2 class="inspection-process__title"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>

            <?php if (!empty($description)) : ?>
                <div class="inspection-process__description">
                    <?php foreach ($description as $paragraph) : ?>
                        <?php if (!empty($paragraph)) : ?>
                            <p><?php echo wp_kses_post($paragraph); ?></p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($button_text) : ?>
                <div class="inspection-process__button">
                    <?php if ($use_popup_close && !is_singular('services')) : ?>
                        <button type="button" class="button button-secondary inspection-process__btn inspection-process__btn--popup-close services-modal__close" data-popup-close>
                            <?php echo esc_html($button_text); ?>
                            <svg class="arrow-icon" width="16" height="16" role="img" aria-label="">
                                <use href="<?php echo esc_url(sprite(get_arrow_icon())); ?>"></use>
                            </svg>
                        </button>
                    <?php elseif ($button_url) : ?>
                        <a href="<?php echo esc_url($button_url); ?>" class="button button-secondary inspection-process__btn">
                            <?php echo esc_html($button_text); ?>
                            <svg class="arrow-icon" width="16" height="16" role="img" aria-label="">
                                <use href="<?php echo esc_url(sprite(get_arrow_icon())); ?>"></use>
                            </svg>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!wp_is_mobile()) : ?>
            <div class="inspection-process__visual">
                <?php if ($image_id) : ?>
                    <?php
                    if (function_exists('liteimage')) {
                        echo liteimage($image_id, [
                            'thumb' => [570, 502],
                            'args' => [
                                'alt' => $image_alt ?: $title,
                                'class' => 'inspection-process__img',
                                'loading' => 'lazy',
                                'decoding' => 'async'
                            ],
                            'max' => [
                                '767' => [400, 352]
                            ]
                        ]);
                    } else {
                        echo wp_get_attachment_image($image_id, [570, 502], false, [
                            'alt' => $image_alt ?: $title,
                            'class' => 'inspection-process__img',
                            'loading' => 'lazy',
                            'decoding' => 'async'
                        ]);
                    }
                    ?>
                <?php endif; ?>
            </div>
        <?php endif ?>
    </div>
</div>