<?php
/**
 * Front Page Template — Renders the complete Beyondresad Home Page.
 *
 * @package Beyondresad
 * @since   3.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
get_template_part( 'template-parts/home/home-content' );
get_footer();
