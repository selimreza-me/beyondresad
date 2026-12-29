<?php
/**
 * Template Name: Service - SEO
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
			'kicker' => 'SEO',
			'title'  => 'SEO Services',
			'desc'   => 'Dedicated SEO service template covering On-Page, Off-Page, and Technical SEO.',
		)
	);
endwhile;
get_footer();
