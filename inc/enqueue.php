<?php
/**
 * Minimal Asset Enqueuing — Zero jQuery on Frontend & Admin
 * Dynamically loads only the user-selected Google Fonts.
 *
 * @package Beyondresad
 * @since   2.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build Google Fonts stylesheet URL strictly from allowlisted user font selections.
 *
 * @return string
 */
function beyondresad_get_google_fonts_url() {
	$allow = beyondresad_get_font_allowlists();
	$picks = array();

	foreach ( array( 'font_heading', 'font_body', 'font_button' ) as $key ) {
		$val = (string) beyondresad_get_option( $key, '' );
		if ( in_array( $val, $allow['latin'], true ) ) {
			$picks[ $val ] = '400;500;600;700;800';
		}
	}
	$bn = (string) beyondresad_get_option( 'font_bengali', 'Hind Siliguri' );
	if ( in_array( $bn, $allow['bengali'], true ) ) {
		$picks[ $bn ] = ( 'Tiro Bangla' === $bn ) ? '400' : '400;500;600;700';
	}
	$mono = (string) beyondresad_get_option( 'font_mono', 'JetBrains Mono' );
	if ( in_array( $mono, $allow['mono'], true ) ) {
		$picks[ $mono ] = '400;500;600';
	}

	if ( empty( $picks ) ) {
		return '';
	}

	$families = array();
	foreach ( $picks as $family => $weights ) {
		$families[] = 'family=' . str_replace( ' ', '+', $family ) . ':wght@' . $weights;
	}

	return 'https://fonts.googleapis.com/css2?' . implode( '&', $families ) . '&display=swap';
}

/**
 * Enqueue clean frontend stylesheet, selected Google Fonts, and deferred vanilla drawer script.
 *
 * @return void
 */
function beyondresad_enqueue_scripts() {
	$rev       = max( 1, absint( beyondresad_get_option( 'settings_revision', 1 ) ) );
	$ver       = BEYONDRESAD_VERSION . '.' . $rev;
	$fonts_url = beyondresad_get_google_fonts_url();

	if ( '' !== $fonts_url ) {
		wp_enqueue_style( 'beyondresad-fonts', $fonts_url, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}

	wp_enqueue_style(
		'beyondresad-main',
		BEYONDRESAD_URI . 'assets/css/beyondresad.css',
		array(),
		$ver
	);

	wp_add_inline_style( 'beyondresad-main', beyondresad_build_color_css() );

	wp_enqueue_script(
		'beyondresad-main',
		BEYONDRESAD_URI . 'assets/js/beyondresad.js',
		array(),
		BEYONDRESAD_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'beyondresad_enqueue_scripts' );

/**
 * Enqueue tiny admin stylesheet & vanilla JS only on Beyondresad Dashboard screen.
 *
 * @param string $hook_suffix Current admin hook.
 * @return void
 */
function beyondresad_enqueue_admin_assets( $hook_suffix ) {
	if ( false === strpos( $hook_suffix, 'beyondresad-settings' ) ) {
		return;
	}

	wp_enqueue_style(
		'beyondresad-admin',
		BEYONDRESAD_URI . 'assets/css/admin.css',
		array(),
		BEYONDRESAD_VERSION
	);

	wp_enqueue_script(
		'beyondresad-admin',
		BEYONDRESAD_URI . 'assets/js/admin.js',
		array(),
		BEYONDRESAD_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'beyondresad_enqueue_admin_assets' );
