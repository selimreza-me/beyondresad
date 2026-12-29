<?php
/**
 * Main Header Navigation with Accessible Mega Menu & Smooth Left Mobile Drawer
 *
 * @package Beyondresad
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sticky_class        = beyondresad_get_option( 'header_sticky', true ) ? 'is-sticky' : '';
$site_title          = (string) beyondresad_get_option( 'site_title', get_bloginfo( 'name' ) );
$brand_initial       = function_exists( 'mb_substr' ) ? mb_substr( trim( $site_title ?: 'B' ), 0, 1 ) : substr( trim( $site_title ?: 'B' ), 0, 1 );
$logo_url            = trim( (string) beyondresad_get_option( 'logo_url', '' ) );
$safe_logo_url       = '' !== $logo_url ? beyondresad_safe_url( $logo_url ) : '';
$logo_height         = max( 24, min( 64, absint( beyondresad_get_option( 'logo_height', 36 ) ) ) );
$header_show_cta     = (bool) beyondresad_get_option( 'header_show_cta', true );
$header_cta_text     = trim( (string) beyondresad_get_option( 'header_cta_text', 'Book a Call' ) );
$header_cta_raw      = trim( (string) beyondresad_get_option( 'header_cta_url', '#contact' ) );
$header_cta          = beyondresad_safe_url( $header_cta_raw );
$header_cta_new_tab  = (bool) beyondresad_get_option( 'header_cta_new_tab', false ) || ( 0 === strpos( $header_cta, 'https://' ) ) || ( 0 === strpos( $header_cta, 'http://' ) );
$header_cta_mobile   = (bool) beyondresad_get_option( 'header_cta_show_mobile', true );
$drawer_subtitle     = (string) beyondresad_get_option( 'drawer_subtitle', 'SEO Consultant & Search Architect' );
$drawer_show_contact = (bool) beyondresad_get_option( 'drawer_show_contact', true );
$drawer_cta_text     = (string) beyondresad_get_option( 'drawer_cta_text', (string) beyondresad_get_option( 'default_cta_text', 'Free SEO Audit' ) );
$drawer_cta_url      = beyondresad_safe_url( (string) beyondresad_get_option( 'drawer_cta_url', (string) beyondresad_get_option( 'default_cta_url', '#audit' ) ) );
?>
<header class="beyondresad-header <?php echo esc_attr( $sticky_class ); ?>" data-beyondresad-header>
	<div class="beyondresad-container beyondresad-header-inner">
		<a class="beyondresad-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php
			if ( '' !== $safe_logo_url && '#' !== $safe_logo_url ) {
				echo '<img class="beyondresad-brand-img" src="' . esc_url( $safe_logo_url ) . '" alt="' . esc_attr( $site_title ) . '" style="height:' . esc_attr( (string) $logo_height ) . 'px;" />';
			} elseif ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				echo '<span class="beyondresad-brand-mark" aria-hidden="true">' . esc_html( strtoupper( $brand_initial ) ) . '</span>';
				echo '<span class="beyondresad-brand-text">' . esc_html( $site_title ) . '</span>';
			}
			?>
		</a>

		<nav id="beyondresad-primary-nav" class="beyondresad-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'beyondresad' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'beyondresad-menu',
						'depth'          => 3,
						'walker'         => new Beyondresad_Mega_Menu_Walker(),
					)
				);
			} else {
				beyondresad_render_fallback_primary_menu( false );
			}
			?>
		</nav>

		<div class="beyondresad-header-actions">
			<?php if ( $header_show_cta && '' !== $header_cta_text ) : ?>
				<a
					class="beyondresad-btn beyondresad-btn-primary beyondresad-header-cta <?php echo $header_cta_mobile ? 'is-mobile-visible' : ''; ?>"
					href="<?php echo esc_url( $header_cta ); ?>"
					<?php echo $header_cta_new_tab ? 'target="_blank" rel="noopener noreferrer"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<span><?php echo esc_html( $header_cta_text ); ?></span>
					<span class="beyondresad-cta-arrow" aria-hidden="true"><?php echo beyondresad_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</a>
			<?php endif; ?>
			<button
				type="button"
				class="beyondresad-burger"
				data-beyondresad-mobile-toggle
				aria-controls="beyondresad-mobile-drawer"
				aria-expanded="false"
				aria-label="<?php esc_attr_e( 'Open navigation menu', 'beyondresad' ); ?>"
			>
				<?php echo beyondresad_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
	</div>
</header>

<div id="beyondresad-drawer-backdrop" class="beyondresad-drawer-backdrop" aria-hidden="true"></div>
<aside
	id="beyondresad-mobile-drawer"
	class="beyondresad-drawer"
	aria-label="<?php esc_attr_e( 'Mobile Navigation Drawer', 'beyondresad' ); ?>"
	aria-hidden="true"
>
	<div class="beyondresad-drawer-head">
		<a class="beyondresad-drawer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="beyondresad-drawer-logo"><?php echo esc_html( strtoupper( $brand_initial ) ); ?></span>
			<div>
				<strong><?php echo esc_html( $site_title ); ?></strong>
				<span><?php echo esc_html( $drawer_subtitle ); ?></span>
			</div>
		</a>
		<button type="button" class="beyondresad-drawer-close" data-beyondresad-drawer-close aria-label="<?php esc_attr_e( 'Close menu', 'beyondresad' ); ?>">
			<?php echo beyondresad_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
	</div>

	<div class="beyondresad-drawer-body">
		<p class="beyondresad-drawer-eyebrow"><?php esc_html_e( 'Navigate', 'beyondresad' ); ?></p>
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'beyondresad-drawer-menu',
					'depth'          => 3,
					'walker'         => new Beyondresad_Drawer_Menu_Walker(),
				)
			);
		} else {
			beyondresad_render_fallback_primary_menu( true );
		}
		?>

		<?php if ( $drawer_show_contact && ( beyondresad_get_option( 'email' ) || beyondresad_get_option( 'phone' ) ) ) : ?>
			<div class="beyondresad-drawer-contact">
				<p class="beyondresad-drawer-eyebrow"><?php esc_html_e( 'Direct Contact', 'beyondresad' ); ?></p>
				<?php if ( beyondresad_get_option( 'phone' ) ) : ?>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', (string) beyondresad_get_option( 'phone' ) ) ); ?>">
						<?php echo beyondresad_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( (string) beyondresad_get_option( 'phone' ) ); ?></span>
					</a>
				<?php endif; ?>
				<?php if ( beyondresad_get_option( 'email' ) ) : ?>
					<a href="mailto:<?php echo esc_attr( (string) beyondresad_get_option( 'email' ) ); ?>">
						<?php echo beyondresad_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( (string) beyondresad_get_option( 'email' ) ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="beyondresad-drawer-foot">
		<a class="beyondresad-btn beyondresad-btn-primary beyondresad-btn-block" href="<?php echo esc_url( $drawer_cta_url ); ?>">
			<?php echo esc_html( $drawer_cta_text ); ?>
			<?php echo beyondresad_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	</div>
</aside>
