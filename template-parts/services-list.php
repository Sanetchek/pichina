<?php
/**
 * Services List Section (from ACF Relationship)
 * Field: service_list (array of post IDs of type 'services')
 * Renders an interactive list; on hover shows preview (via REST), on click opens modal populated from REST.
 */

$service_ids = get_field('service_list') ?: [];
if (!is_array($service_ids)) { $service_ids = []; }
?>

<section id="services-list" class="services-list">
  <div class="container">
    <svg class='services-list__asterisk' width='225' height='225' role='img' aria-label='asterisk'>
      <use href='<?php echo esc_url(sprite('asterisk')); ?>'></use>
    </svg>
    <ul class="services-list__items" data-services-list>
      <?php foreach ($service_ids as $sid): $sid = (int) $sid; ?>
        <li class="services-list__item" data-service-id="<?php echo esc_attr($sid); ?>">
          <button class="services-list__button" type="button" aria-haspopup="dialog">
            <?php $mobile_class = wp_is_mobile() ? 'services-list__button--mobile' : ''; ?>
            <span class="services-list__title <?php echo esc_attr($mobile_class); ?>">
              <span><?php echo esc_html(get_the_title($sid)); ?></span>

              <?php if (wp_is_mobile()) : ?>
              <span class="services-list__excerpt"><?php echo esc_html(get_the_excerpt($sid)); ?></span>
              <?php endif ?>
            </span>

            <?php if (!wp_is_mobile()) : ?>
            <span class="services-list__excerpt"><?php echo esc_html(get_the_excerpt($sid)); ?></span>
            <?php endif ?>

            <span class="services-list__thumb-wrapper">
              <span class="services-list__arrow" aria-hidden="true">
                <svg width="20" height="20"><use href="<?php echo esc_url(sprite(get_arrow_icon())); ?>"></use></svg>
              </span>
              <?php if (!wp_is_mobile()) : ?>
              <span class="services-list__thumb" aria-hidden="true">
                <?php $image_id = get_post_thumbnail_id( $sid); ?>
                <?php echo liteimage($image_id, [
                  'thumb' => [240, 240],
                  'args' => ['class' => 'services-list__thumb-img', 'loading' => 'lazy'],
                ]); ?>
              </span>
              <?php endif ?>
            </span>
          </button>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- Services Modal -->
<div id="services-modal" class="services-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="services-modal-title">
	<div class="services-modal__panel container" role="document">
    <header class="site-header services-modal__header" role="banner">
      <div class="container header__wrap">
        <div class="services-modal__logo"><?php echo do_shortcode('[pichina_footer_logo]'); ?></div>

        <div class="header-actions">
          <?php echo do_shortcode('[pichina_for_partners_button]'); ?>
          <button type="button" class="services-modal__close services-modal__close--popup-close"
					aria-label="<?php esc_attr_e('Close', 'pichina'); ?>">
            <svg class="icon-close" width="42" height="31" role="img" aria-label="">
              <use href="<?php echo esc_url(sprite('close')); ?>"></use>
            </svg>
          </button>
        </div>
      </div>
    </header>

    <div class="services-modal__inner" data-services-modal-content>
      <!-- Filled by JS via REST -->
    </div>

    <footer class="site-footer services-modal__footer">
      <?php get_template_part('template-parts/content-footer'); ?>
    </footer>
  </div>
</div>
