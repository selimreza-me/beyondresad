<?php
/**
 * Editorial Single Post Template (v3.3.0)
 *
 * @package Beyondresad
 * @since   3.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/pages/single-content' );
endwhile;
get_footer();
