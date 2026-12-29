<?php
/**
 * Site Footer Template Part
 *
 * @package Beyondresad
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_logo_raw = trim( (string) beyondresad_get_option( 'footer_logo_url', '' ) );
$footer_logo_url = '' !== $footer_logo_raw ? beyondresad_safe_url( $footer_logo_raw ) : '';
$footer_logo_h   = max( 24, min( 80, absint( beyondresad_get_option( 'footer_logo_height', 36 ) ) ) );
$footer_invert   = ! empty( beyondresad_get_option( 'footer_logo_invert', false ) );
$brand_override  = trim( (string) beyondresad_get_option( 'footer_brand_title', '' ) );
$brand_label     = '' !== $brand_override ? $brand_override : (string) beyondresad_get_option( 'site_title', 'Beyondresad' );
$footer_desc     = (string) beyondresad_get_option( 'footer_description' );
$show_social     = ! empty( beyondresad_get_option( 'footer_show_social', true ) );
$social_links    = beyondresad_get_social_links();

$show_col1  = ! empty( beyondresad_get_option( 'footer_show_col1', true ) );
$col1_title = (string) beyondresad_get_option( 'footer_col1_title', 'SEO Services' );
$col1_links = beyondresad_get_option( 'footer_col1_links', array() );

$show_col2  = ! empty( beyondresad_get_option( 'footer_show_col2', true ) );
$col2_title = (string) beyondresad_get_option( 'footer_col2_title', 'Important Pages' );
$col2_links = beyondresad_get_option( 'footer_col2_links', array() );

$show_contact    = ! empty( beyondresad_get_option( 'footer_show_contact', true ) );
$contact_title   = trim( (string) beyondresad_get_option( 'footer_contact_title', 'Direct Contact' ) );
$contact_title   = '' !== $contact_title ? $contact_title : __( 'Direct Contact', 'beyondresad' );
$contact_email_o = trim( (string) beyondresad_get_option( 'footer_contact_email', '' ) );
$contact_email   = '' !== $contact_email_o ? $contact_email_o : (string) beyondresad_get_option( 'email' );
$contact_phone_o = trim( (string) beyondresad_get_option( 'footer_contact_phone', '' ) );
$contact_phone   = '' !== $contact_phone_o ? $contact_phone_o : (string) beyondresad_get_option( 'phone' );
$contact_addr_o  = trim( (string) beyondresad_get_option( 'footer_contact_address', '' ) );
$contact_addr    = '' !== $contact_addr_o ? $contact_addr_o : (string) beyondresad_get_option( 'office_address' );

$show_bottom   = ! empty( beyondresad_get_option( 'footer_show_bottom', true ) );
$privacy_label = (string) beyondresad_get_option( 'footer_privacy_label', 'Privacy Policy' );
$privacy_url   = beyondresad_safe_url( (string) beyondresad_get_option( 'footer_privacy_url', home_url( '/privacy-policy/' ) ) );
$terms_label   = (string) beyondresad_get_option( 'footer_terms_label', 'Terms & Conditions' );
$terms_url     = beyondresad_safe_url( (string) beyondresad_get_option( 'footer_terms_url', home_url( '/terms-and-conditions/' ) ) );

$visible_cols = 1 + ( $show_col1 ? 1 : 0 ) + ( $show_col2 ? 1 : 0 ) + ( $show_contact ? 1 : 0 );
$grid_classes = 'beyondresad-container beyondresad-footer-grid cols-' . (int) $visible_cols . ( $show_bottom ? '' : ' is-no-bottom' );
?>
<footer class="beyondresad-footer">
	<div class="<?php echo esc_attr( $grid_classes ); ?>">
		<div>
			<a class="beyondresad-footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( '' !== $footer_logo_url && '#' !== $footer_logo_url ) : ?>
					<img
						src="<?php echo esc_url( $footer_logo_url ); ?>"
						alt="<?php echo esc_attr( $brand_label ); ?>"
						class="beyondresad-footer-brand-img<?php echo $footer_invert ? ' is-inverted' : ''; ?>"
						style="height: <?php echo (int) $footer_logo_h; ?>px;"
					/>
				<?php else : ?>
					<?php echo esc_html( $brand_label ); ?>
				<?php endif; ?>
			</a>
			<?php if ( '' !== trim( $footer_desc ) ) : ?>
				<p class="beyondresad-footer-desc"><?php echo esc_html( $footer_desc ); ?></p>
			<?php endif; ?>
			<?php if ( $show_social && ! empty( $social_links ) ) : ?>
				<div class="beyondresad-footer-social" aria-label="<?php esc_attr_e( 'Social media links', 'beyondresad' ); ?>">
					<?php foreach ( $social_links as $social_item ) : ?>
						<a
							href="<?php echo esc_url( beyondresad_safe_url( $social_item['url'] ) ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							aria-label="<?php echo esc_attr( $social_item['label'] ); ?>"
							title="<?php echo esc_attr( $social_item['label'] ); ?>"
						>
							<?php echo beyondresad_social_icon( $social_item['platform'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( $show_col1 ) : ?>
			<div>
				<h3><?php echo esc_html( $col1_title ); ?></h3>
				<?php
				if ( has_nav_menu( 'footer_services' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer_services', 'container' => false, 'menu_class' => 'beyondresad-footer-links' ) );
				} elseif ( is_array( $col1_links ) && ! empty( $col1_links ) ) {
					echo '<ul class="beyondresad-footer-links">';
					foreach ( $col1_links as $item ) {
						$item_label = trim( (string) ( $item['label'] ?? '' ) );
						$item_url   = beyondresad_safe_url( (string) ( $item['url'] ?? '#' ) );
						if ( '' === $item_label ) {
							continue;
						}
						echo '<li><a href="' . esc_url( $item_url ) . '">' . esc_html( $item_label ) . '</a></li>';
					}
					echo '</ul>';
				}
				?>
			</div>
		<?php endif; ?>
		<?php if ( $show_col2 ) : ?>
			<div>
				<h3><?php echo esc_html( $col2_title ); ?></h3>
				<?php
				if ( has_nav_menu( 'footer_pages' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer_pages', 'container' => false, 'menu_class' => 'beyondresad-footer-links' ) );
				} elseif ( is_array( $col2_links ) && ! empty( $col2_links ) ) {
					echo '<ul class="beyondresad-footer-links">';
					foreach ( $col2_links as $item ) {
						$item_label = trim( (string) ( $item['label'] ?? '' ) );
						$item_url   = beyondresad_safe_url( (string) ( $item['url'] ?? '#' ) );
						if ( '' === $item_label ) {
							continue;
						}
						echo '<li><a href="' . esc_url( $item_url ) . '">' . esc_html( $item_label ) . '</a></li>';
					}
					echo '</ul>';
				}
				?>
			</div>
		<?php endif; ?>
		<?php if ( $show_contact ) : ?>
			<div>
				<h3><?php echo esc_html( $contact_title ); ?></h3>
				<ul class="beyondresad-footer-links">
					<?php if ( '' !== trim( $contact_email ) ) : ?>
						<li><a href="mailto:<?php echo esc_attr( $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a></li>
					<?php endif; ?>
					<?php if ( '' !== trim( $contact_phone ) ) : ?>
						<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $contact_phone ) ); ?>"><?php echo esc_html( $contact_phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( '' !== trim( $contact_addr ) ) : ?>
						<li><?php echo esc_html( $contact_addr ); ?></li>
					<?php endif; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
	<?php if ( $show_bottom ) : ?>
		<div class="beyondresad-container beyondresad-footer-bottom">
			<p><?php echo esc_html( (string) beyondresad_get_option( 'copyright_text' ) ); ?></p>
			<div class="beyondresad-footer-legal">
				<?php if ( '' !== trim( $privacy_label ) ) : ?>
					<a href="<?php echo esc_url( $privacy_url ); ?>"><?php echo esc_html( $privacy_label ); ?></a>
				<?php endif; ?>
				<?php if ( '' !== trim( $terms_label ) ) : ?>
					<a href="<?php echo esc_url( $terms_url ); ?>"><?php echo esc_html( $terms_label ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
</footer>
