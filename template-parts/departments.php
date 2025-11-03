<?php
/**
 * Departments Section Template Part
 *
 * ACF (Free) fields expected (created in admin):
 * - `departments_title` (Text)
 * - `departments_subtitle` (Text)
 * - `departments_text` (Textarea)
 * - Groups `department_item_1..3` with keys:
 *   - `title` (Text)
 *   - `description` (Textarea)
 *   - `image` (Image ID)
 *
 * @package pichina
 */

$section_title = get_field('departments_title');
$section_subtitle = get_field('departments_subtitle');
$section_text = get_field('departments_text');

// Collect three static groups to avoid repeater (ACF Free)
$departments = [];
for ($i = 1; $i <= 3; $i++) {
    $group = get_field("department_item_{$i}");
    if (!is_array($group)) {
        $group = [];
    }

    $departments[] = [
        'title' => isset($group['title']) ? (string) $group['title'] : '',
        'description' => isset($group['description']) ? (string) $group['description'] : '',
        'image' => isset($group['image']) ? $group['image'] : 0,
    ];
}
?>

<section id="departments" class="departments-section">
    <div class="container">
        <div class="departments-header">
            <?php if (!empty($section_title)) : ?>
                <h2 class="departments-title"><?php echo esc_html($section_title); ?></h2>
            <?php else : ?>
                <h2 class="departments-title"><?php echo esc_html__('Our departments', 'pichina'); ?></h2>
            <?php endif; ?>

            <?php if (!empty($section_subtitle)) : ?>
                <p class="departments-subtitle"><?php echo esc_html($section_subtitle); ?></p>
            <?php endif; ?>
        </div>

        <div class="departments-grid">
            <?php foreach ($departments as $index => $dept):
                $has_image = !empty($dept['image']);
                $position = $index + 1;
                $card_classes = trim(implode(' ', array_filter([
                    'department-card',
                    'pos-' . $position,
                    $has_image ? 'has-image' : 'no-image',
                ])));
            ?>
            <article class="<?php echo esc_attr($card_classes); ?>">
                <?php if ($position === 1 || $position === 3) : ?>
                    <svg class='department-card-asterisk-top' width='225' height='225' role='img' aria-label=''>
                        <use href='<?php echo esc_url(sprite('asterisk')); ?>'></use>
                    </svg>
                <?php elseif ($position === 2) : ?>
                    <svg class='department-card-asterisk-bottom' width='225' height='225' role='img' aria-label=''>
                        <use href='<?php echo esc_url(sprite('asterisk-stroke')); ?>'></use>
                    </svg>
                <?php endif ?>

                <div class="department-card-inner">
                    <?php if ($has_image): ?>
                        <div class="department-card-image-wrapper">
                            <?php echo liteimage($dept['image'], ['thumb' => [396, 530], "args" => ["class" => "department-card-image"]]); ?>
                        </div>
                    <?php endif; ?>

                    <div class="department-card-content">
                        <?php if (!empty($dept['title'])) : ?>
                            <h3 class="department-card-title"><?php echo esc_html($dept['title']); ?></h3>
                        <?php endif; ?>

                        <?php
                        $raw_text = $dept['description'];
                        if (!empty($raw_text)) {
                            $lines = preg_split("/\r\n|\r|\n/", (string) $raw_text);
                            $escaped = array_map('esc_html', array_map('trim', $lines));
                            echo '<div class="department-card-description">' . wpautop(implode("\n", array_filter($escaped))) . '</div>';
                        }
                        ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($section_text)) : ?>
            <div class="departments-text">
                <?php echo wp_kses_post(wpautop($section_text)); ?>
            </div>
        <?php endif; ?>
    </div>
</section>


