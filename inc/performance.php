<?php
/**
 * Performance & Bloat-Removal Optimizations
 *
 * @package Beyondresad
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Strip unnecessary WordPress head tags, emojis, and discovery links.
 *
 * @return void
 */
function beyondresad_clean_wp_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links', 10 );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'beyondresad_clean_wp_head' );

/**
 * Dequeue Dashicons and unused block stylesheet for logged-out frontend visitors.
 *
 * @return void
 */
function beyondresad_trim_frontend_bloat() {
	if ( is_user_logged_in() || is_admin() ) {
		return;
	}
	wp_dequeue_style( 'dashicons' );
	wp_deregister_style( 'dashicons' );
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'beyondresad_trim_frontend_bloat', 100 );

/**
 * Add defer attribute to theme frontend script so rendering is never blocked.
 *
 * @param string $tag    Script HTML tag.
 * @param string $handle Registered script handle.
 * @return string
 */
function beyondresad_defer_theme_script( $tag, $handle ) {
	if ( 'beyondresad-main' === $handle && false === strpos( $tag, 'defer' ) ) {
		return str_replace( ' src', ' defer src', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'beyondresad_defer_theme_script', 10, 2 );
