<?php
/**
 * WordPress Security Hardening
 *
 * @package Beyondresad
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove WordPress version generator tag from head and feeds.
 */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/**
 * Disable XML-RPC to reduce brute-force and pingback attack surface.
 */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter(
	'wp_headers',
	function ( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);

/**
 * Send defensive HTTP security headers on frontend responses.
 *
 * @return void
 */
function beyondresad_send_security_headers() {
	if ( is_admin() || headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
	header( 'X-XSS-Protection: 0' );
}
add_action( 'send_headers', 'beyondresad_send_security_headers' );

/**
 * Hide REST API user enumeration endpoints from unauthenticated visitors.
 *
 * @param array<string, mixed> $endpoints Registered REST routes.
 * @return array<string, mixed>
 */
function beyondresad_restrict_rest_users( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'] );
		unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'beyondresad_restrict_rest_users' );

/**
 * Remove detailed login error hints to prevent username discovery.
 *
 * @return string
 */
function beyondresad_generic_login_error() {
	return esc_html__( 'Invalid login credentials.', 'beyondresad' );
}
add_filter( 'login_errors', 'beyondresad_generic_login_error' );

/**
 * Block author archive enumeration (?author=1) for unauthenticated requests.
 *
 * @return void
 */
function beyondresad_block_author_enum() {
	if ( ! is_admin() && isset( $_GET['author'] ) && ! is_user_logged_in() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'beyondresad_block_author_enum' );
