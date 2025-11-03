<?php
/**
 * Template part for displaying single service content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package pichina
 */

// Get service data using our helper function
$service_data = pichina_get_service_data();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('service-single'); ?>>

	<div class="service-single-header">
		<div class="container">
			<div class="service-single-wrapper">
				<div class="service-single-row-title">
					<div class="service-single-title">
						<h1 class="page-title service-single-title"><?php echo esc_html($service_data['title']); ?></h1>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="service-single-content">
		<div class="container">
			<div class="service-single-content-wrapper">
				<div class="service-single-main-content">
					<?php
					the_content();
					?>
				</div>
			</div>
		</div>
	</div>

	<?php if (function_exists('pichina_social_share')): ?>
		<div class="container">
			<div class="service-single-social-share"><?php echo pichina_social_share(get_the_permalink(), get_the_title()); ?></div>
		</div>
	<?php endif; ?>

	<?php if (get_edit_post_link()) : ?>
		<footer class="service-single-footer">
			<div class="container">
				<?php
				edit_post_link(
					sprintf(
						wp_kses(
							/* translators: %s: Name of current service. Only visible to screen readers */
							__('Edit <span class="screen-reader-text">%s</span>', 'pichina'),
							array(
								'span' => array(
									'class' => array(),
								),
							)
						),
						wp_kses_post(get_the_title())
					),
					'<span class="edit-link">',
					'</span>'
				);
				?>
			</div>
		</footer>
	<?php endif; ?>

</article><!-- #post-<?php the_ID(); ?> -->