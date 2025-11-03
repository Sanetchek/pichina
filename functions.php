<?php
/**
 * pichina functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package pichina
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function pichina_setup() {
	/*
	* Make theme available for translation.
	* Translations can be filed in the /languages/ directory.
	* If you're building a theme based on pichina, use a find and replace
	* to change 'pichina' to the name of your theme in all the template files.
	*/
	load_theme_textdomain( 'pichina', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
	* Let WordPress manage the document title.
	* By adding theme support, we declare that this theme does not use a
	* hard-coded <title> tag in the document head, and expect WordPress to
	* provide it for us.
	*/
	add_theme_support( 'title-tag' );

	/*
	* Enable support for Post Thumbnails on posts and pages.
	*
	* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'header-menu' => esc_html__( 'Header Menu', 'pichina' ),
			'quick-links' => esc_html__( 'Quick Links', 'pichina' ),
		)
	);

	/*
	* Switch default core markup for search form, comment form, and comments
	* to output valid HTML5.
	*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'pichina_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );
}
add_action( 'after_setup_theme', 'pichina_setup' );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function pichina_widgets_init() {
	register_sidebar(array(
		'name'          => esc_html__( 'Sidebar', 'pichina' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Add widgets here.', 'pichina' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	));

	register_sidebar(array(
		'name' => esc_html__( 'Footer Widget 1', 'pichina' ),
		'id' => 'footer-1',
		'description' => esc_html__( 'First area', 'pichina' ),
		'before_widget' => '<div class="wsfooterwdget">',
		'after_widget' => '</div>',
		'before_title' => '<h2>',
		'after_title' => '</h2>',
    ));

    register_sidebar(array(
		'name' => esc_html__( 'Footer Widget 2', 'pichina' ),
		'id' => 'footer-2',
		'description' => esc_html__( 'Second area', 'pichina' ),
		'before_widget' => '<div class="wsfooterwdget">',
		'after_widget' => '</div>',
		'before_title' => '<h2>',
		'after_title' => '</h2>',
    ));

    register_sidebar(array(
		'name' => esc_html__( 'Footer Widget 3', 'pichina' ),
		'id' => 'footer-3',
		'description' => esc_html__( 'Third area', 'pichina' ),
		'before_widget' => '<div class="wsfooterwdget">',
		'after_widget' => '</div>',
		'before_title' => '<h2>',
		'after_title' => '</h2>',
    ));

	register_sidebar(array(
		'name' => esc_html__( 'Footer Widget 4', 'pichina' ),
		'id' => 'footer-4',
		'description' => esc_html__( 'Fourth area', 'pichina' ),
		'before_widget' => '<div class="wsfooterwdget">',
		'after_widget' => '</div>',
		'before_title' => '<h2>',
		'after_title' => '</h2>',
	));
}
add_action( 'widgets_init', 'pichina_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function pichina_scripts()
{
	// CSS
	$style_path = get_stylesheet_directory() . '/style.css';
	wp_enqueue_style(
		'pichina-style',
		get_stylesheet_uri(),
		[],
		file_exists($style_path) ? filemtime($style_path) : null
	);
	wp_style_add_data('pichina-style', 'rtl', 'replace');

	// JS
	$js_rel = '/assets/js/scripts.min.js';
	$js_path = get_stylesheet_directory() . $js_rel; // child-safe
	$js_url = get_stylesheet_directory_uri() . $js_rel;

	if (file_exists($js_path)) {
		wp_enqueue_script(
			'pichina-script',
			$js_url,
			['jquery'],
			filemtime($js_path),
			true
		);
	}

	// comment-reply
	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}


	// Localization (after Enqueue)
	wp_localize_script('pichina-script', 'pichina', [
		'ajax_url' => admin_url('admin-ajax.php'),
		'site_url' => home_url('/'),
		'nonce' => wp_create_nonce('pichina_nonce'),
	]);
}
add_action('wp_enqueue_scripts', 'pichina_scripts');


/**
 * Settings.
 */
require get_template_directory() . '/inc/__settings.php';

/**
 * Hooks.
 */
require get_template_directory() . '/inc/__hooks.php';

/**
 * Ajax.
 */
require get_template_directory() . '/inc/__ajax.php';

/**
 * ACF functionality.
 */
require get_template_directory() . '/inc/__acf.php';

/**
 * Utils.
 */
require get_template_directory() . '/inc/__utils.php';

/**
 * Optimization.
 */
require get_template_directory() . '/inc/__optimization.php';

/**
 * Preload fonts.
 */
require get_template_directory() . '/inc/__preload-fonts.php';

/**
 * Woocommerce.
 */
require get_template_directory() . '/inc/__woocommerce.php';

/**
 * Post Types.
 */
require get_template_directory() . '/inc/__post-types.php';

/**
 * Post Meta.
 */
require get_template_directory() . '/inc/meta/advantages.php';

/**
 * Shortcodes.
 */
require get_template_directory() . '/inc/__shortcodes.php';

/**
 * Custom Blocks.
 */
require get_template_directory() . '/inc/__blocks.php';

/**
 * Load SVG sprite in head for better performance
 */
function pichina_load_svg_sprite() {
    $sprite_path = get_template_directory() . '/assets/images/sprite.svg';
    if (file_exists($sprite_path)) {
        echo '<div style="display: none;" id="svg-sprite-container">';
        echo file_get_contents($sprite_path);
        echo '</div>';
    } else {
        // Silently skip if sprite not found in production.
    }
}
add_action('wp_head', 'pichina_load_svg_sprite');
add_action('admin_head', 'pichina_load_svg_sprite');

/**
 * Output favicon links in HTML head
 *
 * @param int $site_icon_id Optional. Site icon attachment ID. If not provided, will get from options.
 * @param bool $echo Optional. Whether to echo the output or return it. Default true.
 * @return string|void Favicon HTML if $echo is false, otherwise outputs directly.
 */
function pichina_output_favicon($site_icon_id = null, $echo = true) {
    // Get site icon ID if not provided
    if (!$site_icon_id) {
        $site_icon_id = get_option('site_icon');
    }

    // Return empty if no site icon
    if (!$site_icon_id) {
        return $echo ? '' : '';
    }

    // Get site icon URL
    $site_icon_url = wp_get_attachment_image_url($site_icon_id, 'full');
    if (!$site_icon_url) {
        return $echo ? '' : '';
    }

    // Build favicon HTML
    $favicon_html = '';
    $favicon_html .= '<link rel="icon" href="' . esc_url($site_icon_url) . '" sizes="32x32">' . "\n";
    $favicon_html .= '<link rel="icon" href="' . esc_url($site_icon_url) . '" sizes="192x192">' . "\n";
    $favicon_html .= '<link rel="apple-touch-icon" href="' . esc_url($site_icon_url) . '">' . "\n";
    $favicon_html .= '<meta name="msapplication-TileImage" content="' . esc_url($site_icon_url) . '">' . "\n";

    if ($echo) {
        echo $favicon_html;
    } else {
        return $favicon_html;
    }
}

/**
 * Get favicon HTML as string without outputting
 *
 * @param int $site_icon_id Optional. Site icon attachment ID. If not provided, will get from options.
 * @return string Favicon HTML string.
 */
function pichina_get_favicon_html($site_icon_id = null) {
    return pichina_output_favicon($site_icon_id, false);
}

/**
 * Check if site has favicon configured
 *
 * @return bool True if favicon is configured, false otherwise.
 */
function pichina_has_favicon() {
    $site_icon_id = get_option('site_icon');
    return !empty($site_icon_id);
}

/**
 * Get favicon URL
 *
 * @param int $site_icon_id Optional. Site icon attachment ID. If not provided, will get from options.
 * @param string $size Optional. Image size. Default 'full'.
 * @return string|false Favicon URL or false if not found.
 */
function pichina_get_favicon_url($site_icon_id = null, $size = 'full') {
    if (!$site_icon_id) {
        $site_icon_id = get_option('site_icon');
    }

    if (!$site_icon_id) {
        return false;
    }

    return wp_get_attachment_image_url($site_icon_id, $size);
}

/**
 * Disable WordPress default site icon output to prevent duplication
 */
function pichina_disable_default_site_icon() {
    remove_action('wp_head', 'wp_site_icon', 99);
}
add_action('after_setup_theme', 'pichina_disable_default_site_icon');