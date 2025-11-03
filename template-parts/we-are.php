<?php
/**
 * We Are Section Template Part
 *
 * @package pichina
 */

// Get ACF fields
$we_are_title = get_field('we_are_title');
$we_are_subtitle = get_field('we_are_subtitle');
$we_are_background_image = get_field('we_are_background_image');
$we_are_background_image_mobile = get_field('we_are_background_image_mob');
$we_are_headquarters_title = get_field('we_are_headquarters_title');
$we_are_headquarters_location = get_field('we_are_headquarters_location');
$we_are_qc_title = get_field('we_are_qc_title');
$we_are_qc_description = get_field('we_are_qc_description');
$we_are_logistics_title = get_field('we_are_logistics_title');
$we_are_logistics_description = get_field('we_are_logistics_description');
$we_are_cta_button = get_field('we_are_cta_button');

// Default background image if ACF field is empty
$default_bg_image = assets('images/default/burge.webp');
?>

<section id="we-are" class="we-are-section anim">
    <!-- Background Image -->
    <div class="we-are-background">
        <?php if ($we_are_background_image) : ?>
            <?php echo liteimage(
                $we_are_background_image,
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
                        'class' => 'we-are-bg-image',
                    ],
                ],
                $we_are_background_image_mobile
            ); ?>
        <?php else : ?>
            <img src="<?php echo esc_url($default_bg_image); ?>" alt="<?php esc_attr_e('City Skyline', 'pichina'); ?>" class="we-are-bg-image">
        <?php endif; ?>
    </div>

    <!-- We Are Content -->
    <div class="we-are-content">
        <div class="container">
            <!-- Main Title and Subtitle -->
            <div class="we-are-header">
                <?php if ($we_are_title) : ?>
                    <h2 class="we-are-title"><?php echo esc_html($we_are_title); ?></h2>
                <?php else : ?>
                    <h2 class="we-are-title"><?php esc_html_e('WE ARE', 'pichina'); ?></h2>
                <?php endif; ?>

                <?php if ($we_are_subtitle) : ?>
                    <p class="we-are-subtitle"><?php echo esc_html($we_are_subtitle); ?></p>
                <?php else : ?>
                    <p class="we-are-subtitle"><?php esc_html_e('A combination of technology, experience, and personal attention', 'pichina'); ?></p>
                <?php endif; ?>
            </div>

            <!-- Company Information -->
            <div class="we-are-info">
                <!-- Headquarters -->
                <div class="we-are-info-item headquarters">
                    <?php if ($we_are_headquarters_title) : ?>
                        <h3 class="we-are-info-title"><?php echo esc_html($we_are_headquarters_title); ?></h3>
                    <?php else : ?>
                        <h3 class="we-are-info-title"><?php esc_html_e('HEADQUARTERS', 'pichina'); ?></h3>
                    <?php endif; ?>

                    <?php if ($we_are_headquarters_location) : ?>
                        <p class="we-are-info-location"><?php echo esc_html($we_are_headquarters_location); ?></p>
                    <?php else : ?>
                        <p class="we-are-info-location"><?php esc_html_e('GUANGZHOU, CHINA', 'pichina'); ?></p>
                    <?php endif; ?>
                </div>

                <!-- QC Department -->
                <div class="we-are-info-item qc-department">
                    <?php if ($we_are_qc_title) : ?>
                        <h3 class="we-are-info-title"><?php echo esc_html($we_are_qc_title); ?></h3>
                    <?php else : ?>
                        <h3 class="we-are-info-title"><?php esc_html_e('QC Department', 'pichina'); ?></h3>
                    <?php endif; ?>

                    <?php if ($we_are_qc_description) : ?>
                        <p class="we-are-info-description"><?php echo esc_html($we_are_qc_description); ?></p>
                    <?php else : ?>
                        <p class="we-are-info-description"><?php esc_html_e('Professional team of sourcing, quality control (QC), and logistics experts', 'pichina'); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Logistics Warehouse -->
                <div class="we-are-info-item logistics">
                    <?php if ($we_are_logistics_title) : ?>
                        <h3 class="we-are-info-title"><?php echo esc_html($we_are_logistics_title); ?></h3>
                    <?php else : ?>
                        <h3 class="we-are-info-title"><?php esc_html_e('Logistics warehouse', 'pichina'); ?></h3>
                    <?php endif; ?>

                    <?php if ($we_are_logistics_description) : ?>
                        <p class="we-are-info-description"><?php echo esc_html($we_are_logistics_description); ?></p>
                    <?php else : ?>
                        <p class="we-are-info-description"><?php esc_html_e('Logistics warehouse in Foshan for goods consolidation', 'pichina'); ?></p>
                    <?php endif; ?>
                </div>


                <!-- Call to Action Button -->
                <?php if ($we_are_cta_button && is_array($we_are_cta_button) && !empty($we_are_cta_button['url'])): ?>
                    <div class="we-are-cta">
                        <a href="<?php echo esc_url($we_are_cta_button['url']); ?>" class="we-are-button button button-main">
                            <?php echo esc_html($we_are_cta_button['title'] ?: __('About Us', 'pichina')); ?>
                            <svg class="arrow-icon" width="24" height="14" role="img" aria-label="">
                                <use href="<?php echo esc_url(sprite(get_arrow_icon())); ?>"></use>
                            </svg>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
