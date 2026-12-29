<?php
/**
 * Minimal Theme Setup — Header, Footer & Navigation Support
 *
 * @package Beyondresad
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure minimal theme supports and navigation menus.
 *
 * @return void
 */
function beyondresad_setup() {
	load_theme_textdomain( 'beyondresad', BEYONDRESAD_DIR . 'languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'         => esc_html__( 'Primary Navigation', 'beyondresad' ),
			'footer_services' => esc_html__( 'Footer Services Links', 'beyondresad' ),
			'footer_pages'    => esc_html__( 'Footer Important Pages', 'beyondresad' ),
		)
	);
}
add_action( 'after_setup_theme', 'beyondresad_setup' );
