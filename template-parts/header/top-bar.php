<?php
/**
 * Top Bar Template Part — Independent Desktop & Mobile Visibility Controls
 *
 * @package Beyondresad
 * @since   2.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$phone_val     = trim( (string) beyondresad_get_option( 'phone', '' ) );
$email_val     = trim( (string) beyondresad_get_option( 'email', '' ) );
$addr_val      = trim( (string) beyondresad_get_option( 'office_address', '' ) );
$topbar_social = beyondresad_get_social_links();

$phone_d  = '' !== $phone_val && (bool) beyondresad_get_option( 'topbar_show_phone_desktop', true );
$phone_m  = '' !== $phone_val && (bool) beyondresad_get_option( 'topbar_show_phone_mobile', false );
$email_d  = '' !== $email_val && (bool) beyondresad_get_option( 'topbar_show_email_desktop', true );
$email_m  = '' !== $email_val && (bool) beyondresad_get_option( 'topbar_show_email_mobile', true );
$addr_d   = '' !== $addr_val && (bool) beyondresad_get_option( 'topbar_show_address_desktop', true );
$addr_m   = '' !== $addr_val && (bool) beyondresad_get_option( 'topbar_show_address_mobile', false );
$social_d = ! empty( $topbar_social ) && (bool) beyondresad_get_option( 'topbar_show_social_desktop', true );
$social_m = ! empty( $topbar_social ) && (bool) beyondresad_get_option( 'topbar_show_social_mobile', true );

$any_d      = $phone_d || $email_d || $addr_d || $social_d;
$any_m      = $phone_m || $email_m || $addr_m || $social_m;
$info_any_d = $phone_d || $email_d || $addr_d;
$info_any_m = $phone_m || $email_m || $addr_m;

if ( ! $any_d && ! $any_m ) {
	return;
}

$vis_class = static function ( $d_on, $m_on ) {
	if ( $d_on && $m_on ) {
		return 'br-tb-both';
	}
	if ( $d_on ) {
		return 'br-tb-desktop';
	}
	if ( $m_on ) {
		return 'br-tb-mobile';
	}
	return 'br-tb-none';
};

$wrap_class = ( $any_d && $any_m ) ? 'br-topbar-both' : ( $any_d ? 'br-topbar-desktop' : 'br-topbar-mobile' );
?>
<div class="beyondresad-topbar <?php echo esc_attr( $wrap_class ); ?>">
	<div class="beyondresad-container beyondresad-topbar-inner">
		<?php if ( $info_any_d || $info_any_m ) : ?>
			<div class="beyondresad-topbar-info <?php echo esc_attr( $vis_class( $info_any_d, $info_any_m ) ); ?>">
				<?php if ( $phone_d || $phone_m ) : ?>
					<a class="beyondresad-topbar-phone <?php echo esc_attr( $vis_class( $phone_d, $phone_m ) ); ?>" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone_val ) ); ?>">
						<?php echo beyondresad_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $phone_val ); ?></span>
					</a>
				<?php endif; ?>
				<?php if ( $email_d || $email_m ) : ?>
					<a class="beyondresad-topbar-email <?php echo esc_attr( $vis_class( $email_d, $email_m ) ); ?>" href="mailto:<?php echo esc_attr( $email_val ); ?>">
						<?php echo beyondresad_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $email_val ); ?></span>
					</a>
				<?php endif; ?>
				<?php if ( $addr_d || $addr_m ) : ?>
					<span class="beyondresad-topbar-addr <?php echo esc_attr( $vis_class( $addr_d, $addr_m ) ); ?>">
						<?php echo beyondresad_icon( 'map' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $addr_val ); ?></span>
					</span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $social_d || $social_m ) : ?>
			<div class="beyondresad-topbar-social <?php echo esc_attr( $vis_class( $social_d, $social_m ) ); ?> <?php echo ( ! $info_any_m || ! $info_any_d ) ? 'is-push-right' : ''; ?>" aria-label="<?php esc_attr_e( 'Social media links', 'beyondresad' ); ?>">
				<?php foreach ( $topbar_social as $social_item ) : ?>
					<a
						class="beyondresad-social-icon-btn"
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
</div>
