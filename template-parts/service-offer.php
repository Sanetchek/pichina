<?php
/**
 * Service Offer Section Template Part
 *
 * Matches the design: left text on black background with asterisk overlay,
 * large image on the right, and a mint bottom band with two lines of text.
 *
 * @package pichina
 */

// Fields (ACF Free). Fallbacks provided for initial rendering.
$title = get_field('service_offer_title');
$text = get_field('service_offer_text'); // long text (textarea / wysiwyg)
$right_image = get_field('service_offer_right_image');
$bottom_small = get_field('service_offer_bottom_small');
$bottom_large = get_field('service_offer_bottom_large');

// Defaults
if (empty($title)) {
    $title = __('We also offer', 'pichina');
}
if (empty($bottom_small)) {
    $bottom_small = __('Our goal is clear', 'pichina');
}
if (empty($bottom_large)) {
    $bottom_large = __('To provide our clients with the tools, knowledge, and infrastructure that will bring them maximum efficiency – with minimum risk and hassle.', 'pichina');
}

// Right-side default image if none selected
$default_right_image = assets('images/default/service-offer.webp');
?>

<section id="service-offer" class="we-about-section service-offer-section">
    <div class="we-about-top">
        <div class="container">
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

                    <div class="we-about-bottom service-offer-bottom">
                        <h3 class="we-about-bottom-large"><?php echo $bottom_small; ?></h3>
                        <p class="we-about-bottom-small"><?php echo $bottom_large; ?></p>
                    </div>
                </div>

                <?php if (!wp_is_mobile()) : ?>
                <div class="we-about-image-wrapper">
                    <?php if (!empty($right_image)) : ?>
                        <?php echo liteimage($right_image, ['thumb' => [396, 641], "args" => ["class" => "we-about-image"]]); ?>
                    <?php else : ?>
                        <img src="<?php echo esc_url($default_right_image); ?>" alt="<?php esc_attr_e('Offer', 'pichina'); ?>" class="we-about-image" />
                    <?php endif; ?>
                </div>
                <?php endif ?>
            </div>
        </div>
    </div>
</section>
