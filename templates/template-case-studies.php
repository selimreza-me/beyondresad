<?php
/**
 * Template Name: Case Studies Page
 * Template Post Type: page
 *
 * @package Beyondresad
 * @since   3.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/pages/case-studies-content' );
endwhile;
get_footer();
