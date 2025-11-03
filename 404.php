<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package pichina
 */

get_header();
?>


<section class="error-page" role="region" aria-labelledby="error-page-title">
	<div class="container error-page__container">
		<div class="error-page__content">
			<p class="error-page__code" aria-hidden="true">404</p>
			<h1 id="error-page-title" class="error-page__title"><?php esc_html_e('Page not found', 'pichina'); ?></h1>
			<p class="error-page__subtitle"><?php esc_html_e('The page you’re looking for doesn’t exist or was moved.', 'pichina'); ?></p>

			<div class="error-page__actions">
				<a href="<?php echo esc_url(home_url('/')); ?>" class="button button-green error-page__cta-home">
					<?php esc_html_e('Go to homepage', 'pichina'); ?>
				</a>
				<a href="<?php echo esc_url(get_post_type_archive_link('services')); ?>" class="button button-outline error-page__cta-services">
					<?php esc_html_e('View our services', 'pichina'); ?>
				</a>
			</div>

			<div class="error-page__search" role="search" aria-label="<?php esc_attr_e('Search site', 'pichina'); ?>">
				<?php get_search_form(); ?>
			</div>

			<nav class="error-page__quicklinks" aria-label="<?php esc_attr_e('Quick links', 'pichina'); ?>">
				<?php
					wp_nav_menu([
						'theme_location' => 'header-menu',
						'container'      => false,
						'menu_class'     => 'error-page__links',
						'fallback_cb'    => false,
					]);
				?>
			</nav>
		</div>

		<?php if (!wp_is_mobile()) : ?>
		<div class="error-page__visual" aria-hidden="true">
			<svg class="error-page__asterisk" width="180" height="180" role="img" aria-label="Asterisk">
				<use href="<?php echo esc_url(sprite('asterisk-stroke')); ?>"></use>
			</svg>
		</div>
		<?php endif ?>
	</div>
</section>

<?php
get_footer();