<?php
/**
 * FAQ Section Template Part
 *
 * Renders a transparent-background section with:
 * - Title (ACF `faq_title`)
 * - Left column accordion built from `faq` custom post type items
 * - Right column image (ACF `faq_image`, attachment ID)
 *
 * Uses existing utilities: `show_accordion()` and image helpers.
 *
 * @package pichina
 */

if (!defined('ABSPATH')) {
    exit;
}

// Read ACF fields (provided by admin)
$faq_title = get_field('faq_title') ? get_field('faq_title') : '';
$faq_image_id = (int) get_field('faq_image') ? get_field('faq_image') : get_post_thumbnail_id(get_the_ID());

// Query FAQ items (CPT `faq` is non-public UI only)
$faq_posts = get_posts([
    'post_type' => 'faq',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => 'menu_order title',
    'order' => 'ASC',
    // Allow WPML (and other) filters to apply language filtering
    'suppress_filters' => false,
]);

// Build accordion list structure expected by show_accordion
$accordion_items = [];
if (!empty($faq_posts)) {
    foreach ($faq_posts as $faq_post) {
        $accordion_items[] = [
            'title' => get_the_title($faq_post),
            'content' => wp_strip_all_tags(apply_filters('the_content', $faq_post->post_content)),
        ];
    }
}
?>

<section id="faq" class="faq-section">
    <div class="container">
        <?php if ($faq_title) : ?>
        <h2 class="faq-title">
            <?php echo esc_html($faq_title); ?>
        </h2>
        <?php endif; ?>

        <div class="two-columns">
            <div class="column-side faq-accordion">
                <?php
                if (!empty($accordion_items)) {
                    echo show_accordion($accordion_items, true); // first item open
                }
                ?>
            </div>

            <?php if (!wp_is_mobile()) : ?>
                <div class="column-side faq-image-wrap">
                    <?php
                    if ($faq_image_id) {
                        // Prefer liteimage when available for consistent markup
                        if (function_exists('liteimage')) {
                            echo liteimage($faq_image_id, [
                                'thumb' => [413, 520],
                                'args' => ['class' => 'faq-image'],
                            ]);
                        } else {
                            // Fallback to core helper
                            echo wp_get_attachment_image($faq_image_id, 'large', false, ['class' => 'faq-image']);
                        }
                    }
                    ?>
                </div>
            <?php endif ?>
        </div>

        <?php if (!wp_is_mobile()) : ?>
            <svg class='faq-asterisk' width='225' height='225' role='img' aria-label='asterisk'>
                <use href='<?php echo esc_url(sprite('asterisk')); ?>'></use>
            </svg>
        <?php endif ?>
    </div>
</section>

