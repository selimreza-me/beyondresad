<?php
/**
 * Minimal 404 Template
 *
 * @package Beyondresad
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="beyondresad-clean-canvas">
	<div class="beyondresad-container">
		<div class="beyondresad-clean-card">
			<p class="beyondresad-clean-eyebrow">404</p>
			<h1><?php esc_html_e( 'Page Not Found', 'beyondresad' ); ?></h1>
			<p class="beyondresad-clean-desc"><?php esc_html_e( 'The page you are looking for does not exist.', 'beyondresad' ); ?></p>
			<a class="beyondresad-btn beyondresad-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Return Home', 'beyondresad' ); ?>
			</a>
		</div>
	</div>
</section>
<?php
get_footer();
