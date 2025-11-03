<?php
/**
 * Template Name: About
 *
 * Page template that renders the About section.
 *
 * @package pichina
 */

get_header();

// Hero section
get_template_part('template-parts/hero', 'about');

// Departments section
get_template_part('template-parts/departments');

// We are section
get_template_part('template-parts/we-about');

get_footer();


