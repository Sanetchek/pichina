<?php
/**
 * Advantages (Our Strengths & Advantages) Section Template Part
 *
 * This section is fully powered by ACF fields registered in inc/__acf.php.
 *
 * @package pichina
 */

// Fetch ACF fields
$advantages_title = get_field('advantages_title');
$advantages_intro = get_field('advantages_intro');
$advantages_items = get_field('advantages_list');
$border_bottom = empty($advantages_items) ? 'advantages-bottom' : '';
?>

<section id="advantages" class="advantages-section">
    <svg class="advantages-land" width="1650" height="1202" role="img" aria-label="Land">
        <use href="<?php echo esc_url(sprite('land')); ?>"></use>
    </svg>
    <?php if (!wp_is_mobile()) : ?>
    <svg class="advantages-asterisk" width="245" height="245" role="img" aria-label="Asterisk">
        <use href="<?php echo esc_url(sprite('asterisk-stroke')); ?>"></use>
    </svg>
    <?php endif; ?>

    <div class="advantages-top <?php echo $border_bottom; ?>">
        <div class="container">
            <div class="advantages-header">
                <h2 class="advantages-title"><?php echo $advantages_title; ?></h2>

                <?php if (!empty($advantages_intro)) : ?>
                    <div class="advantages-intro"><?php echo wp_kses_post($advantages_intro); ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (!empty($advantages_items) && is_array($advantages_items)) : ?>
        <div class="advantages-grid">
            <?php foreach ($advantages_items as $key => $adv_id) :
                $index = $key + 1;
                $is_even = ($key % 2 === 0);
                $card_type = $is_even ? 'text' : 'image';

                $card_title = get_the_title($adv_id);
                $raw = get_post_field('post_content', $adv_id);
                $card_subtitle = apply_filters('the_content', $raw);
                $card_image = get_post_thumbnail_id($adv_id);
                $card_link = get_post_meta($adv_id, 'pichina_advantages_link', true);
                $card_color = get_post_meta($adv_id, 'pichina_advantages_text_white', true) ? 'white-text' : '';

                // Flag False Block (middle-4th)
                $is_first = ($index === 1);
                $is_middle = ($index % 4 === 0);
                $is_last = ($index === count($advantages_items));

                if ($is_first) {
                    echo '<div class="advantages-wrapper">';
                }

                if ($is_middle) {
                    echo '</div>';
                    echo '<div class="advantages-wrapper advantages-top">';
                }

                $card_classes = [
                    'advantages-card',
                    'type-' . sanitize_html_class($card_type),
                    'pos-' . $index,
                ];
            ?>
            <article class="<?php echo esc_attr(trim(implode(' ', array_filter($card_classes)))); ?>">
                <?php if (!empty($card_link)) : ?>
                    <a class="advantages-card-link" href="<?php echo esc_url($card_link); ?>" target="_blank" rel="noopener">
                <?php endif ?>

                <div class="advantages-card-inner">
                    <?php if (!$is_even && !empty($card_image)) : ?>
                        <?php echo liteimage($card_image, ['thumb' => [406, 291], "args" => ["class" => "advantages-card-image"]]); ?>
                    <?php endif; ?>

                    <div class="advantages-card-content">
                        <?php if (!empty($card_title)) : ?>
                            <h3 class="advantages-card-title <?php echo $card_color; ?>"><?php echo esc_html($card_title); ?></h3>
                        <?php endif; ?>

                        <?php if (!empty($card_subtitle)) : ?>
                            <?php $trim_text = wp_trim_words($card_subtitle, 20, ''); ?>
                            <div class="advantages-card-subtitle <?php echo $card_color; ?>"><?php echo $trim_text; ?></div>
                        <?php endif; ?>

                        <?php if (!empty($card_link) && is_array($card_link) && !empty($card_link['url'])) : ?>
                            <a class="advantages-card-link" href="<?php echo esc_url($card_link['url']); ?>" <?php echo !empty($card_link['target']) ? 'target="' . esc_attr($card_link['target']) . '" rel="noopener"' : ''; ?>>
                                <span class="sr-only"><?php echo esc_html($card_link['title'] ?: __('Learn more', 'pichina')); ?></span>
                                <svg class="arrow-icon" width="24" height="14" role="img" aria-label="">
                                    <use href="<?php echo esc_url(sprite('up-right-arrow')); ?>"></use>
                                </svg>
                            </a>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($card_link) && !wp_is_mobile()) : ?>
                        <div class="advantages-card-link-wrapper <?php echo $card_color; ?> <?php echo $card_type; ?>-link-wrapper">
                            <span class="sr-only"><?php echo esc_html($card_title ?: __('Learn more', 'pichina')); ?></span>
                            <svg class="arrow-icon" width="24" height="24" role="img" aria-label="">
                                <use href="<?php echo esc_url(sprite('up-right-arrow')); ?>"></use>
                            </svg>
                        </div>
                    <?php endif ?>
                </div>

                <?php if (!empty($card_link)): ?>
                    </a>
                <?php endif ?>

                <?php if ($index === 5 && !wp_is_mobile()) : ?>
                    <svg class='advantages-card-link-wrapper-asterisk' width='147' height='147' role='img' aria-label=''>
                        <use href='<?php echo esc_url(sprite('asterisk')); ?>'></use>
                    </svg>
                <?php endif ?>

                <?php if ($index === 3 && wp_is_mobile()) : ?>
                    <svg class='advantages-card-link-wrapper-asterisk' width='147' height='147' role='img' aria-label=''>
                        <use href='<?php echo esc_url(sprite('asterisk')); ?>'></use>
                    </svg>
                <?php endif ?>
            </article>

            <?php if ($is_last) : ?>
                </div>
            <?php endif; ?>

            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

