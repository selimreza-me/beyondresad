<?php
/**
 * Template Name: Client Reviews Page
 * Template Post Type: page
 *
 * @package Beyondresad
 * @since   3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/pages/reviews-content' );
endwhile;
get_footer();
