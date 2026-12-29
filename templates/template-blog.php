<?php
/**
 * Template Name: Blog Page
 * Template Post Type: page
 *
 * @package Beyondresad
 * @since   3.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
get_template_part( 'template-parts/pages/blog-content' );
get_footer();
