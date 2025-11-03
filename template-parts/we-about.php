<?php
/**
 * We Are Section Template Part (About layout)
 *
 * Matches the design: left text on black background with asterisk overlay,
 * large image on the right, and a mint bottom band with two lines of text.
 *
 * @package pichina
 */

// Fields (ACF Free). Fallbacks provided for initial rendering.
$title = get_field('we_are_title');
$text = get_field('we_are_text'); // long text (textarea / wysiwyg)
$right_image = get_field('we_are_right_image');
$bottom_small = get_field('we_are_bottom_small');
$bottom_large = get_field('we_are_bottom_large');

// Defaults
if (empty($title)) {
    $title = __('WE ARE', 'pichina');
}
if (empty($bottom_small)) {
    $bottom_small = __('We are more than just a bridge between China and the world', 'pichina');
}
if (empty($bottom_large)) {
    $bottom_large = __('WE ARE A TRUE PARTNER IN YOUR SUCCESS', 'pichina');
}

// Right-side default image if none selected
$default_right_image = assets('images/default/golden-gate-bridge.webp');
?>

<section id="we-about" class="we-about-section">
    <div class="we-about-top">
        <div class="container">
            <?php if (!wp_is_mobile()) : ?>
            <svg class="we-about-asterisk" width="245" height="245" role="img" aria-label="">
                <use href="<?php echo esc_url(sprite('asterisk')); ?>"></use>
            </svg>
            <?php endif ?>
            <div class="we-about-top-inner">
                <div class="we-about-content">
                    <div class="we-about-content-inner">
                        <h2 class="we-about-heading"><?php echo esc_html($title); ?></h2>
                        <?php
                        if (!empty($text)) {
                            echo '<div class="we-about-text">' . wp_kses_post(wpautop($text)) . '</div>';
                        }
                        ?>
                    </div>

                    <div class="we-about-bottom">
                        <p class="we-about-bottom-small"><?php echo $bottom_small; ?></p>
                        <h3 class="we-about-bottom-large"><?php echo $bottom_large; ?></h3>
                    </div>
                </div>

                <?php if (!wp_is_mobile()) : ?>
                <div class="we-about-image-wrapper">
                    <?php if (!empty($right_image)) : ?>
                        <?php echo liteimage($right_image, ['thumb' => [429, 694], "args" => ["class" => "we-about-image"]]); ?>
                    <?php else : ?>
                        <img src="<?php echo esc_url($default_right_image); ?>" alt="<?php esc_attr_e('We Are', 'pichina'); ?>" class="we-about-image" />
                    <?php endif; ?>
                </div>
                <?php endif ?>
            </div>
        </div>
    </div>
</section>
