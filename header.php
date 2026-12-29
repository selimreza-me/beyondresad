<?php
/**
 * Site Header Template
 *
 * @package Beyondresad
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'beyondresad-body' ); ?>>
<?php wp_body_open(); ?>
<a class="beyondresad-skip-link screen-reader-text" href="#beyondresad-main"><?php esc_html_e( 'Skip to content', 'beyondresad' ); ?></a>

<?php
if ( beyondresad_get_option( 'topbar_enabled', true ) ) {
	get_template_part( 'template-parts/header/top-bar' );
}
get_template_part( 'template-parts/header/main-nav' );
?>
<main id="beyondresad-main" class="beyondresad-main">
