<?php
/**
 * Template Name: About Page
 * Template Post Type: page
 *
 * @package Beyondresad
 * @since   3.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/pages/about-content' );
endwhile;
get_footer();
