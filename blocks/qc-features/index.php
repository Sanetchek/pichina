<?php
/**
 * Block Name: Key Features of Our QC Service
 *
 * Description: Display key features of QC service with circular icons and descriptions.
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Variables are passed from the render callback function
// $title, $intro_text, $features

// Get wrapper attributes
$wrapper_attributes = get_block_wrapper_attributes([
    'class' => 'qc-features'
]);
?>

<div <?php echo $wrapper_attributes; ?>>
    <div class="qc-features__content">
        <?php if ($title) : ?>
            <h2 class="qc-features__title"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <?php if (!empty($intro_text)) : ?>
            <div class="qc-features__intro">
                <?php foreach ($intro_text as $paragraph) : ?>
                    <?php if (!empty($paragraph)) : ?>
                        <p><?php echo wp_kses_post($paragraph); ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($features) && is_array($features)) : ?>
            <div class="qc-features__list">
                <?php foreach ($features as $index => $feature) : ?>
                    <?php if (!empty($feature['title'])) : ?>
                        <div class="qc-features__item">
                            <div class="qc-features__icon">
                                <?php
                                $icon_name = isset($feature['icon']) ? $feature['icon'] : 'default';

                                // Map icon names to sprite IDs
                                $icon_id = '';
                                switch ($icon_name) {
                                    case 'search':
                                        $icon_id = 'eye-test';
                                        break;
                                    case 'gears':
                                        $icon_id = 'construction';
                                        break;
                                    case 'factory':
                                        $icon_id = 'industry';
                                        break;
                                    case 'recommendations':
                                        $icon_id = 'advice';
                                        break;
                                    default:
                                        $icon_id = 'eye-test';
                                }

                                // Use individual SVG files for icons
                                $icon_file = get_template_directory() . '/assets/images/icons/' . $icon_id . '.svg';
                                if (file_exists($icon_file)) {
                                    $icon_content = file_get_contents($icon_file);
                                    echo $icon_content;
                                } else {
                                    // Fallback to text if icon file not found
                                    echo '<div class="qc-features__icon-fallback">' . strtoupper($icon_id) . '</div>';
                                }
                                ?>

                                <div class="qc-features__text">
                                    <?php echo wp_kses_post($feature['title']); ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>