<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package pichina
 */

get_header();
?>

<div class="container">

	<?php if ( have_posts() ) : ?>

		<header class="archive-header">
			<?php
			the_archive_title( '<h1 class="page-title">', '</h1>' );
			the_archive_description( '<div class="archive-description">', '</div>' );
			?>
		</header>

		<div class="posts-grid">
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<a href="<?php the_permalink(); ?>" class="post-card__thumb">
						<?php echo liteimage(get_post_thumbnail_id(), [
							'thumb' => [400, 300],
							'args' => ['class' => 'post-card__thumb', 'alt' => get_the_title()]
						]); ?>
					</a>
				<?php endif; ?>
				<div class="post-card__content">
					<h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="post-card__excerpt"><?php the_excerpt(); ?></div>
					<div class="post-card__meta"><?php echo esc_html( get_the_date('d/m/Y') ); ?></div>
				</div>
			</article>
		<?php endwhile; ?>
		</div>

		<?php the_posts_pagination(['mid_size'=>2,'prev_text'=>__('Previous','pichina'),'next_text'=>__('Next','pichina')]); ?>

	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>

</div>

<?php
get_sidebar();
get_footer();
