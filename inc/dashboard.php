<?php
/**
 * Beyondresad Native Smart Dashboard (v3.5.0)
 * Left-side sticky numbered menu (1-13), executive brand header, left mobile drawer,
 * smart Header Logo & Book a Call button controls, multi-level Primary Menu support,
 * full Footer section editor (Footer Logo, height, invert, column toggles & Direct Contact),
 * independent Desktop & Mobile Topbar & WhatsApp visibility controls, dynamic solid
 * social icons manager (up to 12 platforms), ALL 22 theme color controls, full
 * typography & font controls, complete 7-section Home Page editor, 7-section About Page
 * editor, 6-section zero-form Contact Page editor, Blog & Single Article Reader editor,
 * Case Studies & Deep-Dive Reader editor, Client Reviews Page editor + 18 Page Templates
 * catalog, WhatsApp validator, color presets & update counter.
 *
 * @package Beyondresad
 * @since   3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register top-level Beyondresad admin menu page.
 *
 * @return void
 */
function beyondresad_register_admin_menu() {
	add_menu_page(
		esc_html__( 'Beyondresad Settings', 'beyondresad' ),
		esc_html__( 'Beyondresad', 'beyondresad' ),
		'manage_options',
		'beyondresad-settings',
		'beyondresad_render_dashboard_page',
		'dashicons-admin-customizer',
		59
	);
}
add_action( 'admin_menu', 'beyondresad_register_admin_menu' );

/**
 * Register Settings API option with strict sanitization & auto revision increment.
 *
 * @return void
 */
function beyondresad_register_settings() {
	register_setting(
		'beyondresad_settings_group',
		BEYONDRESAD_OPTION_KEY,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'beyondresad_sanitize_options',
			'default'           => beyondresad_get_defaults(),
		)
	);
}
add_action( 'admin_init', 'beyondresad_register_settings' );

/**
 * Sanitize link repeater arrays safely.
 *
 * @param mixed                             $raw      Submitted list.
 * @param array<int, array<string, string>> $fallback Default list.
 * @return array<int, array{label:string, url:string}>
 */
function beyondresad_sanitize_link_rows( $raw, $fallback ) {
	if ( ! is_array( $raw ) ) {
		return $fallback;
	}
	$clean = array();
	foreach ( array_slice( $raw, 0, 12 ) as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$label = sanitize_text_field( (string) ( $row['label'] ?? '' ) );
		$url   = trim( (string) ( $row['url'] ?? '#' ) );
		if ( '' === $label ) {
			continue;
		}
		if ( '' === $url ) {
			$url = '#';
		} elseif ( 0 !== strpos( $url, '#' ) && 0 !== strpos( $url, '/' ) ) {
			$url = esc_url_raw( $url, array( 'http', 'https', 'mailto', 'tel' ) ) ?: '#';
		}
		$clean[] = array(
			'label' => $label,
			'url'   => $url,
		);
	}
	return ! empty( $clean ) ? $clean : $fallback;
}

/**
 * Sanitize dynamic social media icon rows safely (up to 12 items).
 *
 * @param mixed $raw Submitted social_links list.
 * @return array<int, array{platform:string, label:string, url:string}>
 */
function beyondresad_sanitize_social_rows( $raw, $max = 12 ) {
	if ( ! is_array( $raw ) ) {
		return array();
	}
	$platforms = beyondresad_get_social_platforms();
	$limit     = max( 1, min( 24, absint( $max ) ) );
	$clean     = array();
	foreach ( array_slice( $raw, 0, $limit ) as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$plat  = isset( $row['platform'] ) && isset( $platforms[ $row['platform'] ] ) ? (string) $row['platform'] : 'globe';
		$label = sanitize_text_field( (string) ( $row['label'] ?? '' ) );
		$url   = trim( (string) ( $row['url'] ?? '' ) );
		if ( '' === $url ) {
			continue;
		}
		if ( 0 !== strpos( $url, '#' ) && 0 !== strpos( $url, '/' ) ) {
			$url = esc_url_raw( $url, array( 'http', 'https', 'mailto', 'tel' ) );
			if ( '' === $url ) {
				continue;
			}
		}
		$clean[] = array(
			'platform' => $plat,
			'label'    => '' !== $label ? $label : $platforms[ $plat ],
			'url'      => $url,
		);
	}
	return $clean;
}

/**
 * Sanitize all submitted dashboard options and auto-increment settings_revision.
 *
 * @param mixed $input Raw POST options array.
 * @return array<string, mixed>
 */
function beyondresad_sanitize_options( $input ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return get_option( BEYONDRESAD_OPTION_KEY, beyondresad_get_defaults() );
	}

	$defaults = beyondresad_get_defaults();
	$existing = get_option( BEYONDRESAD_OPTION_KEY, array() );
	$in       = is_array( $input ) ? $input : array();
	$out      = array();

	$prev_rev                 = isset( $existing['settings_revision'] ) ? absint( $existing['settings_revision'] ) : 1;
	$out['settings_revision'] = $prev_rev + 1;
	$out['last_updated']      = current_time( 'Y-m-d H:i' );

	$text_fields = array(
		'site_title',
		'phone',
		'office_address',
		'default_cta_text',
		'copyright_text',
		'header_cta_text',
		'drawer_subtitle',
		'drawer_cta_text',
		'footer_brand_title',
		'footer_col1_title',
		'footer_col2_title',
		'footer_contact_title',
		'footer_contact_phone',
		'footer_contact_address',
		'footer_privacy_label',
		'footer_terms_label',
		'whatsapp_text',
	);
	foreach ( $text_fields as $field ) {
		$out[ $field ] = isset( $in[ $field ] ) ? sanitize_text_field( (string) $in[ $field ] ) : $defaults[ $field ];
	}

	$out['email']                = isset( $in['email'] ) ? sanitize_email( (string) $in['email'] ) : $defaults['email'];
	$out['footer_contact_email'] = isset( $in['footer_contact_email'] ) ? sanitize_email( (string) $in['footer_contact_email'] ) : $defaults['footer_contact_email'];
	$out['footer_description']   = isset( $in['footer_description'] ) ? sanitize_textarea_field( (string) $in['footer_description'] ) : $defaults['footer_description'];
	$out['whatsapp_message']     = isset( $in['whatsapp_message'] ) ? sanitize_textarea_field( (string) $in['whatsapp_message'] ) : $defaults['whatsapp_message'];
	$out['whatsapp']             = isset( $in['whatsapp'] ) ? preg_replace( '/[^0-9+]/', '', (string) $in['whatsapp'] ) : $defaults['whatsapp'];
	$out['whatsapp_position']    = ( isset( $in['whatsapp_position'] ) && 'left' === $in['whatsapp_position'] ) ? 'left' : 'right';

	$url_fields = array(
		'logo_url',
		'footer_logo_url',
		'default_cta_url',
		'header_cta_url',
		'drawer_cta_url',
		'footer_privacy_url',
		'footer_terms_url',
		'social_linkedin',
		'social_youtube',
		'social_x',
		'social_facebook',
	);
	foreach ( $url_fields as $field ) {
		$raw = isset( $in[ $field ] ) ? trim( (string) $in[ $field ] ) : $defaults[ $field ];
		if ( '' === $raw || 0 === strpos( $raw, '#' ) || 0 === strpos( $raw, '/' ) ) {
			$out[ $field ] = $raw;
		} else {
			$out[ $field ] = esc_url_raw( $raw, array( 'http', 'https', 'mailto', 'tel' ) );
		}
	}

	$bool_fields = array(
		'topbar_enabled',
		'topbar_show_phone_desktop',
		'topbar_show_phone_mobile',
		'topbar_show_email_desktop',
		'topbar_show_email_mobile',
		'topbar_show_address_desktop',
		'topbar_show_address_mobile',
		'topbar_show_social_desktop',
		'topbar_show_social_mobile',
		'header_sticky',
		'header_show_cta',
		'header_cta_new_tab',
		'header_cta_show_mobile',
		'drawer_show_contact',
		'footer_logo_invert',
		'footer_show_social',
		'footer_show_col1',
		'footer_show_col2',
		'footer_show_contact',
		'footer_show_bottom',
		'whatsapp_enabled',
		'whatsapp_show_desktop',
		'whatsapp_show_mobile',
		'whatsapp_show_mobile_text',
		'whatsapp_use_gradient',
		'mobile_bar_enabled',
	);
	foreach ( $bool_fields as $field ) {
		$out[ $field ] = ! empty( $in[ $field ] );
	}

	// All 22 Theme Color Tokens
	$color_fields = array(
		'gradient_btn_start',
		'color_bright',
		'gradient_btn_end',
		'color_primary',
		'color_secondary',
		'color_cyan',
		'color_aqua',
		'color_bg',
		'color_card_bg',
		'color_soft_blue',
		'color_header_bg',
		'color_footer_bg',
		'color_border',
		'color_heading',
		'color_body',
		'color_muted',
		'color_footer_text',
		'color_btn_bg',
		'color_btn_text',
		'color_link',
		'color_hover',
		'whatsapp_custom_color',
	);
	foreach ( $color_fields as $field ) {
		$san           = isset( $in[ $field ] ) ? sanitize_hex_color( (string) $in[ $field ] ) : null;
		$out[ $field ] = $san ? strtoupper( $san ) : $defaults[ $field ];
	}

	// Fonts (strict allowlist)
	$allow = beyondresad_get_font_allowlists();
	foreach ( array( 'font_heading', 'font_body', 'font_button' ) as $fkey ) {
		$cand         = isset( $in[ $fkey ] ) ? (string) $in[ $fkey ] : $defaults[ $fkey ];
		$out[ $fkey ] = in_array( $cand, $allow['latin'], true ) ? $cand : $defaults[ $fkey ];
	}
	$bn_cand            = isset( $in['font_bengali'] ) ? (string) $in['font_bengali'] : $defaults['font_bengali'];
	$out['font_bengali'] = in_array( $bn_cand, $allow['bengali'], true ) ? $bn_cand : $defaults['font_bengali'];
	$mo_cand            = isset( $in['font_mono'] ) ? (string) $in['font_mono'] : $defaults['font_mono'];
	$out['font_mono']   = in_array( $mo_cand, $allow['mono'], true ) ? $mo_cand : $defaults['font_mono'];

	// Typography & Layout Clamped Numbers
	$out['font_size_base']         = max( 14, min( 19, absint( $in['font_size_base'] ?? $defaults['font_size_base'] ) ) );
	$lh_raw                        = isset( $in['line_height_base'] ) ? (float) $in['line_height_base'] : (float) $defaults['line_height_base'];
	$out['line_height_base']       = round( max( 1.3, min( 1.9, $lh_raw ) ), 2 );
	$hw_raw                        = absint( $in['heading_weight'] ?? $defaults['heading_weight'] );
	$out['heading_weight']         = in_array( $hw_raw, array( 500, 600, 700, 800 ), true ) ? $hw_raw : 700;
	$ht_raw                        = isset( $in['heading_letter_spacing'] ) ? (float) $in['heading_letter_spacing'] : (float) $defaults['heading_letter_spacing'];
	$out['heading_letter_spacing'] = round( max( -0.04, min( 0.02, $ht_raw ) ), 3 );

	$out['container_width']    = max( 960, min( 1600, absint( $in['container_width'] ?? $defaults['container_width'] ) ) );
	$out['header_height']      = max( 56, min( 110, absint( $in['header_height'] ?? $defaults['header_height'] ) ) );
	$out['logo_height']        = max( 24, min( 64, absint( $in['logo_height'] ?? $defaults['logo_height'] ) ) );
	$out['footer_logo_height'] = max( 24, min( 80, absint( $in['footer_logo_height'] ?? $defaults['footer_logo_height'] ) ) );
	$out['border_radius']      = min( 28, absint( $in['border_radius'] ?? $defaults['border_radius'] ) );
	$out['button_radius']      = min( 99, absint( $in['button_radius'] ?? $defaults['button_radius'] ) );

	$out['header_nav_items']  = beyondresad_sanitize_link_rows( $in['header_nav_items'] ?? null, $defaults['header_nav_items'] );
	$out['footer_col1_links'] = beyondresad_sanitize_link_rows( $in['footer_col1_links'] ?? null, $defaults['footer_col1_links'] );
	$out['footer_col2_links'] = beyondresad_sanitize_link_rows( $in['footer_col2_links'] ?? null, $defaults['footer_col2_links'] );
	$out['social_links']      = array_key_exists( 'social_links', $in ) ? beyondresad_sanitize_social_rows( $in['social_links'] ) : array();

	$valid_icons   = array( 'home', 'briefcase', 'search', 'phone', 'whatsapp', 'mail', 'chart', 'star', 'menu' );
	$valid_targets = array( 'home', 'services', 'audit', 'contact', 'whatsapp', 'phone', 'menu' );
	$mobile_clean  = array();
	if ( isset( $in['mobile_bar_items'] ) && is_array( $in['mobile_bar_items'] ) ) {
		foreach ( array_slice( $in['mobile_bar_items'], 0, 6 ) as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$label  = sanitize_text_field( (string) ( $item['label'] ?? '' ) );
			$icon   = in_array( $item['icon'] ?? '', $valid_icons, true ) ? $item['icon'] : 'home';
			$mode   = ( isset( $item['link_mode'] ) && 'custom' === $item['link_mode'] ) ? 'custom' : 'auto';
			$target = in_array( $item['auto_target'] ?? '', $valid_targets, true ) ? $item['auto_target'] : 'home';
			$curl   = trim( (string) ( $item['custom_url'] ?? '' ) );
			if ( '' !== $curl && 0 !== strpos( $curl, '#' ) && 0 !== strpos( $curl, '/' ) ) {
				$curl = esc_url_raw( $curl, array( 'http', 'https', 'mailto', 'tel' ) );
			}
			if ( '' !== $label ) {
				$mobile_clean[] = array(
					'label'       => $label,
					'icon'        => $icon,
					'link_mode'   => $mode,
					'auto_target' => $target,
					'custom_url'  => $curl,
					'highlight'   => ! empty( $item['highlight'] ),
				);
			}
		}
	}
	$out['mobile_bar_items'] = ! empty( $mobile_clean ) ? $mobile_clean : $defaults['mobile_bar_items'];

	// 8. Home Page (Front Page — 7 Editable Sections)
	$home_text_fields = array(
		'home_hero_eyebrow',
		'home_hero_heading',
		'home_hero_primary_cta_text',
		'home_hero_secondary_cta_text',
		'home_hero_image_alt',
		'home_hero_badge1_label',
		'home_hero_badge1_sub',
		'home_hero_badge2_label',
		'home_hero_badge2_sub',
		'home_hero_badge3_label',
		'home_hero_badge3_sub',
		'home_about_eyebrow',
		'home_about_heading',
		'home_about_image_alt',
		'home_about_image_caption',
		'home_about_cta_text',
		'home_skills_eyebrow',
		'home_skills_heading',
		'home_skills_subtitle',
		'home_process_eyebrow',
		'home_process_heading',
		'home_process_subtitle',
		'home_reviews_eyebrow',
		'home_reviews_heading',
		'home_reviews_subtitle',
		'home_faq_eyebrow',
		'home_faq_heading',
		'home_faq_subtitle',
	);
	foreach ( $home_text_fields as $hf ) {
		$out[ $hf ] = isset( $in[ $hf ] ) ? sanitize_text_field( (string) $in[ $hf ] ) : $defaults[ $hf ];
	}

	$out['home_hero_description'] = isset( $in['home_hero_description'] ) ? sanitize_textarea_field( (string) $in['home_hero_description'] ) : $defaults['home_hero_description'];
	$out['home_about_body']       = isset( $in['home_about_body'] ) ? sanitize_textarea_field( (string) $in['home_about_body'] ) : $defaults['home_about_body'];

	$home_url_fields = array(
		'home_hero_primary_cta_url',
		'home_hero_secondary_cta_url',
		'home_hero_image_url',
		'home_about_image_url',
		'home_about_cta_url',
	);
	foreach ( $home_url_fields as $huf ) {
		$raw = isset( $in[ $huf ] ) ? trim( (string) $in[ $huf ] ) : (string) $defaults[ $huf ];
		if ( '' === $raw || 0 === strpos( $raw, '#' ) || 0 === strpos( $raw, '/' ) ) {
			$out[ $huf ] = $raw;
		} else {
			$out[ $huf ] = esc_url_raw( $raw, array( 'http', 'https', 'mailto', 'tel' ) );
		}
	}

	$home_bool_fields = array(
		'home_hero_enabled',
		'home_stats_enabled',
		'home_about_enabled',
		'home_about_show_social',
		'home_skills_enabled',
		'home_process_enabled',
		'home_reviews_enabled',
		'home_faq_enabled',
	);
	foreach ( $home_bool_fields as $hbf ) {
		$out[ $hbf ] = ! empty( $in[ $hbf ] );
	}

	$out['home_reviews_limit'] = max( 1, min( 12, absint( $in['home_reviews_limit'] ?? $defaults['home_reviews_limit'] ) ) );

	// Home Stats Repeater (max 6)
	$stats_clean = array();
	if ( isset( $in['home_stats'] ) && is_array( $in['home_stats'] ) ) {
		foreach ( array_slice( $in['home_stats'], 0, 6 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$val = sanitize_text_field( (string) ( $row['value'] ?? '' ) );
			$suf = sanitize_text_field( (string) ( $row['suffix'] ?? '' ) );
			$lbl = sanitize_text_field( (string) ( $row['label'] ?? '' ) );
			if ( '' === $val && '' === $lbl ) {
				continue;
			}
			$stats_clean[] = array( 'value' => $val, 'suffix' => $suf, 'label' => $lbl );
		}
	}
	$out['home_stats'] = array_key_exists( 'home_stats', $in ) ? $stats_clean : $defaults['home_stats'];

	// About Social Links Repeater (max 12)
	$out['home_about_social_links'] = array_key_exists( 'home_about_social_links', $in )
		? beyondresad_sanitize_social_rows( $in['home_about_social_links'] )
		: $defaults['home_about_social_links'];

	// Skills Repeater (max 16)
	$skills_clean = array();
	if ( isset( $in['home_skills'] ) && is_array( $in['home_skills'] ) ) {
		foreach ( array_slice( $in['home_skills'], 0, 16 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$name = sanitize_text_field( (string) ( $row['name'] ?? '' ) );
			if ( '' === $name ) {
				continue;
			}
			$skills_clean[] = array(
				'name'  => $name,
				'level' => max( 10, min( 100, absint( $row['level'] ?? 85 ) ) ),
				'note'  => sanitize_text_field( (string) ( $row['note'] ?? '' ) ),
			);
		}
	}
	$out['home_skills'] = array_key_exists( 'home_skills', $in ) ? $skills_clean : $defaults['home_skills'];

	// Work Process Repeater (max 8)
	$proc_clean = array();
	if ( isset( $in['home_process_steps'] ) && is_array( $in['home_process_steps'] ) ) {
		foreach ( array_slice( $in['home_process_steps'], 0, 8 ) as $p_i => $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$title = sanitize_text_field( (string) ( $row['title'] ?? '' ) );
			if ( '' === $title ) {
				continue;
			}
			$step_num     = sanitize_text_field( (string) ( $row['step'] ?? '' ) );
			$proc_clean[] = array(
				'step'        => '' !== $step_num ? $step_num : str_pad( (string) ( $p_i + 1 ), 2, '0', STR_PAD_LEFT ),
				'title'       => $title,
				'description' => sanitize_textarea_field( (string) ( $row['description'] ?? '' ) ),
			);
		}
	}
	$out['home_process_steps'] = array_key_exists( 'home_process_steps', $in ) ? $proc_clean : $defaults['home_process_steps'];

	// Client Reviews Repeater (max 12)
	$rev_clean = array();
	if ( isset( $in['home_reviews'] ) && is_array( $in['home_reviews'] ) ) {
		foreach ( array_slice( $in['home_reviews'], 0, 12 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$name  = sanitize_text_field( (string) ( $row['name'] ?? '' ) );
			$quote = sanitize_textarea_field( (string) ( $row['quote'] ?? '' ) );
			if ( '' === $name && '' === $quote ) {
				continue;
			}
			$rev_clean[] = array(
				'name'    => $name,
				'role'    => sanitize_text_field( (string) ( $row['role'] ?? '' ) ),
				'company' => sanitize_text_field( (string) ( $row['company'] ?? '' ) ),
				'rating'  => max( 1, min( 5, absint( $row['rating'] ?? 5 ) ) ),
				'result'  => sanitize_text_field( (string) ( $row['result'] ?? '' ) ),
				'quote'   => $quote,
			);
		}
	}
	$out['home_reviews'] = array_key_exists( 'home_reviews', $in ) ? $rev_clean : $defaults['home_reviews'];

	// FAQ Repeater (max 12)
	$faq_clean = array();
	if ( isset( $in['home_faqs'] ) && is_array( $in['home_faqs'] ) ) {
		foreach ( array_slice( $in['home_faqs'], 0, 12 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$q = sanitize_text_field( (string) ( $row['question'] ?? '' ) );
			if ( '' === $q ) {
				continue;
			}
			$faq_clean[] = array(
				'question' => $q,
				'answer'   => sanitize_textarea_field( (string) ( $row['answer'] ?? '' ) ),
			);
		}
	}
	$out['home_faqs'] = array_key_exists( 'home_faqs', $in ) ? $faq_clean : $defaults['home_faqs'];

	// 9. About Page (7 Editable Sections)
	$about_text_fields = array(
		'about_hero_eyebrow',
		'about_hero_heading',
		'about_hero_primary_cta_text',
		'about_hero_secondary_cta_text',
		'about_hero_image_alt',
		'about_hero_image_caption',
		'about_fact1_label',
		'about_fact1_value',
		'about_fact2_label',
		'about_fact2_value',
		'about_fact3_label',
		'about_fact3_value',
		'about_fact4_label',
		'about_fact4_value',
		'about_story_eyebrow',
		'about_story_heading',
		'about_story_quote_author',
		'about_story_image_alt',
		'about_story_image_caption',
		'about_stats_eyebrow',
		'about_stats_heading',
		'about_values_eyebrow',
		'about_values_heading',
		'about_values_subtitle',
		'about_timeline_eyebrow',
		'about_timeline_heading',
		'about_timeline_subtitle',
		'about_tools_eyebrow',
		'about_tools_heading',
		'about_tools_subtitle',
		'about_cta_eyebrow',
		'about_cta_heading',
		'about_cta_primary_text',
		'about_cta_secondary_text',
	);
	foreach ( $about_text_fields as $af ) {
		$out[ $af ] = isset( $in[ $af ] ) ? sanitize_text_field( (string) $in[ $af ] ) : $defaults[ $af ];
	}

	$out['about_hero_lead']       = isset( $in['about_hero_lead'] ) ? sanitize_textarea_field( (string) $in['about_hero_lead'] ) : $defaults['about_hero_lead'];
	$out['about_story_body']      = isset( $in['about_story_body'] ) ? sanitize_textarea_field( (string) $in['about_story_body'] ) : $defaults['about_story_body'];
	$out['about_story_quote']     = isset( $in['about_story_quote'] ) ? sanitize_textarea_field( (string) $in['about_story_quote'] ) : $defaults['about_story_quote'];
	$out['about_cta_description'] = isset( $in['about_cta_description'] ) ? sanitize_textarea_field( (string) $in['about_cta_description'] ) : $defaults['about_cta_description'];

	$about_url_fields = array(
		'about_hero_primary_cta_url',
		'about_hero_secondary_cta_url',
		'about_hero_image_url',
		'about_story_image_url',
		'about_cta_primary_url',
		'about_cta_secondary_url',
	);
	foreach ( $about_url_fields as $auf ) {
		$raw = isset( $in[ $auf ] ) ? trim( (string) $in[ $auf ] ) : (string) $defaults[ $auf ];
		if ( '' === $raw || 0 === strpos( $raw, '#' ) || 0 === strpos( $raw, '/' ) ) {
			$out[ $auf ] = $raw;
		} else {
			$out[ $auf ] = esc_url_raw( $raw, array( 'http', 'https', 'mailto', 'tel' ) );
		}
	}

	$about_bool_fields = array(
		'about_hero_enabled',
		'about_story_enabled',
		'about_stats_enabled',
		'about_values_enabled',
		'about_timeline_enabled',
		'about_tools_enabled',
		'about_cta_enabled',
		'about_show_social',
	);
	foreach ( $about_bool_fields as $abf ) {
		$out[ $abf ] = ! empty( $in[ $abf ] );
	}

	// About Stats (max 6)
	$a_stats_clean = array();
	if ( isset( $in['about_stats'] ) && is_array( $in['about_stats'] ) ) {
		foreach ( array_slice( $in['about_stats'], 0, 6 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$val = sanitize_text_field( (string) ( $row['value'] ?? '' ) );
			$suf = sanitize_text_field( (string) ( $row['suffix'] ?? '' ) );
			$lbl = sanitize_text_field( (string) ( $row['label'] ?? '' ) );
			if ( '' === $val && '' === $lbl ) {
				continue;
			}
			$a_stats_clean[] = array( 'value' => $val, 'suffix' => $suf, 'label' => $lbl );
		}
	}
	$out['about_stats'] = array_key_exists( 'about_stats', $in ) ? $a_stats_clean : $defaults['about_stats'];

	// About Values (max 6)
	$a_val_clean = array();
	if ( isset( $in['about_values'] ) && is_array( $in['about_values'] ) ) {
		foreach ( array_slice( $in['about_values'], 0, 6 ) as $vi => $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$title = sanitize_text_field( (string) ( $row['title'] ?? '' ) );
			if ( '' === $title ) {
				continue;
			}
			$num           = sanitize_text_field( (string) ( $row['number'] ?? '' ) );
			$a_val_clean[] = array(
				'number'      => '' !== $num ? $num : str_pad( (string) ( $vi + 1 ), 2, '0', STR_PAD_LEFT ),
				'title'       => $title,
				'description' => sanitize_textarea_field( (string) ( $row['description'] ?? '' ) ),
			);
		}
	}
	$out['about_values'] = array_key_exists( 'about_values', $in ) ? $a_val_clean : $defaults['about_values'];

	// About Timeline (max 8)
	$a_tl_clean = array();
	if ( isset( $in['about_timeline'] ) && is_array( $in['about_timeline'] ) ) {
		foreach ( array_slice( $in['about_timeline'], 0, 8 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$role = sanitize_text_field( (string) ( $row['role'] ?? '' ) );
			if ( '' === $role ) {
				continue;
			}
			$a_tl_clean[] = array(
				'period'       => sanitize_text_field( (string) ( $row['period'] ?? '' ) ),
				'role'         => $role,
				'organization' => sanitize_text_field( (string) ( $row['organization'] ?? '' ) ),
				'summary'      => sanitize_textarea_field( (string) ( $row['summary'] ?? '' ) ),
			);
		}
	}
	$out['about_timeline'] = array_key_exists( 'about_timeline', $in ) ? $a_tl_clean : $defaults['about_timeline'];

	// About Tools (max 16)
	$a_tools_clean = array();
	if ( isset( $in['about_tools'] ) && is_array( $in['about_tools'] ) ) {
		foreach ( array_slice( $in['about_tools'], 0, 16 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$name = sanitize_text_field( (string) ( $row['name'] ?? '' ) );
			if ( '' === $name ) {
				continue;
			}
			$a_tools_clean[] = array(
				'name'     => $name,
				'category' => sanitize_text_field( (string) ( $row['category'] ?? '' ) ),
				'note'     => sanitize_text_field( (string) ( $row['note'] ?? '' ) ),
			);
		}
	}
	$out['about_tools'] = array_key_exists( 'about_tools', $in ) ? $a_tools_clean : $defaults['about_tools'];

	// About Social Links (max 12)
	$out['about_social_links'] = array_key_exists( 'about_social_links', $in )
		? beyondresad_sanitize_social_rows( $in['about_social_links'] )
		: $defaults['about_social_links'];

	// 10. Contact Page (6 Editable Sections — Strictly Zero Forms)
	$contact_bools = array(
		'contact_hero_enabled',
		'contact_channels_enabled',
		'contact_meeting_enabled',
		'contact_social_enabled',
		'contact_details_enabled',
		'contact_faq_enabled',
	);
	foreach ( $contact_bools as $cbk ) {
		$out[ $cbk ] = ! empty( $in[ $cbk ] );
	}

	$contact_texts = array(
		'contact_hero_eyebrow',
		'contact_hero_heading',
		'contact_status_label',
		'contact_status_value',
		'contact_response_label',
		'contact_response_value',
		'contact_hours_short_label',
		'contact_hours_short_value',
		'contact_primary_cta_text',
		'contact_secondary_cta_text',
		'contact_fact1_label',
		'contact_fact1_value',
		'contact_fact2_label',
		'contact_fact2_value',
		'contact_fact3_label',
		'contact_fact3_value',
		'contact_fact4_label',
		'contact_fact4_value',
		'contact_channels_eyebrow',
		'contact_channels_heading',
		'contact_meeting_eyebrow',
		'contact_meeting_heading',
		'contact_meeting_meta',
		'contact_meeting_primary_text',
		'contact_meeting_secondary_text',
		'contact_prep_heading',
		'contact_social_eyebrow',
		'contact_social_heading',
		'contact_details_eyebrow',
		'contact_details_heading',
		'contact_office_title',
		'contact_office_address',
		'contact_office_map_label',
		'contact_hours_title',
		'contact_routing_title',
		'contact_faq_eyebrow',
		'contact_faq_heading',
	);
	foreach ( $contact_texts as $ctk ) {
		$out[ $ctk ] = isset( $in[ $ctk ] ) ? sanitize_text_field( (string) $in[ $ctk ] ) : $defaults[ $ctk ];
	}

	$contact_areas = array(
		'contact_hero_lead',
		'contact_channels_subtitle',
		'contact_meeting_description',
		'contact_social_subtitle',
		'contact_office_note',
		'contact_faq_subtitle',
	);
	foreach ( $contact_areas as $cak ) {
		$out[ $cak ] = isset( $in[ $cak ] ) ? sanitize_textarea_field( (string) $in[ $cak ] ) : $defaults[ $cak ];
	}

	$contact_urls = array(
		'contact_primary_cta_url',
		'contact_secondary_cta_url',
		'contact_meeting_primary_url',
		'contact_meeting_secondary_url',
		'contact_office_map_url',
	);
	foreach ( $contact_urls as $cuk ) {
		$out[ $cuk ] = isset( $in[ $cuk ] ) ? beyondresad_safe_url( (string) $in[ $cuk ] ) : $defaults[ $cuk ];
	}

	// Direct Contact Channels (max 12)
	$valid_ch_icons = beyondresad_get_contact_channel_icons();
	$ch_clean       = array();
	if ( isset( $in['contact_channels'] ) && is_array( $in['contact_channels'] ) ) {
		foreach ( array_slice( $in['contact_channels'], 0, 12 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$title = sanitize_text_field( (string) ( $row['title'] ?? '' ) );
			if ( '' === $title ) {
				continue;
			}
			$ic_key     = sanitize_key( (string) ( $row['icon'] ?? 'message' ) );
			$ch_clean[] = array(
				'icon'         => isset( $valid_ch_icons[ $ic_key ] ) ? $ic_key : 'message',
				'category'     => sanitize_text_field( (string) ( $row['category'] ?? '' ) ),
				'title'        => $title,
				'value'        => sanitize_text_field( (string) ( $row['value'] ?? '' ) ),
				'note'         => sanitize_text_field( (string) ( $row['note'] ?? '' ) ),
				'action_label' => sanitize_text_field( (string) ( $row['action_label'] ?? '' ) ),
				'url'          => beyondresad_safe_url( (string) ( $row['url'] ?? '' ) ),
				'copyable'     => ! empty( $row['copyable'] ),
			);
		}
	}
	$out['contact_channels'] = array_key_exists( 'contact_channels', $in ) ? $ch_clean : $defaults['contact_channels'];

	// Contact Pair Repeater Helper (prep, hours, routing)
	$sanitize_pair_rows = function ( $raw_rows, $max = 8 ) {
		$rows = array();
		if ( is_array( $raw_rows ) ) {
			foreach ( array_slice( $raw_rows, 0, $max ) as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$lbl = sanitize_text_field( (string) ( $row['label'] ?? '' ) );
				$det = sanitize_text_field( (string) ( $row['detail'] ?? '' ) );
				if ( '' === $lbl && '' === $det ) {
					continue;
				}
				$rows[] = array(
					'label'  => $lbl,
					'detail' => $det,
				);
			}
		}
		return $rows;
	};
	$out['contact_prep_items']   = array_key_exists( 'contact_prep_items', $in ) ? $sanitize_pair_rows( $in['contact_prep_items'], 6 ) : $defaults['contact_prep_items'];
	$out['contact_hours_rows']   = array_key_exists( 'contact_hours_rows', $in ) ? $sanitize_pair_rows( $in['contact_hours_rows'], 8 ) : $defaults['contact_hours_rows'];
	$out['contact_routing_rows'] = array_key_exists( 'contact_routing_rows', $in ) ? $sanitize_pair_rows( $in['contact_routing_rows'], 8 ) : $defaults['contact_routing_rows'];

	// Contact Social Links (max 14)
	$out['contact_social_links'] = array_key_exists( 'contact_social_links', $in )
		? beyondresad_sanitize_social_rows( $in['contact_social_links'], 14 )
		: $defaults['contact_social_links'];

	// Contact FAQs (max 10)
	$cfq_clean = array();
	if ( isset( $in['contact_faqs'] ) && is_array( $in['contact_faqs'] ) ) {
		foreach ( array_slice( $in['contact_faqs'], 0, 10 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$q = sanitize_text_field( (string) ( $row['question'] ?? '' ) );
			if ( '' === $q ) {
				continue;
			}
			$cfq_clean[] = array(
				'question' => $q,
				'answer'   => sanitize_textarea_field( (string) ( $row['answer'] ?? '' ) ),
			);
		}
	}
	$out['contact_faqs'] = array_key_exists( 'contact_faqs', $in ) ? $cfq_clean : $defaults['contact_faqs'];

	// 11. Blog Page & Single Article Reader (v3.3.0).
	$blog_toggles = array(
		'blog_hero_enabled',
		'blog_show_search',
		'blog_show_category_filter',
		'blog_show_featured',
		'blog_single_show_progress',
		'blog_single_show_toc',
		'blog_single_show_author_box',
		'blog_single_show_share',
		'blog_single_show_related',
		'blog_cta_enabled',
	);
	foreach ( $blog_toggles as $tk ) {
		$out[ $tk ] = ! empty( $in[ $tk ] ) ? 1 : 0;
	}

	$blog_texts = array(
		'blog_hero_eyebrow',
		'blog_hero_heading',
		'blog_featured_eyebrow',
		'blog_single_back_label',
		'blog_single_author_name',
		'blog_single_author_role',
		'blog_cta_eyebrow',
		'blog_cta_heading',
		'blog_cta_primary_text',
		'blog_cta_secondary_text',
	);
	foreach ( $blog_texts as $bk ) {
		$out[ $bk ] = isset( $in[ $bk ] ) ? sanitize_text_field( (string) $in[ $bk ] ) : (string) $defaults[ $bk ];
	}

	$out['blog_hero_lead']        = isset( $in['blog_hero_lead'] ) ? sanitize_textarea_field( (string) $in['blog_hero_lead'] ) : (string) $defaults['blog_hero_lead'];
	$out['blog_single_author_bio'] = isset( $in['blog_single_author_bio'] ) ? sanitize_textarea_field( (string) $in['blog_single_author_bio'] ) : (string) $defaults['blog_single_author_bio'];
	$out['blog_cta_description']  = isset( $in['blog_cta_description'] ) ? sanitize_textarea_field( (string) $in['blog_cta_description'] ) : (string) $defaults['blog_cta_description'];

	$out['blog_posts_per_row']           = ( isset( $in['blog_posts_per_row'] ) && 2 === (int) $in['blog_posts_per_row'] ) ? 2 : 3;
	$out['blog_single_author_image_url'] = isset( $in['blog_single_author_image_url'] ) ? beyondresad_safe_image_url( (string) $in['blog_single_author_image_url'] ) : '';
	$out['blog_cta_primary_url']         = isset( $in['blog_cta_primary_url'] ) ? beyondresad_safe_url( (string) $in['blog_cta_primary_url'] ) : (string) $defaults['blog_cta_primary_url'];
	$out['blog_cta_secondary_url']       = isset( $in['blog_cta_secondary_url'] ) ? beyondresad_safe_url( (string) $in['blog_cta_secondary_url'] ) : (string) $defaults['blog_cta_secondary_url'];

	// 12. Case Studies Page & Deep-Dive Reader (v3.4.0).
	$cases_toggles = array(
		'cases_hero_enabled',
		'cases_show_summary_strip',
		'cases_show_filter',
		'cases_show_featured',
		'cases_cta_enabled',
	);
	foreach ( $cases_toggles as $tk ) {
		$out[ $tk ] = ! empty( $in[ $tk ] ) ? 1 : 0;
	}

	$cases_texts = array(
		'cases_hero_eyebrow',
		'cases_hero_heading',
		'cases_featured_label',
		'cases_cta_eyebrow',
		'cases_cta_heading',
		'cases_cta_primary_text',
		'cases_cta_secondary_text',
	);
	foreach ( $cases_texts as $ck ) {
		$out[ $ck ] = isset( $in[ $ck ] ) ? sanitize_text_field( (string) $in[ $ck ] ) : (string) $defaults[ $ck ];
	}

	$out['cases_hero_lead']         = isset( $in['cases_hero_lead'] ) ? sanitize_textarea_field( (string) $in['cases_hero_lead'] ) : (string) $defaults['cases_hero_lead'];
	$out['cases_cta_description']   = isset( $in['cases_cta_description'] ) ? sanitize_textarea_field( (string) $in['cases_cta_description'] ) : (string) $defaults['cases_cta_description'];
	$out['cases_cta_primary_url']   = isset( $in['cases_cta_primary_url'] ) ? beyondresad_safe_url( (string) $in['cases_cta_primary_url'] ) : (string) $defaults['cases_cta_primary_url'];
	$out['cases_cta_secondary_url'] = isset( $in['cases_cta_secondary_url'] ) ? beyondresad_safe_url( (string) $in['cases_cta_secondary_url'] ) : (string) $defaults['cases_cta_secondary_url'];

	$cs_stats_clean = array();
	if ( isset( $in['cases_summary_stats'] ) && is_array( $in['cases_summary_stats'] ) ) {
		foreach ( array_slice( $in['cases_summary_stats'], 0, 4 ) as $st ) {
			if ( ! is_array( $st ) ) {
				continue;
			}
			$val = sanitize_text_field( (string) ( $st['value'] ?? '' ) );
			$lbl = sanitize_text_field( (string) ( $st['label'] ?? '' ) );
			if ( '' === $val && '' === $lbl ) {
				continue;
			}
			$cs_stats_clean[] = array(
				'value'  => $val,
				'suffix' => sanitize_text_field( (string) ( $st['suffix'] ?? '' ) ),
				'label'  => $lbl,
			);
		}
	}
	$out['cases_summary_stats'] = ! empty( $cs_stats_clean ) ? $cs_stats_clean : $defaults['cases_summary_stats'];

	$cover_opts    = beyondresad_get_case_cover_options();
	$cases_existing = $defaults['case_studies'];
	$saved_existing = get_option( BEYONDRESAD_OPTION_KEY, array() );
	if ( is_array( $saved_existing ) && ! empty( $saved_existing['case_studies'] ) && is_array( $saved_existing['case_studies'] ) ) {
		$cases_existing = array_values( $saved_existing['case_studies'] );
	}
	$cases_clean = array();
	if ( isset( $in['case_studies'] ) && is_array( $in['case_studies'] ) ) {
		foreach ( array_slice( $in['case_studies'], 0, 16 ) as $idx => $cs ) {
			if ( ! is_array( $cs ) ) {
				continue;
			}
			$title = sanitize_text_field( (string) ( $cs['title'] ?? '' ) );
			if ( '' === $title ) {
				continue;
			}
			$fallback = $cases_existing[ $idx ] ?? $defaults['case_studies'][0];
			$raw_cov  = sanitize_text_field( (string) ( $cs['cover_image'] ?? ( $fallback['cover_image'] ?? 'case-saas-analytics' ) ) );
			$cover    = isset( $cover_opts[ $raw_cov ] ) ? $raw_cov : 'case-saas-analytics';
			$raw_slug = sanitize_title( (string) ( $cs['slug'] ?? $title ) );
			$cases_clean[] = array(
				'slug'            => '' !== $raw_slug ? $raw_slug : 'case-study-' . ( $idx + 1 ),
				'client'          => sanitize_text_field( (string) ( $cs['client'] ?? '' ) ),
				'industry'        => sanitize_text_field( (string) ( $cs['industry'] ?? 'SEO' ) ),
				'service'         => sanitize_text_field( (string) ( $cs['service'] ?? 'SEO' ) ),
				'market'          => sanitize_text_field( (string) ( $cs['market'] ?? 'Global' ) ),
				'timeframe'       => sanitize_text_field( (string) ( $cs['timeframe'] ?? '6 Months' ) ),
				'title'           => $title,
				'summary'         => sanitize_textarea_field( (string) ( $cs['summary'] ?? '' ) ),
				'headline_stat'   => sanitize_text_field( (string) ( $cs['headline_stat'] ?? '' ) ),
				'headline_label'  => sanitize_text_field( (string) ( $cs['headline_label'] ?? '' ) ),
				'secondary_stat'  => sanitize_text_field( (string) ( $cs['secondary_stat'] ?? '' ) ),
				'secondary_label' => sanitize_text_field( (string) ( $cs['secondary_label'] ?? '' ) ),
				'cover_image'     => $cover,
				'featured'        => ! empty( $cs['featured'] ) ? 1 : 0,
				'challenge'       => sanitize_textarea_field( (string) ( $cs['challenge'] ?? ( $fallback['challenge'] ?? '' ) ) ),
				'strategy'        => sanitize_textarea_field( (string) ( $cs['strategy'] ?? ( $fallback['strategy'] ?? '' ) ) ),
				'steps'           => is_array( $fallback['steps'] ?? null ) ? $fallback['steps'] : array(),
				'metrics'         => is_array( $fallback['metrics'] ?? null ) ? $fallback['metrics'] : array(),
				'curve_labels'    => is_array( $fallback['curve_labels'] ?? null ) ? $fallback['curve_labels'] : array(),
				'curve_values'    => is_array( $fallback['curve_values'] ?? null ) ? $fallback['curve_values'] : array(),
				'curve_unit'      => sanitize_text_field( (string) ( $fallback['curve_unit'] ?? '' ) ),
				'quote'           => sanitize_textarea_field( (string) ( $cs['quote'] ?? ( $fallback['quote'] ?? '' ) ) ),
				'quote_author'    => sanitize_text_field( (string) ( $cs['quote_author'] ?? ( $fallback['quote_author'] ?? '' ) ) ),
				'quote_role'      => sanitize_text_field( (string) ( $cs['quote_role'] ?? ( $fallback['quote_role'] ?? '' ) ) ),
			);
		}
	}
	$out['case_studies'] = ! empty( $cases_clean ) ? $cases_clean : $defaults['case_studies'];

	// 13. Client Reviews Page (v3.5.0).
	$rev_bools = array(
		'reviews_hero_enabled',
		'reviews_show_summary_card',
		'reviews_show_stats_strip',
		'reviews_show_featured',
		'reviews_show_filter',
		'reviews_show_platforms',
		'reviews_cta_enabled',
	);
	foreach ( $rev_bools as $rk ) {
		$out[ $rk ] = ! empty( $in[ $rk ] ) ? 1 : 0;
	}

	$rev_texts = array(
		'reviews_hero_eyebrow',
		'reviews_hero_heading',
		'reviews_overall_score',
		'reviews_count_label',
		'reviews_featured_label',
		'reviews_platforms_heading',
		'reviews_cta_eyebrow',
		'reviews_cta_heading',
		'reviews_cta_primary_text',
		'reviews_cta_secondary_text',
	);
	foreach ( $rev_texts as $rt ) {
		$out[ $rt ] = isset( $in[ $rt ] ) ? sanitize_text_field( (string) $in[ $rt ] ) : (string) $defaults[ $rt ];
	}
	$out['reviews_hero_lead']          = isset( $in['reviews_hero_lead'] ) ? sanitize_textarea_field( (string) $in['reviews_hero_lead'] ) : (string) $defaults['reviews_hero_lead'];
	$out['reviews_cta_description']    = isset( $in['reviews_cta_description'] ) ? sanitize_textarea_field( (string) $in['reviews_cta_description'] ) : (string) $defaults['reviews_cta_description'];
	$out['reviews_cta_primary_url']    = isset( $in['reviews_cta_primary_url'] ) ? beyondresad_safe_url( (string) $in['reviews_cta_primary_url'] ) : (string) $defaults['reviews_cta_primary_url'];
	$out['reviews_cta_secondary_url']  = isset( $in['reviews_cta_secondary_url'] ) ? beyondresad_safe_url( (string) $in['reviews_cta_secondary_url'] ) : (string) $defaults['reviews_cta_secondary_url'];

	$rev_stats_clean = array();
	if ( isset( $in['reviews_stats'] ) && is_array( $in['reviews_stats'] ) ) {
		foreach ( array_slice( $in['reviews_stats'], 0, 4 ) as $st ) {
			if ( ! is_array( $st ) ) {
				continue;
			}
			$val = sanitize_text_field( (string) ( $st['value'] ?? '' ) );
			$lbl = sanitize_text_field( (string) ( $st['label'] ?? '' ) );
			if ( '' === $val && '' === $lbl ) {
				continue;
			}
			$rev_stats_clean[] = array(
				'value'  => $val,
				'suffix' => sanitize_text_field( (string) ( $st['suffix'] ?? '' ) ),
				'label'  => $lbl,
			);
		}
	}
	$out['reviews_stats'] = ! empty( $rev_stats_clean ) ? $rev_stats_clean : $defaults['reviews_stats'];

	$rev_plat_clean = array();
	if ( isset( $in['reviews_platforms'] ) && is_array( $in['reviews_platforms'] ) ) {
		foreach ( array_slice( $in['reviews_platforms'], 0, 6 ) as $pi => $pl ) {
			if ( ! is_array( $pl ) ) {
				continue;
			}
			$pname = sanitize_text_field( (string) ( $pl['name'] ?? '' ) );
			if ( '' === $pname ) {
				continue;
			}
			$rev_plat_clean[] = array(
				'id'          => sanitize_key( (string) ( $pl['id'] ?? ( 'rp-' . ( $pi + 1 ) ) ) ),
				'name'        => $pname,
				'rating'      => sanitize_text_field( (string) ( $pl['rating'] ?? '5.0' ) ),
				'count_label' => sanitize_text_field( (string) ( $pl['count_label'] ?? '' ) ),
				'url'         => beyondresad_safe_url( (string) ( $pl['url'] ?? '#contact' ) ),
			);
		}
	}
	$out['reviews_platforms'] = ! empty( $rev_plat_clean ) ? $rev_plat_clean : $defaults['reviews_platforms'];

	$rev_items_clean = array();
	if ( isset( $in['client_reviews'] ) && is_array( $in['client_reviews'] ) ) {
		foreach ( array_slice( $in['client_reviews'], 0, 24 ) as $ri => $rv ) {
			if ( ! is_array( $rv ) ) {
				continue;
			}
			$rname  = sanitize_text_field( (string) ( $rv['name'] ?? '' ) );
			$rquote = sanitize_textarea_field( (string) ( $rv['quote'] ?? '' ) );
			if ( '' === $rname && '' === $rquote ) {
				continue;
			}
			$rrating = min( 5, max( 1, (int) ( $rv['rating'] ?? 5 ) ) );
			$rev_items_clean[] = array(
				'id'              => sanitize_key( (string) ( $rv['id'] ?? ( 'rev-' . ( $ri + 1 ) ) ) ),
				'name'            => '' !== $rname ? $rname : 'Client',
				'role'            => sanitize_text_field( (string) ( $rv['role'] ?? '' ) ),
				'company'         => sanitize_text_field( (string) ( $rv['company'] ?? '' ) ),
				'service'         => sanitize_text_field( (string) ( $rv['service'] ?? 'Technical SEO' ) ),
				'platform'        => sanitize_text_field( (string) ( $rv['platform'] ?? 'Google Business' ) ),
				'date'            => sanitize_text_field( (string) ( $rv['date'] ?? '' ) ),
				'rating'          => $rrating,
				'result_headline' => sanitize_text_field( (string) ( $rv['result_headline'] ?? '' ) ),
				'quote'           => $rquote,
				'case_study_slug' => sanitize_title( (string) ( $rv['case_study_slug'] ?? '' ) ),
				'featured'        => ! empty( $rv['featured'] ) ? 1 : 0,
			);
		}
	}
	$out['client_reviews'] = ! empty( $rev_items_clean ) ? $rev_items_clean : $defaults['client_reviews'];

	return $out;
}

/**
 * Handle secure reset-to-defaults action with nonce + capability verification.
 *
 * @return void
 */
function beyondresad_handle_reset_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized request.', 'beyondresad' ) );
	}
	check_admin_referer( 'beyondresad_reset_nonce' );

	$existing                      = get_option( BEYONDRESAD_OPTION_KEY, array() );
	$rev                           = isset( $existing['settings_revision'] ) ? absint( $existing['settings_revision'] ) + 1 : 2;
	$defaults                      = beyondresad_get_defaults();
	$defaults['settings_revision'] = $rev;
	$defaults['last_updated']      = current_time( 'Y-m-d H:i' );

	update_option( BEYONDRESAD_OPTION_KEY, $defaults );
	wp_safe_redirect( add_query_arg( array( 'page' => 'beyondresad-settings', 'br_reset' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_beyondresad_reset_settings', 'beyondresad_handle_reset_settings' );

/**
 * Render the smart responsive Beyondresad Dashboard with LEFT numbered menu (01-07).
 *
 * @return void
 */
function beyondresad_render_dashboard_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$opt_key   = BEYONDRESAD_OPTION_KEY;
	$defaults  = beyondresad_get_defaults();
	$saved     = get_option( $opt_key, array() );
	$opt       = is_array( $saved ) ? wp_parse_args( $saved, $defaults ) : $defaults;
	$rev       = max( 1, absint( $opt['settings_revision'] ?? 1 ) );
	$updated   = (string) ( $opt['last_updated'] ?? '' );
	$allow     = beyondresad_get_font_allowlists();
	$reset_url = wp_nonce_url(
		admin_url( 'admin-post.php?action=beyondresad_reset_settings' ),
		'beyondresad_reset_nonce'
	);

	$nav_items = array(
		array( 'id' => 'overview', 'num' => '1', 'label' => __( 'Overview', 'beyondresad' ), 'desc' => __( 'Summary & quick links', 'beyondresad' ), 'keywords' => '1 overview summary home status version count' ),
		array( 'id' => 'header', 'num' => '2', 'label' => __( 'Header & Topbar', 'beyondresad' ), 'desc' => __( 'Logo, social icons, nav & CTA', 'beyondresad' ), 'keywords' => '2 header topbar logo phone email address social icon youtube facebook linkedin instagram tiktok nav drawer sticky cta' ),
		array( 'id' => 'footer', 'num' => '3', 'label' => __( 'Footer', 'beyondresad' ), 'desc' => __( 'Columns, legal & social', 'beyondresad' ), 'keywords' => '3 footer links columns legal privacy terms copyright social' ),
		array( 'id' => 'whatsapp', 'num' => '4', 'label' => __( 'WhatsApp Button', 'beyondresad' ), 'desc' => __( 'Number, format & message', 'beyondresad' ), 'keywords' => '4 whatsapp chat number format message position color wa.me' ),
		array( 'id' => 'mobile', 'num' => '5', 'label' => __( 'Mobile Dock', 'beyondresad' ), 'desc' => __( 'Bottom quick actions', 'beyondresad' ), 'keywords' => '5 mobile dock bottom bar buttons icons quick action' ),
		array( 'id' => 'colors', 'num' => '6', 'label' => __( 'All Theme Colors', 'beyondresad' ), 'desc' => __( 'Every surface & gradient', 'beyondresad' ), 'keywords' => '6 colors gradient preset palette radius width background border footer text' ),
		array( 'id' => 'typography', 'num' => '7', 'label' => __( 'Typography & Fonts', 'beyondresad' ), 'desc' => __( 'Families, scale & weight', 'beyondresad' ), 'keywords' => '7 font typography heading body button bengali mono size weight spacing' ),
		array( 'id' => 'home', 'num' => '8', 'label' => __( 'Home Page', 'beyondresad' ), 'desc' => __( '7 sections & 18 templates', 'beyondresad' ), 'keywords' => '8 home front page hero seo aeo geo count stats about skills process reviews faq templates' ),
		array( 'id' => 'about', 'num' => '9', 'label' => __( 'About Page', 'beyondresad' ), 'desc' => __( 'Bio, story, timeline & stack', 'beyondresad' ), 'keywords' => '9 about page risad story biography quote stats values principles timeline career tools stack cta social' ),
		array( 'id' => 'contact', 'num' => '10', 'label' => __( 'Contact Page', 'beyondresad' ), 'desc' => __( 'Direct channels (no form)', 'beyondresad' ), 'keywords' => '10 contact page whatsapp email phone telegram linkedin messenger calendar meeting hours social faq' ),
		array( 'id' => 'blog', 'num' => '11', 'label' => __( 'Blog Page', 'beyondresad' ), 'desc' => __( 'Archive & article reader', 'beyondresad' ), 'keywords' => '11 blog page journal articles posts single reader toc progress bar author box share related cta' ),
		array( 'id' => 'cases', 'num' => '12', 'label' => __( 'Case Studies', 'beyondresad' ), 'desc' => __( 'Proof, metrics & deep-dive', 'beyondresad' ), 'keywords' => '12 case studies proof results metrics before after growth chart seo aeo geo ecommerce saas' ),
		array( 'id' => 'reviews', 'num' => '13', 'label' => __( 'Client Reviews', 'beyondresad' ), 'desc' => __( 'Ratings, stories & platforms', 'beyondresad' ), 'keywords' => '13 client reviews testimonials ratings stars google upwork clutch linkedin featured' ),
	);

	$presets = array(
		array( 'name' => 'Beyondresad Cyan', 's' => '#02B3DF', 'm' => '#0183E5', 'e' => '#0076D6', 'p' => '#02B3DF', 'c' => '#02AEDF', 'a' => '#03CDE1', 'n' => '#071A3D', 'f' => '#071A3D', 'ft' => '#CBD5E1', 'h' => '#152B4A', 'l' => '#0186C4', 'hv' => '#03CDE1', 'bg' => '#F4F8FF', 'sb' => '#EAF4FF', 'bd' => '#DCE8F7', 'bb' => '#02B3DF' ),
		array( 'name' => 'Midnight Sapphire', 's' => '#0EA5E9', 'm' => '#0284C7', 'e' => '#0369A1', 'p' => '#0284C7', 'c' => '#38BDF8', 'a' => '#7DD3FC', 'n' => '#0B1220', 'f' => '#0B1220', 'ft' => '#CBD5E1', 'h' => '#0F172A', 'l' => '#0369A1', 'hv' => '#0EA5E9', 'bg' => '#F5F8FC', 'sb' => '#EBF3FA', 'bd' => '#D8E3F0', 'bb' => '#0284C7' ),
		array( 'name' => 'Royal Cobalt', 's' => '#3B82F6', 'm' => '#2563EB', 'e' => '#1D4ED8', 'p' => '#2563EB', 'c' => '#60A5FA', 'a' => '#38BDF8', 'n' => '#0F172A', 'f' => '#0F172A', 'ft' => '#CBD5E1', 'h' => '#0F172A', 'l' => '#1D4ED8', 'hv' => '#3B82F6', 'bg' => '#F6F8FD', 'sb' => '#EDF2FE', 'bd' => '#D9E2F5', 'bb' => '#2563EB' ),
		array( 'name' => 'Emerald Slate', 's' => '#14B8A6', 'm' => '#0D9488', 'e' => '#0F766E', 'p' => '#0D9488', 'c' => '#2DD4BF', 'a' => '#5EEAD4', 'n' => '#0A1E24', 'f' => '#0A1E24', 'ft' => '#CBD5E1', 'h' => '#0F2A30', 'l' => '#0F766E', 'hv' => '#14B8A6', 'bg' => '#F4FAF9', 'sb' => '#E6F5F3', 'bd' => '#D4E9E6', 'bb' => '#0D9488' ),
	);

	$font_pairings = array(
		array( 'name' => 'Executive Modern', 'desc' => 'Plus Jakarta Sans · DM Sans', 'h' => 'Plus Jakarta Sans', 'b' => 'DM Sans', 'bt' => 'Plus Jakarta Sans', 'bn' => 'Hind Siliguri', 'mo' => 'JetBrains Mono', 'w' => 700, 'tr' => -0.02 ),
		array( 'name' => 'Editorial Prestige', 'desc' => 'Playfair Display · Public Sans', 'h' => 'Playfair Display', 'b' => 'Public Sans', 'bt' => 'Public Sans', 'bn' => 'Tiro Bangla', 'mo' => 'IBM Plex Mono', 'w' => 700, 'tr' => -0.01 ),
		array( 'name' => 'Tech Studio', 'desc' => 'Sora · Manrope', 'h' => 'Sora', 'b' => 'Manrope', 'bt' => 'Sora', 'bn' => 'Anek Bangla', 'mo' => 'Fira Code', 'w' => 600, 'tr' => -0.03 ),
		array( 'name' => 'Crisp Minimal', 'desc' => 'Outfit · Plus Jakarta Sans', 'h' => 'Outfit', 'b' => 'Plus Jakarta Sans', 'bt' => 'Outfit', 'bn' => 'Noto Sans Bengali', 'mo' => 'JetBrains Mono', 'w' => 600, 'tr' => -0.02 ),
	);

	$color_groups = array(
		array(
			'title'  => __( 'Brand & Gradient', 'beyondresad' ),
			'fields' => array(
				'gradient_btn_start' => __( 'Gradient Start', 'beyondresad' ),
				'color_bright'       => __( 'Gradient Middle', 'beyondresad' ),
				'gradient_btn_end'   => __( 'Gradient End', 'beyondresad' ),
				'color_primary'      => __( 'Primary Brand', 'beyondresad' ),
				'color_secondary'    => __( 'Dark Navy / Logo', 'beyondresad' ),
				'color_cyan'         => __( 'Cyan Accent', 'beyondresad' ),
				'color_aqua'         => __( 'Aqua Highlight', 'beyondresad' ),
			),
		),
		array(
			'title'  => __( 'Surfaces & Backgrounds', 'beyondresad' ),
			'fields' => array(
				'color_bg'        => __( 'Page Background', 'beyondresad' ),
				'color_card_bg'   => __( 'Card Surface', 'beyondresad' ),
				'color_soft_blue' => __( 'Soft Tint Surface', 'beyondresad' ),
				'color_header_bg' => __( 'Header Background', 'beyondresad' ),
				'color_footer_bg' => __( 'Footer Background', 'beyondresad' ),
				'color_border'    => __( 'Hairline Border', 'beyondresad' ),
			),
		),
		array(
			'title'  => __( 'Typography & Content', 'beyondresad' ),
			'fields' => array(
				'color_heading'     => __( 'Heading Text', 'beyondresad' ),
				'color_body'        => __( 'Body Text', 'beyondresad' ),
				'color_muted'       => __( 'Muted / Meta Text', 'beyondresad' ),
				'color_footer_text' => __( 'Footer Text & Links', 'beyondresad' ),
			),
		),
		array(
			'title'  => __( 'Buttons, Links & Actions', 'beyondresad' ),
			'fields' => array(
				'color_btn_bg'          => __( 'Button Solid Color', 'beyondresad' ),
				'color_btn_text'        => __( 'Button Text', 'beyondresad' ),
				'color_link'            => __( 'Link Color', 'beyondresad' ),
				'color_hover'           => __( 'Hover Accent', 'beyondresad' ),
				'whatsapp_custom_color' => __( 'WhatsApp Solid', 'beyondresad' ),
			),
		),
	);

	$header_count     = is_array( $opt['header_nav_items'] ?? null ) ? count( $opt['header_nav_items'] ) : 0;
	$col1_count       = is_array( $opt['footer_col1_links'] ?? null ) ? count( $opt['footer_col1_links'] ) : 0;
	$col2_count       = is_array( $opt['footer_col2_links'] ?? null ) ? count( $opt['footer_col2_links'] ) : 0;
	$mobile_items     = is_array( $opt['mobile_bar_items'] ?? null ) ? $opt['mobile_bar_items'] : array();
	$social_platforms = beyondresad_get_social_platforms();
	$social_rows      = beyondresad_get_social_links();
	$social_count     = count( $social_rows );
	$quick_socials    = array( 'youtube', 'facebook', 'linkedin', 'instagram', 'x', 'tiktok', 'telegram', 'github' );
	$wa_digits        = preg_replace( '/[^0-9]/', '', (string) ( $opt['whatsapp'] ?? '' ) );
	$home_stats       = is_array( $opt['home_stats'] ?? null ) ? $opt['home_stats'] : array();
	$home_about_soc   = is_array( $opt['home_about_social_links'] ?? null ) ? $opt['home_about_social_links'] : array();
	$home_skills      = is_array( $opt['home_skills'] ?? null ) ? $opt['home_skills'] : array();
	$home_process     = is_array( $opt['home_process_steps'] ?? null ) ? $opt['home_process_steps'] : array();
	$home_reviews     = is_array( $opt['home_reviews'] ?? null ) ? $opt['home_reviews'] : array();
	$home_faqs        = is_array( $opt['home_faqs'] ?? null ) ? $opt['home_faqs'] : array();
	$home_rev_limit   = max( 1, min( 12, absint( $opt['home_reviews_limit'] ?? 3 ) ) );
	$about_stats      = is_array( $opt['about_stats'] ?? null ) ? $opt['about_stats'] : array();
	$about_values     = is_array( $opt['about_values'] ?? null ) ? $opt['about_values'] : array();
	$about_timeline   = is_array( $opt['about_timeline'] ?? null ) ? $opt['about_timeline'] : array();
	$about_tools      = is_array( $opt['about_tools'] ?? null ) ? $opt['about_tools'] : array();
	$about_social     = is_array( $opt['about_social_links'] ?? null ) ? $opt['about_social_links'] : array();
	$contact_channels = is_array( $opt['contact_channels'] ?? null ) ? $opt['contact_channels'] : array();
	$contact_prep     = is_array( $opt['contact_prep_items'] ?? null ) ? $opt['contact_prep_items'] : array();
	$contact_social   = is_array( $opt['contact_social_links'] ?? null ) ? $opt['contact_social_links'] : array();
	$contact_hours    = is_array( $opt['contact_hours_rows'] ?? null ) ? $opt['contact_hours_rows'] : array();
	$contact_routing  = is_array( $opt['contact_routing_rows'] ?? null ) ? $opt['contact_routing_rows'] : array();
	$contact_faqs     = is_array( $opt['contact_faqs'] ?? null ) ? $opt['contact_faqs'] : array();
	$contact_ic_opts  = beyondresad_get_contact_channel_icons();
	$tpl_catalog      = beyondresad_get_page_templates_catalog();

	$render_switch = function ( $name, $label, $hint = '' ) use ( $opt_key, $opt ) {
		$checked = ! empty( $opt[ $name ] ) ? 'checked' : '';
		echo '<div class="br-switch-row">';
		echo '<div><span class="br-switch-title">' . esc_html( $label ) . '</span>';
		if ( '' !== $hint ) {
			echo '<span class="br-switch-hint">' . esc_html( $hint ) . '</span>';
		}
		echo '</div>';
		echo '<label class="br-switch">';
		echo '<input type="checkbox" name="' . esc_attr( $opt_key . '[' . $name . ']' ) . '" value="1" ' . $checked . ' />';
		echo '<span class="br-switch-track" aria-hidden="true"></span>';
		echo '</label></div>';
	};

	$render_links = function ( $title, $field ) use ( $opt_key, $opt ) {
		$rows = is_array( $opt[ $field ] ?? null ) ? $opt[ $field ] : array();
		echo '<div class="br-repeater-wrap" data-br-repeater="' . esc_attr( $field ) . '">';
		echo '<div class="br-repeater-head"><div><h3>' . esc_html( $title ) . '</h3></div>';
		echo '<button type="button" class="button br-add-link" data-br-add-link="' . esc_attr( $field ) . '">' . esc_html__( '+ Add Link', 'beyondresad' ) . '</button></div>';
		echo '<div class="br-repeater-list" data-br-list="' . esc_attr( $field ) . '">';
		foreach ( $rows as $i => $row ) {
			echo '<div class="br-link-row">';
			echo '<input type="text" name="' . esc_attr( "{$opt_key}[{$field}][{$i}][label]" ) . '" value="' . esc_attr( (string) ( $row['label'] ?? '' ) ) . '" placeholder="Label" />';
			echo '<input type="text" name="' . esc_attr( "{$opt_key}[{$field}][{$i}][url]" ) . '" value="' . esc_attr( (string) ( $row['url'] ?? '#' ) ) . '" placeholder="https://... or #section" />';
			echo '<button type="button" class="button br-remove-row">' . esc_html__( 'Remove', 'beyondresad' ) . '</button>';
			echo '</div>';
		}
		echo '</div></div>';
	};
	?>
	<div class="wrap br-admin-wrap">
		<div class="br-topbar">
			<div class="br-breadcrumb">
				<button type="button" id="br-drawer-open" class="br-menu-trigger" aria-controls="br-left-sidebar" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open dashboard menu', 'beyondresad' ); ?>">
					&#9776;
				</button>
				<strong><?php esc_html_e( 'Beyondresad', 'beyondresad' ); ?></strong>
				<span>/</span>
				<span><?php esc_html_e( 'Dashboard', 'beyondresad' ); ?></span>
				<span>/</span>
				<span id="br-active-crumb" class="br-crumb-active">1. <?php esc_html_e( 'Overview', 'beyondresad' ); ?></span>
			</div>
			<div class="br-topbar-actions">
				<span class="br-meta-inline">v<?php echo esc_html( BEYONDRESAD_VERSION ); ?> · Update #<?php echo esc_html( (string) $rev ); ?><span id="br-dirty-label" hidden> · <?php esc_html_e( 'Unsaved', 'beyondresad' ); ?></span></span>
				<button type="submit" form="br-settings-form" class="br-btn-primary">
					<?php esc_html_e( 'Save Changes', 'beyondresad' ); ?>
				</button>
			</div>
		</div>

		<?php settings_errors(); ?>
		<?php if ( isset( $_GET['br_reset'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings reset to defaults.', 'beyondresad' ); ?></p></div>
		<?php endif; ?>

		<div class="br-mobile-strip" role="tablist">
			<?php foreach ( $nav_items as $idx => $item ) : ?>
				<button type="button" class="br-strip-btn <?php echo 0 === $idx ? 'is-active' : ''; ?>" data-br-tab="<?php echo esc_attr( $item['id'] ); ?>">
					<span><?php echo esc_html( $item['num'] ); ?></span> <?php echo esc_html( $item['label'] ); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<form id="br-settings-form" method="post" action="options.php" class="br-workspace">
			<?php settings_fields( 'beyondresad_settings_group' ); ?>

			<!-- LEFT: Smart Sticky Numbered Menu Sidebar -->
			<div id="br-drawer-backdrop" class="br-drawer-backdrop" aria-hidden="true"></div>
			<aside id="br-left-sidebar" class="br-sidebar" aria-label="<?php esc_attr_e( 'Dashboard menu', 'beyondresad' ); ?>">
				<div class="br-sidebar-brand">
					<div class="br-brand-left">
						<span class="br-brand-mark" aria-hidden="true">B</span>
						<span class="br-brand-text">
							<strong><?php esc_html_e( 'Beyondresad', 'beyondresad' ); ?></strong>
							<small class="br-mono">v<?php echo esc_html( BEYONDRESAD_VERSION ); ?> · <?php printf( esc_html__( 'Update #%d', 'beyondresad' ), (int) $rev ); ?></small>
						</span>
					</div>
					<button type="button" id="br-drawer-close" class="br-drawer-close" aria-label="<?php esc_attr_e( 'Close menu', 'beyondresad' ); ?>">&times;</button>
				</div>

				<div class="br-sidebar-search">
					<input type="search" id="br-menu-filter" placeholder="<?php esc_attr_e( 'Search menu or 6...', 'beyondresad' ); ?>" aria-label="<?php esc_attr_e( 'Filter dashboard menu', 'beyondresad' ); ?>" />
				</div>

				<nav class="br-menu-list" role="tablist">
					<?php foreach ( $nav_items as $idx => $item ) : ?>
						<button
							type="button"
							class="br-menu-item <?php echo 0 === $idx ? 'is-active' : ''; ?>"
							data-br-tab="<?php echo esc_attr( $item['id'] ); ?>"
							data-br-keywords="<?php echo esc_attr( $item['keywords'] . ' ' . strtolower( $item['label'] ) ); ?>"
						>
							<span class="br-menu-left">
								<span class="br-menu-num"><?php echo esc_html( $item['num'] ); ?></span>
								<span class="br-menu-text">
									<strong><?php echo esc_html( $item['label'] ); ?></strong>
									<small><?php echo esc_html( $item['desc'] ); ?></small>
								</span>
							</span>
							<span class="br-menu-arrow" aria-hidden="true">&rarr;</span>
						</button>
						<?php if ( 0 === $idx ) : ?>
							<div class="br-menu-divider" aria-hidden="true"></div>
						<?php endif; ?>
					<?php endforeach; ?>
					<p id="br-menu-empty" class="br-menu-empty" hidden><?php esc_html_e( 'No matching menu items.', 'beyondresad' ); ?></p>
				</nav>

				<div class="br-sidebar-foot">
					<div class="br-foot-status">
						<span id="br-foot-dirty"><?php esc_html_e( 'All changes saved', 'beyondresad' ); ?></span>
						<span class="br-mono"><?php printf( esc_html__( 'Next #%d', 'beyondresad' ), (int) ( $rev + 1 ) ); ?></span>
					</div>
					<button type="submit" class="br-btn-primary br-btn-block">
						<?php esc_html_e( 'Save Changes', 'beyondresad' ); ?>
					</button>
					<div class="br-foot-links">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer" class="br-btn-ghost"><?php esc_html_e( 'Preview', 'beyondresad' ); ?></a>
						<a href="<?php echo esc_url( $reset_url ); ?>" class="br-btn-ghost br-btn-danger" onclick="return confirm('<?php echo esc_js( __( 'Reset all settings to defaults?', 'beyondresad' ) ); ?>');"><?php esc_html_e( 'Reset', 'beyondresad' ); ?></a>
					</div>
				</div>
			</aside>

			<!-- RIGHT: Main Editable Workspace -->
			<main class="br-main">
				<!-- 1. Overview -->
				<section class="br-panel is-active" data-br-panel="overview" data-br-title="1. <?php esc_attr_e( 'Overview', 'beyondresad' ); ?>">
					<div class="br-panel-intro">
						<span class="br-title-badge" aria-hidden="true">1</span>
						<div>
							<p class="br-kicker br-mono"><?php esc_html_e( 'Section 1 of 13', 'beyondresad' ); ?></p>
							<h1><?php esc_html_e( 'Overview', 'beyondresad' ); ?></h1>
							<p>
								<?php esc_html_e( 'Control every color, font, header link, footer column, WhatsApp button, and mobile dock item from the left numbered menu.', 'beyondresad' ); ?>
								<?php if ( '' !== $updated ) : ?>
									· <?php printf( esc_html__( 'Last updated %s', 'beyondresad' ), esc_html( $updated ) ); ?>
								<?php endif; ?>
							</p>
						</div>
					</div>

					<div class="br-metrics">
						<div class="br-metric"><span><?php esc_html_e( 'Theme Version', 'beyondresad' ); ?></span><strong class="br-mono">v<?php echo esc_html( BEYONDRESAD_VERSION ); ?></strong></div>
						<div class="br-metric"><span><?php esc_html_e( 'Update Count', 'beyondresad' ); ?></span><strong class="br-mono br-accent">#<?php echo esc_html( (string) $rev ); ?></strong></div>
						<div class="br-metric"><span><?php esc_html_e( 'Theme Colors', 'beyondresad' ); ?></span><strong class="br-mono">22</strong></div>
						<div class="br-metric"><span><?php esc_html_e( 'Heading Font', 'beyondresad' ); ?></span><strong style="font-size:15px;margin-top:8px;"><?php echo esc_html( $opt['font_heading'] ); ?></strong></div>
					</div>

					<div class="br-card br-card-flush">
						<div class="br-card-head">
							<h2><?php esc_html_e( 'Theme Configuration', 'beyondresad' ); ?></h2>
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer" class="br-text-link"><?php esc_html_e( 'Visit Site →', 'beyondresad' ); ?></a>
						</div>
						<div class="br-table-scroll">
							<table class="br-table">
								<thead>
									<tr>
										<th>#</th>
										<th><?php esc_html_e( 'Section', 'beyondresad' ); ?></th>
										<th><?php esc_html_e( 'Current Setup', 'beyondresad' ); ?></th>
										<th><?php esc_html_e( 'Status', 'beyondresad' ); ?></th>
										<th class="br-right"><?php esc_html_e( 'Action', 'beyondresad' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td class="br-mono br-accent">2</td>
										<td><strong><?php esc_html_e( 'Header & Topbar', 'beyondresad' ); ?></strong></td>
										<td class="br-mono"><?php echo esc_html( $header_count . ' links · ' . $social_count . ' social · ' . $opt['header_height'] . 'px' ); ?></td>
										<td><span class="<?php echo ! empty( $opt['topbar_enabled'] ) ? 'br-state-on' : 'br-state-off'; ?>"><?php echo ! empty( $opt['topbar_enabled'] ) ? esc_html__( 'Topbar on', 'beyondresad' ) : esc_html__( 'Topbar off', 'beyondresad' ); ?></span></td>
										<td class="br-right"><button type="button" class="br-link-btn" data-br-jump="header"><?php esc_html_e( 'Edit →', 'beyondresad' ); ?></button></td>
									</tr>
									<tr>
										<td class="br-mono br-accent">3</td>
										<td><strong><?php esc_html_e( 'Footer', 'beyondresad' ); ?></strong></td>
										<td class="br-mono"><?php echo esc_html( ( $col1_count + $col2_count ) . ' links' ); ?></td>
										<td><span class="br-state-on"><?php esc_html_e( 'Active', 'beyondresad' ); ?></span></td>
										<td class="br-right"><button type="button" class="br-link-btn" data-br-jump="footer"><?php esc_html_e( 'Edit →', 'beyondresad' ); ?></button></td>
									</tr>
									<tr>
										<td class="br-mono br-accent">4</td>
										<td><strong><?php esc_html_e( 'WhatsApp Button', 'beyondresad' ); ?></strong></td>
										<td class="br-mono"><?php echo esc_html( '' !== $wa_digits ? $wa_digits : __( 'Not set', 'beyondresad' ) ); ?></td>
										<td><span class="<?php echo ( ! empty( $opt['whatsapp_enabled'] ) && '' !== $wa_digits ) ? 'br-state-on' : 'br-state-off'; ?>"><?php echo ! empty( $opt['whatsapp_enabled'] ) ? esc_html__( 'Enabled', 'beyondresad' ) : esc_html__( 'Disabled', 'beyondresad' ); ?></span></td>
										<td class="br-right"><button type="button" class="br-link-btn" data-br-jump="whatsapp"><?php esc_html_e( 'Edit →', 'beyondresad' ); ?></button></td>
									</tr>
									<tr>
										<td class="br-mono br-accent">5</td>
										<td><strong><?php esc_html_e( 'Mobile Dock', 'beyondresad' ); ?></strong></td>
										<td class="br-mono"><?php echo esc_html( count( $mobile_items ) . ' buttons' ); ?></td>
										<td><span class="<?php echo ! empty( $opt['mobile_bar_enabled'] ) ? 'br-state-on' : 'br-state-off'; ?>"><?php echo ! empty( $opt['mobile_bar_enabled'] ) ? esc_html__( 'Enabled', 'beyondresad' ) : esc_html__( 'Disabled', 'beyondresad' ); ?></span></td>
										<td class="br-right"><button type="button" class="br-link-btn" data-br-jump="mobile"><?php esc_html_e( 'Edit →', 'beyondresad' ); ?></button></td>
									</tr>
									<tr>
										<td class="br-mono br-accent">6</td>
										<td><strong><?php esc_html_e( 'All Theme Colors', 'beyondresad' ); ?></strong></td>
										<td class="br-mono"><?php echo esc_html( '22 tokens · ' . $opt['gradient_btn_start'] . ' → ' . $opt['gradient_btn_end'] ); ?></td>
										<td><span class="br-state-on"><?php echo esc_html( $opt['container_width'] . 'px' ); ?></span></td>
										<td class="br-right"><button type="button" class="br-link-btn" data-br-jump="colors"><?php esc_html_e( 'Edit →', 'beyondresad' ); ?></button></td>
									</tr>
									<tr>
										<td class="br-mono br-accent">7</td>
										<td><strong><?php esc_html_e( 'Typography & Fonts', 'beyondresad' ); ?></strong></td>
										<td class="br-mono"><?php echo esc_html( $opt['font_heading'] . ' · ' . $opt['font_body'] ); ?></td>
										<td><span class="br-state-on"><?php echo esc_html( $opt['font_size_base'] . 'px' ); ?></span></td>
										<td class="br-right"><button type="button" class="br-link-btn" data-br-jump="typography"><?php esc_html_e( 'Edit →', 'beyondresad' ); ?></button></td>
									</tr>
									<tr>
										<td class="br-mono br-accent">8</td>
										<td><strong><?php esc_html_e( 'Home Page', 'beyondresad' ); ?></strong></td>
										<td class="br-mono"><?php echo esc_html( count( $home_skills ) . ' skills · ' . min( $home_rev_limit, count( $home_reviews ) ) . '/' . count( $home_reviews ) . ' reviews · ' . count( $home_faqs ) . ' FAQs' ); ?></td>
										<td><span class="<?php echo ! empty( $opt['home_hero_enabled'] ) ? 'br-state-on' : 'br-state-off'; ?>"><?php echo esc_html( count( $tpl_catalog ) . ' templates' ); ?></span></td>
										<td class="br-right"><button type="button" class="br-link-btn" data-br-jump="home"><?php esc_html_e( 'Edit →', 'beyondresad' ); ?></button></td>
									</tr>
									<tr>
										<td class="br-mono br-accent">9</td>
										<td><strong><?php esc_html_e( 'About Page', 'beyondresad' ); ?></strong></td>
										<td class="br-mono"><?php echo esc_html( count( $about_values ) . ' principles · ' . count( $about_timeline ) . ' roles · ' . count( $about_tools ) . ' tools' ); ?></td>
										<td><span class="<?php echo ! empty( $opt['about_hero_enabled'] ) ? 'br-state-on' : 'br-state-off'; ?>"><?php echo ! empty( $opt['about_hero_enabled'] ) ? esc_html__( 'Built', 'beyondresad' ) : esc_html__( 'Hidden', 'beyondresad' ); ?></span></td>
										<td class="br-right"><button type="button" class="br-link-btn" data-br-jump="about"><?php esc_html_e( 'Edit →', 'beyondresad' ); ?></button></td>
									</tr>
									<tr>
										<td class="br-mono br-accent">10</td>
										<td><strong><?php esc_html_e( 'Contact Page', 'beyondresad' ); ?></strong></td>
										<td class="br-mono"><?php echo esc_html( count( $contact_channels ) . ' direct channels · ' . count( $contact_social ) . ' socials · No form' ); ?></td>
										<td><span class="<?php echo ! empty( $opt['contact_hero_enabled'] ) ? 'br-state-on' : 'br-state-off'; ?>"><?php echo ! empty( $opt['contact_hero_enabled'] ) ? esc_html__( 'Built', 'beyondresad' ) : esc_html__( 'Hidden', 'beyondresad' ); ?></span></td>
										<td class="br-right"><button type="button" class="br-link-btn" data-br-jump="contact"><?php esc_html_e( 'Edit →', 'beyondresad' ); ?></button></td>
									</tr>
									<tr>
										<td class="br-mono br-accent">11</td>
										<td><strong><?php esc_html_e( 'Blog Page', 'beyondresad' ); ?></strong></td>
										<td class="br-mono"><?php echo esc_html( ( 2 === (int) ( $opt['blog_posts_per_row'] ?? 3 ) ? '2 cols' : '3 cols' ) . ' · Single reader on' ); ?></td>
										<td><span class="<?php echo ! empty( $opt['blog_hero_enabled'] ) ? 'br-state-on' : 'br-state-off'; ?>"><?php echo ! empty( $opt['blog_hero_enabled'] ) ? esc_html__( 'Built', 'beyondresad' ) : esc_html__( 'Hidden', 'beyondresad' ); ?></span></td>
										<td class="br-right"><button type="button" class="br-link-btn" data-br-jump="blog"><?php esc_html_e( 'Edit →', 'beyondresad' ); ?></button></td>
									</tr>
									<tr>
										<td class="br-mono br-accent">12</td>
										<td><strong><?php esc_html_e( 'Case Studies', 'beyondresad' ); ?></strong></td>
										<td class="br-mono"><?php echo esc_html( count( is_array( $opt['case_studies'] ?? null ) ? $opt['case_studies'] : array() ) . ' studies · Deep-dive on' ); ?></td>
										<td><span class="<?php echo ! empty( $opt['cases_hero_enabled'] ) ? 'br-state-on' : 'br-state-off'; ?>"><?php echo ! empty( $opt['cases_hero_enabled'] ) ? esc_html__( 'Built', 'beyondresad' ) : esc_html__( 'Hidden', 'beyondresad' ); ?></span></td>
										<td class="br-right"><button type="button" class="br-link-btn" data-br-jump="cases"><?php esc_html_e( 'Edit →', 'beyondresad' ); ?></button></td>
									</tr>
									<tr>
										<td class="br-mono br-accent">13</td>
										<td><strong><?php esc_html_e( 'Client Reviews', 'beyondresad' ); ?></strong></td>
										<td class="br-mono"><?php echo esc_html( count( is_array( $opt['client_reviews'] ?? null ) ? $opt['client_reviews'] : array() ) . ' reviews · ' . (string) ( $opt['reviews_overall_score'] ?? '4.9' ) . '/5' ); ?></td>
										<td><span class="<?php echo ! empty( $opt['reviews_hero_enabled'] ) ? 'br-state-on' : 'br-state-off'; ?>"><?php echo ! empty( $opt['reviews_hero_enabled'] ) ? esc_html__( 'Built', 'beyondresad' ) : esc_html__( 'Hidden', 'beyondresad' ); ?></span></td>
										<td class="br-right"><button type="button" class="br-link-btn" data-br-jump="reviews"><?php esc_html_e( 'Edit →', 'beyondresad' ); ?></button></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
					<div class="br-step-nav">
						<span></span>
						<button type="button" class="br-btn-ghost" data-br-jump="header"><?php esc_html_e( '2. Header & Topbar →', 'beyondresad' ); ?></button>
					</div>
				</section>

				<!-- 2. Header & Topbar -->
				<section class="br-panel" data-br-panel="header" data-br-title="2. <?php esc_attr_e( 'Header & Topbar', 'beyondresad' ); ?>">
					<div class="br-panel-intro">
						<span class="br-title-badge" aria-hidden="true">2</span>
						<div>
							<p class="br-kicker br-mono"><?php esc_html_e( 'Section 2 of 13', 'beyondresad' ); ?></p>
							<h1><?php esc_html_e( 'Header & Topbar', 'beyondresad' ); ?></h1>
							<p><?php esc_html_e( 'Manage logo, topbar contact info, navigation links, CTA button, and left mobile drawer.', 'beyondresad' ); ?></p>
						</div>
					</div>
					<div class="br-card">
						<h2><?php esc_html_e( 'Header Logo & Brand', 'beyondresad' ); ?></h2>
						<div class="br-grid-2">
							<label class="br-field"><span><?php esc_html_e( 'Site Title (fallback when no logo image)', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[site_title]" value="<?php echo esc_attr( $opt['site_title'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Logo Height (24–64px)', 'beyondresad' ); ?></span><input type="number" min="24" max="64" name="<?php echo esc_attr( $opt_key ); ?>[logo_height]" value="<?php echo esc_attr( (string) ( $opt['logo_height'] ?? 36 ) ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Header Logo URL (https://... — overrides WP Customizer logo)', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[logo_url]" value="<?php echo esc_attr( $opt['logo_url'] ); ?>" placeholder="https://example.com/logo.png" /></label>
						</div>
						<p class="br-social-desc" style="margin:10px 0 0;">
							<?php esc_html_e( 'Or upload directly using WordPress:', 'beyondresad' ); ?>
							<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[control]=custom_logo' ) ); ?>" class="br-text-link"><?php esc_html_e( 'Open Site Identity Logo Uploader →', 'beyondresad' ); ?></a>
						</p>
					</div>
					<div class="br-card">
						<h2><?php esc_html_e( 'Header Action Button (Book a Call)', 'beyondresad' ); ?></h2>
						<div class="br-grid-2">
							<label class="br-field"><span><?php esc_html_e( 'Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[header_cta_text]" value="<?php echo esc_attr( $opt['header_cta_text'] ); ?>" placeholder="Book a Call" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Button Click Link / URL', 'beyondresad' ); ?></span><input type="text" id="br-header-cta-url" name="<?php echo esc_attr( $opt_key ); ?>[header_cta_url]" value="<?php echo esc_attr( $opt['header_cta_url'] ); ?>" placeholder="https://calendly.com/... or #contact" /></label>
						</div>
						<div class="br-social-quick" style="margin:12px 0 6px;">
							<span class="br-social-quick-label"><?php esc_html_e( 'Quick link:', 'beyondresad' ); ?></span>
							<button type="button" class="br-quick-social-btn" data-br-cta-preset="#contact"><?php esc_html_e( 'Contact Section', 'beyondresad' ); ?></button>
							<button type="button" class="br-quick-social-btn" data-br-cta-preset="#audit"><?php esc_html_e( 'Audit Section', 'beyondresad' ); ?></button>
							<button type="button" class="br-quick-social-btn" data-br-cta-preset="<?php echo esc_attr( beyondresad_get_whatsapp_url() ?: 'https://wa.me/8801712345678' ); ?>"><?php esc_html_e( 'WhatsApp', 'beyondresad' ); ?></button>
							<button type="button" class="br-quick-social-btn" data-br-cta-preset="<?php echo esc_attr( 'mailto:' . (string) $opt['email'] ); ?>"><?php esc_html_e( 'Email', 'beyondresad' ); ?></button>
							<button type="button" class="br-quick-social-btn" data-br-cta-preset="<?php echo esc_attr( 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $opt['phone'] ) ); ?>"><?php esc_html_e( 'Call Phone', 'beyondresad' ); ?></button>
							<button type="button" class="br-quick-social-btn" data-br-cta-preset="https://calendly.com/">Calendly</button>
						</div>
						<div class="br-switches">
							<?php
							$render_switch( 'header_show_cta', __( 'Show Button in Header', 'beyondresad' ) );
							$render_switch( 'header_cta_show_mobile', __( 'Show Button on Mobile Header', 'beyondresad' ), __( 'Keep a compact button next to the menu icon on phones.', 'beyondresad' ) );
							$render_switch( 'header_cta_new_tab', __( 'Open Link in New Tab', 'beyondresad' ), __( 'Recommended for external booking pages like Calendly or WhatsApp.', 'beyondresad' ) );
							?>
						</div>
					</div>
					<div class="br-card">
						<h2><?php esc_html_e( 'Topbar Contact & Device Visibility', 'beyondresad' ); ?></h2>
						<p class="br-social-desc"><?php esc_html_e( 'Control Desktop and Mobile visibility separately for every Topbar item. If all items on a device are off, the bar hides automatically on that device.', 'beyondresad' ); ?></p>
						<div class="br-grid-2">
							<label class="br-field"><span><?php esc_html_e( 'Phone Number', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[phone]" value="<?php echo esc_attr( $opt['phone'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Email Address', 'beyondresad' ); ?></span><input type="email" name="<?php echo esc_attr( $opt_key ); ?>[email]" value="<?php echo esc_attr( $opt['email'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Office Address / Tagline', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[office_address]" value="<?php echo esc_attr( $opt['office_address'] ); ?>" /></label>
						</div>
						<div class="br-switches">
							<?php
							$render_switch( 'topbar_enabled', __( 'Enable Gradient Topbar', 'beyondresad' ), __( 'Master switch for the colored strip above the header.', 'beyondresad' ) );
							$render_switch( 'header_sticky', __( 'Sticky Header on Scroll', 'beyondresad' ) );
							?>
						</div>
						<div class="br-vis-matrix" role="table" aria-label="<?php esc_attr_e( 'Topbar Desktop and Mobile visibility', 'beyondresad' ); ?>">
							<div class="br-vis-head" role="row">
								<span role="columnheader"><?php esc_html_e( 'Topbar Item', 'beyondresad' ); ?></span>
								<span role="columnheader" class="br-vis-col"><?php esc_html_e( 'Desktop', 'beyondresad' ); ?></span>
								<span role="columnheader" class="br-vis-col"><?php esc_html_e( 'Mobile', 'beyondresad' ); ?></span>
							</div>
							<?php
							$topbar_matrix = array(
								array(
									'label' => __( 'Phone', 'beyondresad' ),
									'desc'  => __( 'Clickable tel: number', 'beyondresad' ),
									'd_key' => 'topbar_show_phone_desktop',
									'm_key' => 'topbar_show_phone_mobile',
								),
								array(
									'label' => __( 'Email', 'beyondresad' ),
									'desc'  => __( 'Clickable mailto: address', 'beyondresad' ),
									'd_key' => 'topbar_show_email_desktop',
									'm_key' => 'topbar_show_email_mobile',
								),
								array(
									'label' => __( 'Address', 'beyondresad' ),
									'desc'  => __( 'Location or tagline text', 'beyondresad' ),
									'd_key' => 'topbar_show_address_desktop',
									'm_key' => 'topbar_show_address_mobile',
								),
								array(
									'label' => __( 'Social Icons', 'beyondresad' ),
									'desc'  => __( 'Solid brand icons list', 'beyondresad' ),
									'd_key' => 'topbar_show_social_desktop',
									'm_key' => 'topbar_show_social_mobile',
								),
							);
							foreach ( $topbar_matrix as $tb_row ) :
								$d_on = ! empty( beyondresad_get_option( $tb_row['d_key'] ) );
								$m_on = ! empty( beyondresad_get_option( $tb_row['m_key'] ) );
								?>
								<div class="br-vis-row" role="row">
									<div role="cell" class="br-vis-info">
										<strong><?php echo esc_html( $tb_row['label'] ); ?></strong>
										<small><?php echo esc_html( $tb_row['desc'] ); ?></small>
									</div>
									<div role="cell" class="br-vis-col">
										<label class="br-switch" aria-label="<?php echo esc_attr( sprintf( __( 'Show %s on Desktop', 'beyondresad' ), $tb_row['label'] ) ); ?>">
											<input type="checkbox" name="<?php echo esc_attr( $opt_key ); ?>[<?php echo esc_attr( $tb_row['d_key'] ); ?>]" value="1" <?php checked( $d_on ); ?> />
											<span class="br-switch-track"></span>
										</label>
									</div>
									<div role="cell" class="br-vis-col">
										<label class="br-switch" aria-label="<?php echo esc_attr( sprintf( __( 'Show %s on Mobile', 'beyondresad' ), $tb_row['label'] ) ); ?>">
											<input type="checkbox" name="<?php echo esc_attr( $opt_key ); ?>[<?php echo esc_attr( $tb_row['m_key'] ); ?>]" value="1" <?php checked( $m_on ); ?> />
											<span class="br-switch-track"></span>
										</label>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="br-card">
						<div class="br-card-head">
							<h2><?php esc_html_e( 'Topbar Social Media Icons (Solid)', 'beyondresad' ); ?></h2>
							<button type="button" id="br-add-social" class="button button-secondary"><?php esc_html_e( '+ Add Social Icon', 'beyondresad' ); ?></button>
						</div>
						<p class="br-social-desc"><?php esc_html_e( 'Add, reorder, or remove solid filled social icons (up to 12). These icons appear in both Header Topbar and Footer automatically.', 'beyondresad' ); ?></p>
						<div class="br-social-preview" id="br-social-preview" aria-label="<?php esc_attr_e( 'Live topbar social icons preview', 'beyondresad' ); ?>">
							<span class="br-social-preview-label"><?php esc_html_e( 'Topbar Live Preview', 'beyondresad' ); ?></span>
							<div class="br-social-preview-icons" id="br-social-preview-icons">
								<?php foreach ( $social_rows as $sr ) : ?>
									<span class="br-social-preview-chip" title="<?php echo esc_attr( $sr['label'] ); ?>">
										<?php echo beyondresad_social_icon( $sr['platform'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</span>
								<?php endforeach; ?>
								<?php if ( empty( $social_rows ) ) : ?>
									<span class="br-social-preview-empty"><?php esc_html_e( 'No social icons added yet', 'beyondresad' ); ?></span>
								<?php endif; ?>
							</div>
						</div>
						<div class="br-social-quick">
							<span class="br-social-quick-label"><?php esc_html_e( 'Quick add:', 'beyondresad' ); ?></span>
							<?php foreach ( $quick_socials as $qp ) : ?>
								<button type="button" class="br-quick-social-btn" data-br-quick-social="<?php echo esc_attr( $qp ); ?>">
									<?php echo beyondresad_social_icon( $qp ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( $social_platforms[ $qp ] ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
						<div id="br-social-list" class="br-social-list">
							<?php foreach ( $social_rows as $si => $sr ) : ?>
								<div class="br-social-row" data-br-social-row>
									<span class="br-social-badge" data-br-social-badge aria-hidden="true">
										<?php echo beyondresad_social_icon( $sr['platform'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</span>
									<select name="<?php echo esc_attr( "{$opt_key}[social_links][{$si}][platform]" ); ?>" data-br-social-platform aria-label="<?php esc_attr_e( 'Social platform', 'beyondresad' ); ?>">
										<?php foreach ( $social_platforms as $pkey => $plabel ) : ?>
											<option value="<?php echo esc_attr( $pkey ); ?>" <?php selected( $sr['platform'], $pkey ); ?>><?php echo esc_html( $plabel ); ?></option>
										<?php endforeach; ?>
									</select>
									<input type="hidden" name="<?php echo esc_attr( "{$opt_key}[social_links][{$si}][label]" ); ?>" value="<?php echo esc_attr( $sr['label'] ); ?>" data-br-social-label />
									<input type="url" name="<?php echo esc_attr( "{$opt_key}[social_links][{$si}][url]" ); ?>" value="<?php echo esc_attr( $sr['url'] ); ?>" placeholder="https://..." data-br-social-url aria-label="<?php esc_attr_e( 'Profile URL', 'beyondresad' ); ?>" />
									<div class="br-social-actions">
										<button type="button" class="button br-social-up" aria-label="<?php esc_attr_e( 'Move up', 'beyondresad' ); ?>" title="<?php esc_attr_e( 'Move up', 'beyondresad' ); ?>">&uarr;</button>
										<button type="button" class="button br-social-down" aria-label="<?php esc_attr_e( 'Move down', 'beyondresad' ); ?>" title="<?php esc_attr_e( 'Move down', 'beyondresad' ); ?>">&darr;</button>
										<button type="button" class="button br-remove-social" aria-label="<?php esc_attr_e( 'Remove', 'beyondresad' ); ?>"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
						<p id="br-social-empty" class="br-social-empty" <?php echo ! empty( $social_rows ) ? 'hidden' : ''; ?>><?php esc_html_e( 'Click any quick-add button above or "+ Add Social Icon" to add your profiles.', 'beyondresad' ); ?></p>
					</div>
					<div class="br-card">
						<h2><?php esc_html_e( 'Navigation Links, Height & Left Drawer', 'beyondresad' ); ?></h2>
						<div class="br-grid-2">
							<label class="br-field"><span><?php esc_html_e( 'Header Height (px)', 'beyondresad' ); ?></span><input type="number" min="56" max="110" name="<?php echo esc_attr( $opt_key ); ?>[header_height]" value="<?php echo esc_attr( (string) $opt['header_height'] ); ?>" /></label>
						</div>
						<?php $render_links( __( 'Fallback Header Links (when no WP Menu is assigned)', 'beyondresad' ), 'header_nav_items' ); ?>
						<div class="br-divider"></div>
						<div class="br-grid-3">
							<label class="br-field"><span><?php esc_html_e( 'Drawer Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[drawer_subtitle]" value="<?php echo esc_attr( $opt['drawer_subtitle'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Drawer CTA Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[drawer_cta_text]" value="<?php echo esc_attr( $opt['drawer_cta_text'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Drawer CTA URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[drawer_cta_url]" value="<?php echo esc_attr( $opt['drawer_cta_url'] ); ?>" /></label>
						</div>
						<div class="br-switches">
							<?php $render_switch( 'drawer_show_contact', __( 'Show Direct Contact inside Left Drawer', 'beyondresad' ) ); ?>
						</div>
					</div>
					<div class="br-step-nav">
						<button type="button" class="br-btn-ghost" data-br-jump="overview"><?php esc_html_e( '← 1. Overview', 'beyondresad' ); ?></button>
						<button type="button" class="br-btn-ghost" data-br-jump="footer"><?php esc_html_e( '3. Footer →', 'beyondresad' ); ?></button>
					</div>
				</section>

				<!-- 3. Footer -->
				<section class="br-panel" data-br-panel="footer" data-br-title="3. <?php esc_attr_e( 'Footer', 'beyondresad' ); ?>">
					<div class="br-panel-intro">
						<span class="br-title-badge" aria-hidden="true">3</span>
						<div>
							<p class="br-kicker br-mono"><?php esc_html_e( 'Section 3 of 13', 'beyondresad' ); ?></p>
							<h1><?php esc_html_e( 'Footer', 'beyondresad' ); ?></h1>
							<p><?php esc_html_e( 'Edit every footer section: Footer Logo, description, social icons, both link columns, Direct Contact info, copyright, and legal links.', 'beyondresad' ); ?></p>
						</div>
					</div>
					<div class="br-card">
						<h2><?php esc_html_e( '1. Brand, Footer Logo & Social Icons', 'beyondresad' ); ?></h2>
						<div class="br-grid-2">
							<label class="br-field"><span><?php esc_html_e( 'Footer Brand Title (fallback if no logo)', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[footer_brand_title]" value="<?php echo esc_attr( (string) ( $opt['footer_brand_title'] ?? '' ) ); ?>" placeholder="<?php echo esc_attr( (string) $opt['site_title'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Footer Logo Height (24–80px)', 'beyondresad' ); ?></span><input type="number" min="24" max="80" name="<?php echo esc_attr( $opt_key ); ?>[footer_logo_height]" value="<?php echo esc_attr( (string) ( $opt['footer_logo_height'] ?? 36 ) ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Footer Logo URL (https://...)', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[footer_logo_url]" value="<?php echo esc_attr( (string) ( $opt['footer_logo_url'] ?? '' ) ); ?>" placeholder="https://example.com/footer-logo.png" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Description Below Logo', 'beyondresad' ); ?></span><textarea rows="3" name="<?php echo esc_attr( $opt_key ); ?>[footer_description]"><?php echo esc_textarea( $opt['footer_description'] ); ?></textarea></label>
						</div>
						<p class="br-social-desc" style="margin:10px 0 0;">
							<?php esc_html_e( 'Tip: Upload your footer logo via Media → Add New, then copy & paste the File URL above.', 'beyondresad' ); ?>
							<a href="<?php echo esc_url( admin_url( 'upload.php' ) ); ?>" class="br-text-link"><?php esc_html_e( 'Open Media Library →', 'beyondresad' ); ?></a>
						</p>
						<div class="br-switches">
							<?php $render_switch( 'footer_logo_invert', __( 'Invert Footer Logo to White', 'beyondresad' ), __( 'Turn dark transparent logos crisp white on dark footer backgrounds.', 'beyondresad' ) ); ?>
							<?php $render_switch( 'footer_show_social', __( 'Show Social Media Icons Below Description', 'beyondresad' ), sprintf( __( 'Synced with 2. Header & Topbar (%d active icons).', 'beyondresad' ), (int) $social_count ) ); ?>
						</div>
						<div style="margin-top:10px;">
							<button type="button" class="br-link-btn" data-br-jump="header"><?php esc_html_e( 'Manage Social Icons in 2. Header & Topbar →', 'beyondresad' ); ?></button>
						</div>
					</div>
					<div class="br-card">
						<h2><?php esc_html_e( '2. Column 2 (Links)', 'beyondresad' ); ?></h2>
						<div class="br-switches">
							<?php $render_switch( 'footer_show_col1', __( 'Show Column 2 in Footer', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field br-full"><span><?php esc_html_e( 'Column 2 Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[footer_col1_title]" value="<?php echo esc_attr( $opt['footer_col1_title'] ); ?>" /></label>
						</div>
						<?php $render_links( __( 'Column 2 Links', 'beyondresad' ), 'footer_col1_links' ); ?>
					</div>
					<div class="br-card">
						<h2><?php esc_html_e( '3. Column 3 (Links)', 'beyondresad' ); ?></h2>
						<div class="br-switches">
							<?php $render_switch( 'footer_show_col2', __( 'Show Column 3 in Footer', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field br-full"><span><?php esc_html_e( 'Column 3 Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[footer_col2_title]" value="<?php echo esc_attr( $opt['footer_col2_title'] ); ?>" /></label>
						</div>
						<?php $render_links( __( 'Column 3 Links', 'beyondresad' ), 'footer_col2_links' ); ?>
					</div>
					<div class="br-card">
						<h2><?php esc_html_e( '4. Column 4 (Direct Contact)', 'beyondresad' ); ?></h2>
						<div class="br-switches">
							<?php $render_switch( 'footer_show_contact', __( 'Show Direct Contact Column', 'beyondresad' ), __( 'Leave Email, Phone, or Address empty to reuse Header Topbar contact info.', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field"><span><?php esc_html_e( 'Column Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[footer_contact_title]" value="<?php echo esc_attr( (string) ( $opt['footer_contact_title'] ?? 'Direct Contact' ) ); ?>" placeholder="Direct Contact" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Email Override', 'beyondresad' ); ?></span><input type="email" name="<?php echo esc_attr( $opt_key ); ?>[footer_contact_email]" value="<?php echo esc_attr( (string) ( $opt['footer_contact_email'] ?? '' ) ); ?>" placeholder="<?php echo esc_attr( (string) $opt['email'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Phone Override', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[footer_contact_phone]" value="<?php echo esc_attr( (string) ( $opt['footer_contact_phone'] ?? '' ) ); ?>" placeholder="<?php echo esc_attr( (string) $opt['phone'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Office Address Override', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[footer_contact_address]" value="<?php echo esc_attr( (string) ( $opt['footer_contact_address'] ?? '' ) ); ?>" placeholder="<?php echo esc_attr( (string) $opt['office_address'] ); ?>" /></label>
						</div>
					</div>
					<div class="br-card">
						<h2><?php esc_html_e( '5. Bottom Bar, Copyright & Legal Links', 'beyondresad' ); ?></h2>
						<div class="br-switches">
							<?php $render_switch( 'footer_show_bottom', __( 'Show Bottom Legal & Copyright Bar', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field br-full"><span><?php esc_html_e( 'Copyright Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[copyright_text]" value="<?php echo esc_attr( $opt['copyright_text'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Privacy Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[footer_privacy_label]" value="<?php echo esc_attr( $opt['footer_privacy_label'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Privacy URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[footer_privacy_url]" value="<?php echo esc_attr( $opt['footer_privacy_url'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Terms Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[footer_terms_label]" value="<?php echo esc_attr( $opt['footer_terms_label'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Terms URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[footer_terms_url]" value="<?php echo esc_attr( $opt['footer_terms_url'] ); ?>" /></label>
						</div>
					</div>
					<div class="br-step-nav">
						<button type="button" class="br-btn-ghost" data-br-jump="header"><?php esc_html_e( '← 2. Header & Topbar', 'beyondresad' ); ?></button>
						<button type="button" class="br-btn-ghost" data-br-jump="whatsapp"><?php esc_html_e( '4. WhatsApp Button →', 'beyondresad' ); ?></button>
					</div>
				</section>

				<!-- 4. WhatsApp Button -->
				<section class="br-panel" data-br-panel="whatsapp" data-br-title="4. <?php esc_attr_e( 'WhatsApp Button', 'beyondresad' ); ?>">
					<div class="br-panel-intro">
						<span class="br-title-badge" aria-hidden="true">4</span>
						<div>
							<p class="br-kicker br-mono"><?php esc_html_e( 'Section 4 of 13', 'beyondresad' ); ?></p>
							<h1><?php esc_html_e( 'WhatsApp Button', 'beyondresad' ); ?></h1>
							<p><?php esc_html_e( 'Configure your floating Chat on WhatsApp button with your international number.', 'beyondresad' ); ?></p>
						</div>
					</div>
					<div class="br-card">
						<div class="br-switches">
							<?php $render_switch( 'whatsapp_enabled', __( 'Enable Floating WhatsApp Button', 'beyondresad' ), __( 'Master switch to show or hide the floating chat button.', 'beyondresad' ) ); ?>
						</div>
						<div class="br-vis-matrix" role="table" aria-label="<?php esc_attr_e( 'WhatsApp Button Desktop and Mobile visibility', 'beyondresad' ); ?>">
							<div class="br-vis-head" role="row">
								<span role="columnheader"><?php esc_html_e( 'Show on Device', 'beyondresad' ); ?></span>
								<span role="columnheader" class="br-vis-col"><?php esc_html_e( 'Desktop', 'beyondresad' ); ?></span>
								<span role="columnheader" class="br-vis-col"><?php esc_html_e( 'Mobile', 'beyondresad' ); ?></span>
							</div>
							<div class="br-vis-row" role="row">
								<div role="cell" class="br-vis-info">
									<strong><?php esc_html_e( 'WhatsApp Button', 'beyondresad' ); ?></strong>
									<small><?php esc_html_e( 'Toggle Desktop and Mobile independently', 'beyondresad' ); ?></small>
								</div>
								<div role="cell" class="br-vis-col">
									<label class="br-switch" aria-label="<?php esc_attr_e( 'Enable WhatsApp Button on Desktop', 'beyondresad' ); ?>">
										<input type="checkbox" name="<?php echo esc_attr( $opt_key ); ?>[whatsapp_show_desktop]" value="1" <?php checked( ! empty( $opt['whatsapp_show_desktop'] ) ); ?> />
										<span class="br-switch-track"></span>
									</label>
								</div>
								<div role="cell" class="br-vis-col">
									<label class="br-switch" aria-label="<?php esc_attr_e( 'Enable WhatsApp Button on Mobile', 'beyondresad' ); ?>">
										<input type="checkbox" name="<?php echo esc_attr( $opt_key ); ?>[whatsapp_show_mobile]" value="1" <?php checked( ! empty( $opt['whatsapp_show_mobile'] ) ); ?> />
										<span class="br-switch-track"></span>
									</label>
								</div>
							</div>
						</div>
						<div class="br-grid-2" style="margin-top:16px;">
							<label class="br-field br-full">
								<span><?php esc_html_e( 'WhatsApp Number (Country Code + Number)', 'beyondresad' ); ?></span>
								<input type="text" id="br-wa-number" name="<?php echo esc_attr( $opt_key ); ?>[whatsapp]" value="<?php echo esc_attr( $opt['whatsapp'] ); ?>" placeholder="8801712345678" />
							</label>
							<p id="br-wa-warning" class="br-warning br-full" hidden></p>
							<div class="br-wa-guide br-full">
								<strong><?php esc_html_e( 'Format guide:', 'beyondresad' ); ?></strong>
								Bangladesh: <code>8801712345678</code> · USA: <code>13025550194</code> · UK: <code>447911123456</code>
								<div class="br-wa-hint"><?php esc_html_e( 'Digits only · No leading 0, +, spaces, or dashes.', 'beyondresad' ); ?></div>
								<div class="br-wa-live">
									<span id="br-wa-preview-url" class="br-wa-url"><?php echo esc_html( beyondresad_get_whatsapp_url() ); ?></span>
									<button type="button" id="br-wa-copy" class="button button-small"><?php esc_html_e( 'Copy link', 'beyondresad' ); ?></button>
								</div>
							</div>
							<label class="br-field"><span><?php esc_html_e( 'Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[whatsapp_text]" value="<?php echo esc_attr( $opt['whatsapp_text'] ); ?>" /></label>
							<label class="br-field">
								<span><?php esc_html_e( 'Button Position', 'beyondresad' ); ?></span>
								<select name="<?php echo esc_attr( $opt_key ); ?>[whatsapp_position]">
									<option value="right" <?php selected( $opt['whatsapp_position'], 'right' ); ?>><?php esc_html_e( 'Bottom Right', 'beyondresad' ); ?></option>
									<option value="left" <?php selected( $opt['whatsapp_position'], 'left' ); ?>><?php esc_html_e( 'Bottom Left', 'beyondresad' ); ?></option>
								</select>
							</label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Pre-filled Greeting Message (optional)', 'beyondresad' ); ?></span><input type="text" id="br-wa-message" name="<?php echo esc_attr( $opt_key ); ?>[whatsapp_message]" value="<?php echo esc_attr( $opt['whatsapp_message'] ); ?>" /></label>
						</div>
						<div class="br-switches" style="margin-top:12px;">
							<?php
							$render_switch( 'whatsapp_show_mobile_text', __( 'Show Label Text on Mobile', 'beyondresad' ) );
							$render_switch( 'whatsapp_use_gradient', __( 'Use Theme Gradient Color', 'beyondresad' ) );
							?>
						</div>
					</div>
					<div class="br-step-nav">
						<button type="button" class="br-btn-ghost" data-br-jump="footer"><?php esc_html_e( '← 3. Footer', 'beyondresad' ); ?></button>
						<button type="button" class="br-btn-ghost" data-br-jump="mobile"><?php esc_html_e( '5. Mobile Dock →', 'beyondresad' ); ?></button>
					</div>
				</section>

				<!-- 5. Mobile Bottom Dock -->
				<section class="br-panel" data-br-panel="mobile" data-br-title="5. <?php esc_attr_e( 'Mobile Dock', 'beyondresad' ); ?>">
					<div class="br-panel-intro">
						<span class="br-title-badge" aria-hidden="true">5</span>
						<div>
							<p class="br-kicker br-mono"><?php esc_html_e( 'Section 5 of 13', 'beyondresad' ); ?></p>
							<h1><?php esc_html_e( 'Mobile Dock', 'beyondresad' ); ?></h1>
							<p><?php esc_html_e( 'Add, edit, or remove quick-action buttons shown on mobile screens.', 'beyondresad' ); ?></p>
						</div>
					</div>
					<div class="br-card">
						<div class="br-card-head">
							<h2><?php esc_html_e( 'Dock Items', 'beyondresad' ); ?></h2>
							<button type="button" class="button button-secondary" id="br-add-mobile-item"><?php esc_html_e( '+ Add Button', 'beyondresad' ); ?></button>
						</div>
						<div class="br-switches">
							<?php $render_switch( 'mobile_bar_enabled', __( 'Enable Floating Mobile Bottom Dock', 'beyondresad' ) ); ?>
						</div>
						<div id="br-mobile-list" class="br-mobile-list">
							<?php
							$icon_choices = array( 'home', 'briefcase', 'search', 'phone', 'whatsapp', 'mail', 'chart', 'star', 'menu' );
							$target_list  = array( 'home', 'services', 'audit', 'contact', 'whatsapp', 'phone', 'menu' );
							foreach ( $mobile_items as $i => $m ) :
								$m_mode = ( ( $m['link_mode'] ?? 'auto' ) === 'custom' ) ? 'custom' : 'auto';
								$m_lbl  = (string) ( $m['label'] ?? '' );
								?>
								<div class="br-mobile-row" data-br-mobile-row>
									<div class="br-mobile-head">
										<div class="br-mobile-title-wrap">
											<span class="br-mobile-num" data-br-mobile-num><?php echo esc_html( (string) ( $i + 1 ) ); ?></span>
											<strong class="br-mobile-title" data-br-mobile-title><?php echo esc_html( '' !== $m_lbl ? $m_lbl : __( 'Dock Item', 'beyondresad' ) ); ?></strong>
										</div>
										<div class="br-mobile-actions">
											<label class="br-check-pill">
												<input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[mobile_bar_items][{$i}][highlight]" ); ?>" value="1" <?php checked( ! empty( $m['highlight'] ) ); ?> />
												<span><?php esc_html_e( 'Default Active', 'beyondresad' ); ?></span>
											</label>
											<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
										</div>
									</div>
									<div class="br-mobile-grid">
										<label class="br-field">
											<span><?php esc_html_e( 'Label', 'beyondresad' ); ?></span>
											<input type="text" data-br-mobile-label name="<?php echo esc_attr( "{$opt_key}[mobile_bar_items][{$i}][label]" ); ?>" value="<?php echo esc_attr( $m_lbl ); ?>" placeholder="<?php esc_attr_e( 'e.g. Home', 'beyondresad' ); ?>" />
										</label>
										<label class="br-field">
											<span><?php esc_html_e( 'Icon', 'beyondresad' ); ?></span>
											<select name="<?php echo esc_attr( "{$opt_key}[mobile_bar_items][{$i}][icon]" ); ?>">
												<?php foreach ( $icon_choices as $ic ) : ?>
													<option value="<?php echo esc_attr( $ic ); ?>" <?php selected( $m['icon'] ?? 'home', $ic ); ?>><?php echo esc_html( ucfirst( $ic ) ); ?></option>
												<?php endforeach; ?>
											</select>
										</label>
										<label class="br-field">
											<span><?php esc_html_e( 'Link Mode', 'beyondresad' ); ?></span>
											<select data-br-mobile-mode name="<?php echo esc_attr( "{$opt_key}[mobile_bar_items][{$i}][link_mode]" ); ?>">
												<option value="auto" <?php selected( $m_mode, 'auto' ); ?>><?php esc_html_e( 'Auto', 'beyondresad' ); ?></option>
												<option value="custom" <?php selected( $m_mode, 'custom' ); ?>><?php esc_html_e( 'Custom URL', 'beyondresad' ); ?></option>
											</select>
										</label>
										<div class="br-field br-mobile-target-wrap">
											<span data-br-mobile-target-label><?php echo 'custom' === $m_mode ? esc_html__( 'Custom URL', 'beyondresad' ) : esc_html__( 'Auto Target', 'beyondresad' ); ?></span>
											<select data-br-mobile-auto name="<?php echo esc_attr( "{$opt_key}[mobile_bar_items][{$i}][auto_target]" ); ?>" <?php echo 'custom' === $m_mode ? 'hidden' : ''; ?>>
												<?php foreach ( $target_list as $tg ) : ?>
													<option value="<?php echo esc_attr( $tg ); ?>" <?php selected( $m['auto_target'] ?? 'home', $tg ); ?>><?php echo esc_html( ucfirst( $tg ) ); ?></option>
												<?php endforeach; ?>
											</select>
											<input type="text" data-br-mobile-custom placeholder="https://..." name="<?php echo esc_attr( "{$opt_key}[mobile_bar_items][{$i}][custom_url]" ); ?>" value="<?php echo esc_attr( (string) ( $m['custom_url'] ?? '' ) ); ?>" <?php echo 'auto' === $m_mode ? 'hidden' : ''; ?> />
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="br-step-nav">
						<button type="button" class="br-btn-ghost" data-br-jump="whatsapp"><?php esc_html_e( '← 4. WhatsApp Button', 'beyondresad' ); ?></button>
						<button type="button" class="br-btn-ghost" data-br-jump="colors"><?php esc_html_e( '6. All Theme Colors →', 'beyondresad' ); ?></button>
					</div>
				</section>

				<!-- 6. All Theme Colors (22 tokens) -->
				<section class="br-panel" data-br-panel="colors" data-br-title="6. <?php esc_attr_e( 'All Theme Colors', 'beyondresad' ); ?>">
					<div class="br-panel-intro">
						<span class="br-title-badge" aria-hidden="true">6</span>
						<div>
							<p class="br-kicker br-mono"><?php esc_html_e( 'Section 6 of 13', 'beyondresad' ); ?></p>
							<h1><?php esc_html_e( 'All Theme Colors', 'beyondresad' ); ?></h1>
							<p><?php esc_html_e( 'Control every single color token used across Header, Footer, surfaces, typography, buttons, and links.', 'beyondresad' ); ?></p>
						</div>
					</div>
					<div class="br-card">
						<h2><?php esc_html_e( 'One-Click Premium Palettes', 'beyondresad' ); ?></h2>
						<div class="br-presets">
							<?php foreach ( $presets as $preset ) : ?>
								<button
									type="button"
									class="br-preset"
									data-preset-gradient_btn_start="<?php echo esc_attr( $preset['s'] ); ?>"
									data-preset-color_bright="<?php echo esc_attr( $preset['m'] ); ?>"
									data-preset-gradient_btn_end="<?php echo esc_attr( $preset['e'] ); ?>"
									data-preset-color_primary="<?php echo esc_attr( $preset['p'] ); ?>"
									data-preset-color_cyan="<?php echo esc_attr( $preset['c'] ); ?>"
									data-preset-color_aqua="<?php echo esc_attr( $preset['a'] ); ?>"
									data-preset-color_secondary="<?php echo esc_attr( $preset['n'] ); ?>"
									data-preset-color_footer_bg="<?php echo esc_attr( $preset['f'] ); ?>"
									data-preset-color_footer_text="<?php echo esc_attr( $preset['ft'] ); ?>"
									data-preset-color_heading="<?php echo esc_attr( $preset['h'] ); ?>"
									data-preset-color_link="<?php echo esc_attr( $preset['l'] ); ?>"
									data-preset-color_hover="<?php echo esc_attr( $preset['hv'] ); ?>"
									data-preset-color_bg="<?php echo esc_attr( $preset['bg'] ); ?>"
									data-preset-color_soft_blue="<?php echo esc_attr( $preset['sb'] ); ?>"
									data-preset-color_border="<?php echo esc_attr( $preset['bd'] ); ?>"
									data-preset-color_btn_bg="<?php echo esc_attr( $preset['bb'] ); ?>"
								>
									<span class="br-preset-swatch" style="background:linear-gradient(135deg, <?php echo esc_attr( $preset['s'] ); ?> 0%, <?php echo esc_attr( $preset['m'] ); ?> 52%, <?php echo esc_attr( $preset['e'] ); ?> 100%);"></span>
									<span class="br-preset-name"><?php echo esc_html( $preset['name'] ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
					<?php foreach ( $color_groups as $group ) : ?>
						<div class="br-card">
							<h2><?php echo esc_html( $group['title'] ); ?></h2>
							<div class="br-grid-3">
								<?php foreach ( $group['fields'] as $ckey => $clabel ) : ?>
									<label class="br-field">
										<span><?php echo esc_html( $clabel ); ?></span>
										<div class="br-color-combo">
											<input type="color" data-br-color="<?php echo esc_attr( $ckey ); ?>" value="<?php echo esc_attr( $opt[ $ckey ] ); ?>" />
											<input type="text" class="br-mono" data-br-hex="<?php echo esc_attr( $ckey ); ?>" name="<?php echo esc_attr( $opt_key . '[' . $ckey . ']' ); ?>" value="<?php echo esc_attr( $opt[ $ckey ] ); ?>" maxlength="7" />
										</div>
									</label>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endforeach; ?>
					<div class="br-card">
						<h2><?php esc_html_e( 'Container & Corner Radius', 'beyondresad' ); ?></h2>
						<div class="br-grid-3">
							<label class="br-field"><span><?php esc_html_e( 'Container Width (px)', 'beyondresad' ); ?></span><input type="number" min="960" max="1600" name="<?php echo esc_attr( $opt_key ); ?>[container_width]" value="<?php echo esc_attr( (string) $opt['container_width'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Card Radius (px)', 'beyondresad' ); ?></span><input type="number" min="0" max="28" name="<?php echo esc_attr( $opt_key ); ?>[border_radius]" value="<?php echo esc_attr( (string) $opt['border_radius'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Button Radius (px)', 'beyondresad' ); ?></span><input type="number" min="0" max="99" name="<?php echo esc_attr( $opt_key ); ?>[button_radius]" value="<?php echo esc_attr( (string) $opt['button_radius'] ); ?>" /></label>
						</div>
					</div>
					<div class="br-step-nav">
						<button type="button" class="br-btn-ghost" data-br-jump="mobile"><?php esc_html_e( '← 5. Mobile Dock', 'beyondresad' ); ?></button>
						<button type="button" class="br-btn-ghost" data-br-jump="typography"><?php esc_html_e( '7. Typography & Fonts →', 'beyondresad' ); ?></button>
					</div>
				</section>

				<!-- 7. Typography & Fonts -->
				<section class="br-panel" data-br-panel="typography" data-br-title="7. <?php esc_attr_e( 'Typography & Fonts', 'beyondresad' ); ?>">
					<div class="br-panel-intro">
						<span class="br-title-badge" aria-hidden="true">7</span>
						<div>
							<p class="br-kicker br-mono"><?php esc_html_e( 'Section 7 of 13', 'beyondresad' ); ?></p>
							<h1><?php esc_html_e( 'Typography & Fonts', 'beyondresad' ); ?></h1>
							<p><?php esc_html_e( 'Edit Heading, Body, Button, Bengali, and Monospace fonts plus size, weight, and spacing.', 'beyondresad' ); ?></p>
						</div>
					</div>
					<div class="br-card">
						<h2><?php esc_html_e( 'One-Click Font Pairings', 'beyondresad' ); ?></h2>
						<div class="br-presets">
							<?php foreach ( $font_pairings as $fp ) : ?>
								<button
									type="button"
									class="br-font-preset"
									data-fp-h="<?php echo esc_attr( $fp['h'] ); ?>"
									data-fp-b="<?php echo esc_attr( $fp['b'] ); ?>"
									data-fp-bt="<?php echo esc_attr( $fp['bt'] ); ?>"
									data-fp-bn="<?php echo esc_attr( $fp['bn'] ); ?>"
									data-fp-mo="<?php echo esc_attr( $fp['mo'] ); ?>"
									data-fp-w="<?php echo esc_attr( (string) $fp['w'] ); ?>"
									data-fp-tr="<?php echo esc_attr( (string) $fp['tr'] ); ?>"
								>
									<strong><?php echo esc_html( $fp['name'] ); ?></strong>
									<small><?php echo esc_html( $fp['desc'] ); ?></small>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="br-card">
						<h2><?php esc_html_e( 'Font Families & Scale', 'beyondresad' ); ?></h2>
						<div class="br-grid-3">
							<label class="br-field"><span><?php esc_html_e( 'Heading Font', 'beyondresad' ); ?></span>
								<select id="br-font-heading" name="<?php echo esc_attr( $opt_key ); ?>[font_heading]">
									<?php foreach ( $allow['latin'] as $f ) : ?>
										<option value="<?php echo esc_attr( $f ); ?>" <?php selected( $opt['font_heading'], $f ); ?>><?php echo esc_html( $f ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label class="br-field"><span><?php esc_html_e( 'Body Text Font', 'beyondresad' ); ?></span>
								<select id="br-font-body" name="<?php echo esc_attr( $opt_key ); ?>[font_body]">
									<?php foreach ( $allow['latin'] as $f ) : ?>
										<option value="<?php echo esc_attr( $f ); ?>" <?php selected( $opt['font_body'], $f ); ?>><?php echo esc_html( $f ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label class="br-field"><span><?php esc_html_e( 'Button Font', 'beyondresad' ); ?></span>
								<select id="br-font-button" name="<?php echo esc_attr( $opt_key ); ?>[font_button]">
									<?php foreach ( $allow['latin'] as $f ) : ?>
										<option value="<?php echo esc_attr( $f ); ?>" <?php selected( $opt['font_button'], $f ); ?>><?php echo esc_html( $f ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label class="br-field"><span><?php esc_html_e( 'Bengali Font', 'beyondresad' ); ?></span>
								<select id="br-font-bengali" name="<?php echo esc_attr( $opt_key ); ?>[font_bengali]">
									<?php foreach ( $allow['bengali'] as $f ) : ?>
										<option value="<?php echo esc_attr( $f ); ?>" <?php selected( $opt['font_bengali'], $f ); ?>><?php echo esc_html( $f ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label class="br-field"><span><?php esc_html_e( 'Monospace / Numbers Font', 'beyondresad' ); ?></span>
								<select id="br-font-mono" name="<?php echo esc_attr( $opt_key ); ?>[font_mono]">
									<?php foreach ( $allow['mono'] as $f ) : ?>
										<option value="<?php echo esc_attr( $f ); ?>" <?php selected( $opt['font_mono'], $f ); ?>><?php echo esc_html( $f ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label class="br-field"><span><?php esc_html_e( 'Heading Weight', 'beyondresad' ); ?></span>
								<select id="br-heading-weight" name="<?php echo esc_attr( $opt_key ); ?>[heading_weight]">
									<?php foreach ( array( 500, 600, 700, 800 ) as $wt ) : ?>
										<option value="<?php echo esc_attr( (string) $wt ); ?>" <?php selected( absint( $opt['heading_weight'] ), $wt ); ?>><?php echo esc_html( (string) $wt ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label class="br-field"><span><?php esc_html_e( 'Base Font Size (14-19px)', 'beyondresad' ); ?></span><input type="number" min="14" max="19" name="<?php echo esc_attr( $opt_key ); ?>[font_size_base]" value="<?php echo esc_attr( (string) $opt['font_size_base'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Line Height (1.3-1.9)', 'beyondresad' ); ?></span><input type="number" step="0.05" min="1.3" max="1.9" name="<?php echo esc_attr( $opt_key ); ?>[line_height_base]" value="<?php echo esc_attr( (string) $opt['line_height_base'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading Tracking (em)', 'beyondresad' ); ?></span><input type="number" id="br-heading-tracking" step="0.005" min="-0.04" max="0.02" name="<?php echo esc_attr( $opt_key ); ?>[heading_letter_spacing]" value="<?php echo esc_attr( (string) $opt['heading_letter_spacing'] ); ?>" /></label>
						</div>
					</div>
					<div class="br-step-nav">
						<button type="button" class="br-btn-ghost" data-br-jump="colors"><?php esc_html_e( '← 6. All Theme Colors', 'beyondresad' ); ?></button>
						<button type="button" class="br-btn-ghost" data-br-jump="home"><?php esc_html_e( '8. Home Page →', 'beyondresad' ); ?></button>
					</div>
				</section>

				<!-- 8. Home Page (7 Editable Sections + 18 Page Templates) -->
				<section class="br-panel" data-br-panel="home" data-br-title="8. <?php esc_attr_e( 'Home Page', 'beyondresad' ); ?>">
					<div class="br-panel-intro">
						<span class="br-title-badge" aria-hidden="true">8</span>
						<div>
							<p class="br-kicker br-mono"><?php esc_html_e( 'Section 8 of 13', 'beyondresad' ); ?></p>
							<h1><?php esc_html_e( 'Home Page', 'beyondresad' ); ?></h1>
							<p><?php esc_html_e( 'Control all 7 Front Page sections (Hero, Count, About, Skills, Work Process, Client Reviews, FAQ) and view all 18 page templates.', 'beyondresad' ); ?></p>
						</div>
					</div>

					<!-- 8.1 Hero -->
					<div class="br-card">
						<h2><?php esc_html_e( '1. Hero Section (Portrait + Animated SEO / AEO / GEO)', 'beyondresad' ); ?></h2>
						<div class="br-switches">
							<?php $render_switch( 'home_hero_enabled', __( 'Show Hero Section', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field br-full"><span><?php esc_html_e( 'Eyebrow Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_eyebrow]" value="<?php echo esc_attr( $opt['home_hero_eyebrow'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Main Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_heading]" value="<?php echo esc_attr( $opt['home_hero_heading'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Short Description (Who you are)', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( $opt_key ); ?>[home_hero_description]"><?php echo esc_textarea( $opt['home_hero_description'] ); ?></textarea></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_primary_cta_text]" value="<?php echo esc_attr( $opt['home_hero_primary_cta_text'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_primary_cta_url]" value="<?php echo esc_attr( $opt['home_hero_primary_cta_url'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_secondary_cta_text]" value="<?php echo esc_attr( $opt['home_hero_secondary_cta_text'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_secondary_cta_url]" value="<?php echo esc_attr( $opt['home_hero_secondary_cta_url'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Hero Portrait Photo URL (empty = bundled portrait)', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_image_url]" value="<?php echo esc_attr( $opt['home_hero_image_url'] ); ?>" placeholder="https://example.com/risad.jpg" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Hero Portrait Alt Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_image_alt]" value="<?php echo esc_attr( $opt['home_hero_image_alt'] ); ?>" /></label>
						</div>
						<div class="br-divider"></div>
						<div class="br-grid-3">
							<div class="br-home-item-row">
								<strong style="font-size:12.5px;color:#071A3D;"><?php esc_html_e( 'Animated Badge 1 (SEO)', 'beyondresad' ); ?></strong>
								<label class="br-field"><span><?php esc_html_e( 'Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_badge1_label]" value="<?php echo esc_attr( $opt['home_hero_badge1_label'] ); ?>" /></label>
								<label class="br-field"><span><?php esc_html_e( 'Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_badge1_sub]" value="<?php echo esc_attr( $opt['home_hero_badge1_sub'] ); ?>" /></label>
							</div>
							<div class="br-home-item-row">
								<strong style="font-size:12.5px;color:#071A3D;"><?php esc_html_e( 'Animated Badge 2 (AEO)', 'beyondresad' ); ?></strong>
								<label class="br-field"><span><?php esc_html_e( 'Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_badge2_label]" value="<?php echo esc_attr( $opt['home_hero_badge2_label'] ); ?>" /></label>
								<label class="br-field"><span><?php esc_html_e( 'Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_badge2_sub]" value="<?php echo esc_attr( $opt['home_hero_badge2_sub'] ); ?>" /></label>
							</div>
							<div class="br-home-item-row">
								<strong style="font-size:12.5px;color:#071A3D;"><?php esc_html_e( 'Animated Badge 3 (GEO)', 'beyondresad' ); ?></strong>
								<label class="br-field"><span><?php esc_html_e( 'Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_badge3_label]" value="<?php echo esc_attr( $opt['home_hero_badge3_label'] ); ?>" /></label>
								<label class="br-field"><span><?php esc_html_e( 'Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_hero_badge3_sub]" value="<?php echo esc_attr( $opt['home_hero_badge3_sub'] ); ?>" /></label>
							</div>
						</div>
					</div>

					<!-- 8.2 Count / Stats -->
					<div class="br-card">
						<div class="br-card-head">
							<h2><?php esc_html_e( '2. Count & KPI Stats', 'beyondresad' ); ?></h2>
							<button type="button" id="br-add-home-stat" class="button"><?php esc_html_e( '+ Add Counter', 'beyondresad' ); ?></button>
						</div>
						<div class="br-switches">
							<?php $render_switch( 'home_stats_enabled', __( 'Show Count Section', 'beyondresad' ) ); ?>
						</div>
						<div id="br-home-stats-list" class="br-home-repeat-list">
							<?php foreach ( $home_stats as $si => $st ) : ?>
								<div class="br-home-item-row" data-br-home-row="stats">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php printf( esc_html__( 'Counter #%d', 'beyondresad' ), (int) ( $si + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<div class="br-home-grid-stats">
										<label class="br-field"><span><?php esc_html_e( 'Number', 'beyondresad' ); ?></span><input type="text" data-br-key="value" name="<?php echo esc_attr( "{$opt_key}[home_stats][{$si}][value]" ); ?>" value="<?php echo esc_attr( (string) ( $st['value'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Suffix', 'beyondresad' ); ?></span><input type="text" data-br-key="suffix" name="<?php echo esc_attr( "{$opt_key}[home_stats][{$si}][suffix]" ); ?>" value="<?php echo esc_attr( (string) ( $st['suffix'] ?? '' ) ); ?>" placeholder="+ / %" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Label', 'beyondresad' ); ?></span><input type="text" data-br-key="label" name="<?php echo esc_attr( "{$opt_key}[home_stats][{$si}][label]" ); ?>" value="<?php echo esc_attr( (string) ( $st['label'] ?? '' ) ); ?>" /></label>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- 8.3 About Risad -->
					<div class="br-card">
						<h2><?php esc_html_e( '3. About Risad Section', 'beyondresad' ); ?></h2>
						<div class="br-switches">
							<?php
							$render_switch( 'home_about_enabled', __( 'Show About Section', 'beyondresad' ) );
							$render_switch( 'home_about_show_social', __( 'Show Social Links Under Bio', 'beyondresad' ) );
							?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_about_eyebrow]" value="<?php echo esc_attr( $opt['home_about_eyebrow'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Image Caption', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_about_image_caption]" value="<?php echo esc_attr( $opt['home_about_image_caption'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_about_heading]" value="<?php echo esc_attr( $opt['home_about_heading'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Detailed Bio (blank line between paragraphs)', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( $opt_key ); ?>[home_about_body]" style="min-height:130px;"><?php echo esc_textarea( $opt['home_about_body'] ); ?></textarea></label>
							<label class="br-field"><span><?php esc_html_e( 'CTA Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_about_cta_text]" value="<?php echo esc_attr( $opt['home_about_cta_text'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'CTA Button URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_about_cta_url]" value="<?php echo esc_attr( $opt['home_about_cta_url'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'About Photo URL (empty = bundled workspace photo)', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_about_image_url]" value="<?php echo esc_attr( $opt['home_about_image_url'] ); ?>" placeholder="https://example.com/workspace.jpg" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'About Photo Alt Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_about_image_alt]" value="<?php echo esc_attr( $opt['home_about_image_alt'] ); ?>" /></label>
						</div>
						<div class="br-repeater-wrap">
							<div class="br-repeater-head">
								<h3><?php esc_html_e( 'About Social Media Links (Independent of Topbar)', 'beyondresad' ); ?></h3>
								<button type="button" id="br-add-home-social" class="button"><?php esc_html_e( '+ Add Social', 'beyondresad' ); ?></button>
							</div>
							<div id="br-home-social-list" class="br-home-repeat-list" style="margin-top:0;">
								<?php foreach ( $home_about_soc as $ai => $asoc ) : ?>
									<div class="br-home-item-row" data-br-home-row="about_social">
										<div class="br-home-item-head">
											<strong data-br-home-title><?php printf( esc_html__( 'Social #%d', 'beyondresad' ), (int) ( $ai + 1 ) ); ?></strong>
											<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
										</div>
										<div class="br-home-grid-social">
											<label class="br-field"><span><?php esc_html_e( 'Platform', 'beyondresad' ); ?></span>
												<select data-br-key="platform" name="<?php echo esc_attr( "{$opt_key}[home_about_social_links][{$ai}][platform]" ); ?>">
													<?php foreach ( $social_platforms as $pkey => $plabel ) : ?>
														<option value="<?php echo esc_attr( $pkey ); ?>" <?php selected( (string) ( $asoc['platform'] ?? 'globe' ), $pkey ); ?>><?php echo esc_html( $plabel ); ?></option>
													<?php endforeach; ?>
												</select>
											</label>
											<label class="br-field"><span><?php esc_html_e( 'Profile URL', 'beyondresad' ); ?></span><input type="url" data-br-key="url" name="<?php echo esc_attr( "{$opt_key}[home_about_social_links][{$ai}][url]" ); ?>" value="<?php echo esc_attr( (string) ( $asoc['url'] ?? '' ) ); ?>" placeholder="https://..." /></label>
											<input type="hidden" data-br-key="label" name="<?php echo esc_attr( "{$opt_key}[home_about_social_links][{$ai}][label]" ); ?>" value="<?php echo esc_attr( (string) ( $asoc['label'] ?? '' ) ); ?>" />
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>

					<!-- 8.4 Skills -->
					<div class="br-card">
						<div class="br-card-head">
							<h2><?php esc_html_e( '4. Skills Section', 'beyondresad' ); ?></h2>
							<button type="button" id="br-add-home-skill" class="button"><?php esc_html_e( '+ Add Skill', 'beyondresad' ); ?></button>
						</div>
						<div class="br-switches">
							<?php $render_switch( 'home_skills_enabled', __( 'Show Skills Section', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_skills_eyebrow]" value="<?php echo esc_attr( $opt['home_skills_eyebrow'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_skills_heading]" value="<?php echo esc_attr( $opt['home_skills_heading'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_skills_subtitle]" value="<?php echo esc_attr( $opt['home_skills_subtitle'] ); ?>" /></label>
						</div>
						<div id="br-home-skills-list" class="br-home-repeat-list">
							<?php foreach ( $home_skills as $ki => $sk ) : ?>
								<div class="br-home-item-row" data-br-home-row="skills">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php printf( esc_html__( 'Skill #%d', 'beyondresad' ), (int) ( $ki + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<div class="br-home-grid-skill">
										<label class="br-field"><span><?php esc_html_e( 'Skill Name', 'beyondresad' ); ?></span><input type="text" data-br-key="name" name="<?php echo esc_attr( "{$opt_key}[home_skills][{$ki}][name]" ); ?>" value="<?php echo esc_attr( (string) ( $sk['name'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Level %', 'beyondresad' ); ?></span><input type="number" min="10" max="100" data-br-key="level" name="<?php echo esc_attr( "{$opt_key}[home_skills][{$ki}][level]" ); ?>" value="<?php echo esc_attr( (string) ( $sk['level'] ?? 85 ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Short Note', 'beyondresad' ); ?></span><input type="text" data-br-key="note" name="<?php echo esc_attr( "{$opt_key}[home_skills][{$ki}][note]" ); ?>" value="<?php echo esc_attr( (string) ( $sk['note'] ?? '' ) ); ?>" /></label>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- 8.5 Work Process -->
					<div class="br-card">
						<div class="br-card-head">
							<h2><?php esc_html_e( '5. Work Process Section', 'beyondresad' ); ?></h2>
							<button type="button" id="br-add-home-process" class="button"><?php esc_html_e( '+ Add Step', 'beyondresad' ); ?></button>
						</div>
						<div class="br-switches">
							<?php $render_switch( 'home_process_enabled', __( 'Show Work Process Section', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_process_eyebrow]" value="<?php echo esc_attr( $opt['home_process_eyebrow'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_process_heading]" value="<?php echo esc_attr( $opt['home_process_heading'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_process_subtitle]" value="<?php echo esc_attr( $opt['home_process_subtitle'] ); ?>" /></label>
						</div>
						<div id="br-home-process-list" class="br-home-repeat-list">
							<?php foreach ( $home_process as $pi => $pr ) : ?>
								<div class="br-home-item-row" data-br-home-row="process">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php printf( esc_html__( 'Step #%d', 'beyondresad' ), (int) ( $pi + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<div class="br-grid-2">
										<label class="br-field"><span><?php esc_html_e( 'Step # (e.g. 01)', 'beyondresad' ); ?></span><input type="text" data-br-key="step" name="<?php echo esc_attr( "{$opt_key}[home_process_steps][{$pi}][step]" ); ?>" value="<?php echo esc_attr( (string) ( $pr['step'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Title', 'beyondresad' ); ?></span><input type="text" data-br-key="title" name="<?php echo esc_attr( "{$opt_key}[home_process_steps][{$pi}][title]" ); ?>" value="<?php echo esc_attr( (string) ( $pr['title'] ?? '' ) ); ?>" /></label>
										<label class="br-field br-full"><span><?php esc_html_e( 'Description', 'beyondresad' ); ?></span><textarea data-br-key="description" name="<?php echo esc_attr( "{$opt_key}[home_process_steps][{$pi}][description]" ); ?>"><?php echo esc_textarea( (string) ( $pr['description'] ?? '' ) ); ?></textarea></label>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- 8.6 Client Reviews -->
					<div class="br-card">
						<div class="br-card-head">
							<h2><?php esc_html_e( '6. Client Reviews Section', 'beyondresad' ); ?></h2>
							<button type="button" id="br-add-home-review" class="button"><?php esc_html_e( '+ Add Review', 'beyondresad' ); ?></button>
						</div>
						<div class="br-switches">
							<?php $render_switch( 'home_reviews_enabled', __( 'Show Client Reviews Section', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-3" style="margin-top:12px;">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_reviews_eyebrow]" value="<?php echo esc_attr( $opt['home_reviews_eyebrow'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_reviews_heading]" value="<?php echo esc_attr( $opt['home_reviews_heading'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Show How Many (1–12)', 'beyondresad' ); ?></span><input type="number" min="1" max="12" name="<?php echo esc_attr( $opt_key ); ?>[home_reviews_limit]" value="<?php echo esc_attr( (string) $home_rev_limit ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_reviews_subtitle]" value="<?php echo esc_attr( $opt['home_reviews_subtitle'] ); ?>" /></label>
						</div>
						<div id="br-home-reviews-list" class="br-home-repeat-list">
							<?php foreach ( $home_reviews as $ri => $rv ) : ?>
								<div class="br-home-item-row" data-br-home-row="reviews">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php printf( esc_html__( 'Review #%d', 'beyondresad' ), (int) ( $ri + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<div class="br-home-grid-review">
										<label class="br-field"><span><?php esc_html_e( 'Client Name', 'beyondresad' ); ?></span><input type="text" data-br-key="name" name="<?php echo esc_attr( "{$opt_key}[home_reviews][{$ri}][name]" ); ?>" value="<?php echo esc_attr( (string) ( $rv['name'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Role', 'beyondresad' ); ?></span><input type="text" data-br-key="role" name="<?php echo esc_attr( "{$opt_key}[home_reviews][{$ri}][role]" ); ?>" value="<?php echo esc_attr( (string) ( $rv['role'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Company', 'beyondresad' ); ?></span><input type="text" data-br-key="company" name="<?php echo esc_attr( "{$opt_key}[home_reviews][{$ri}][company]" ); ?>" value="<?php echo esc_attr( (string) ( $rv['company'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Rating (1–5)', 'beyondresad' ); ?></span>
											<select data-br-key="rating" name="<?php echo esc_attr( "{$opt_key}[home_reviews][{$ri}][rating]" ); ?>">
												<?php for ( $rn = 5; $rn >= 1; $rn-- ) : ?>
													<option value="<?php echo (int) $rn; ?>" <?php selected( absint( $rv['rating'] ?? 5 ), $rn ); ?>><?php echo (int) $rn; ?> Stars</option>
												<?php endfor; ?>
											</select>
										</label>
										<label class="br-field br-full"><span><?php esc_html_e( 'Result Metric (optional)', 'beyondresad' ); ?></span><input type="text" data-br-key="result" name="<?php echo esc_attr( "{$opt_key}[home_reviews][{$ri}][result]" ); ?>" value="<?php echo esc_attr( (string) ( $rv['result'] ?? '' ) ); ?>" /></label>
										<label class="br-field br-full"><span><?php esc_html_e( 'Review Quote', 'beyondresad' ); ?></span><textarea data-br-key="quote" name="<?php echo esc_attr( "{$opt_key}[home_reviews][{$ri}][quote]" ); ?>"><?php echo esc_textarea( (string) ( $rv['quote'] ?? '' ) ); ?></textarea></label>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- 8.7 FAQ -->
					<div class="br-card">
						<div class="br-card-head">
							<h2><?php esc_html_e( '7. FAQ Section', 'beyondresad' ); ?></h2>
							<button type="button" id="br-add-home-faq" class="button"><?php esc_html_e( '+ Add FAQ', 'beyondresad' ); ?></button>
						</div>
						<div class="br-switches">
							<?php $render_switch( 'home_faq_enabled', __( 'Show FAQ Section', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_faq_eyebrow]" value="<?php echo esc_attr( $opt['home_faq_eyebrow'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_faq_heading]" value="<?php echo esc_attr( $opt['home_faq_heading'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[home_faq_subtitle]" value="<?php echo esc_attr( $opt['home_faq_subtitle'] ); ?>" /></label>
						</div>
						<div id="br-home-faq-list" class="br-home-repeat-list">
							<?php foreach ( $home_faqs as $fi => $fq ) : ?>
								<div class="br-home-item-row" data-br-home-row="faqs">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php printf( esc_html__( 'FAQ #%d', 'beyondresad' ), (int) ( $fi + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<label class="br-field"><span><?php esc_html_e( 'Question', 'beyondresad' ); ?></span><input type="text" data-br-key="question" name="<?php echo esc_attr( "{$opt_key}[home_faqs][{$fi}][question]" ); ?>" value="<?php echo esc_attr( (string) ( $fq['question'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Answer', 'beyondresad' ); ?></span><textarea data-br-key="answer" name="<?php echo esc_attr( "{$opt_key}[home_faqs][{$fi}][answer]" ); ?>"><?php echo esc_textarea( (string) ( $fq['answer'] ?? '' ) ); ?></textarea></label>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- 18 Page Templates Catalog -->
					<div class="br-card br-card-flush">
						<div class="br-card-head">
							<h2><?php printf( esc_html__( 'Included Page Templates (%d)', 'beyondresad' ), count( $tpl_catalog ) ); ?></h2>
						</div>
						<div class="br-table-scroll">
							<table class="br-table">
								<thead>
									<tr>
										<th>#</th>
										<th><?php esc_html_e( 'Template Name', 'beyondresad' ); ?></th>
										<th><?php esc_html_e( 'Group', 'beyondresad' ); ?></th>
										<th><?php esc_html_e( 'File', 'beyondresad' ); ?></th>
										<th class="br-right"><?php esc_html_e( 'Status', 'beyondresad' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $tpl_catalog as $ti => $tpl ) : ?>
										<tr>
											<td class="br-mono br-accent"><?php echo (int) ( $ti + 1 ); ?></td>
											<td><strong><?php echo esc_html( $tpl['name'] ); ?></strong></td>
											<td><?php echo esc_html( $tpl['group'] ); ?></td>
											<td class="br-mono"><?php echo esc_html( $tpl['file'] ); ?></td>
											<td class="br-right">
												<span class="<?php echo 'Built' === $tpl['status'] ? 'br-tpl-status-built' : 'br-tpl-status-ready'; ?>">
													<?php echo esc_html( $tpl['status'] ); ?>
												</span>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>

					<div class="br-step-nav">
						<button type="button" class="br-btn-ghost" data-br-jump="typography"><?php esc_html_e( '← 7. Typography & Fonts', 'beyondresad' ); ?></button>
						<button type="button" class="br-btn-ghost" data-br-jump="about"><?php esc_html_e( '9. About Page →', 'beyondresad' ); ?></button>
					</div>
				</section>

				<!-- 9. About Page (7 Editable Sections) -->
				<section class="br-panel" data-br-panel="about" data-br-title="9. <?php esc_attr_e( 'About Page', 'beyondresad' ); ?>">
					<div class="br-panel-intro">
						<span class="br-title-badge" aria-hidden="true">9</span>
						<div>
							<p class="br-kicker br-mono"><?php esc_html_e( 'Section 9 of 13', 'beyondresad' ); ?></p>
							<h1><?php esc_html_e( 'About Page', 'beyondresad' ); ?></h1>
							<p><?php esc_html_e( 'Edit every section of your About Page: Hero & Quick Facts, Detailed Story & Quote, Track Record, Principles, Timeline, Tools Stack, and Final CTA with Social Links.', 'beyondresad' ); ?></p>
						</div>
					</div>

					<!-- 9.1 About Hero & Quick Facts -->
					<div class="br-card">
						<h2><?php esc_html_e( '1. About Hero & Quick Facts', 'beyondresad' ); ?></h2>
						<div class="br-switches">
							<?php $render_switch( 'about_hero_enabled', __( 'Show About Hero Section', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field br-full"><span><?php esc_html_e( 'Eyebrow Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_hero_eyebrow]" value="<?php echo esc_attr( $opt['about_hero_eyebrow'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Main Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_hero_heading]" value="<?php echo esc_attr( $opt['about_hero_heading'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Short Lead Introduction', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( $opt_key ); ?>[about_hero_lead]"><?php echo esc_textarea( $opt['about_hero_lead'] ); ?></textarea></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_hero_primary_cta_text]" value="<?php echo esc_attr( $opt['about_hero_primary_cta_text'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_hero_primary_cta_url]" value="<?php echo esc_attr( $opt['about_hero_primary_cta_url'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_hero_secondary_cta_text]" value="<?php echo esc_attr( $opt['about_hero_secondary_cta_text'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_hero_secondary_cta_url]" value="<?php echo esc_attr( $opt['about_hero_secondary_cta_url'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Hero Portrait Photo URL (empty = bundled editorial photo)', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_hero_image_url]" value="<?php echo esc_attr( $opt['about_hero_image_url'] ); ?>" placeholder="https://example.com/about-portrait.jpg" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Photo Alt Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_hero_image_alt]" value="<?php echo esc_attr( $opt['about_hero_image_alt'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Photo Caption', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_hero_image_caption]" value="<?php echo esc_attr( $opt['about_hero_image_caption'] ); ?>" /></label>
						</div>
						<div class="br-divider"></div>
						<div class="br-grid-4">
							<?php for ( $fi = 1; $fi <= 4; $fi++ ) : ?>
								<div class="br-home-item-row">
									<label class="br-field"><span><?php printf( esc_html__( 'Fact %d Label', 'beyondresad' ), (int) $fi ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[about_fact{$fi}_label]" ); ?>" value="<?php echo esc_attr( $opt[ "about_fact{$fi}_label" ] ); ?>" /></label>
									<label class="br-field"><span><?php printf( esc_html__( 'Fact %d Value', 'beyondresad' ), (int) $fi ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[about_fact{$fi}_value]" ); ?>" value="<?php echo esc_attr( $opt[ "about_fact{$fi}_value" ] ); ?>" /></label>
								</div>
							<?php endfor; ?>
						</div>
					</div>

					<!-- 9.2 Detailed Story & Pull-Quote -->
					<div class="br-card">
						<h2><?php esc_html_e( '2. Detailed Story & Philosophy', 'beyondresad' ); ?></h2>
						<div class="br-switches">
							<?php $render_switch( 'about_story_enabled', __( 'Show Story Section', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_story_eyebrow]" value="<?php echo esc_attr( $opt['about_story_eyebrow'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_story_heading]" value="<?php echo esc_attr( $opt['about_story_heading'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Detailed Story (blank line between paragraphs)', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( $opt_key ); ?>[about_story_body]" style="min-height:150px;"><?php echo esc_textarea( $opt['about_story_body'] ); ?></textarea></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Philosophy Pull-Quote', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( $opt_key ); ?>[about_story_quote]"><?php echo esc_textarea( $opt['about_story_quote'] ); ?></textarea></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Quote Attribution', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_story_quote_author]" value="<?php echo esc_attr( $opt['about_story_quote_author'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Story Photo URL (empty = bundled workspace photo)', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_story_image_url]" value="<?php echo esc_attr( $opt['about_story_image_url'] ); ?>" placeholder="https://example.com/workspace.jpg" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Photo Alt Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_story_image_alt]" value="<?php echo esc_attr( $opt['about_story_image_alt'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Photo Caption', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_story_image_caption]" value="<?php echo esc_attr( $opt['about_story_image_caption'] ); ?>" /></label>
						</div>
					</div>

					<!-- 9.3 Track Record Stats -->
					<div class="br-card">
						<div class="br-card-head">
							<h2><?php esc_html_e( '3. Track Record & Impact Numbers', 'beyondresad' ); ?></h2>
							<button type="button" id="br-add-about-stat" class="button"><?php esc_html_e( '+ Add Stat', 'beyondresad' ); ?></button>
						</div>
						<div class="br-switches">
							<?php $render_switch( 'about_stats_enabled', __( 'Show Track Record Section', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_stats_eyebrow]" value="<?php echo esc_attr( $opt['about_stats_eyebrow'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_stats_heading]" value="<?php echo esc_attr( $opt['about_stats_heading'] ); ?>" /></label>
						</div>
						<div id="br-about-stats-list" class="br-home-repeat-list">
							<?php foreach ( $about_stats as $asi => $ast ) : ?>
								<div class="br-home-item-row" data-br-home-row="about_stats">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php printf( esc_html__( 'Stat #%d', 'beyondresad' ), (int) ( $asi + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<div class="br-home-grid-stats">
										<label class="br-field"><span><?php esc_html_e( 'Number', 'beyondresad' ); ?></span><input type="text" data-br-key="value" name="<?php echo esc_attr( "{$opt_key}[about_stats][{$asi}][value]" ); ?>" value="<?php echo esc_attr( (string) ( $ast['value'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Suffix', 'beyondresad' ); ?></span><input type="text" data-br-key="suffix" name="<?php echo esc_attr( "{$opt_key}[about_stats][{$asi}][suffix]" ); ?>" value="<?php echo esc_attr( (string) ( $ast['suffix'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Label', 'beyondresad' ); ?></span><input type="text" data-br-key="label" name="<?php echo esc_attr( "{$opt_key}[about_stats][{$asi}][label]" ); ?>" value="<?php echo esc_attr( (string) ( $ast['label'] ?? '' ) ); ?>" /></label>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- 9.4 Core Principles & Values -->
					<div class="br-card">
						<div class="br-card-head">
							<h2><?php esc_html_e( '4. Core Principles & Values', 'beyondresad' ); ?></h2>
							<button type="button" id="br-add-about-value" class="button"><?php esc_html_e( '+ Add Principle', 'beyondresad' ); ?></button>
						</div>
						<div class="br-switches">
							<?php $render_switch( 'about_values_enabled', __( 'Show Principles Section', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_values_eyebrow]" value="<?php echo esc_attr( $opt['about_values_eyebrow'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_values_heading]" value="<?php echo esc_attr( $opt['about_values_heading'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_values_subtitle]" value="<?php echo esc_attr( $opt['about_values_subtitle'] ); ?>" /></label>
						</div>
						<div id="br-about-values-list" class="br-home-repeat-list">
							<?php foreach ( $about_values as $vi => $av ) : ?>
								<div class="br-home-item-row" data-br-home-row="about_values">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php printf( esc_html__( 'Principle #%d', 'beyondresad' ), (int) ( $vi + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<div class="br-about-grid-val">
										<label class="br-field"><span><?php esc_html_e( 'Number', 'beyondresad' ); ?></span><input type="text" data-br-key="number" name="<?php echo esc_attr( "{$opt_key}[about_values][{$vi}][number]" ); ?>" value="<?php echo esc_attr( (string) ( $av['number'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Title', 'beyondresad' ); ?></span><input type="text" data-br-key="title" name="<?php echo esc_attr( "{$opt_key}[about_values][{$vi}][title]" ); ?>" value="<?php echo esc_attr( (string) ( $av['title'] ?? '' ) ); ?>" /></label>
									</div>
									<label class="br-field"><span><?php esc_html_e( 'Description', 'beyondresad' ); ?></span><textarea data-br-key="description" name="<?php echo esc_attr( "{$opt_key}[about_values][{$vi}][description]" ); ?>"><?php echo esc_textarea( (string) ( $av['description'] ?? '' ) ); ?></textarea></label>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- 9.5 Career Timeline -->
					<div class="br-card">
						<div class="br-card-head">
							<h2><?php esc_html_e( '5. Career Timeline & Experience', 'beyondresad' ); ?></h2>
							<button type="button" id="br-add-about-timeline" class="button"><?php esc_html_e( '+ Add Milestone', 'beyondresad' ); ?></button>
						</div>
						<div class="br-switches">
							<?php $render_switch( 'about_timeline_enabled', __( 'Show Timeline Section', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_timeline_eyebrow]" value="<?php echo esc_attr( $opt['about_timeline_eyebrow'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_timeline_heading]" value="<?php echo esc_attr( $opt['about_timeline_heading'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_timeline_subtitle]" value="<?php echo esc_attr( $opt['about_timeline_subtitle'] ); ?>" /></label>
						</div>
						<div id="br-about-timeline-list" class="br-home-repeat-list">
							<?php foreach ( $about_timeline as $ti => $at ) : ?>
								<div class="br-home-item-row" data-br-home-row="about_timeline">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php printf( esc_html__( 'Milestone #%d', 'beyondresad' ), (int) ( $ti + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<div class="br-about-grid-timeline">
										<label class="br-field"><span><?php esc_html_e( 'Period', 'beyondresad' ); ?></span><input type="text" data-br-key="period" name="<?php echo esc_attr( "{$opt_key}[about_timeline][{$ti}][period]" ); ?>" value="<?php echo esc_attr( (string) ( $at['period'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Role / Title', 'beyondresad' ); ?></span><input type="text" data-br-key="role" name="<?php echo esc_attr( "{$opt_key}[about_timeline][{$ti}][role]" ); ?>" value="<?php echo esc_attr( (string) ( $at['role'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Organization', 'beyondresad' ); ?></span><input type="text" data-br-key="organization" name="<?php echo esc_attr( "{$opt_key}[about_timeline][{$ti}][organization]" ); ?>" value="<?php echo esc_attr( (string) ( $at['organization'] ?? '' ) ); ?>" /></label>
									</div>
									<label class="br-field"><span><?php esc_html_e( 'Summary', 'beyondresad' ); ?></span><textarea data-br-key="summary" name="<?php echo esc_attr( "{$opt_key}[about_timeline][{$ti}][summary]" ); ?>"><?php echo esc_textarea( (string) ( $at['summary'] ?? '' ) ); ?></textarea></label>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- 9.6 Tools & Platforms Stack -->
					<div class="br-card">
						<div class="br-card-head">
							<h2><?php esc_html_e( '6. Tools, Platforms & Stack', 'beyondresad' ); ?></h2>
							<button type="button" id="br-add-about-tool" class="button"><?php esc_html_e( '+ Add Tool', 'beyondresad' ); ?></button>
						</div>
						<div class="br-switches">
							<?php $render_switch( 'about_tools_enabled', __( 'Show Tools Section', 'beyondresad' ) ); ?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_tools_eyebrow]" value="<?php echo esc_attr( $opt['about_tools_eyebrow'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_tools_heading]" value="<?php echo esc_attr( $opt['about_tools_heading'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_tools_subtitle]" value="<?php echo esc_attr( $opt['about_tools_subtitle'] ); ?>" /></label>
						</div>
						<div id="br-about-tools-list" class="br-home-repeat-list">
							<?php foreach ( $about_tools as $tli => $tl ) : ?>
								<div class="br-home-item-row" data-br-home-row="about_tools">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php printf( esc_html__( 'Tool #%d', 'beyondresad' ), (int) ( $tli + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<div class="br-about-grid-tools">
										<label class="br-field"><span><?php esc_html_e( 'Tool / Platform', 'beyondresad' ); ?></span><input type="text" data-br-key="name" name="<?php echo esc_attr( "{$opt_key}[about_tools][{$tli}][name]" ); ?>" value="<?php echo esc_attr( (string) ( $tl['name'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Category', 'beyondresad' ); ?></span><input type="text" data-br-key="category" name="<?php echo esc_attr( "{$opt_key}[about_tools][{$tli}][category]" ); ?>" value="<?php echo esc_attr( (string) ( $tl['category'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Short Note', 'beyondresad' ); ?></span><input type="text" data-br-key="note" name="<?php echo esc_attr( "{$opt_key}[about_tools][{$tli}][note]" ); ?>" value="<?php echo esc_attr( (string) ( $tl['note'] ?? '' ) ); ?>" /></label>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- 9.7 Final CTA & Social Links -->
					<div class="br-card">
						<h2><?php esc_html_e( '7. Final CTA Banner & Social Links', 'beyondresad' ); ?></h2>
						<div class="br-switches">
							<?php
							$render_switch( 'about_cta_enabled', __( 'Show Final CTA Banner', 'beyondresad' ) );
							$render_switch( 'about_show_social', __( 'Show Social Links in CTA Banner', 'beyondresad' ) );
							?>
						</div>
						<div class="br-grid-2" style="margin-top:12px;">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_cta_eyebrow]" value="<?php echo esc_attr( $opt['about_cta_eyebrow'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_cta_heading]" value="<?php echo esc_attr( $opt['about_cta_heading'] ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Description', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( $opt_key ); ?>[about_cta_description]"><?php echo esc_textarea( $opt['about_cta_description'] ); ?></textarea></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_cta_primary_text]" value="<?php echo esc_attr( $opt['about_cta_primary_text'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_cta_primary_url]" value="<?php echo esc_attr( $opt['about_cta_primary_url'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_cta_secondary_text]" value="<?php echo esc_attr( $opt['about_cta_secondary_text'] ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( $opt_key ); ?>[about_cta_secondary_url]" value="<?php echo esc_attr( $opt['about_cta_secondary_url'] ); ?>" /></label>
						</div>
						<div class="br-repeater-wrap">
							<div class="br-repeater-head">
								<h3><?php esc_html_e( 'About Page Social Links', 'beyondresad' ); ?></h3>
								<button type="button" id="br-add-about-social" class="button"><?php esc_html_e( '+ Add Social', 'beyondresad' ); ?></button>
							</div>
							<div id="br-about-social-list" class="br-home-repeat-list" style="margin-top:0;">
								<?php foreach ( $about_social as $absi => $absoc ) : ?>
									<div class="br-home-item-row" data-br-home-row="about_page_social">
										<div class="br-home-item-head">
											<strong data-br-home-title><?php printf( esc_html__( 'Social #%d', 'beyondresad' ), (int) ( $absi + 1 ) ); ?></strong>
											<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
										</div>
										<div class="br-home-grid-social">
											<label class="br-field"><span><?php esc_html_e( 'Platform', 'beyondresad' ); ?></span>
												<select data-br-key="platform" name="<?php echo esc_attr( "{$opt_key}[about_social_links][{$absi}][platform]" ); ?>">
													<?php foreach ( $social_platforms as $pkey => $plabel ) : ?>
														<option value="<?php echo esc_attr( $pkey ); ?>" <?php selected( (string) ( $absoc['platform'] ?? 'globe' ), $pkey ); ?>><?php echo esc_html( $plabel ); ?></option>
													<?php endforeach; ?>
												</select>
											</label>
											<label class="br-field"><span><?php esc_html_e( 'Profile URL', 'beyondresad' ); ?></span><input type="url" data-br-key="url" name="<?php echo esc_attr( "{$opt_key}[about_social_links][{$absi}][url]" ); ?>" value="<?php echo esc_attr( (string) ( $absoc['url'] ?? '' ) ); ?>" placeholder="https://..." /></label>
											<input type="hidden" data-br-key="label" name="<?php echo esc_attr( "{$opt_key}[about_social_links][{$absi}][label]" ); ?>" value="<?php echo esc_attr( (string) ( $absoc['label'] ?? '' ) ); ?>" />
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>

					<div class="br-step-nav">
						<button type="button" class="br-btn-ghost" data-br-jump="home"><?php esc_html_e( '← 8. Home Page', 'beyondresad' ); ?></button>
						<button type="button" class="br-btn-ghost" data-br-jump="contact"><?php esc_html_e( '10. Contact Page →', 'beyondresad' ); ?></button>
					</div>
				</section>

				<!-- 10. Contact Page (6 Editable Sections — Strictly Zero Forms) -->
				<section class="br-panel" data-br-panel="contact" data-br-title="10. <?php esc_attr_e( 'Contact Page', 'beyondresad' ); ?>">
					<div class="br-panel-head">
						<div>
							<p class="br-kicker br-mono"><?php esc_html_e( 'Section 10 of 13', 'beyondresad' ); ?></p>
							<h1><?php esc_html_e( 'Contact Page', 'beyondresad' ); ?></h1>
							<p><?php esc_html_e( 'Zero contact forms on this page. Manage every direct contact channel (WhatsApp, Email, Phone, Telegram, Booking Link, LinkedIn, Messenger, X, Instagram & more), availability, hours, routing, socials, and FAQ.', 'beyondresad' ); ?></p>
						</div>
					</div>

					<!-- 10.1 Hero & Availability -->
					<div class="br-card">
						<div class="br-card-head">
							<div>
								<h2><?php esc_html_e( '1. Hero & Quick Availability', 'beyondresad' ); ?></h2>
								<p><?php esc_html_e( 'Intro headline, buttons, right availability summary card, and 4 quick facts.', 'beyondresad' ); ?></p>
							</div>
						</div>
						<?php $render_switch( 'contact_hero_enabled', __( 'Show Contact Hero', 'beyondresad' ) ); ?>
						<div class="br-grid-2">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_hero_eyebrow]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_hero_eyebrow'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_hero_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_hero_heading'] ?? '' ) ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Lead Description', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[contact_hero_lead]" ); ?>" rows="3"><?php echo esc_textarea( (string) ( $opt['contact_hero_lead'] ?? '' ) ); ?></textarea></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_primary_cta_text]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_primary_cta_text'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button URL', 'beyondresad' ); ?></span><input type="url" name="<?php echo esc_attr( "{$opt_key}[contact_primary_cta_url]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_primary_cta_url'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_secondary_cta_text]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_secondary_cta_text'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button URL', 'beyondresad' ); ?></span><input type="url" name="<?php echo esc_attr( "{$opt_key}[contact_secondary_cta_url]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_secondary_cta_url'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Status Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_status_label]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_status_label'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Status Value', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_status_value]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_status_value'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Reply Time Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_response_label]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_response_label'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Reply Time Value', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_response_value]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_response_value'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Working Window Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_hours_short_label]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_hours_short_label'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Working Window Value', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_hours_short_value]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_hours_short_value'] ?? '' ) ); ?>" /></label>
						</div>
						<div class="br-divider"></div>
						<div class="br-grid-2">
							<?php for ( $cf = 1; $cf <= 4; $cf++ ) : ?>
								<div class="br-contact-grid-pair">
									<label class="br-field"><span><?php echo esc_html( "Fact {$cf} Label" ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_fact{$cf}_label]" ); ?>" value="<?php echo esc_attr( (string) ( $opt[ "contact_fact{$cf}_label" ] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php echo esc_html( "Fact {$cf} Value" ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_fact{$cf}_value]" ); ?>" value="<?php echo esc_attr( (string) ( $opt[ "contact_fact{$cf}_value" ] ?? '' ) ); ?>" /></label>
								</div>
							<?php endfor; ?>
						</div>
					</div>

					<!-- 10.2 Direct Contact Channels Repeater -->
					<div class="br-card">
						<div class="br-card-head">
							<div>
								<h2><?php esc_html_e( '2. Direct Contact Channels Directory', 'beyondresad' ); ?></h2>
								<p><?php esc_html_e( 'Add up to 12 direct contact channels (supports https://, mailto:, tel: links and optional Copy button).', 'beyondresad' ); ?></p>
							</div>
							<button type="button" id="br-add-contact-channel" class="button"><?php esc_html_e( '+ Add Channel', 'beyondresad' ); ?></button>
						</div>
						<?php $render_switch( 'contact_channels_enabled', __( 'Show Direct Channels Grid', 'beyondresad' ) ); ?>
						<div class="br-grid-3">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_channels_eyebrow]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_channels_eyebrow'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_channels_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_channels_heading'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_channels_subtitle]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_channels_subtitle'] ?? '' ) ); ?>" /></label>
						</div>
						<div id="br-contact-channels-list" class="br-home-repeat-list">
							<?php foreach ( $contact_channels as $ci => $ch ) : ?>
								<div class="br-home-item-row" data-br-home-row="contact_channels">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php echo esc_html( 'Channel #' . ( $ci + 1 ) ); ?></strong>
										<div style="display:flex;align-items:center;gap:12px;">
											<label class="br-contact-copy-flag">
												<input type="checkbox" data-br-key="copyable" name="<?php echo esc_attr( "{$opt_key}[contact_channels][{$ci}][copyable]" ); ?>" value="1" <?php checked( ! empty( $ch['copyable'] ) ); ?> />
												<span><?php esc_html_e( 'Copy button', 'beyondresad' ); ?></span>
											</label>
											<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
										</div>
									</div>
									<div class="br-contact-grid-ch-top">
										<label class="br-field">
											<span><?php esc_html_e( 'Icon', 'beyondresad' ); ?></span>
											<select data-br-key="icon" name="<?php echo esc_attr( "{$opt_key}[contact_channels][{$ci}][icon]" ); ?>">
												<?php foreach ( $contact_ic_opts as $ic_k => $ic_lbl ) : ?>
													<option value="<?php echo esc_attr( $ic_k ); ?>" <?php selected( (string) ( $ch['icon'] ?? 'message' ), $ic_k ); ?>><?php echo esc_html( $ic_lbl ); ?></option>
												<?php endforeach; ?>
											</select>
										</label>
										<label class="br-field"><span><?php esc_html_e( 'Category', 'beyondresad' ); ?></span><input type="text" data-br-key="category" name="<?php echo esc_attr( "{$opt_key}[contact_channels][{$ci}][category]" ); ?>" value="<?php echo esc_attr( (string) ( $ch['category'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Title', 'beyondresad' ); ?></span><input type="text" data-br-key="title" name="<?php echo esc_attr( "{$opt_key}[contact_channels][{$ci}][title]" ); ?>" value="<?php echo esc_attr( (string) ( $ch['title'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Handle / Number / Email', 'beyondresad' ); ?></span><input type="text" data-br-key="value" name="<?php echo esc_attr( "{$opt_key}[contact_channels][{$ci}][value]" ); ?>" value="<?php echo esc_attr( (string) ( $ch['value'] ?? '' ) ); ?>" /></label>
									</div>
									<div class="br-contact-grid-ch-bot">
										<label class="br-field"><span><?php esc_html_e( 'Button Text', 'beyondresad' ); ?></span><input type="text" data-br-key="action_label" name="<?php echo esc_attr( "{$opt_key}[contact_channels][{$ci}][action_label]" ); ?>" value="<?php echo esc_attr( (string) ( $ch['action_label'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Direct URL (https://, mailto:, tel:)', 'beyondresad' ); ?></span><input type="text" data-br-key="url" name="<?php echo esc_attr( "{$opt_key}[contact_channels][{$ci}][url]" ); ?>" value="<?php echo esc_attr( (string) ( $ch['url'] ?? '' ) ); ?>" /></label>
									</div>
									<label class="br-field"><span><?php esc_html_e( 'Short Description', 'beyondresad' ); ?></span><input type="text" data-br-key="note" name="<?php echo esc_attr( "{$opt_key}[contact_channels][{$ci}][note]" ); ?>" value="<?php echo esc_attr( (string) ( $ch['note'] ?? '' ) ); ?>" /></label>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- 10.3 Video Call Spotlight & Prep Checklist -->
					<div class="br-card">
						<div class="br-card-head">
							<div>
								<h2><?php esc_html_e( '3. Video Call Spotlight & Checklist', 'beyondresad' ); ?></h2>
								<p><?php esc_html_e( 'Direct booking call-to-action paired with a quick message checklist (up to 6 items).', 'beyondresad' ); ?></p>
							</div>
							<button type="button" id="br-add-contact-prep" class="button"><?php esc_html_e( '+ Add Checklist Item', 'beyondresad' ); ?></button>
						</div>
						<?php $render_switch( 'contact_meeting_enabled', __( 'Show Meeting Spotlight', 'beyondresad' ) ); ?>
						<div class="br-grid-2">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_meeting_eyebrow]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_meeting_eyebrow'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_meeting_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_meeting_heading'] ?? '' ) ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Description', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[contact_meeting_description]" ); ?>" rows="3"><?php echo esc_textarea( (string) ( $opt['contact_meeting_description'] ?? '' ) ); ?></textarea></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Meta Line', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_meeting_meta]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_meeting_meta'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_meeting_primary_text]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_meeting_primary_text'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button URL', 'beyondresad' ); ?></span><input type="url" name="<?php echo esc_attr( "{$opt_key}[contact_meeting_primary_url]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_meeting_primary_url'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_meeting_secondary_text]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_meeting_secondary_text'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button URL', 'beyondresad' ); ?></span><input type="url" name="<?php echo esc_attr( "{$opt_key}[contact_meeting_secondary_url]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_meeting_secondary_url'] ?? '' ) ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Checklist Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_prep_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_prep_heading'] ?? '' ) ); ?>" /></label>
						</div>
						<div id="br-contact-prep-list" class="br-home-repeat-list">
							<?php foreach ( $contact_prep as $pi => $pr ) : ?>
								<div class="br-home-item-row" data-br-home-row="contact_prep">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php echo esc_html( 'Item #' . ( $pi + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<div class="br-contact-grid-pair">
										<label class="br-field"><span><?php esc_html_e( 'Label', 'beyondresad' ); ?></span><input type="text" data-br-key="label" name="<?php echo esc_attr( "{$opt_key}[contact_prep_items][{$pi}][label]" ); ?>" value="<?php echo esc_attr( (string) ( $pr['label'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Detail', 'beyondresad' ); ?></span><input type="text" data-br-key="detail" name="<?php echo esc_attr( "{$opt_key}[contact_prep_items][{$pi}][detail]" ); ?>" value="<?php echo esc_attr( (string) ( $pr['detail'] ?? '' ) ); ?>" /></label>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- 10.4 Social Profiles Grid -->
					<div class="br-card">
						<div class="br-card-head">
							<div>
								<h2><?php esc_html_e( '4. Social Profiles Grid', 'beyondresad' ); ?></h2>
								<p><?php esc_html_e( 'Independent social & community links for the Contact page (up to 14).', 'beyondresad' ); ?></p>
							</div>
							<button type="button" id="br-add-contact-social" class="button"><?php esc_html_e( '+ Add Profile', 'beyondresad' ); ?></button>
						</div>
						<?php $render_switch( 'contact_social_enabled', __( 'Show Social Profiles Section', 'beyondresad' ) ); ?>
						<div class="br-grid-3">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_social_eyebrow]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_social_eyebrow'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_social_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_social_heading'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_social_subtitle]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_social_subtitle'] ?? '' ) ); ?>" /></label>
						</div>
						<div id="br-contact-social-list" class="br-home-repeat-list">
							<?php foreach ( $contact_social as $csi => $csoc ) : ?>
								<div class="br-home-item-row" data-br-home-row="contact_social">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php echo esc_html( 'Social #' . ( $csi + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<div class="br-home-grid-social">
										<label class="br-field">
											<span><?php esc_html_e( 'Platform', 'beyondresad' ); ?></span>
											<select data-br-key="platform" name="<?php echo esc_attr( "{$opt_key}[contact_social_links][{$csi}][platform]" ); ?>">
												<?php foreach ( $platforms as $pk => $pl ) : ?>
													<option value="<?php echo esc_attr( $pk ); ?>" <?php selected( (string) ( $csoc['platform'] ?? 'globe' ), $pk ); ?>><?php echo esc_html( $pl ); ?></option>
												<?php endforeach; ?>
											</select>
										</label>
										<label class="br-field"><span><?php esc_html_e( 'Profile URL', 'beyondresad' ); ?></span><input type="url" data-br-key="url" name="<?php echo esc_attr( "{$opt_key}[contact_social_links][{$csi}][url]" ); ?>" value="<?php echo esc_attr( (string) ( $csoc['url'] ?? '' ) ); ?>" placeholder="https://..." /></label>
										<input type="hidden" data-br-key="label" name="<?php echo esc_attr( "{$opt_key}[contact_social_links][{$csi}][label]" ); ?>" value="<?php echo esc_attr( (string) ( $csoc['label'] ?? '' ) ); ?>" />
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- 10.5 Location, Hours & Inquiry Routing -->
					<div class="br-card">
						<div class="br-card-head">
							<div>
								<h2><?php esc_html_e( '5. Location, Working Hours & Routing', 'beyondresad' ); ?></h2>
								<p><?php esc_html_e( 'Base office info, weekly availability hours, and best channel by inquiry type.', 'beyondresad' ); ?></p>
							</div>
						</div>
						<?php $render_switch( 'contact_details_enabled', __( 'Show Details Section', 'beyondresad' ) ); ?>
						<div class="br-grid-2">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_details_eyebrow]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_details_eyebrow'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_details_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_details_heading'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Location Title', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_office_title]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_office_title'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Office / Base Address', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_office_address]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_office_address'] ?? '' ) ); ?>" /></label>
							<label class="br-field br-full"><span><?php esc_html_e( 'Location Note', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_office_note]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_office_note'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Map Link Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_office_map_label]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_office_map_label'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Map Link URL', 'beyondresad' ); ?></span><input type="url" name="<?php echo esc_attr( "{$opt_key}[contact_office_map_url]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_office_map_url'] ?? '' ) ); ?>" /></label>
						</div>

						<div class="br-divider"></div>
						<div class="br-card-head" style="margin:0 0 8px;padding:12px 14px;border:1px solid #E2ECF8;border-radius:10px;">
							<input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_hours_title]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_hours_title'] ?? 'Working Hours' ) ); ?>" style="max-width:280px;height:36px;" />
							<button type="button" id="br-add-contact-hour" class="button"><?php esc_html_e( '+ Add Hour Row', 'beyondresad' ); ?></button>
						</div>
						<div id="br-contact-hours-list" class="br-home-repeat-list">
							<?php foreach ( $contact_hours as $hi => $hr ) : ?>
								<div class="br-home-item-row" data-br-home-row="contact_hours">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php echo esc_html( 'Hour #' . ( $hi + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<div class="br-contact-grid-pair">
										<label class="br-field"><span><?php esc_html_e( 'Day(s)', 'beyondresad' ); ?></span><input type="text" data-br-key="label" name="<?php echo esc_attr( "{$opt_key}[contact_hours_rows][{$hi}][label]" ); ?>" value="<?php echo esc_attr( (string) ( $hr['label'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Hours', 'beyondresad' ); ?></span><input type="text" data-br-key="detail" name="<?php echo esc_attr( "{$opt_key}[contact_hours_rows][{$hi}][detail]" ); ?>" value="<?php echo esc_attr( (string) ( $hr['detail'] ?? '' ) ); ?>" /></label>
									</div>
								</div>
							<?php endforeach; ?>
						</div>

						<div class="br-divider"></div>
						<div class="br-card-head" style="margin:0 0 8px;padding:12px 14px;border:1px solid #E2ECF8;border-radius:10px;">
							<input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_routing_title]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_routing_title'] ?? 'Best Channel by Inquiry' ) ); ?>" style="max-width:280px;height:36px;" />
							<button type="button" id="br-add-contact-route" class="button"><?php esc_html_e( '+ Add Routing Row', 'beyondresad' ); ?></button>
						</div>
						<div id="br-contact-routing-list" class="br-home-repeat-list">
							<?php foreach ( $contact_routing as $ri => $rt ) : ?>
								<div class="br-home-item-row" data-br-home-row="contact_routing">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php echo esc_html( 'Route #' . ( $ri + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<div class="br-contact-grid-pair">
										<label class="br-field"><span><?php esc_html_e( 'Inquiry Type', 'beyondresad' ); ?></span><input type="text" data-br-key="label" name="<?php echo esc_attr( "{$opt_key}[contact_routing_rows][{$ri}][label]" ); ?>" value="<?php echo esc_attr( (string) ( $rt['label'] ?? '' ) ); ?>" /></label>
										<label class="br-field"><span><?php esc_html_e( 'Recommended Channel', 'beyondresad' ); ?></span><input type="text" data-br-key="detail" name="<?php echo esc_attr( "{$opt_key}[contact_routing_rows][{$ri}][detail]" ); ?>" value="<?php echo esc_attr( (string) ( $rt['detail'] ?? '' ) ); ?>" /></label>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- 10.6 Contact FAQ -->
					<div class="br-card">
						<div class="br-card-head">
							<div>
								<h2><?php esc_html_e( '6. Contact FAQ', 'beyondresad' ); ?></h2>
								<p><?php esc_html_e( 'Short answers shown at the bottom of the Contact page (up to 10 FAQs).', 'beyondresad' ); ?></p>
							</div>
							<button type="button" id="br-add-contact-faq" class="button"><?php esc_html_e( '+ Add FAQ', 'beyondresad' ); ?></button>
						</div>
						<?php $render_switch( 'contact_faq_enabled', __( 'Show Contact FAQ', 'beyondresad' ) ); ?>
						<div class="br-grid-3">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_faq_eyebrow]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_faq_eyebrow'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_faq_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_faq_heading'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Subtitle', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[contact_faq_subtitle]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['contact_faq_subtitle'] ?? '' ) ); ?>" /></label>
						</div>
						<div id="br-contact-faq-list" class="br-home-repeat-list">
							<?php foreach ( $contact_faqs as $cfi => $cfq ) : ?>
								<div class="br-home-item-row" data-br-home-row="contact_faqs">
									<div class="br-home-item-head">
										<strong data-br-home-title><?php echo esc_html( 'FAQ #' . ( $cfi + 1 ) ); ?></strong>
										<button type="button" class="button br-remove-row"><?php esc_html_e( 'Remove', 'beyondresad' ); ?></button>
									</div>
									<label class="br-field"><span><?php esc_html_e( 'Question', 'beyondresad' ); ?></span><input type="text" data-br-key="question" name="<?php echo esc_attr( "{$opt_key}[contact_faqs][{$cfi}][question]" ); ?>" value="<?php echo esc_attr( (string) ( $cfq['question'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Answer', 'beyondresad' ); ?></span><textarea data-br-key="answer" name="<?php echo esc_attr( "{$opt_key}[contact_faqs][{$cfi}][answer]" ); ?>" rows="2"><?php echo esc_textarea( (string) ( $cfq['answer'] ?? '' ) ); ?></textarea></label>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="br-step-nav">
						<button type="button" class="br-btn-ghost" data-br-jump="about"><?php esc_html_e( '← 9. About Page', 'beyondresad' ); ?></button>
						<button type="button" class="br-btn-ghost" data-br-jump="blog"><?php esc_html_e( '11. Blog Page →', 'beyondresad' ); ?></button>
					</div>
				</section>

				<!-- 11. Blog Page & Single Article Reader -->
				<section class="br-panel" data-br-panel="blog" data-br-title="11. <?php esc_attr_e( 'Blog Page', 'beyondresad' ); ?>">
					<div class="br-panel-head">
						<div class="br-panel-intro">
							<span class="br-title-badge" aria-hidden="true">11</span>
							<div>
								<p class="br-kicker br-mono"><?php esc_html_e( 'Section 11 of 13', 'beyondresad' ); ?></p>
								<h1><?php esc_html_e( 'Blog Page & Single Article Reader', 'beyondresad' ); ?></h1>
								<p><?php esc_html_e( 'Customize the Blog archive layout (templates/template-blog.php & index.php) and the full Single Post reader (single.php). Publish articles from WordPress Posts → Add New.', 'beyondresad' ); ?></p>
							</div>
						</div>
					</div>

					<div class="br-card">
						<h3><?php esc_html_e( '1. Blog Hero & Archive Controls', 'beyondresad' ); ?></h3>
						<div class="br-switch-list">
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Blog Hero', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[blog_hero_enabled]" ); ?>" value="1" <?php checked( ! empty( $opt['blog_hero_enabled'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Live Search Bar', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[blog_show_search]" ); ?>" value="1" <?php checked( ! empty( $opt['blog_show_search'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Category Filter Tabs', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[blog_show_category_filter]" ); ?>" value="1" <?php checked( ! empty( $opt['blog_show_category_filter'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Featured Lead Article', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[blog_show_featured]" ); ?>" value="1" <?php checked( ! empty( $opt['blog_show_featured'] ) ); ?> /><span class="br-slider"></span></span></label>
						</div>
						<div class="br-grid-2" style="margin-top:16px">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow Kicker', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[blog_hero_eyebrow]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['blog_hero_eyebrow'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Featured Essay Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[blog_featured_eyebrow]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['blog_featured_eyebrow'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Main Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[blog_hero_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['blog_hero_heading'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Grid Columns (Desktop)', 'beyondresad' ); ?></span>
								<select name="<?php echo esc_attr( "{$opt_key}[blog_posts_per_row]" ); ?>">
									<option value="3" <?php selected( 3, (int) ( $opt['blog_posts_per_row'] ?? 3 ) ); ?>><?php esc_html_e( '3 Columns (Magazine Grid)', 'beyondresad' ); ?></option>
									<option value="2" <?php selected( 2, (int) ( $opt['blog_posts_per_row'] ?? 3 ) ); ?>><?php esc_html_e( '2 Columns (Wide Editorial)', 'beyondresad' ); ?></option>
								</select>
							</label>
						</div>
						<label class="br-field" style="margin-top:12px"><span><?php esc_html_e( 'Lead Description', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[blog_hero_lead]" ); ?>" rows="2"><?php echo esc_textarea( (string) ( $opt['blog_hero_lead'] ?? '' ) ); ?></textarea></label>
					</div>

					<div class="br-card">
						<h3><?php esc_html_e( '2. Single Article Reading Experience (single.php)', 'beyondresad' ); ?></h3>
						<div class="br-switch-list">
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Reading Progress Bar', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[blog_single_show_progress]" ); ?>" value="1" <?php checked( ! empty( $opt['blog_single_show_progress'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Sticky Table of Contents', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[blog_single_show_toc]" ); ?>" value="1" <?php checked( ! empty( $opt['blog_single_show_toc'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Copy Link & Share Buttons', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[blog_single_show_share]" ); ?>" value="1" <?php checked( ! empty( $opt['blog_single_show_share'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Author Bio Card', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[blog_single_show_author_box]" ); ?>" value="1" <?php checked( ! empty( $opt['blog_single_show_author_box'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Related Articles Section', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[blog_single_show_related]" ); ?>" value="1" <?php checked( ! empty( $opt['blog_single_show_related'] ) ); ?> /><span class="br-slider"></span></span></label>
						</div>
						<div class="br-grid-2" style="margin-top:16px">
							<label class="br-field"><span><?php esc_html_e( 'Back Link Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[blog_single_back_label]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['blog_single_back_label'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Author Name', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[blog_single_author_name]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['blog_single_author_name'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Author Role', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[blog_single_author_role]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['blog_single_author_role'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Author Avatar URL (optional)', 'beyondresad' ); ?></span><input type="url" name="<?php echo esc_attr( "{$opt_key}[blog_single_author_image_url]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['blog_single_author_image_url'] ?? '' ) ); ?>" placeholder="https://..." /></label>
						</div>
						<label class="br-field" style="margin-top:12px"><span><?php esc_html_e( 'Author Bio', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[blog_single_author_bio]" ); ?>" rows="2"><?php echo esc_textarea( (string) ( $opt['blog_single_author_bio'] ?? '' ) ); ?></textarea></label>
					</div>

					<div class="br-card">
						<h3><?php esc_html_e( '3. Blog Bottom Consultation Banner', 'beyondresad' ); ?></h3>
						<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Consultation Banner', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[blog_cta_enabled]" ); ?>" value="1" <?php checked( ! empty( $opt['blog_cta_enabled'] ) ); ?> /><span class="br-slider"></span></span></label>
						<div class="br-grid-2" style="margin-top:16px">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[blog_cta_eyebrow]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['blog_cta_eyebrow'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[blog_cta_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['blog_cta_heading'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[blog_cta_primary_text]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['blog_cta_primary_text'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[blog_cta_primary_url]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['blog_cta_primary_url'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[blog_cta_secondary_text]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['blog_cta_secondary_text'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[blog_cta_secondary_url]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['blog_cta_secondary_url'] ?? '' ) ); ?>" /></label>
						</div>
						<label class="br-field" style="margin-top:12px"><span><?php esc_html_e( 'Description', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[blog_cta_description]" ); ?>" rows="2"><?php echo esc_textarea( (string) ( $opt['blog_cta_description'] ?? '' ) ); ?></textarea></label>
					</div>

					<div class="br-step-nav">
						<button type="button" class="br-btn-ghost" data-br-jump="contact"><?php esc_html_e( '← 10. Contact Page', 'beyondresad' ); ?></button>
						<button type="button" class="br-btn-ghost" data-br-jump="cases"><?php esc_html_e( '12. Case Studies →', 'beyondresad' ); ?></button>
					</div>
				</section>

				<!-- 12. Case Studies Page & Deep-Dive Reader -->
				<?php
				$cs_stats_list = is_array( $opt['cases_summary_stats'] ?? null ) ? array_values( $opt['cases_summary_stats'] ) : $defaults['cases_summary_stats'];
				$cs_items_list = is_array( $opt['case_studies'] ?? null ) ? array_values( $opt['case_studies'] ) : $defaults['case_studies'];
				$cs_cover_opts = beyondresad_get_case_cover_options();
				?>
				<section class="br-panel" data-br-panel="cases" data-br-title="12. <?php esc_attr_e( 'Case Studies', 'beyondresad' ); ?>">
					<div class="br-panel-head">
						<div class="br-panel-intro">
							<span class="br-title-badge" aria-hidden="true">12</span>
							<div>
								<p class="br-kicker br-mono"><?php esc_html_e( 'Section 12 of 13', 'beyondresad' ); ?></p>
								<h1><?php esc_html_e( 'Case Studies Page & Deep-Dive Reader', 'beyondresad' ); ?></h1>
								<p><?php esc_html_e( 'Manage the Case Studies listing page (templates/template-case-studies.php) and interactive ?case=slug deep-dive breakdowns with growth charts.', 'beyondresad' ); ?></p>
							</div>
						</div>
					</div>

					<div class="br-card">
						<h3><?php esc_html_e( '1. Hero & Layout Controls', 'beyondresad' ); ?></h3>
						<div class="br-switch-list">
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Case Studies Hero', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[cases_hero_enabled]" ); ?>" value="1" <?php checked( ! empty( $opt['cases_hero_enabled'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show 4-Column Proof Strip', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[cases_show_summary_strip]" ); ?>" value="1" <?php checked( ! empty( $opt['cases_show_summary_strip'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Industry Filter Tabs', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[cases_show_filter]" ); ?>" value="1" <?php checked( ! empty( $opt['cases_show_filter'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Featured Lead Case Study', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[cases_show_featured]" ); ?>" value="1" <?php checked( ! empty( $opt['cases_show_featured'] ) ); ?> /><span class="br-slider"></span></span></label>
						</div>
						<div class="br-grid-2" style="margin-top:16px">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow Kicker', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[cases_hero_eyebrow]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['cases_hero_eyebrow'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Featured Lead Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[cases_featured_label]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['cases_featured_label'] ?? '' ) ); ?>" /></label>
						</div>
						<label class="br-field" style="margin-top:12px"><span><?php esc_html_e( 'Main Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[cases_hero_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['cases_hero_heading'] ?? '' ) ); ?>" /></label>
						<label class="br-field" style="margin-top:12px"><span><?php esc_html_e( 'Lead Description', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[cases_hero_lead]" ); ?>" rows="2"><?php echo esc_textarea( (string) ( $opt['cases_hero_lead'] ?? '' ) ); ?></textarea></label>
					</div>

					<div class="br-card">
						<h3><?php esc_html_e( '2. Proof Strip Statistics (up to 4)', 'beyondresad' ); ?></h3>
						<?php for ( $si = 0; $si < 4; $si++ ) : ?>
							<?php $st_row = $cs_stats_list[ $si ] ?? array( 'value' => '', 'suffix' => '', 'label' => '' ); ?>
							<div class="br-grid-2" style="margin-top:10px">
								<div style="display:grid;grid-template-columns:1fr 90px;gap:8px">
									<label class="br-field"><span><?php echo esc_html( sprintf( __( 'Stat #%d Value', 'beyondresad' ), $si + 1 ) ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[cases_summary_stats][{$si}][value]" ); ?>" value="<?php echo esc_attr( (string) $st_row['value'] ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Suffix', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[cases_summary_stats][{$si}][suffix]" ); ?>" value="<?php echo esc_attr( (string) $st_row['suffix'] ); ?>" /></label>
								</div>
								<label class="br-field"><span><?php esc_html_e( 'Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[cases_summary_stats][{$si}][label]" ); ?>" value="<?php echo esc_attr( (string) $st_row['label'] ); ?>" /></label>
							</div>
						<?php endfor; ?>
					</div>

					<div class="br-card">
						<h3><?php esc_html_e( '3. Bottom Consultation Banner', 'beyondresad' ); ?></h3>
						<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Consultation Banner', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[cases_cta_enabled]" ); ?>" value="1" <?php checked( ! empty( $opt['cases_cta_enabled'] ) ); ?> /><span class="br-slider"></span></span></label>
						<div class="br-grid-2" style="margin-top:16px">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[cases_cta_eyebrow]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['cases_cta_eyebrow'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[cases_cta_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['cases_cta_heading'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[cases_cta_primary_text]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['cases_cta_primary_text'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[cases_cta_primary_url]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['cases_cta_primary_url'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[cases_cta_secondary_text]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['cases_cta_secondary_text'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[cases_cta_secondary_url]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['cases_cta_secondary_url'] ?? '' ) ); ?>" /></label>
						</div>
						<label class="br-field" style="margin-top:12px"><span><?php esc_html_e( 'Description', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[cases_cta_description]" ); ?>" rows="2"><?php echo esc_textarea( (string) ( $opt['cases_cta_description'] ?? '' ) ); ?></textarea></label>
					</div>

					<div class="br-card">
						<h3><?php echo esc_html( sprintf( __( '4. Documented Case Studies (%d)', 'beyondresad' ), count( $cs_items_list ) ) ); ?></h3>
						<?php foreach ( $cs_items_list as $ci => $cs ) : ?>
							<div style="border:1px solid #DCE8F7;border-radius:12px;padding:14px;margin-top:14px;background:#F8FAFE">
								<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:10px">
									<strong><?php echo esc_html( sprintf( '#%d · %s (%s)', $ci + 1, (string) ( $cs['client'] ?? '' ), (string) ( $cs['industry'] ?? '' ) ) ); ?></strong>
									<label style="display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600">
										<input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][featured]" ); ?>" value="1" <?php checked( ! empty( $cs['featured'] ) ); ?> />
										<?php esc_html_e( 'Featured Lead', 'beyondresad' ); ?>
									</label>
								</div>
								<input type="hidden" name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][slug]" ); ?>" value="<?php echo esc_attr( (string) ( $cs['slug'] ?? '' ) ); ?>" />
								<div class="br-grid-2">
									<label class="br-field"><span><?php esc_html_e( 'Title', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][title]" ); ?>" value="<?php echo esc_attr( (string) ( $cs['title'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Client', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][client]" ); ?>" value="<?php echo esc_attr( (string) ( $cs['client'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Industry', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][industry]" ); ?>" value="<?php echo esc_attr( (string) ( $cs['industry'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Service Focus', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][service]" ); ?>" value="<?php echo esc_attr( (string) ( $cs['service'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Market', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][market]" ); ?>" value="<?php echo esc_attr( (string) ( $cs['market'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Timeframe', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][timeframe]" ); ?>" value="<?php echo esc_attr( (string) ( $cs['timeframe'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Headline Stat', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][headline_stat]" ); ?>" value="<?php echo esc_attr( (string) ( $cs['headline_stat'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Headline Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][headline_label]" ); ?>" value="<?php echo esc_attr( (string) ( $cs['headline_label'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Secondary Stat', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][secondary_stat]" ); ?>" value="<?php echo esc_attr( (string) ( $cs['secondary_stat'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Secondary Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][secondary_label]" ); ?>" value="<?php echo esc_attr( (string) ( $cs['secondary_label'] ?? '' ) ); ?>" /></label>
								</div>
								<div class="br-grid-2" style="margin-top:8px">
									<label class="br-field"><span><?php esc_html_e( 'Cover Image', 'beyondresad' ); ?></span>
										<select name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][cover_image]" ); ?>">
											<?php foreach ( $cs_cover_opts as $ckey => $cmeta ) : ?>
												<option value="<?php echo esc_attr( $ckey ); ?>" <?php selected( $ckey, (string) ( $cs['cover_image'] ?? 'case-saas-analytics' ) ); ?>><?php echo esc_html( $cmeta['label'] ); ?></option>
											<?php endforeach; ?>
										</select>
									</label>
									<label class="br-field"><span><?php esc_html_e( 'Quote Author', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][quote_author]" ); ?>" value="<?php echo esc_attr( (string) ( $cs['quote_author'] ?? '' ) ); ?>" /></label>
								</div>
								<label class="br-field" style="margin-top:8px"><span><?php esc_html_e( 'Summary', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][summary]" ); ?>" rows="2"><?php echo esc_textarea( (string) ( $cs['summary'] ?? '' ) ); ?></textarea></label>
								<div class="br-grid-2" style="margin-top:8px">
									<label class="br-field"><span><?php esc_html_e( '01. The Challenge', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][challenge]" ); ?>" rows="2"><?php echo esc_textarea( (string) ( $cs['challenge'] ?? '' ) ); ?></textarea></label>
									<label class="br-field"><span><?php esc_html_e( '02. Strategic Approach', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][strategy]" ); ?>" rows="2"><?php echo esc_textarea( (string) ( $cs['strategy'] ?? '' ) ); ?></textarea></label>
								</div>
								<label class="br-field" style="margin-top:8px"><span><?php esc_html_e( 'Client Quote', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[case_studies][{$ci}][quote]" ); ?>" rows="2"><?php echo esc_textarea( (string) ( $cs['quote'] ?? '' ) ); ?></textarea></label>
							</div>
						<?php endforeach; ?>
					</div>

					<div class="br-step-nav">
						<button type="button" class="br-btn-ghost" data-br-jump="blog"><?php esc_html_e( '← 11. Blog Page', 'beyondresad' ); ?></button>
						<button type="button" class="br-btn-ghost" data-br-jump="reviews"><?php esc_html_e( '13. Client Reviews →', 'beyondresad' ); ?></button>
					</div>
				</section>

				<!-- 13. Client Reviews Page -->
				<?php
				$rv_stats_list = is_array( $opt['reviews_stats'] ?? null ) ? array_values( $opt['reviews_stats'] ) : $defaults['reviews_stats'];
				$rv_plat_list  = is_array( $opt['reviews_platforms'] ?? null ) ? array_values( $opt['reviews_platforms'] ) : $defaults['reviews_platforms'];
				$rv_items_list = is_array( $opt['client_reviews'] ?? null ) ? array_values( $opt['client_reviews'] ) : $defaults['client_reviews'];
				?>
				<section class="br-panel" data-br-panel="reviews" data-br-title="13. <?php esc_attr_e( 'Client Reviews', 'beyondresad' ); ?>">
					<div class="br-panel-head">
						<div class="br-panel-intro">
							<span class="br-title-badge" aria-hidden="true">13</span>
							<div>
								<p class="br-kicker br-mono"><?php esc_html_e( 'Section 13 of 13', 'beyondresad' ); ?></p>
								<h1><?php esc_html_e( 'Client Reviews Page', 'beyondresad' ); ?></h1>
								<p><?php esc_html_e( 'Manage the Client Reviews page (templates/template-client-reviews.php): overall rating breakdown card, proof strip, featured story, verified platforms, and individual reviews.', 'beyondresad' ); ?></p>
							</div>
						</div>
					</div>

					<div class="br-card">
						<h3><?php esc_html_e( '1. Hero & Rating Breakdown Card', 'beyondresad' ); ?></h3>
						<div class="br-switch-list">
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Reviews Hero', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[reviews_hero_enabled]" ); ?>" value="1" <?php checked( ! empty( $opt['reviews_hero_enabled'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Rating Summary Card', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[reviews_show_summary_card]" ); ?>" value="1" <?php checked( ! empty( $opt['reviews_show_summary_card'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show 4-Column Proof Strip', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[reviews_show_stats_strip]" ); ?>" value="1" <?php checked( ! empty( $opt['reviews_show_stats_strip'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Featured Client Story', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[reviews_show_featured]" ); ?>" value="1" <?php checked( ! empty( $opt['reviews_show_featured'] ) ); ?> /><span class="br-slider"></span></span></label>
							<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Service Filter, Search & Sort', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[reviews_show_filter]" ); ?>" value="1" <?php checked( ! empty( $opt['reviews_show_filter'] ) ); ?> /><span class="br-slider"></span></span></label>
						</div>
						<div class="br-grid-2" style="margin-top:16px">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow Kicker', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_hero_eyebrow]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['reviews_hero_eyebrow'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Featured Story Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_featured_label]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['reviews_featured_label'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Overall Rating Score (e.g. 4.9)', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_overall_score]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['reviews_overall_score'] ?? '4.9' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Rating Count Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_count_label]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['reviews_count_label'] ?? '' ) ); ?>" /></label>
						</div>
						<label class="br-field" style="margin-top:12px"><span><?php esc_html_e( 'Main Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_hero_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['reviews_hero_heading'] ?? '' ) ); ?>" /></label>
						<label class="br-field" style="margin-top:12px"><span><?php esc_html_e( 'Lead Description', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[reviews_hero_lead]" ); ?>" rows="2"><?php echo esc_textarea( (string) ( $opt['reviews_hero_lead'] ?? '' ) ); ?></textarea></label>
					</div>

					<div class="br-card">
						<h3><?php esc_html_e( '2. Proof Strip Statistics (up to 4)', 'beyondresad' ); ?></h3>
						<?php for ( $rsi = 0; $rsi < 4; $rsi++ ) : ?>
							<?php $rst_row = $rv_stats_list[ $rsi ] ?? array( 'value' => '', 'suffix' => '', 'label' => '' ); ?>
							<div class="br-grid-2" style="margin-top:10px">
								<div style="display:grid;grid-template-columns:1fr 90px;gap:8px">
									<label class="br-field"><span><?php echo esc_html( sprintf( __( 'Stat #%d Value', 'beyondresad' ), $rsi + 1 ) ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_stats][{$rsi}][value]" ); ?>" value="<?php echo esc_attr( (string) $rst_row['value'] ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Suffix', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_stats][{$rsi}][suffix]" ); ?>" value="<?php echo esc_attr( (string) $rst_row['suffix'] ); ?>" /></label>
								</div>
								<label class="br-field"><span><?php esc_html_e( 'Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_stats][{$rsi}][label]" ); ?>" value="<?php echo esc_attr( (string) $rst_row['label'] ); ?>" /></label>
							</div>
						<?php endfor; ?>
					</div>

					<div class="br-card">
						<h3><?php esc_html_e( '3. Verified Review Platforms', 'beyondresad' ); ?></h3>
						<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Platforms Strip', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[reviews_show_platforms]" ); ?>" value="1" <?php checked( ! empty( $opt['reviews_show_platforms'] ) ); ?> /><span class="br-slider"></span></span></label>
						<label class="br-field" style="margin-top:12px"><span><?php esc_html_e( 'Section Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_platforms_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['reviews_platforms_heading'] ?? '' ) ); ?>" /></label>
						<?php for ( $pi = 0; $pi < max( 4, count( $rv_plat_list ) ); $pi++ ) : ?>
							<?php $pl_row = $rv_plat_list[ $pi ] ?? array( 'id' => 'rp-' . ( $pi + 1 ), 'name' => '', 'rating' => '', 'count_label' => '', 'url' => '#contact' ); ?>
							<div class="br-grid-2" style="margin-top:10px;padding-top:10px;border-top:1px solid #E6EFFA">
								<input type="hidden" name="<?php echo esc_attr( "{$opt_key}[reviews_platforms][{$pi}][id]" ); ?>" value="<?php echo esc_attr( (string) ( $pl_row['id'] ?? 'rp-' . ( $pi + 1 ) ) ); ?>" />
								<label class="br-field"><span><?php echo esc_html( sprintf( __( 'Platform #%d Name', 'beyondresad' ), $pi + 1 ) ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_platforms][{$pi}][name]" ); ?>" value="<?php echo esc_attr( (string) ( $pl_row['name'] ?? '' ) ); ?>" /></label>
								<label class="br-field"><span><?php esc_html_e( 'Rating (e.g. 5.0)', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_platforms][{$pi}][rating]" ); ?>" value="<?php echo esc_attr( (string) ( $pl_row['rating'] ?? '' ) ); ?>" /></label>
								<label class="br-field"><span><?php esc_html_e( 'Count Label', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_platforms][{$pi}][count_label]" ); ?>" value="<?php echo esc_attr( (string) ( $pl_row['count_label'] ?? '' ) ); ?>" /></label>
								<label class="br-field"><span><?php esc_html_e( 'Profile URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_platforms][{$pi}][url]" ); ?>" value="<?php echo esc_attr( (string) ( $pl_row['url'] ?? '' ) ); ?>" /></label>
							</div>
						<?php endfor; ?>
					</div>

					<div class="br-card">
						<h3><?php esc_html_e( '4. Bottom Consultation Banner', 'beyondresad' ); ?></h3>
						<label class="br-switch-row"><span><strong><?php esc_html_e( 'Show Consultation Banner', 'beyondresad' ); ?></strong></span><span class="br-toggle"><input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[reviews_cta_enabled]" ); ?>" value="1" <?php checked( ! empty( $opt['reviews_cta_enabled'] ) ); ?> /><span class="br-slider"></span></span></label>
						<div class="br-grid-2" style="margin-top:16px">
							<label class="br-field"><span><?php esc_html_e( 'Eyebrow', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_cta_eyebrow]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['reviews_cta_eyebrow'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Heading', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_cta_heading]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['reviews_cta_heading'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_cta_primary_text]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['reviews_cta_primary_text'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Primary Button URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_cta_primary_url]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['reviews_cta_primary_url'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button Text', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_cta_secondary_text]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['reviews_cta_secondary_text'] ?? '' ) ); ?>" /></label>
							<label class="br-field"><span><?php esc_html_e( 'Secondary Button URL', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[reviews_cta_secondary_url]" ); ?>" value="<?php echo esc_attr( (string) ( $opt['reviews_cta_secondary_url'] ?? '' ) ); ?>" /></label>
						</div>
						<label class="br-field" style="margin-top:12px"><span><?php esc_html_e( 'Description', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[reviews_cta_description]" ); ?>" rows="2"><?php echo esc_textarea( (string) ( $opt['reviews_cta_description'] ?? '' ) ); ?></textarea></label>
					</div>

					<div class="br-card">
						<h3><?php echo esc_html( sprintf( __( '5. Client Reviews (%d)', 'beyondresad' ), count( $rv_items_list ) ) ); ?></h3>
						<?php foreach ( $rv_items_list as $rvi => $rv ) : ?>
							<div style="border:1px solid #DCE8F7;border-radius:12px;padding:14px;margin-top:14px;background:#F8FAFE">
								<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:10px">
									<strong><?php echo esc_html( sprintf( '#%d · %s (%s)', $rvi + 1, (string) ( $rv['name'] ?? '' ), (string) ( $rv['company'] ?? '' ) ) ); ?></strong>
									<label style="display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600">
										<input type="checkbox" name="<?php echo esc_attr( "{$opt_key}[client_reviews][{$rvi}][featured]" ); ?>" value="1" <?php checked( ! empty( $rv['featured'] ) ); ?> />
										<?php esc_html_e( 'Featured Story', 'beyondresad' ); ?>
									</label>
								</div>
								<input type="hidden" name="<?php echo esc_attr( "{$opt_key}[client_reviews][{$rvi}][id]" ); ?>" value="<?php echo esc_attr( (string) ( $rv['id'] ?? 'rev-' . ( $rvi + 1 ) ) ); ?>" />
								<div class="br-grid-2">
									<label class="br-field"><span><?php esc_html_e( 'Client Name', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[client_reviews][{$rvi}][name]" ); ?>" value="<?php echo esc_attr( (string) ( $rv['name'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Role', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[client_reviews][{$rvi}][role]" ); ?>" value="<?php echo esc_attr( (string) ( $rv['role'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Company', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[client_reviews][{$rvi}][company]" ); ?>" value="<?php echo esc_attr( (string) ( $rv['company'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Service Category', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[client_reviews][{$rvi}][service]" ); ?>" value="<?php echo esc_attr( (string) ( $rv['service'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Platform', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[client_reviews][{$rvi}][platform]" ); ?>" value="<?php echo esc_attr( (string) ( $rv['platform'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Date (e.g. Mar 2026)', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[client_reviews][{$rvi}][date]" ); ?>" value="<?php echo esc_attr( (string) ( $rv['date'] ?? '' ) ); ?>" /></label>
									<label class="br-field"><span><?php esc_html_e( 'Star Rating', 'beyondresad' ); ?></span>
										<select name="<?php echo esc_attr( "{$opt_key}[client_reviews][{$rvi}][rating]" ); ?>">
											<?php for ( $st_v = 5; $st_v >= 1; $st_v-- ) : ?>
												<option value="<?php echo esc_attr( (string) $st_v ); ?>" <?php selected( (int) ( $rv['rating'] ?? 5 ), $st_v ); ?>><?php echo esc_html( sprintf( _n( '%d Star', '%d Stars', $st_v, 'beyondresad' ), $st_v ) ); ?></option>
											<?php endfor; ?>
										</select>
									</label>
									<label class="br-field"><span><?php esc_html_e( 'Linked Case Study Slug (optional)', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[client_reviews][{$rvi}][case_study_slug]" ); ?>" value="<?php echo esc_attr( (string) ( $rv['case_study_slug'] ?? '' ) ); ?>" /></label>
								</div>
								<label class="br-field" style="margin-top:8px"><span><?php esc_html_e( 'Documented Result Headline', 'beyondresad' ); ?></span><input type="text" name="<?php echo esc_attr( "{$opt_key}[client_reviews][{$rvi}][result_headline]" ); ?>" value="<?php echo esc_attr( (string) ( $rv['result_headline'] ?? '' ) ); ?>" /></label>
								<label class="br-field" style="margin-top:8px"><span><?php esc_html_e( 'Review Quote', 'beyondresad' ); ?></span><textarea name="<?php echo esc_attr( "{$opt_key}[client_reviews][{$rvi}][quote]" ); ?>" rows="3"><?php echo esc_textarea( (string) ( $rv['quote'] ?? '' ) ); ?></textarea></label>
							</div>
						<?php endforeach; ?>
					</div>

					<div class="br-step-nav">
						<button type="button" class="br-btn-ghost" data-br-jump="cases"><?php esc_html_e( '← 12. Case Studies', 'beyondresad' ); ?></button>
						<button type="submit" class="br-btn-primary"><?php esc_html_e( 'Save All Changes', 'beyondresad' ); ?></button>
					</div>
				</section>
			</main>
		</form>
	</div>
	<?php
}
