<?php
/**
 * Template Name: Service - Technical SEO
 * Template Post Type: page
 *
 * @package Beyondresad
 * @since   3.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part(
		'template-parts/pages/starter-page',
		null,
		array(
			'parent' => 'Services · SEO',
			'kicker' => 'Technical SEO',
			'title'  => 'Technical SEO',
			'desc'   => 'Dedicated Technical SEO service template ready to be designed.',
		)
	);
endwhile;
get_footer();
