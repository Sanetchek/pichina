<?php
/**
 * Why Choose Pichina Section Template Part
 *
 * This section is powered by ACF fields (Free). Backend provides:
 * - `why_choose_title` (Text)
 * - Five groups: `why_choose_item_1..5` with keys:
 *   - `content` (Textarea)
 *   - `background_type` (Select: color|image)
 *   - `background_color` (Select: light|mint|green|dark)
 *   - `background_image` (Image ID)
 *   - `text_color` (Select: light|dark)
 *
 * @package pichina
 */

$section_title = get_field('why_choose_title');

// Collect five static groups to avoid repeater (ACF Free)
$items = [];
for ($i = 1; $i <= 5; $i++) {
    $group = get_field("why_choose_item_{$i}");
    if (!is_array($group)) {
        $group = [];
    }

    $items[] = [
        'content' => isset($group['content']) ? (string) $group['content'] : '',
        'background_type' => isset($group['background_type']) ? (string) $group['background_type'] : 'color',
        'background_color' => isset($group['background_color']) ? (string) $group['background_color'] : 'light',
        'background_image' => isset($group['background_image']) ? $group['background_image'] : 0,
        'text_color' => isset($group['text_color']) ? (string) $group['text_color'] : 'dark',
    ];
}
?>

<section id="why-choose" class="why-choose-section">
    <div class="container">
        <h2 class="why-choose-title">
            <?php echo $section_title ? esc_html($section_title) : esc_html__('Why choose Pichina?', 'pichina'); ?>
        </h2>
    </div>

    <div class="why-choose-grid">
        <?php foreach ($items as $index => $item):
            $is_image = ($item['background_type'] === 'image' && !empty($item['background_image']));
            $background_class = $is_image ? 'bg-image ' . ('overlay-' . sanitize_html_class($item['background_color'])) : ('bg-' . sanitize_html_class($item['background_color']));
            $text_class = 'text-' . sanitize_html_class($item['text_color']);
            $card_classes = trim(implode(' ', array_filter([
                'why-card',
                'pos-' . ($index + 1),
                $background_class,
                $text_class,
            ])));
        ?>
        <article class="<?php echo esc_attr($card_classes); ?>">
            <div class="why-card-inner">
                <?php if ($is_image): ?>
                    <div class="why-card-image-wrapper"><?php echo liteimage($item['background_image'], ['thumb' => [366, 253], "args" => ["class" => "why-card-image"]]); ?></div>
                <?php endif; ?>

                <div class="why-card-content">
                    <?php
                    $raw_text = $item['content'];
                    if (!empty($raw_text)) {
                        $lines = preg_split("/\r\n|\r|\n/", (string) $raw_text);
                        $escaped = array_map('esc_html', array_map('trim', $lines));
                        echo '<div class="why-card-text">' . wpautop(implode("\n", array_filter($escaped))) . '</div>';
                    }
                    ?>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</section>

