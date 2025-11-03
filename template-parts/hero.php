<?php
/**
 * Hero Section Template Part
 *
 * @package pichina
 */

// Get ACF fields
$hero_bg_image = get_field('herobackground_image');
$hero_bg_image_mobile = get_field('herobackground_image_mob');
$hero_title_welcome = get_field('hero_title_welcome');
$hero_title = get_field('hero_title');
$hero_link = get_field('hero_link');

// Default background image if ACF field is empty
$default_bg_image = assets('images/default/golden-gate-bridge.webp');
?>

<section id="hero" class="hero-section">
    <!-- Background Image -->
    <div class="hero-background">
        <?php if ($hero_bg_image) : ?>
            <?php
            echo liteimage(
                $hero_bg_image,
                [
                    'max' => [
                        0 => [375, 800],
                        480 => [480, 800],
                        767 => [768, 1024],
                    ],
                    'min' => [
                        768 => [1024, 1024],
                        992 => [1366, 1024],
                        1440 => [1920, 0],
                    ],
                    'thumb' => [1920, 0],
                    'args' => [
                        'class' => 'hero-bg-image',
                        'loading' => 'eager',
                        'fetchpriority' => 'high',
                    ],
                ],
                $hero_bg_image_mobile
            );
            ?>
        <?php else : ?>
            <img src="<?php echo esc_url($default_bg_image); ?>" alt="<?php esc_attr_e('Golden Gate Bridge', 'pichina'); ?>" class="hero-bg-image">
        <?php endif; ?>
    </div>

    <!-- Hero Content -->
    <div class="hero-content">
        <div class="container">
            <div class="hero-text-content">
                <?php if ($hero_title_welcome) : ?>
                    <p class="hero-welcome"><?php echo esc_html($hero_title_welcome); ?></p>
                <?php endif; ?>

                <?php if ($hero_title) : ?>
                    <h1 class="hero-title">
                        <?php echo esc_html($hero_title); ?>

                        <?php if ($hero_link && is_array($hero_link) && !empty($hero_link['url'])): ?>
                            <a href="<?php echo esc_url($hero_link['url']); ?>" class="hero-link button button-secondary">
                                <?php echo esc_html($hero_link['title'] ?: __('About Us', 'pichina')); ?>
                                <svg class="arrow-icon" width="24" height="14" role="img" aria-label="">
                                    <use href="<?php echo esc_url(sprite(get_arrow_icon())); ?>"></use>
                                </svg>
                            </a>
                        <?php endif; ?>
                    </h1>
                <?php endif; ?>
            </div>

            <!-- Circular Values Badge -->
            <div class="hero-values-badge">
                <?php echo skip_link('#overview'); ?>
            </div>
        </div>
    </div>
</section>
