<?php
/**
 * Template Name: Free SEO Audit Page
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
			'kicker' => 'Free SEO Audit',
			'title'  => 'Free SEO Audit',
			'desc'   => 'Dedicated Free SEO Audit page template ready to be designed and customized from the Dashboard.',
		)
	);
endwhile;
get_footer();
