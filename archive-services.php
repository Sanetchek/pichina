<?php
/**
 * The template for displaying services archive
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#custom-post-types
 *
 * @package pichina
 */

get_header();
?>

<div class="container">
	<header class="page-header">
		<h1 class="page-title"><?php echo esc_html__('Our Services', 'pichina'); ?></h1>
		<?php
		$services_description = get_field('services_archive_description', 'option');
		if ($services_description) :
		?>
			<div class="page-description">
				<?php echo wp_kses_post($services_description); ?>
			</div>
		<?php endif; ?>
	</header>

	<div class="services-archive-content">
		<?php if (have_posts()) : ?>
			<div class="services-grid">
				<?php while (have_posts()) : the_post(); ?>
					<?php
					$service_data = pichina_get_service_data();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class('service-archive-item'); ?>>
						<div class="service-archive-card">
							<?php if ($service_data['thumbnail']) : ?>
								<div class="service-archive-image">
									<a href="<?php echo esc_url($service_data['permalink']); ?>">
										<?php echo liteimage($service_data['thumbnail'], [
											'thumb' => [400, 300],
											'args' => ['class' => 'service-archive-thumb']
										]); ?>
									</a>
								</div>
							<?php endif; ?>

							<div class="service-archive-content">
								<h2 class="service-archive-title">
									<a href="<?php echo esc_url($service_data['permalink']); ?>">
										<?php echo esc_html($service_data['title']); ?>
									</a>
								</h2>

								<?php if ($service_data['excerpt']) : ?>
									<div class="service-archive-excerpt">
										<?php echo wp_kses_post($service_data['excerpt']); ?>
									</div>
								<?php endif; ?>

								<div class="service-archive-meta">
									<span class="service-date"><?php echo get_the_date('d/m/Y'); ?></span>
								</div>

								<div class="service-archive-link">
									<a href="<?php echo esc_url($service_data['permalink']); ?>" class="service-read-more button button-secondary">
										<span><?php echo esc_html__('Read More', 'pichina'); ?></span>
										<svg class="arrow-icon" width="16" height="16" role="img" aria-label="">
											<use href="<?php echo esc_url(sprite(get_arrow_icon())); ?>"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php
			// Pagination
			the_posts_pagination(array(
				'mid_size'  => 2,
				'prev_text' => __('Previous', 'pichina'),
				'next_text' => __('Next', 'pichina'),
			));
			?>

		<?php else : ?>
			<div class="no-services-found">
				<h2><?php echo esc_html__('No Services Found', 'pichina'); ?></h2>
				<p><?php echo esc_html__('Sorry, no services were found. Please check back later.', 'pichina'); ?></p>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php
get_sidebar();
get_footer();