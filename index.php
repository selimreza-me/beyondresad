<?php
/**
 * Main Blog Index / Archive Template (v3.3.0)
 *
 * Automatically gives WordPress "Posts page", Category, Tag, and Search views
 * the same editorial Blog archive layout.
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
