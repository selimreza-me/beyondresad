<?php
/**
 * Dynamic Global Color, Typography & Layout CSS Custom Properties
 *
 * @package Beyondresad
 * @since   2.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate :root CSS custom properties for every color, font, and layout token.
 *
 * @return string
 */
function beyondresad_build_color_css() {
	$grad_start = sanitize_hex_color( beyondresad_get_option( 'gradient_btn_start' ) ) ?: '#02B3DF';
	$grad_mid   = sanitize_hex_color( beyondresad_get_option( 'color_bright' ) ) ?: '#0183E5';
	$grad_end   = sanitize_hex_color( beyondresad_get_option( 'gradient_btn_end' ) ) ?: '#0076D6';
	$cw         = max( 960, min( 1600, absint( beyondresad_get_option( 'container_width', 1240 ) ) ) );
	$hh         = max( 56, min( 110, absint( beyondresad_get_option( 'header_height', 74 ) ) ) );
	$rad        = min( 28, absint( beyondresad_get_option( 'border_radius', 12 ) ) );
	$brad       = min( 99, absint( beyondresad_get_option( 'button_radius', 8 ) ) );

	$allow      = beyondresad_get_font_allowlists();
	$f_head_raw = (string) beyondresad_get_option( 'font_heading', 'Plus Jakarta Sans' );
	$f_body_raw = (string) beyondresad_get_option( 'font_body', 'DM Sans' );
	$f_btn_raw  = (string) beyondresad_get_option( 'font_button', 'Plus Jakarta Sans' );
	$f_bn_raw   = (string) beyondresad_get_option( 'font_bengali', 'Hind Siliguri' );
	$f_mono_raw = (string) beyondresad_get_option( 'font_mono', 'JetBrains Mono' );

	$f_head = in_array( $f_head_raw, $allow['latin'], true ) ? $f_head_raw : 'Plus Jakarta Sans';
	$f_body = in_array( $f_body_raw, $allow['latin'], true ) ? $f_body_raw : 'DM Sans';
	$f_btn  = in_array( $f_btn_raw, $allow['latin'], true ) ? $f_btn_raw : 'Plus Jakarta Sans';
	$f_bn   = in_array( $f_bn_raw, $allow['bengali'], true ) ? $f_bn_raw : 'Hind Siliguri';
	$f_mono = in_array( $f_mono_raw, $allow['mono'], true ) ? $f_mono_raw : 'JetBrains Mono';

	$fs_base   = max( 14, min( 19, absint( beyondresad_get_option( 'font_size_base', 16 ) ) ) );
	$lh_base   = max( 1.3, min( 1.9, (float) beyondresad_get_option( 'line_height_base', 1.6 ) ) );
	$h_weight  = in_array( absint( beyondresad_get_option( 'heading_weight', 700 ) ), array( 500, 600, 700, 800 ), true ) ? absint( beyondresad_get_option( 'heading_weight', 700 ) ) : 700;
	$h_track   = max( -0.04, min( 0.02, (float) beyondresad_get_option( 'heading_letter_spacing', -0.02 ) ) );

	$vars = array(
		'--br-navy'             => sanitize_hex_color( beyondresad_get_option( 'color_secondary' ) ) ?: '#071A3D',
		'--br-primary'          => sanitize_hex_color( beyondresad_get_option( 'color_primary' ) ) ?: '#02B3DF',
		'--br-bright'           => $grad_mid,
		'--br-cyan'             => sanitize_hex_color( beyondresad_get_option( 'color_cyan' ) ) ?: '#02AEDF',
		'--br-aqua'             => sanitize_hex_color( beyondresad_get_option( 'color_aqua' ) ) ?: '#03CDE1',
		'--br-heading'          => sanitize_hex_color( beyondresad_get_option( 'color_heading' ) ) ?: '#152B4A',
		'--br-body'             => sanitize_hex_color( beyondresad_get_option( 'color_body' ) ) ?: '#475569',
		'--br-muted'            => sanitize_hex_color( beyondresad_get_option( 'color_muted' ) ) ?: '#64748B',
		'--br-bg'               => sanitize_hex_color( beyondresad_get_option( 'color_bg' ) ) ?: '#F4F8FF',
		'--br-card-bg'          => sanitize_hex_color( beyondresad_get_option( 'color_card_bg' ) ) ?: '#FFFFFF',
		'--br-soft-blue'        => sanitize_hex_color( beyondresad_get_option( 'color_soft_blue' ) ) ?: '#EAF4FF',
		'--br-header-bg'        => sanitize_hex_color( beyondresad_get_option( 'color_header_bg' ) ) ?: '#FFFFFF',
		'--br-footer-bg'        => sanitize_hex_color( beyondresad_get_option( 'color_footer_bg' ) ) ?: '#071A3D',
		'--br-footer-text'      => sanitize_hex_color( beyondresad_get_option( 'color_footer_text' ) ) ?: '#CBD5E1',
		'--br-border'           => sanitize_hex_color( beyondresad_get_option( 'color_border' ) ) ?: '#DCE8F7',
		'--br-btn-bg'           => sanitize_hex_color( beyondresad_get_option( 'color_btn_bg' ) ) ?: '#02B3DF',
		'--br-btn-text'         => sanitize_hex_color( beyondresad_get_option( 'color_btn_text' ) ) ?: '#FFFFFF',
		'--br-grad-start'       => $grad_start,
		'--br-grad-end'         => $grad_end,
		'--br-btn-gradient'     => sprintf( 'linear-gradient(135deg, %s 0%%, %s 52%%, %s 100%%)', $grad_start, $grad_mid, $grad_end ),
		'--br-link'             => sanitize_hex_color( beyondresad_get_option( 'color_link' ) ) ?: '#0186C4',
		'--br-hover'            => sanitize_hex_color( beyondresad_get_option( 'color_hover' ) ) ?: '#03CDE1',
		'--br-font-heading'     => "'{$f_head}', '{$f_bn}', system-ui, sans-serif",
		'--br-font-body'        => "'{$f_body}', '{$f_bn}', system-ui, sans-serif",
		'--br-font-button'      => "'{$f_btn}', '{$f_bn}', system-ui, sans-serif",
		'--br-font-mono'        => "'{$f_mono}', ui-monospace, monospace",
		'--br-font-size'        => $fs_base . 'px',
		'--br-line-height'      => sprintf( '%.2f', $lh_base ),
		'--br-heading-weight'   => (string) $h_weight,
		'--br-heading-tracking' => sprintf( '%.3fem', $h_track ),
		'--br-container-width'  => $cw . 'px',
		'--br-header-height'    => $hh . 'px',
		'--br-radius'           => $rad . 'px',
		'--br-btn-radius'       => $brad . 'px',
	);

	$css = ':root{';
	foreach ( $vars as $prop => $val ) {
		if ( '' !== $val ) {
			$css .= "{$prop}:{$val};";
		}
	}
	$css .= '}';

	return $css;
}
