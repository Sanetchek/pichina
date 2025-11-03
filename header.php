<?php
/**
 * The header for our theme
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 * @package pichina
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php
	// Output favicon using custom function
	pichina_output_favicon();
	?>

	<?php wp_head(); ?>
</head>

<?php
$masterhead_class = wp_is_mobile() ? 'body-inner-mobile' : 'body-inner-desktop';
?>
<body <?php body_class($masterhead_class); ?>>
	<?php wp_body_open(); ?>

	<?php
	$front_class = is_front_page() || is_page_template('templates/about.php') ? 'front-inner' : '';
	?>
	<header id="masthead" class="site-header <?php echo esc_attr($front_class); ?>" role="banner">
		<div class="container header__wrap">
			<?php show_header_logo(); ?>

			<div class="header-actions">
				<?php echo do_shortcode('[pichina_for_partners_button]'); ?>
				<div class="burger-menu show-menu">
					<svg class='header-burger-menu' width='38' height='38' role='img' aria-label='Header Burger Menu'>
						<use href='<?php echo esc_url(sprite('menu')); ?>'></use>
					</svg>
				</div>
			</div>
			<div class="header-language-selector"><?php do_action('wpml_add_language_selector'); ?></div>
		</div>
	</header>

	<!-- Sliding Menu -->
	<div id="sliding-menu" class="sliding-menu">
		<div class="sliding-menu__background">
			<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/menu.webp" alt="<?php esc_attr_e('Menu Background', 'pichina'); ?>" class="sliding-menu__bg-image">
		</div>

		<div class="container sliding-menu__container">
			<div class="sliding-menu__content">

				<div class="sliding-menu__top">
					<div class="sliding-menu__logo"><?php echo do_shortcode('[pichina_footer_logo]'); ?></div>

					<?php if (!wp_is_mobile()) : ?>
						<?php echo do_shortcode('[pichina_for_partners_button class="button-green"]'); ?>
					<?php endif ?>

					<button class="sliding-menu__close" aria-label="<?php esc_attr_e('Close Menu', 'pichina'); ?>">
						<svg width="44" height="32" role="img" aria-label="Close Menu">
							<use href="<?php echo esc_url(sprite('close')); ?>"></use>
						</svg>
					</button>
				</div>

				<nav class="sliding-menu__navigation" role="navigation" aria-label="<?php esc_attr_e('Mobile Navigation', 'pichina'); ?>">
					<?php
					wp_nav_menu([
						'theme_location' => 'header-menu',
						'menu_id'        => 'sliding-menu-nav',
						'container'      => false,
						'menu_class'     => 'sliding-menu__nav-list',
						'fallback_cb'    => false,
					]);
					?>
					<?php do_action('wpml_add_language_selector'); ?>
				</nav>

				<?php if (wp_is_mobile()) : ?>
					<?php echo do_shortcode('[pichina_for_partners_button class="button-green"]'); ?>
				<?php endif ?>

				<div class="sliding-menu__bottom">
					<p class="sliding-menu__social-label"><?php esc_html_e('Our social', 'pichina'); ?></p>
					<?php echo do_shortcode('[pichina_social_links]'); ?>
				</div>
			</div>
		</div>
	</div>

	<?php if (!wp_is_mobile()) : ?>
	<div class="header-snow-wrapper overflow-hidden">
		<svg class='header-snow' width='447' height='426' role='img' aria-label='Snow'>
			<use href='<?php echo esc_url(sprite('asterisk-stroke')); ?>'></use>
		</svg>
	</div>
	<?php endif; ?>

	<main id="main_content" class="main-content <?php echo esc_attr($front_class); ?>">