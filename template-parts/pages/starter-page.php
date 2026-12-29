<?php
/**
 * Shared Clean Starter Canvas for Inner Page Templates
 * Displays a crisp, minimal branded header until the page is designed individually.
 *
 * @package Beyondresad
 * @since   3.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$br_meta = isset( $args ) && is_array( $args ) ? $args : array();
$br_kicker = isset( $br_meta['kicker'] ) ? (string) $br_meta['kicker'] : __( 'Page Template', 'beyondresad' );
$br_title  = isset( $br_meta['title'] ) ? (string) $br_meta['title'] : get_the_title();
$br_desc   = isset( $br_meta['desc'] ) ? (string) $br_meta['desc'] : '';
$br_parent = isset( $br_meta['parent'] ) ? (string) $br_meta['parent'] : '';
$br_cta_u  = beyondresad_safe_url( (string) beyondresad_get_option( 'header_cta_url', '#contact' ) );
$br_cta_t  = (string) beyondresad_get_option( 'header_cta_text', 'Book a Call' );
?>
<section class="beyondresad-clean-canvas">
	<div class="beyondresad-container">
		<div class="beyondresad-clean-card beyondresad-starter-page">
			<p class="beyondresad-clean-eyebrow">
				<?php
				echo esc_html( '' !== $br_parent ? $br_parent . ' · ' . $br_kicker : $br_kicker );
				?>
			</p>
			<h1><?php echo esc_html( get_the_title() ? get_the_title() : $br_title ); ?></h1>
			<?php if ( '' !== $br_desc ) : ?>
				<p class="beyondresad-clean-desc"><?php echo esc_html( $br_desc ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
				<div class="beyondresad-starter-body">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>
			<div class="beyondresad-starter-actions">
				<a class="beyondresad-btn-gradient" href="<?php echo esc_url( $br_cta_u ); ?>">
					<?php echo esc_html( $br_cta_t ); ?>
				</a>
				<a class="beyondresad-btn-soft" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to Home', 'beyondresad' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
