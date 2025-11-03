<?php
/**
 * Template Name: Services
 *
 * Page template that renders Services intro with right-side image stack slider.
 *
 * @package pichina
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) : the_post();
		$gallery = get_field('services_images');
		$image_ids = [];
		if (is_array($gallery)) {
			foreach ($gallery as $item) {
				$image_ids[] = (int) $item;
			}
		}
		$image_ids = array_slice($image_ids, 0, 3);

		$defaults = [
			get_template_directory_uri() . '/assets/images/default/service-1.webp',
			get_template_directory_uri() . '/assets/images/default/service-5.webp',
			get_template_directory_uri() . '/assets/images/default/service-8.webp',
		];
		?>

		<section class="services-hero">
			<div class="container services-hero__container">
				<div class="services-hero__content">
					<?php the_title('<h1 class="services-hero__title">', '</h1>'); ?>
					<div class="services-hero__text">
						<?php the_content(); ?>
					</div>
				</div>

				<div class="services-hero__visual" data-services-hero>
					<?php for ($i = 0; $i < 3; $i++) : ?>
						<figure class="services-hero__frame" data-index="<?php echo esc_attr($i); ?>">
							<?php if (isset($image_ids[$i]) && $image_ids[$i]) : ?>
								<?php echo liteimage($image_ids[$i], [
									'thumb' => [300, 412],
									'args' => ['class' => 'services-hero__img',
									'loading' => 'lazy'],
								]); ?>
							<?php else : ?>
								<img class="services-hero__img" width="300" height="412" src="<?php echo esc_url($defaults[$i]); ?>" alt="" loading="lazy" />
							<?php endif; ?>
						</figure>
					<?php endfor; ?>
				</div>

				<div class="services-hero__skip-link"><?php echo skip_link('#services-list'); ?></div>
			</div>
		</section>
		<?php
	endwhile;
endif;

// Sourcing process
get_template_part('template-parts/sourcing-process');

// Services list
get_template_part('template-parts/services-list');

// Service offer
get_template_part('template-parts/service-offer');

get_footer();


