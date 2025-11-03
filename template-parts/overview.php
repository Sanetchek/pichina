<?php
/**
 * Overview Section Template Part
 *
 * @package pichina
 */

// Get ACF fields
$overview_title = get_field('overview_title');
$overview_company_intro = get_field('overview_company_intro');
$overview_specialization = get_field('overview_specialization');
$overview_sectors = get_field('overview_sectors');
$overview_expertise = get_field('overview_expertise');
?>

<section id="overview" class="overview-section">
    <div class="container">
        <svg class='asterisk-symbol' width='359' height='359' role='img' aria-label='Overview Asterisk'>
            <use href='<?php echo esc_url(sprite('asterisk')); ?>'></use>
        </svg>

        <div class="overview-content">
            <div class="overview-title-wrapper">
                <h2 class="overview-title anim">
                    <span class="overview-title-white"><?php echo esc_html($overview_title); ?></span>
                    <span class="overview-title-black"><?php echo esc_html($overview_title); ?></span>
                </h2>
            </div>

            <!-- Right Side - Content -->
            <div class="overview-text">
                <!-- Company Introduction -->
                <?php if (!empty($overview_company_intro)) : ?>
                    <p class="overview-intro"><?php echo $overview_company_intro; ?></p>
                <?php endif; ?>

                <!-- Specialization -->
                <?php if (!empty($overview_specialization)) : ?>
                    <p class="overview-specialization"><?php echo $overview_specialization; ?></p>
                <?php endif; ?>

                <!-- Sectors List -->
                <?php if (!empty($overview_sectors) && is_array($overview_sectors)) : ?>
                    <ul class="overview-sectors">
                        <li class="sector-item">
                            <?php echo esc_html($overview_sectors['construction']); ?>
                            <?php if (!empty($overview_sectors['construction_image']) && !wp_is_mobile()) {
                                echo liteimage($overview_sectors['construction_image'], ['thumb' => [501,334], "args" => ["class" => "overview-sector-image construction-image"]]);
                            } ?>
                        </li>
                        <li class="sector-item">
                            <?php echo esc_html($overview_sectors['institutions']); ?>
                            <?php if (!empty($overview_sectors['institutions_image']) && !wp_is_mobile()) {
                                echo liteimage($overview_sectors['institutions_image'], ['thumb' => [501,334], "args" => ["class" => "overview-sector-image institutions-image"]]);
                            } ?>
                        </li>
                        <li class="sector-item">
                            <?php echo esc_html($overview_sectors['furniture']); ?>
                            <?php if (!empty($overview_sectors['furniture_image']) && !wp_is_mobile()) {
                                echo liteimage($overview_sectors['furniture_image'], ['thumb' => [501,334], "args" => ["class" => "overview-sector-image furniture-image"]]);
                            } ?>
                        </li>
                        <li class="sector-item">
                            <?php echo esc_html($overview_sectors['industry']); ?>
                            <?php if (!empty($overview_sectors['industry_image']) && !wp_is_mobile()) {
                                echo liteimage($overview_sectors['industry_image'], ['thumb' => [501,334], "args" => ["class" => "overview-sector-image industry-image"]]);
                            } ?>
                        </li>
                        <li class="sector-item">
                            <?php echo esc_html($overview_sectors['retail']); ?>
                            <?php if (!empty($overview_sectors['retail_image']) && !wp_is_mobile()) {
                                echo liteimage($overview_sectors['retail_image'], ['thumb' => [501,334], "args" => ["class" => "overview-sector-image retail-image"]]);
                            } ?>
                        </li>
                    </ul>
                <?php endif; ?>

                <!-- Expertise -->
                <?php if (!empty($overview_expertise)) : ?>
                    <p class="overview-expertise"><?php echo $overview_expertise; ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
