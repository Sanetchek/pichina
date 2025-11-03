<?php
/**
 * Service Section Template
 *
 * @package pichina
 */

// Get ACF fields for the service section
$service_title = get_field('service_title') ?: __('OUR SERVICES', 'pichina');
$service_description = get_field('service_description');
$service_button_link = get_field('service_button');
?>

<section id="services" class="service-section">
    <div class="container">
        <!-- Header Section with Title, Description and CTA -->
        <div class="service-header">
            <div class="service-content">
                <h2 class="service-title"><?php echo esc_html($service_title); ?></h2>

                <?php if ($service_description) : ?>
                    <div class="service-description"><?php echo $service_description ?></div>
                <?php endif; ?>
            </div>

            <?php if ($service_button_link) : ?>
                <div class="service-cta">
                    <a href="<?php echo esc_url($service_button_link['url']); ?>" class="service-button button button-main">
                        <span><?php echo esc_html($service_button_link['title']); ?></span>
                        <svg class="arrow-icon" width="24" height="14" role="img" aria-label="">
                            <use href="<?php echo esc_url(sprite(get_arrow_icon())); ?>"></use>
                        </svg>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Services Slider -->
        <div class="services-slider-container">
            <div class="services-slider" id="servicesSlider">
                <?php
                // Fetch all published 'services' posts using the helper
                $service_posts = get_field('service_list') ?: [];

                foreach ($service_posts as $service_id) :
                    $service_data = pichina_get_service_data($service_id);
                ?>
                    <div class="service-item">
                        <div class="service-card">
                            <?php if (!empty($service_data['thumbnail'])) : ?>
                                <div class="service-image">
                                    <?php echo liteimage($service_data['thumbnail'], ['max' => ['375' => [300, 600]], 'thumb' => [396,600], "args" => ["class" => "service-image"]]); ?>
                                </div>
                            <?php endif; ?>

                            <div class="service-content">
                                <?php if (!empty($service_data['title'])) : ?>
                                    <h3 class="service-item-title"><?php echo esc_html($service_data['title']); ?></h3>
                                <?php endif; ?>

                                <?php if (!empty($service_data['excerpt'])) : ?>
                                    <p class="service-item-description"><?php echo esc_html($service_data['excerpt']); ?></p>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($service_data['permalink'])) : ?>
                                <a href="<?php echo esc_url($service_data['permalink']); ?>" class="service-link" aria-label="<?php echo esc_attr(sprintf(__('Learn more about %s', 'pichina'), $service_data['title'])); ?>">
                                    <svg class='service-link-icon' width='24' height='24' role='img' aria-label=''>
                                        <use href='<?php echo esc_url(sprite('up-right-arrow')); ?>'></use>
                                    </svg>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
