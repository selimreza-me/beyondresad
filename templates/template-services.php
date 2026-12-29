<?php
/**
 * Template Name: Services Page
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
			'kicker' => 'Services',
			'title'  => 'Services',
			'desc'   => 'Main Services overview template covering SEO, AEO, GEO, Local, Ecommerce, WordPress, and Shopify SEO.',
		)
	);
endwhile;
get_footer();
