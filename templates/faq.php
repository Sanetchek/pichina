<?php
/**
 * Template Name: FAQ
 *
 * Page template that renders the FAQ section.
 *
 * @package pichina
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) : the_post();
        // Output the page title if it exists
		if (get_the_title()) :
            echo '<div class="container">';
			the_title('<h1 class="page-title faq-title">', '</h1>');
            echo '</div>';
		endif;

		// Output the page content if it exists
		if (get_the_content()) :
			the_content();
		endif;
	endwhile;
endif;

// FAQ section
get_template_part( 'template-parts/faq' );

get_footer();


