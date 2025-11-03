<?php
/**
 * Hero Section Template Part
 *
 * @package pichina
 */

// Get Post Thumbnail
$hero_bg_image = get_post_thumbnail_id(get_the_ID());

// Default background image if ACF field is empty
$default_bg_image = assets('images/default/golden-gate-bridge.webp');
?>

<section id="hero" class="hero-section">
    <!-- Background Image -->
    <div class="hero-background">
        <?php if ($hero_bg_image) : ?>
            <?php echo liteimage($hero_bg_image, [
                'thumb' => [1920, 0],
                'max' => [
                    '768' => [375, 800],
                    '992' => [768, 1024],
                    '1024' => [1024, 1233],
                    '1440' => [1366, 1233],
                ],
                'args' => [
                    'class' => 'hero-bg-image',
                    'loading' => 'eager',
                    'fetchpriority' => 'high',
                ],
            ]); ?>
        <?php else : ?>
            <img src="<?php echo esc_url($default_bg_image); ?>" alt="<?php esc_attr_e('Golden Gate Bridge', 'pichina'); ?>" class="hero-bg-image">
        <?php endif; ?>
    </div>

    <!-- Hero Content -->
    <div class="hero-content">
        <div class="container">
            <div class="hero-text-content">
                <?php if (have_posts()): while (have_posts()): the_post(); ?>
                    <h1 class="hero-title">
                        <?php the_title(); ?>
                    </h1>

                    <div class="hero-description">
                        <?php the_content(); ?>
                    </div>
                <?php endwhile; endif; ?>
            </div>

            <!-- Circular Values Badge -->
            <div class="hero-values-badge">
                <?php echo skip_link('#departments'); ?>
            </div>
        </div>
    </div>
</section>
