<?php
/**
 * Beyondresad Starter Theme Bootstrap (v3.5.0)
 *
 * @package Beyondresad
 * @since   3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BEYONDRESAD_VERSION', '3.5.0' );
define( 'BEYONDRESAD_DIR', trailingslashit( get_template_directory() ) );
define( 'BEYONDRESAD_URI', trailingslashit( get_template_directory_uri() ) );
define( 'BEYONDRESAD_OPTION_KEY', 'beyondresad_options' );

$beyondresad_includes = array(
	'inc/helpers.php',
	'inc/setup.php',
	'inc/security.php',
	'inc/performance.php',
	'inc/colors.php',
	'inc/enqueue.php',
	'inc/template-functions.php',
	'inc/dashboard.php',
);

foreach ( $beyondresad_includes as $beyondresad_file ) {
	$beyondresad_path = BEYONDRESAD_DIR . $beyondresad_file;
	if ( file_exists( $beyondresad_path ) ) {
		require_once $beyondresad_path;
	}
}
