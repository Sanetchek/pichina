<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
  <label class="search-form__label" for="search">
    <span class="screen-reader-text"><?php _e('Search for:', 'pichina'); ?></span>
  </label>
  <div class="search-form__controls">
    <input class="search-form__input" type="search" id="search" placeholder="<?php esc_attr_e('Search by keyword', 'pichina'); ?>" value="<?php echo get_search_query(); ?>" name="s" aria-label="<?php esc_attr_e('Search', 'pichina'); ?>" />
    <button type="submit" class="button button-green search-form__button">
      <?php esc_html_e('Search', 'pichina'); ?>
    </button>
  </div>
</form>
