<?php

get_header();

// Hero section
get_template_part('template-parts/hero');

if (have_posts()) :
    while (have_posts()) : the_post();
        the_content();
    endwhile;
endif;

// Overview section
get_template_part('template-parts/overview');

// We are section
get_template_part('template-parts/we-are');

// Service section
get_template_part('template-parts/service');

// Advantages section
get_template_part('template-parts/advantages');

// Why choose section
get_template_part('template-parts/why-choose');

// FAQ section
get_template_part('template-parts/faq');

get_footer();