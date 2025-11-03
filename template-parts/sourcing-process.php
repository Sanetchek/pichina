<?php
/**
 * Sourcing Process Section
 * Expected ACF fields (page scope):
 *  - sourcing_subtitle (text)
 *  - sourcing_title (text)
 *  - sourcing_item_1 (group: bg_type [color|image], bg_color, bg_image, text)
 *  - sourcing_item_2 (group: ...)
 *  - sourcing_item_3 (group: ...)
 *
 * Usage: echo do_shortcode('[pichina_sourcing_process]'); or get_template_part('template-parts/sourcing-process');
 */

$subtitle = get_field('sourcing_subtitle');
$title = get_field('sourcing_title');

$items = [];
for ($i = 1; $i <= 3; $i++) {
    $group = get_field("sourcing_item_{$i}");
    $bg_type = is_array($group) && isset($group['bg_type']) ? $group['bg_type'] : 'color';
    $bg_color = is_array($group) && isset($group['bg_color']) ? $group['bg_color'] : 'green'; // 'black' | 'green'
    $bg_image = is_array($group) && isset($group['bg_image']) ? (int) $group['bg_image'] : 0;
    $text = is_array($group) && isset($group['text']) ? $group['text'] : '';
    $text_color = is_array($group) && isset($group['text_color']) ? $group['text_color'] : 'white'; // 'white' | 'black'
    $items[] = compact('bg_type','bg_color','bg_image','text','text_color');
}
?>

<section class="sourcing-process">
  <div class="container sourcing-process__container">
    <?php if ($subtitle) : ?>
      <p class="sourcing-process__subtitle"><?php echo esc_html($subtitle); ?></p>
    <?php endif; ?>
    <?php if ($title) : ?>
      <h2 class="sourcing-process__title"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>

    <div class="sourcing-process__grid">
      <?php foreach ($items as $idx => $it) : ?>
        <?php
          $bg_class = $it['bg_type'] === 'color' ? 'is-bg-' . ($it['bg_color'] === 'black' ? 'black' : 'green') : 'is-bg-image';
          $text_class = 'is-text-' . ($it['text_color'] === 'black' ? 'black' : 'white');
          $asterisk_mod = $it['bg_type'] === 'image' ? 'stroke' : 'solid';
          $asterisk_card_class = 'has-asterisk-' . $asterisk_mod;
        ?>
        <div class="sourcing-card sourcing-card--<?php echo (int) $idx + 1; ?> <?php echo esc_attr($bg_class . ' ' . $text_class . ' ' . $asterisk_card_class); ?>">
          <div class="sourcing-card__bg">
            <?php if ($it['bg_type'] === 'image' && $it['bg_image']) : ?>
              <?php echo liteimage($it['bg_image'], [
                'thumb' => [396, 412],
                'args' => ['class' => 'sourcing-card__img', 'loading' => 'lazy'],
              ]); ?>
            <?php else : ?>
              <div class="sourcing-card__color"></div>
            <?php endif; ?>
          </div>
          <div class="sourcing-card__asterisk sourcing-card__asterisk--<?php echo esc_attr($asterisk_mod); ?>" aria-hidden="true">
            <svg class="icon-asterisk" width="225" height="225" role="img" aria-label="">
              <use href="<?php echo esc_url(sprite($it['bg_type'] === 'image' ? 'asterisk-stroke' : 'asterisk')); ?>"></use>
            </svg>
          </div>
          <?php if (!empty($it['text'])) : ?>
            <div class="sourcing-card__content">
              <p><?php echo $it['text']; ?></p>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

