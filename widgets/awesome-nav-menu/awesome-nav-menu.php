<?php
/**
 * Awesome Navigation Menu Widget.
 *
 * @package AwesomeWidgetsElementor
 * @since   3.2.0
 */

namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Widget_Base;
use Elementor\Icons_Manager;

if ( ! class_exists( __NAMESPACE__ . '\AWEA_Nav_Walker' ) ) {
	/**
	 * Custom Menu Walker supporting submenu indicators, column icons, badges, descriptions, and ARIA attributes.
	 */
	class AWEA_Nav_Walker extends \Walker_Nav_Menu {
		private $show_indicator;
		private $column_icon;

		public function __construct( $show_indicator = true, $column_icon = [] ) {
			$this->show_indicator = (bool) $show_indicator;
			$this->column_icon    = is_array( $column_icon ) ? $column_icon : [];
		}

		public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
			$raw_classes = empty( $item->classes ) ? [] : (array) $item->classes;
			$classes     = $raw_classes;
			$classes[]   = 'menu-item-' . $item->ID;

			$badge_text = '';
			$filtered   = [];
			foreach ( $classes as $cls ) {
				if ( 0 === strpos( $cls, 'awea-badge-' ) ) {
					$badge_text = str_replace( '-', ' ', substr( $cls, strlen( 'awea-badge-' ) ) );
				} else {
					$filtered[] = $cls;
				}
			}

			$has_children = in_array( 'menu-item-has-children', $filtered, true );

			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
			$class_names = implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $filtered ), $item, $args, $depth ) );
			$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
			$item_id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );
			$item_id = $item_id ? ' id="' . esc_attr( $item_id ) . '"' : '';

			$output .= '<li' . $item_id . $class_names . '>';

			$atts           = [];
			$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
			$atts['target'] = ! empty( $item->target ) ? $item->target : '';
			if ( '_blank' === $item->target && empty( $item->xfn ) ) {
				$atts['rel'] = 'noopener noreferrer';
			} else {
				$atts['rel'] = $item->xfn;
			}
			$atts['href']         = ! empty( $item->url ) ? $item->url : '';
			$atts['aria-current'] = $item->current ? 'page' : '';

			if ( $has_children ) {
				$atts['aria-haspopup'] = 'true';
				$atts['aria-expanded'] = 'false';
			}

			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
			$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( is_scalar( $value ) && '' !== $value && false !== $value ) {
					$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
					$attributes .= ' ' . $attr . '="' . $value . '"';
				}
			}

			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
			$title = apply_filters( 'the_title', $item->title, $item->ID );
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
			$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

			$desc_text = ( $depth > 0 && ! empty( $item->description ) ) ? trim( $item->description ) : '';

			$item_output  = $args->before ?? '';
			$item_output .= '<a' . $attributes . '>';

			if ( 0 === $depth && ! empty( $this->column_icon['value'] ) ) {
				ob_start();
				Icons_Manager::render_icon( $this->column_icon, [ 'aria-hidden' => 'true' ] );
				$col_ico_html = ob_get_clean();
				if ( ! empty( $col_ico_html ) ) {
					$item_output .= '<span class="awea-col-icon" aria-hidden="true">' . $col_ico_html . '</span>';
				}
			}

			$item_output .= '<span class="awea-menu-text-col">';
			$item_output .= '<span class="awea-menu-label-row">';
			$item_output .= '<span class="awea-menu-label">' . ( $args->link_before ?? '' ) . wp_kses_post( $title ) . ( $args->link_after ?? '' ) . '</span>';

			if ( '' !== $badge_text ) {
				$item_output .= '<span class="awea-nav-pill-badge">' . esc_html( $badge_text ) . '</span>';
			}

			$item_output .= '</span>';

			if ( '' !== $desc_text ) {
				$item_output .= '<span class="awea-menu-desc">' . esc_html( $desc_text ) . '</span>';
			}

			$item_output .= '</span>';

			if ( $has_children && $this->show_indicator ) {
				$item_output .= '<span class="awea-sub-indicator" aria-hidden="true">';
				$item_output .= '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>';
				$item_output .= '</span>';
			}

			$item_output .= '</a>';
			$item_output .= $args->after ?? '';

			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
			$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
		}
	}
}

class Widget_Awesome_Nav_Menu extends Widget_Base {

	public function get_name() {
		return 'awesome-nav-menu';
	}

	public function get_title() {
		return esc_html__( 'Nav Menu', 'awesome-widgets-elementor' );
	}

	public function get_icon() {
		return 'eicon-nav-menu';
	}

	public function get_categories() {
		return [ 'awesome-widgets-elementor', 'awesome-header-footer' ];
	}

	public function get_keywords() {
		return [ 'awea', 'nav', 'menu', 'navigation', 'header', 'navbar', 'links', 'mobile', 'drawer', 'cta' ];
	}

	public function get_style_depends() {
		return [ 'awesome-nav-menu' ];
	}

	public function get_script_depends() {
		return [ 'awesome-nav-menu' ];
	}

	protected function register_controls() {

		/* ==========================================================================
		   CONTENT TAB: 1. MENU
		   ========================================================================== */
		$this->start_controls_section(
			'awea_nm_section_content',
			[
				'label' => esc_html__( 'Menu', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$menus        = wp_get_nav_menus();
		$menu_options = [];
		if ( ! empty( $menus ) && ! is_wp_error( $menus ) ) {
			foreach ( $menus as $menu ) {
				$menu_options[ $menu->term_id ] = $menu->name;
			}
		}

		$this->add_control(
			'awea_nm_selected_menu',
			[
				'label'       => esc_html__( 'Select Menu', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => $menu_options,
				'default'     => ! empty( $menu_options ) ? array_key_first( $menu_options ) : '',
				'description' => empty( $menu_options ) ? esc_html__( 'Create a menu in Appearance > Menus.', 'awesome-widgets-elementor' ) : '',
			]
		);

		$this->add_control(
			'awea_nm_max_depth',
			[
				'label'   => esc_html__( 'Submenu Levels', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '0',
				'options' => [
					'0' => esc_html__( 'All Levels', 'awesome-widgets-elementor' ),
					'2' => esc_html__( '1 Dropdown Level', 'awesome-widgets-elementor' ),
					'1' => esc_html__( 'Top Links Only', 'awesome-widgets-elementor' ),
				],
			]
		);

		$this->add_control(
			'awea_nm_submenu_trigger',
			[
				'label'        => esc_html__( 'Dropdown Open', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'hover',
				'options'      => [
					'hover' => esc_html__( 'Hover & Click', 'awesome-widgets-elementor' ),
					'click' => esc_html__( 'Click Only', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-nav-open-',
			]
		);

		$this->add_responsive_control(
			'awea_nm_menu_layout',
			[
				'label'                => esc_html__( 'Direction', 'awesome-widgets-elementor' ),
				'type'                 => Controls_Manager::CHOOSE,
				'separator'            => 'before',
				'options'              => [
					'row'    => [
						'title' => esc_html__( 'Horizontal', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-ellipsis-h',
					],
					'column' => [
						'title' => esc_html__( 'Column', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-ellipsis-v',
					],
				],
				'default'              => 'row',
				'prefix_class'         => 'awea-nav-layout-',
				'selectors_dictionary' => [
					'row'    => 'flex-direction: row; align-items: center;',
					'column' => 'flex-direction: column; align-items: stretch;',
				],
				'selectors'            => [
					'{{WRAPPER}} .awea-nav-menu-list' => '{{VALUE}}',
				],
			]
		);

		$this->add_control(
			'awea_nm_column_icon',
			[
				'label'     => esc_html__( 'Column Icon (All Items)', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-angle-right',
					'library' => 'fa-solid',
				],
				'condition' => [
					'awea_nm_menu_layout' => 'column',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_menu_align',
			[
				'label'     => esc_html__( 'Alignment', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start'    => [
						'title' => esc_html__( 'Left', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center'        => [
						'title' => esc_html__( 'Center', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-text-align-center',
					],
					'flex-end'      => [
						'title' => esc_html__( 'Right', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-text-align-right',
					],
					'space-between' => [
						'title' => esc_html__( 'Spread', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'default'   => 'flex-start',
				'selectors' => [
					'{{WRAPPER}} .awea-nav-menu-list' => 'justify-content: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_hover_style',
			[
				'label'        => esc_html__( 'Hover Style', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'pill',
				'separator'    => 'before',
				'options'      => [
					'none'      => esc_html__( 'Color Only', 'awesome-widgets-elementor' ),
					'pill'      => esc_html__( 'Soft Pill', 'awesome-widgets-elementor' ),
					'underline' => esc_html__( 'Bottom Line', 'awesome-widgets-elementor' ),
					'overline'  => esc_html__( 'Top Line', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-nav-hover-',
			]
		);

		$this->add_control(
			'awea_nm_show_submenu_indicator',
			[
				'label'        => esc_html__( 'Dropdown Arrow', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'prefix_class' => 'awea-has-indicator-',
			]
		);

		$this->add_control(
			'awea_nm_sticky_header',
			[
				'label'        => esc_html__( 'Sticky Top', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'awea-nav-sticky-',
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT TAB: 2. ACTION BUTTON
		   ========================================================================== */
		$this->start_controls_section(
			'awea_nm_section_extras',
			[
				'label' => esc_html__( 'Action Button', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_nm_show_cta',
			[
				'label'        => esc_html__( 'Show Button', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'awea_nm_cta_text',
			[
				'label'     => esc_html__( 'Button Text', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Get Started', 'awesome-widgets-elementor' ),
				'dynamic'   => [ 'active' => true ],
				'condition' => [ 'awea_nm_show_cta' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_nm_cta_link',
			[
				'label'     => esc_html__( 'Button Link', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::URL,
				'dynamic'   => [ 'active' => true ],
				'default'   => [ 'url' => '#' ],
				'condition' => [ 'awea_nm_show_cta' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_nm_cta_icon',
			[
				'label'     => esc_html__( 'Button Icon', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::ICONS,
				'condition' => [ 'awea_nm_show_cta' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT TAB: 3. MOBILE MENU
		   ========================================================================== */
		$this->start_controls_section(
			'awea_nm_section_mobile_menu',
			[
				'label' => esc_html__( 'Mobile Menu', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_nm_enable_mobile_breakpoint',
			[
				'label'        => esc_html__( 'Collapse At', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'mobile',
				'options'      => [
					'none'   => esc_html__( 'Never', 'awesome-widgets-elementor' ),
					'tablet' => esc_html__( 'Tablet (991px)', 'awesome-widgets-elementor' ),
					'mobile' => esc_html__( 'Mobile (767px)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-nav-breakpoint-',
			]
		);

		$this->add_responsive_control(
			'awea_nm_mobile_toggle_align',
			[
				'label'     => esc_html__( 'Button Align', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Left', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-text-align-center',
					],
					'flex-end'   => [
						'title' => esc_html__( 'Right', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'default'   => 'flex-end',
				'condition' => [
					'awea_nm_enable_mobile_breakpoint!' => 'none',
				],
				'selectors' => [
					'{{WRAPPER}} .awea-mobile-toggle-wrapper' => 'justify-content: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_toggle_label',
			[
				'label'       => esc_html__( 'Button Label', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Menu', 'awesome-widgets-elementor' ),
				'condition'   => [
					'awea_nm_enable_mobile_breakpoint!' => 'none',
				],
			]
		);

		$this->add_control(
			'awea_nm_close_on_click',
			[
				'label'        => esc_html__( 'Close on Click', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'awea_nm_enable_mobile_breakpoint!' => 'none',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE TAB: 1. TOP LINKS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_nm_section_style_main_items',
			[
				'label' => esc_html__( 'Top Links', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_nm_menu_typography',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
				'selector' => '{{WRAPPER}} ul.awea-nav-menu-list > li > a',
			]
		);

		$this->add_responsive_control(
			'awea_nm_menu_item_spacing',
			[
				'label'      => esc_html__( 'Link Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 60 ],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 8,
				],
				'selectors'  => [
					'{{WRAPPER}} ul.awea-nav-menu-list' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_item_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem' ],
				'default'    => [
					'top'      => '8',
					'right'    => '16',
					'bottom'   => '8',
					'left'     => '16',
					'unit'     => 'px',
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} ul.awea-nav-menu-list > li > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_item_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'rem', '%' ],
				'default'    => [
					'top'      => '10',
					'right'    => '10',
					'bottom'   => '10',
					'left'     => '10',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} ul.awea-nav-menu-list > li > a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_nm_menu_state_tabs' );

		$this->start_controls_tab(
			'awea_nm_menu_tab_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_nm_menu_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} ul.awea-nav-menu-list > li > a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_menu_bg_color',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} ul.awea-nav-menu-list > li > a' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_nm_menu_tab_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_nm_menu_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} ul.awea-nav-menu-list > li > a:hover, {{WRAPPER}} ul.awea-nav-menu-list > li:hover > a, {{WRAPPER}} ul.awea-nav-menu-list > li > a:focus-visible' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_menu_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} ul.awea-nav-menu-list > li > a:hover, {{WRAPPER}} ul.awea-nav-menu-list > li:hover > a, {{WRAPPER}} ul.awea-nav-menu-list > li > a:focus-visible' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_nm_menu_tab_active',
			[ 'label' => esc_html__( 'Active', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_nm_menu_color_active',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} ul.awea-nav-menu-list > li.current-menu-item > a, {{WRAPPER}} ul.awea-nav-menu-list > li.current-menu-ancestor > a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_menu_bg_active',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} ul.awea-nav-menu-list > li.current-menu-item > a, {{WRAPPER}} ul.awea-nav-menu-list > li.current-menu-ancestor > a' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_menu_border_active',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} ul.awea-nav-menu-list > li.current-menu-item > a, {{WRAPPER}} ul.awea-nav-menu-list > li.current-menu-ancestor > a' => 'border: 1px solid {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_control(
			'awea_nm_col_icon_style_heading',
			[
				'label'     => esc_html__( 'Column Icon', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'awea_nm_menu_layout' => 'column',
				],
			]
		);

		$this->add_control(
			'awea_nm_col_icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'condition' => [
					'awea_nm_menu_layout' => 'column',
				],
				'selectors' => [
					'{{WRAPPER}} .awea-col-icon'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .awea-col-icon svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_col_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 10, 'max' => 32 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 15 ],
				'condition'  => [
					'awea_nm_menu_layout' => 'column',
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-col-icon i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .awea-col-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_badge_style_heading',
			[
				'label'     => esc_html__( 'Item Badges', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_nm_pill_badge_color',
			[
				'label'     => esc_html__( 'Badge Text', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-nav-pill-badge' => 'color: {{VALUE}}; border-color: color-mix(in srgb, {{VALUE}} 25%, transparent); background-color: color-mix(in srgb, {{VALUE}} 12%, transparent);',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE TAB: 2. ARROW
		   ========================================================================== */
		$this->start_controls_section(
			'awea_nm_section_style_indicator',
			[
				'label'     => esc_html__( 'Arrow', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'awea_nm_show_submenu_indicator' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_indicator_size',
			[
				'label'      => esc_html__( 'Arrow Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 8, 'max' => 24 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 14 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-sub-indicator' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_indicator_gap',
			[
				'label'      => esc_html__( 'Icon Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 20 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 6 ],
				'selectors'  => [
					'{{WRAPPER}} ul.awea-nav-menu-list > li > a' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_indicator_color',
			[
				'label'     => esc_html__( 'Arrow Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-sub-indicator' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE TAB: 3. DROPDOWN
		   ========================================================================== */
		$this->start_controls_section(
			'awea_nm_section_style_dropdown',
			[
				'label' => esc_html__( 'Dropdown', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_nm_submenu_width',
			[
				'label'      => esc_html__( 'Min Width', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px' => [ 'min' => 150, 'max' => 420 ],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 240,
				],
				'selectors'  => [
					'{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu' => 'min-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_submenu_offset',
			[
				'label'      => esc_html__( 'Top Offset', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 50 ],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 8,
				],
				'selectors'  => [
					'{{WRAPPER}}.awea-nav-layout-row ul.awea-nav-menu-list > li > ul.sub-menu'    => 'margin-top: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}}.awea-nav-layout-column ul.awea-nav-menu-list > li > ul.sub-menu' => 'margin-inline-start: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_nm_submenu_bg_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu',
			]
		);

		$this->add_responsive_control(
			'awea_nm_submenu_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [
					'top'      => '8',
					'right'    => '8',
					'bottom'   => '8',
					'left'     => '8',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_submenu_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'rem' ],
				'default'    => [
					'top'      => '14',
					'right'    => '14',
					'bottom'   => '14',
					'left'     => '14',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'awea_nm_submenu_border',
				'selector' => '{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_nm_submenu_shadow',
				'selector' => '{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu',
			]
		);

		$this->add_control(
			'awea_nm_submenu_items_heading',
			[
				'label'     => esc_html__( 'Submenu Links', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_nm_submenu_typography',
				'selector' => '{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu li a',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_TEXT ],
			]
		);

		$this->add_responsive_control(
			'awea_nm_subitem_padding',
			[
				'label'      => esc_html__( 'Link Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [
					'top'      => '10',
					'right'    => '16',
					'bottom'   => '10',
					'left'     => '16',
					'unit'     => 'px',
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu li a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_subitem_divider',
			[
				'label'        => esc_html__( 'Row Lines', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'awea-nm-subdiv-',
			]
		);

		$this->start_controls_tabs( 'awea_nm_subitem_tabs' );

		$this->start_controls_tab(
			'awea_nm_subitem_tab_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_nm_subitem_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_TEXT ],
				'selectors' => [
					'{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu li a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_subitem_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu li a' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_nm_subitem_tab_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_nm_subitem_hover_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu li a:hover, {{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu li a:focus-visible' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_subitem_hover_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu li a:hover, {{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu li a:focus-visible' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_nm_subitem_tab_active',
			[ 'label' => esc_html__( 'Active', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_nm_subitem_active_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu li.current-menu-item > a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_subitem_active_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} ul.awea-nav-menu-list ul.sub-menu li.current-menu-item > a' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE TAB: 4. ACTION BUTTON
		   ========================================================================== */
		$this->start_controls_section(
			'awea_nm_section_style_extras',
			[
				'label'     => esc_html__( 'Action Button', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'awea_nm_show_cta' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_nm_cta_typo',
				'selector' => '{{WRAPPER}} .awea-nav-cta-btn',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_ACCENT ],
			]
		);

		$this->add_control(
			'awea_nm_cta_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-nav-cta-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_cta_hover_color',
			[
				'label'     => esc_html__( 'Hover Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-nav-cta-btn:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_cta_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-nav-cta-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_cta_hover_bg',
			[
				'label'     => esc_html__( 'Hover Fill', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-nav-cta-btn:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'awea_nm_cta_border',
				'selector' => '{{WRAPPER}} .awea-nav-cta-btn',
			]
		);

		$this->add_responsive_control(
			'awea_nm_cta_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'default'    => [
					'top'      => '10',
					'right'    => '18',
					'bottom'   => '10',
					'left'     => '18',
					'unit'     => 'px',
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-nav-cta-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_cta_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 10 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-nav-cta-btn' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE TAB: 5. MOBILE BUTTON
		   ========================================================================== */
		$this->start_controls_section(
			'awea_nm_section_style_toggle',
			[
				'label'     => esc_html__( 'Mobile Button', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'awea_nm_enable_mobile_breakpoint!' => 'none',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_toggle_box_size',
			[
				'label'      => esc_html__( 'Button Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 32, 'max' => 64 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 44 ],
				'selectors'  => [
					'{{WRAPPER}} button.awea-mobile-toggle-btn:not(.has-label)' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_toggle_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 14, 'max' => 36 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 22 ],
				'selectors'  => [
					'{{WRAPPER}} button.awea-mobile-toggle-btn svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_toggle_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [
					'top'      => '10',
					'right'    => '10',
					'bottom'   => '10',
					'left'     => '10',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} button.awea-mobile-toggle-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_nm_toggle_state_tabs' );

		$this->start_controls_tab(
			'awea_nm_toggle_tab_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_nm_toggle_color',
			[
				'label'     => esc_html__( 'Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} button.awea-mobile-toggle-btn'     => 'color: {{VALUE}};',
					'{{WRAPPER}} button.awea-mobile-toggle-btn svg' => 'stroke: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_toggle_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} button.awea-mobile-toggle-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_nm_toggle_tab_active',
			[ 'label' => esc_html__( 'Open', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_nm_toggle_active_color',
			[
				'label'     => esc_html__( 'Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} button.awea-mobile-toggle-btn[aria-expanded="true"]'     => 'color: {{VALUE}};',
					'{{WRAPPER}} button.awea-mobile-toggle-btn[aria-expanded="true"] svg' => 'stroke: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_toggle_active_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} button.awea-mobile-toggle-btn[aria-expanded="true"]' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE TAB: 6. MOBILE PANEL
		   ========================================================================== */
		$this->start_controls_section(
			'awea_nm_section_style_mobile_drawer',
			[
				'label'     => esc_html__( 'Mobile Panel', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'awea_nm_enable_mobile_breakpoint!' => 'none',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_drawer_offset',
			[
				'label'      => esc_html__( 'Space Below', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 40 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 12 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-nav-menu-wrapper' => '--awea-nm-drawer-offset: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_drawer_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-nav-menu-wrapper' => '--awea-nm-drawer-bg: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_drawer_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [
					'top'      => '12',
					'right'    => '12',
					'bottom'   => '12',
					'left'     => '12',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-nav-menu-wrapper' => '--awea-nm-drawer-padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_nm_drawer_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'rem' ],
				'default'    => [
					'top'      => '16',
					'right'    => '16',
					'bottom'   => '16',
					'left'     => '16',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-nav-menu-wrapper' => '--awea-nm-drawer-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_nm_drawer_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-nav-menu-wrapper' => '--awea-nm-drawer-border: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Output lightweight navigation controller script once per page when no external handle is enqueued.
	 */
	protected function print_frontend_script() {
		static $printed = false;
		if ( $printed || wp_script_is( 'awesome-nav-menu', 'enqueued' ) ) {
			return;
		}
		$printed = true;
		?>
		<script id="awea-nm-inline-controller">
		(function() {
			function initNavWrapper(wrapper) {
				if (!wrapper || wrapper.dataset.aweaBound === '1') return;
				wrapper.dataset.aweaBound = '1';

				var toggleBtn     = wrapper.querySelector('.awea-mobile-toggle-btn');
				var menuContainer = wrapper.querySelector('.awea-nav-menu-container');
				var closeOnClick  = wrapper.getAttribute('data-close-click') === '1';
				var clickOnlySub  = wrapper.closest('.awea-nav-open-click') !== null;

				function closeDrawer() {
					if (!toggleBtn || !menuContainer) return;
					toggleBtn.setAttribute('aria-expanded', 'false');
					menuContainer.classList.remove('awea-menu-open');
				}

				if (toggleBtn && menuContainer) {
					toggleBtn.addEventListener('click', function(e) {
						e.preventDefault();
						var expanded = this.getAttribute('aria-expanded') === 'true';
						this.setAttribute('aria-expanded', String(!expanded));
						menuContainer.classList.toggle('awea-menu-open');
					});

					document.addEventListener('click', function(e) {
						if (!document.body.contains(wrapper)) return;
						if (!wrapper.contains(e.target) && menuContainer.classList.contains('awea-menu-open')) {
							closeDrawer();
						}
					});

					document.addEventListener('keydown', function(e) {
						if (!document.body.contains(wrapper)) return;
						if (e.key === 'Escape' && menuContainer.classList.contains('awea-menu-open')) {
							closeDrawer();
							toggleBtn.focus();
						}
					});
				}

				wrapper.querySelectorAll('.menu-item-has-children > a').forEach(function(link) {
					link.addEventListener('click', function(e) {
						var toggleVisible = toggleBtn && window.getComputedStyle(toggleBtn.parentElement).display !== 'none';
						var parentLi = this.parentElement;
						var subMenu  = parentLi ? parentLi.querySelector(':scope > ul.sub-menu') : null;
						if (!subMenu) return;

						if (toggleVisible || clickOnlySub) {
							if (!parentLi.classList.contains('awea-sub-open')) {
								e.preventDefault();
								parentLi.classList.add('awea-sub-open');
								this.setAttribute('aria-expanded', 'true');
							} else if (clickOnlySub && !toggleVisible) {
								e.preventDefault();
								parentLi.classList.remove('awea-sub-open');
								this.setAttribute('aria-expanded', 'false');
							}
						}
					});
				});

				if (closeOnClick) {
					wrapper.querySelectorAll('.awea-nav-menu-list a[href]').forEach(function(a) {
						a.addEventListener('click', function() {
							if (this.parentElement && this.parentElement.classList.contains('menu-item-has-children')) {
								var toggleVisible = toggleBtn && window.getComputedStyle(toggleBtn.parentElement).display !== 'none';
								if (toggleVisible && !this.parentElement.classList.contains('awea-sub-open')) return;
							}
							closeDrawer();
						});
					});
				}
			}

			function initAll(scope) {
				var root = (scope && scope.querySelectorAll) ? scope : document;
				root.querySelectorAll('.awea-nav-menu-wrapper').forEach(initNavWrapper);
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function() { initAll(document); });
			} else {
				initAll(document);
			}

			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/awesome-nav-menu.default', function($scope) {
					initAll($scope && $scope[0] ? $scope[0] : document);
				});
			}
		})();
		</script>
		<?php
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$menu_id  = absint( $settings['awea_nm_selected_menu'] ?? 0 );

		if ( ! $menu_id ) {
			if ( current_user_can( 'manage_options' ) ) {
				echo '<div class="awea-nav-notice" style="padding:16px; background:#fef3c7; color:#b45309; border-radius:8px; font-size:13px; font-weight:600;">' . esc_html__( 'Please select a menu in the widget settings.', 'awesome-widgets-elementor' ) . '</div>';
			}
			return;
		}

		$unique_id      = sanitize_html_class( wp_unique_id( 'awea-nm-' ) );
		$show_indicator = ( 'yes' === ( $settings['awea_nm_show_submenu_indicator'] ?? 'yes' ) );
		$max_depth      = absint( $settings['awea_nm_max_depth'] ?? 0 );
		$toggle_label   = trim( $settings['awea_nm_toggle_label'] ?? '' );
		$has_label      = ( '' !== $toggle_label );
		$close_on_click = ( 'yes' === ( $settings['awea_nm_close_on_click'] ?? 'yes' ) );
		$is_column      = ( 'column' === ( $settings['awea_nm_menu_layout'] ?? 'row' ) );
		$column_icon    = $is_column ? ( $settings['awea_nm_column_icon'] ?? [] ) : [];

		$show_cta     = ( 'yes' === ( $settings['awea_nm_show_cta'] ?? '' ) );
		$cta_text     = $settings['awea_nm_cta_text'] ?? '';
		$has_cta_icon = ! empty( $settings['awea_nm_cta_icon']['value'] );

		if ( $show_cta && ! empty( $cta_text ) ) {
			$cta_link = ! empty( $settings['awea_nm_cta_link']['url'] ) ? $settings['awea_nm_cta_link'] : [ 'url' => '#' ];
			$this->add_link_attributes( 'awea_nm_cta', $cta_link );
			$this->add_render_attribute( 'awea_nm_cta', 'class', 'awea-nav-cta-btn' );
		}
		?>
		<div class="awea-nav-menu-wrapper"
			 id="<?php echo esc_attr( $unique_id ); ?>"
			 data-close-click="<?php echo $close_on_click ? '1' : '0'; ?>">

			<?php if ( 'none' !== ( $settings['awea_nm_enable_mobile_breakpoint'] ?? 'mobile' ) ) : ?>
				<div class="awea-mobile-toggle-wrapper">
					<button type="button" class="awea-mobile-toggle-btn <?php echo $has_label ? 'has-label' : ''; ?>" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle Navigation', 'awesome-widgets-elementor' ); ?>">
						<span class="awea-toggle-icons" aria-hidden="true">
							<svg class="awea-icon-open" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<line x1="3" y1="12" x2="21" y2="12"></line>
								<line x1="3" y1="6" x2="21" y2="6"></line>
								<line x1="3" y1="18" x2="21" y2="18"></line>
							</svg>
							<svg class="awea-icon-close" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<line x1="18" y1="6" x2="6" y2="18"></line>
								<line x1="6" y1="6" x2="18" y2="18"></line>
							</svg>
						</span>
						<?php if ( $has_label ) : ?>
							<span class="awea-toggle-text"><?php echo esc_html( $toggle_label ); ?></span>
						<?php endif; ?>
					</button>
				</div>
			<?php endif; ?>

			<nav class="awea-nav-menu-container" role="navigation" aria-label="<?php esc_attr_e( 'Main Menu', 'awesome-widgets-elementor' ); ?>">
				<div class="awea-nav-inner">
					<?php
					wp_nav_menu(
						[
							'menu'        => $menu_id,
							'depth'       => $max_depth,
							'menu_class'  => 'awea-nav-menu-list',
							'container'   => false,
							'fallback_cb' => '__return_false',
							'walker'      => new AWEA_Nav_Walker( $show_indicator, $column_icon ),
						]
					);
					?>

					<?php if ( $show_cta && ! empty( $cta_text ) ) : ?>
						<div class="awea-nav-extras">
							<a <?php $this->print_render_attribute_string( 'awea_nm_cta' ); ?>>
								<span><?php echo esc_html( $cta_text ); ?></span>
								<?php if ( $has_cta_icon ) : ?>
									<span class="awea-nav-cta-ico" aria-hidden="true">
										<?php Icons_Manager::render_icon( $settings['awea_nm_cta_icon'], [ 'aria-hidden' => 'true' ] ); ?>
									</span>
								<?php endif; ?>
							</a>
						</div>
					<?php endif; ?>
				</div>
			</nav>
		</div>

		<?php
		$this->print_frontend_script();
	}
}