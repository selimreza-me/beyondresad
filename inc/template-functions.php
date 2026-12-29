<?php
/**
 * Header Mega Menu Walker, WhatsApp Float & Smart Mobile Bottom Dock
 *
 * @package Beyondresad
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper returning small crisp inline chevron SVGs for submenu indicators.
 *
 * @param string $dir 'down' or 'right'.
 * @return string
 */
function beyondresad_chevron_svg( $dir = 'down' ) {
	if ( 'right' === $dir ) {
		return '<svg class="beyondresad-submenu-icon is-nested" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>';
	}
	return '<svg class="beyondresad-submenu-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
}

/**
 * Accessible desktop navigation walker supporting multi-level sub-menus with chevron indicators.
 */
class Beyondresad_Mega_Menu_Walker extends Walker_Nav_Menu {
	/**
	 * Start level wrapper.
	 *
	 * @param string        $output Output buffer.
	 * @param int           $depth  Menu depth.
	 * @param stdClass|null $args   Menu arguments.
	 * @return void
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$classes = ( 0 === $depth ) ? 'beyondresad-submenu beyondresad-submenu-lvl-1' : 'beyondresad-submenu beyondresad-submenu-nested';
		$output .= "\n{$indent}<ul class=\"{$classes}\" role=\"menu\">\n";
	}

	/**
	 * Render individual desktop nav link with automatic chevron icon if it has children.
	 *
	 * @param string        $output Output buffer.
	 * @param WP_Post       $item   Menu item.
	 * @param int           $depth  Depth.
	 * @param stdClass|null $args   Menu args.
	 * @param int           $id     Item ID.
	 * @return void
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$indent       = ( $depth ) ? str_repeat( "\t", $depth ) : '';
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = ! empty( $args->walker->has_children ) || in_array( 'menu-item-has-children', $classes, true );
		$class_names  = implode( ' ', array_filter( apply_filters( 'nav_menu_css_class', $classes, $item, $args, $depth ) ) );
		$output      .= $indent . '<li class="' . esc_attr( $class_names ) . '">';

		$atts           = array();
		$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : ( '_blank' === $atts['target'] ? 'noopener noreferrer' : '' );
		$atts['href']   = ! empty( $item->url ) ? beyondresad_safe_url( $item->url ) : '#';
		if ( $has_children ) {
			$atts['aria-haspopup'] = 'menu';
			$atts['aria-expanded'] = 'false';
		}

		$attr_str = '';
		foreach ( $atts as $attr => $value ) {
			if ( '' !== $value ) {
				$value     = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attr_str .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$icon  = $has_children ? beyondresad_chevron_svg( 0 === $depth ? 'down' : 'right' ) : '';

		$item_output  = $args->before ?? '';
		$item_output .= '<a' . $attr_str . '><span>' . esc_html( $title ) . '</span>' . $icon . '</a>';
		$item_output .= $args->after ?? '';

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}
}

/**
 * Accessible mobile drawer menu walker with smooth accordion chevron buttons.
 */
class Beyondresad_Drawer_Menu_Walker extends Walker_Nav_Menu {
	/**
	 * Start nested drawer submenu list.
	 *
	 * @param string        $output Output buffer.
	 * @param int           $depth  Depth.
	 * @param stdClass|null $args   Args.
	 * @return void
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$output .= "\n{$indent}<ul class=\"sub-menu beyondresad-drawer-sub\">\n";
	}

	/**
	 * Render drawer item row with split accordion toggle when item has children.
	 *
	 * @param string        $output Output buffer.
	 * @param WP_Post       $item   Item.
	 * @param int           $depth  Depth.
	 * @param stdClass|null $args   Args.
	 * @param int           $id     Item ID.
	 * @return void
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$indent       = ( $depth ) ? str_repeat( "\t", $depth ) : '';
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = ! empty( $args->walker->has_children ) || in_array( 'menu-item-has-children', $classes, true );
		$class_names  = implode( ' ', array_filter( apply_filters( 'nav_menu_css_class', $classes, $item, $args, $depth ) ) );
		$output      .= $indent . '<li class="' . esc_attr( $class_names ) . '">';

		$href  = ! empty( $item->url ) ? beyondresad_safe_url( $item->url ) : '#';
		$title = apply_filters( 'the_title', $item->title, $item->ID );

		$output .= '<div class="beyondresad-drawer-row">';
		$output .= '<a href="' . esc_url( $href ) . '">' . esc_html( $title ) . '</a>';
		if ( $has_children ) {
			$output .= '<button type="button" class="beyondresad-drawer-subtoggle" data-beyondresad-subtoggle aria-expanded="false" aria-label="' . esc_attr( sprintf( __( 'Toggle %s submenu', 'beyondresad' ), $title ) ) . '">' . beyondresad_chevron_svg( 'down' ) . '</button>';
		}
		$output .= '</div>';
	}
}

/**
 * Render clean nested fallback primary navigation when no WordPress Menu is assigned.
 *
 * @param bool $is_drawer Whether rendering inside mobile left drawer.
 * @return void
 */
function beyondresad_render_fallback_primary_menu( $is_drawer = false ) {
	$default_items = array(
		array( 'label' => 'Home', 'url' => home_url( '/' ) ),
		array(
			'label'    => 'SEO Services',
			'url'      => '#services',
			'children' => array(
				array(
					'label'    => 'Technical SEO',
					'url'      => '#technical-seo',
					'children' => array(
						array( 'label' => 'Core Web Vitals', 'url' => '#core-web-vitals' ),
						array( 'label' => 'Crawl & Indexing', 'url' => '#crawl-indexing' ),
						array( 'label' => 'Schema Markup', 'url' => '#schema-markup' ),
					),
				),
				array( 'label' => 'On-Page SEO', 'url' => '#on-page-seo' ),
				array( 'label' => 'Local SEO', 'url' => '#local-seo' ),
				array( 'label' => 'Ecommerce SEO', 'url' => '#ecommerce-seo' ),
				array( 'label' => 'AI SEO / AEO / GEO', 'url' => '#ai-seo' ),
			),
		),
		array(
			'label'    => 'Case Studies',
			'url'      => '#case-studies',
			'children' => array(
				array( 'label' => 'SaaS Organic Growth', 'url' => '#case-saas' ),
				array( 'label' => 'Ecommerce Revenue', 'url' => '#case-ecom' ),
			),
		),
		array( 'label' => 'About', 'url' => '#about' ),
		array( 'label' => 'Blog', 'url' => '#blog' ),
	);

	$render_list = static function ( $items, $depth ) use ( &$render_list, $is_drawer ) {
		if ( 0 === $depth ) {
			echo '<ul class="' . ( $is_drawer ? 'beyondresad-drawer-menu' : 'beyondresad-menu' ) . '">';
		} elseif ( $is_drawer ) {
			echo '<ul class="sub-menu beyondresad-drawer-sub">';
		} else {
			$sub_cls = ( 1 === $depth ) ? 'beyondresad-submenu beyondresad-submenu-lvl-1' : 'beyondresad-submenu beyondresad-submenu-nested';
			echo '<ul class="' . esc_attr( $sub_cls ) . '" role="menu">';
		}
		foreach ( $items as $it ) {
			$label    = trim( (string) ( $it['label'] ?? '' ) );
			$url      = beyondresad_safe_url( (string) ( $it['url'] ?? '#' ) );
			$children = ( ! empty( $it['children'] ) && is_array( $it['children'] ) ) ? $it['children'] : array();
			if ( '' === $label ) {
				continue;
			}
			$has_kids = ! empty( $children ) && $depth < 2;
			echo '<li class="' . ( $has_kids ? 'menu-item-has-children' : '' ) . '">';
			if ( $is_drawer ) {
				echo '<div class="beyondresad-drawer-row">';
				echo '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
				if ( $has_kids ) {
					echo '<button type="button" class="beyondresad-drawer-subtoggle" data-beyondresad-subtoggle aria-expanded="false" aria-label="' . esc_attr( sprintf( __( 'Toggle %s submenu', 'beyondresad' ), $label ) ) . '">' . beyondresad_chevron_svg( 'down' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				echo '</div>';
			} else {
				$icon = $has_kids ? beyondresad_chevron_svg( 0 === $depth ? 'down' : 'right' ) : '';
				echo '<a href="' . esc_url( $url ) . '"' . ( $has_kids ? ' aria-haspopup="menu" aria-expanded="false"' : '' ) . '><span>' . esc_html( $label ) . '</span>' . $icon . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			if ( $has_kids ) {
				$render_list( $children, $depth + 1 );
			}
			echo '</li>';
		}
		echo '</ul>';
	};

	$render_list( $default_items, 0 );
}

/**
 * Render floating WhatsApp conversion button when enabled.
 *
 * @return void
 */
function beyondresad_render_whatsapp_float() {
	if ( ! beyondresad_get_option( 'whatsapp_enabled', true ) ) {
		return;
	}
	$show_desktop = (bool) beyondresad_get_option( 'whatsapp_show_desktop', true );
	$show_mobile  = (bool) beyondresad_get_option( 'whatsapp_show_mobile', true );
	if ( ! $show_desktop && ! $show_mobile ) {
		return;
	}
	$wa_url = beyondresad_get_whatsapp_url();
	if ( '' === $wa_url ) {
		return;
	}
	$vis_class       = ( $show_desktop && $show_mobile ) ? '' : ( $show_desktop ? ' br-tb-desktop' : ' br-tb-mobile' );
	$pos             = ( 'left' === beyondresad_get_option( 'whatsapp_position', 'right' ) ) ? 'is-left' : 'is-right';
	$text            = (string) beyondresad_get_option( 'whatsapp_text', 'Chat on WhatsApp' );
	$show_mobile_txt = (bool) beyondresad_get_option( 'whatsapp_show_mobile_text', false );
	$use_gradient    = (bool) beyondresad_get_option( 'whatsapp_use_gradient', true );
	$custom_color    = sanitize_hex_color( (string) beyondresad_get_option( 'whatsapp_custom_color', '#16A34A' ) ) ?: '#16A34A';
	$classes         = 'beyondresad-whatsapp-float ' . $pos . ( $show_mobile_txt ? ' show-mobile-text' : '' ) . $vis_class;
	$inline_style    = $use_gradient ? '' : 'background-image:none;background-color:' . $custom_color . ';';
	?>
	<a class="<?php echo esc_attr( $classes ); ?>"
	   href="<?php echo esc_url( $wa_url ); ?>"
	   <?php echo '' !== $inline_style ? 'style="' . esc_attr( $inline_style ) . '"' : ''; ?>
	   target="_blank"
	   rel="noopener noreferrer"
	   aria-label="<?php echo esc_attr( $text ); ?>">
		<?php echo beyondresad_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span><?php echo esc_html( $text ); ?></span>
	</a>
	<?php
}
add_action( 'wp_footer', 'beyondresad_render_whatsapp_float' );

/**
 * Render cute transparent floating mobile bottom dock.
 *
 * @return void
 */
function beyondresad_render_mobile_cta_bar() {
	if ( ! beyondresad_get_option( 'mobile_bar_enabled', true ) ) {
		return;
	}
	$items = beyondresad_get_option( 'mobile_bar_items', array() );
	if ( empty( $items ) || ! is_array( $items ) ) {
		return;
	}

	$grad_start = sanitize_hex_color( beyondresad_get_option( 'gradient_btn_start' ) ) ?: '#02B3DF';
	$grad_mid   = sanitize_hex_color( beyondresad_get_option( 'color_bright' ) ) ?: '#0183E5';
	$grad_end   = sanitize_hex_color( beyondresad_get_option( 'gradient_btn_end' ) ) ?: '#0076D6';
	?>
	<nav class="beyondresad-mobile-bar" style="grid-template-columns: repeat(<?php echo count( $items ); ?>, minmax(0, 1fr));" aria-label="<?php esc_attr_e( 'Mobile quick actions', 'beyondresad' ); ?>">
		<svg width="0" height="0" style="position:absolute;pointer-events:none;" aria-hidden="true">
			<defs>
				<linearGradient id="br-wp-dock-grad" x1="0%" y1="0%" x2="100%" y2="100%">
					<stop offset="0%" stop-color="<?php echo esc_attr( $grad_start ); ?>" />
					<stop offset="55%" stop-color="<?php echo esc_attr( $grad_mid ); ?>" />
					<stop offset="100%" stop-color="<?php echo esc_attr( $grad_end ); ?>" />
				</linearGradient>
			</defs>
		</svg>
		<?php
		foreach ( $items as $item ) :
			$label     = (string) ( $item['label'] ?? '' );
			$icon      = (string) ( $item['icon'] ?? 'home' );
			$target    = (string) ( $item['auto_target'] ?? 'home' );
			$is_active = beyondresad_is_mobile_item_active( $item );
			$active_cl = $is_active ? 'is-active' : '';
			if ( 'auto' === ( $item['link_mode'] ?? 'auto' ) && 'menu' === $target ) :
				?>
				<button type="button" class="beyondresad-mobile-item <?php echo esc_attr( $active_cl ); ?>" data-beyondresad-mobile-toggle aria-expanded="false">
					<?php echo beyondresad_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="beyondresad-mobile-label"><?php echo esc_html( $label ); ?></span>
					<span class="beyondresad-mobile-dot" aria-hidden="true"></span>
				</button>
			<?php else : ?>
				<a class="beyondresad-mobile-item <?php echo esc_attr( $active_cl ); ?>" href="<?php echo esc_url( beyondresad_resolve_mobile_item_url( $item ) ); ?>" <?php echo $is_active ? 'aria-current="page"' : ''; ?>>
					<?php echo beyondresad_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="beyondresad-mobile-label"><?php echo esc_html( $label ); ?></span>
					<span class="beyondresad-mobile-dot" aria-hidden="true"></span>
				</a>
			<?php endif; ?>
		<?php endforeach; ?>
	</nav>
	<?php
}
add_action( 'wp_footer', 'beyondresad_render_mobile_cta_bar' );
