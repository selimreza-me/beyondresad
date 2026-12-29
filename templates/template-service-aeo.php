<?php
/**
 * Template Name: Service - AEO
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
			'parent' => 'Services',
			'kicker' => 'AEO',
			'title'  => 'Answer Engine Optimization (AEO)',
			'desc'   => 'Dedicated AEO service template ready to be designed.',
		)
	);
endwhile;
get_footer();
