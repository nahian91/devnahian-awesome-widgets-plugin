<?php
/**
 * Awesome Price Menu Widget.
 *
 * @package AwesomeWidgetsElementor
 * @since   3.1.0
 */

namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Control_Media;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Widget_Base;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Utils;

class Widget_Awesome_Price_Menu extends Widget_Base {

	public function get_name() {
		return 'awesome-price-menu';
	}

	public function get_title() {
		return esc_html__( 'Price Menu', 'awesome-widgets-elementor' );
	}

	public function get_icon() {
		return 'eicon-menu-card';
	}

	public function get_categories() {
		return [ 'awesome-widgets-elementor' ];
	}

	public function get_keywords() {
		return [ 'awea', 'price menu', 'restaurant', 'catalog', 'pricing', 'food menu', 'services' ];
	}

	public function get_style_depends() {
		return [ 'awesome-price-menu' ];
	}

	public function get_script_depends() {
		return [ 'awesome-price-menu' ];
	}

	protected function register_controls() {

		/* ==========================================================================
		   CONTENT: 1. MENU HEADER
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pm_section_header',
			[
				'label' => esc_html__( 'Menu Header', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_pm_show_header',
			[
				'label'        => esc_html__( 'Show Header', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'awea_pm_cat_subtitle',
			[
				'label'       => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'CHEF SELECTION', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'condition'   => [ 'awea_pm_show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_pm_cat_title',
			[
				'label'       => esc_html__( 'Menu Title', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Signature Mains', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'condition'   => [ 'awea_pm_show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_pm_cat_tag',
			[
				'label'     => esc_html__( 'Title Tag', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => [
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'div'  => 'div',
					'span' => 'span',
				],
				'condition' => [ 'awea_pm_show_header' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 2. MENU ITEMS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pm_section_items',
			[
				'label' => esc_html__( 'Menu Items', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->start_controls_tabs( 'awea_pm_item_tabs' );

		// --- TAB 1: DETAILS ---
		$repeater->start_controls_tab(
			'awea_pm_tab_details',
			[ 'label' => esc_html__( 'Details', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_pm_media_type',
			[
				'label'   => esc_html__( 'Media', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::CHOOSE,
				'default' => 'image',
				'toggle'  => false,
				'options' => [
					'image' => [
						'title' => esc_html__( 'Photo', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-image',
					],
					'icon'  => [
						'title' => esc_html__( 'Icon', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-star',
					],
					'none'  => [
						'title' => esc_html__( 'None', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-ban',
					],
				],
			]
		);

		$repeater->add_control(
			'awea_pm_item_image',
			[
				'label'     => esc_html__( 'Photo', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'   => [ 'active' => true ],
				'default'   => [
					'url' => Utils::get_placeholder_image_src(),
				],
				'condition' => [ 'awea_pm_media_type' => 'image' ],
			]
		);

		$repeater->add_control(
			'awea_pm_item_icon',
			[
				'label'     => esc_html__( 'Icon', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-utensils',
					'library' => 'fa-solid',
				],
				'condition' => [ 'awea_pm_media_type' => 'icon' ],
			]
		);

		$repeater->add_control(
			'awea_pm_item_title',
			[
				'label'       => esc_html__( 'Name', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Signature Truffle Burger', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_pm_item_badge',
			[
				'label'       => esc_html__( 'Tag', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Chef’s Pick', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'awea_pm_item_original_price',
			[
				'label'       => esc_html__( 'Old Price', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => '$34.00',
				'dynamic'     => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'awea_pm_item_price',
			[
				'label'   => esc_html__( 'Price', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '$28.00',
				'dynamic' => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'awea_pm_item_description',
			[
				'label'   => esc_html__( 'Description', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => esc_html__( 'Wagyu beef patty, aged Gruyère, caramelized shallots, and house black truffle aioli.', 'awesome-widgets-elementor' ),
				'dynamic' => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'awea_pm_item_meta',
			[
				'label'       => esc_html__( 'Small Note', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( '680 kcal • Gluten-Free Option', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_pm_item_link',
			[
				'label'       => esc_html__( 'Link', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'placeholder' => 'https://example.com',
			]
		);

		$repeater->end_controls_tab();

		// --- TAB 2: STYLE ---
		$repeater->start_controls_tab(
			'awea_pm_tab_colors',
			[ 'label' => esc_html__( 'Style', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_pm_item_featured',
			[
				'label'        => esc_html__( 'Highlight Item', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$repeater->add_control(
			'awea_pm_item_accent',
			[
				'label'     => esc_html__( 'Accent Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--awea-pm-item-accent: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_pm_item_bg',
			[
				'label'     => esc_html__( 'Row Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}}' => 'background-color: {{VALUE}}; padding: 16px; border-radius: 14px;',
				],
			]
		);

		$repeater->add_control(
			'awea_pm_item_badge_color',
			[
				'label'     => esc_html__( 'Tag Text', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .awea-price-menu-badge' => 'color: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_pm_item_badge_bg',
			[
				'label'     => esc_html__( 'Tag Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .awea-price-menu-badge' => 'background-color: {{VALUE}};',
				],
			]
		);

		$repeater->end_controls_tab();

		$repeater->end_controls_tabs();

		$this->add_control(
			'awea_pm_items',
			[
				'label'       => esc_html__( 'Items List', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'awea_pm_media_type'          => 'image',
						'awea_pm_item_title'          => esc_html__( 'Signature Truffle Burger', 'awesome-widgets-elementor' ),
						'awea_pm_item_badge'          => esc_html__( 'Popular', 'awesome-widgets-elementor' ),
						'awea_pm_item_original_price' => '$34.00',
						'awea_pm_item_price'          => '$28.00',
						'awea_pm_item_description'    => esc_html__( 'Wagyu beef patty, aged Gruyère, caramelized shallots, and house black truffle aioli.', 'awesome-widgets-elementor' ),
						'awea_pm_item_featured'       => 'yes',
					],
					[
						'awea_pm_media_type'       => 'image',
						'awea_pm_item_title'       => esc_html__( 'Pan-Seared Chilean Sea Bass', 'awesome-widgets-elementor' ),
						'awea_pm_item_price'       => '$42.00',
						'awea_pm_item_description' => esc_html__( 'Served over saffron risotto with charred asparagus and lemon-herb beurre blanc.', 'awesome-widgets-elementor' ),
					],
					[
						'awea_pm_media_type'       => 'image',
						'awea_pm_item_title'       => esc_html__( 'Artisanal Burrata & Heirloom', 'awesome-widgets-elementor' ),
						'awea_pm_item_badge'       => esc_html__( 'GF', 'awesome-widgets-elementor' ),
						'awea_pm_item_price'       => '$22.00',
						'awea_pm_item_description' => esc_html__( 'Fresh creamy burrata, organic heirloom tomatoes, basil oil, and 25-year aged balsamic.', 'awesome-widgets-elementor' ),
					],
				],
				'title_field' => '{{{ awea_pm_item_title }}} — {{{ awea_pm_item_price }}}',
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 3. LAYOUT & MOTION
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pm_section_settings',
			[
				'label' => esc_html__( 'Layout', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_pm_style_preset',
			[
				'label'        => esc_html__( 'Site Style Preset', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'custom',
				'description'  => esc_html__( 'Choose a curated style preset for any site or select Custom for manual control.', 'awesome-widgets-elementor' ),
				'options'      => [
					'custom'    => esc_html__( 'Custom (Manual Controls)', 'awesome-widgets-elementor' ),
					'saas'      => esc_html__( 'SaaS / Tech (Glow + Crisp Rows)', 'awesome-widgets-elementor' ),
					'agency'    => esc_html__( 'Creative Agency (Slide + Photo Zoom)', 'awesome-widgets-elementor' ),
					'corporate' => esc_html__( 'Corporate / Catalog (Calm & Structured)', 'awesome-widgets-elementor' ),
					'ecommerce' => esc_html__( 'E-Commerce / Menu (Lift + Accent)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-pm-preset-',
			]
		);

		$this->add_control(
			'awea_pm_hover_motion',
			[
				'label'        => esc_html__( 'Row Hover Motion', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'glide',
				'condition'    => [ 'awea_pm_style_preset' => 'custom' ],
				'options'      => [
					'none'  => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'glide' => esc_html__( 'Subtle Glide', 'awesome-widgets-elementor' ),
					'lift'  => esc_html__( 'Soft Lift', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-pm-motion-',
			]
		);

		$this->add_control(
			'awea_pm_entrance_anim',
			[
				'label'        => esc_html__( 'Scroll Entrance', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'fade-up',
				'options'      => [
					'none'      => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'fade-up'   => esc_html__( 'Staggered Fade Up', 'awesome-widgets-elementor' ),
					'blur-fade' => esc_html__( 'Focus Blur Reveal', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-pm-enter-',
			]
		);

		$this->add_responsive_control(
			'awea_pm_columns',
			[
				'label'          => esc_html__( 'Columns', 'awesome-widgets-elementor' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '1',
				'tablet_default' => '1',
				'mobile_default' => '1',
				'separator'      => 'before',
				'options'        => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
				],
				'prefix_class'   => 'awea-pm-cols%s-',
				'selectors'      => [
					'{{WRAPPER}} ul.awea-price-menu-list' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				],
			]
		);

		$this->add_control(
			'awea_pm_media_pos',
			[
				'label'        => esc_html__( 'Photo Side', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::CHOOSE,
				'default'      => 'left',
				'toggle'       => false,
				'options'      => [
					'left'  => [
						'title' => esc_html__( 'Left', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-h-align-left',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-h-align-right',
					],
				],
				'prefix_class' => 'awea-pm-media-',
			]
		);

		$this->add_control(
			'awea_pm_media_valign',
			[
				'label'     => esc_html__( 'Photo Align', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'default'   => 'flex-start',
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Top', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-v-align-top',
					],
					'center'     => [
						'title' => esc_html__( 'Middle', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-v-align-middle',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .awea-price-menu' => 'align-items: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_pm_frameless',
			[
				'label'        => esc_html__( 'Hide Outer Box', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'awea-pm-frameless-',
			]
		);

		$this->add_control(
			'awea_pm_title_tag',
			[
				'label'   => esc_html__( 'Name Tag', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h4',
				'options' => [
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'div'  => 'div',
					'span' => 'span',
					'p'    => 'p',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 1. MENU BOX
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pm_style_container',
			[
				'label'     => esc_html__( 'Menu Box', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'awea_pm_frameless!' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'awea_pm_container_max_width',
			[
				'label'      => esc_html__( 'Max Width', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vw' ],
				'range'      => [
					'px' => [ 'min' => 300, 'max' => 1400 ],
					'%'  => [ 'min' => 30, 'max' => 100 ],
				],
				'default'    => [ 'unit' => '%', 'size' => 100 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-pm-box' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_pm_container_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem' ],
				'default'    => [
					'top'      => '36',
					'right'    => '36',
					'bottom'   => '36',
					'left'     => '36',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-pm-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_pm_container_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [
					'top'      => '20',
					'right'    => '20',
					'bottom'   => '20',
					'left'     => '20',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-pm-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_pm_container_state_tabs' );

		$this->start_controls_tab(
			'awea_pm_container_tab_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_pm_container_bg_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-pm-box',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'           => 'awea_pm_container_border',
				'selector'       => '{{WRAPPER}} .awea-pm-box',
				'fields_options' => [
					'border' => [ 'default' => 'solid' ],
					'width'  => [
						'default' => [
							'top'      => '1',
							'right'    => '1',
							'bottom'   => '1',
							'left'     => '1',
							'isLinked' => true,
						],
					],
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_pm_container_shadow',
				'selector' => '{{WRAPPER}} .awea-pm-box',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_pm_container_tab_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_pm_container_bg_hover_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-pm-box:hover',
			]
		);

		$this->add_control(
			'awea_pm_container_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-pm-box:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_pm_container_shadow_hover',
				'selector' => '{{WRAPPER}} .awea-pm-box:hover',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 2. MENU HEADER
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pm_style_cat_header',
			[
				'label'     => esc_html__( 'Menu Header', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'awea_pm_show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_pm_cat_sub_color',
			[
				'label'     => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-pm-cat-sub' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_pm_cat_sub_typo',
				'selector' => '{{WRAPPER}} .awea-pm-cat-sub',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_control(
			'awea_pm_cat_title_color',
			[
				'label'     => esc_html__( 'Title Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .awea-pm-cat-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_pm_cat_title_typo',
				'selector' => '{{WRAPPER}} .awea-pm-cat-title',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_responsive_control(
			'awea_pm_cat_space',
			[
				'label'      => esc_html__( 'Space Below', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 28 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-pm-cat-header' => 'margin-bottom: {{SIZE}}{{UNIT}}; padding-bottom: 16px;',
				],
			]
		);

		$this->add_control(
			'awea_pm_cat_line_color',
			[
				'label'     => esc_html__( 'Divider Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-pm-cat-header' => 'border-bottom-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 3. PHOTO & ICON
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pm_section_style_image',
			[
				'label' => esc_html__( 'Photo & Icon', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'      => 'awea_pm_thumbnail_size',
				'default'   => 'thumbnail',
				'separator' => 'none',
			]
		);

		$this->add_responsive_control(
			'awea_pm_thumb_size',
			[
				'label'      => esc_html__( 'Box Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [ 'px' => [ 'min' => 44, 'max' => 140 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 76 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-price-menu-thumb' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_pm_thumb_gap',
			[
				'label'      => esc_html__( 'Gap to Text', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 44 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 20 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-price-menu' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_pm_thumb_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [
					'top'      => '14',
					'right'    => '14',
					'bottom'   => '14',
					'left'     => '14',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-price-menu-thumb' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'awea_pm_thumb_border',
				'selector' => '{{WRAPPER}} .awea-price-menu-thumb',
			]
		);

		$this->add_control(
			'awea_pm_ico_color',
			[
				'label'     => esc_html__( 'Icon Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .awea-price-menu-thumb.is-icon'     => 'color: var(--awea-pm-item-accent, {{VALUE}});',
					'{{WRAPPER}} .awea-price-menu-thumb.is-icon svg' => 'fill: var(--awea-pm-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_pm_ico_bg',
			[
				'label'     => esc_html__( 'Icon Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-price-menu-thumb.is-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_pm_ico_size',
			[
				'label'      => esc_html__( 'Icon Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 14, 'max' => 56 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-price-menu-thumb.is-icon i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .awea-price-menu-thumb.is-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 4. TEXT & PRICE LINE
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pm_section_style_typography',
			[
				'label' => esc_html__( 'Text & Price Line', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		// Item Name
		$this->add_control(
			'awea_pm_heading_title',
			[
				'label' => esc_html__( 'Name', 'awesome-widgets-elementor' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_pm_title_typography',
				'selector' => '{{WRAPPER}} .awea-price-menu-title',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'awea_pm_title_shadow',
				'selector' => '{{WRAPPER}} .awea-price-menu-title',
			]
		);

		$this->start_controls_tabs( 'awea_pm_title_tabs' );

		$this->start_controls_tab(
			'awea_pm_title_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_pm_title_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-price-menu-title, {{WRAPPER}} .awea-price-menu-title a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_pm_title_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_pm_title_hover_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-price-menu:hover .awea-price-menu-title, {{WRAPPER}} .awea-price-menu:hover .awea-price-menu-title a' => 'color: var(--awea-pm-item-accent, {{VALUE}});',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		// Tag Pill
		$this->add_control(
			'awea_pm_heading_badge',
			[
				'label'     => esc_html__( 'Tag', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_pm_badge_typo',
				'selector' => '{{WRAPPER}} .awea-price-menu-badge',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_control(
			'awea_pm_badge_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-price-menu-badge' => 'color: var(--awea-pm-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_pm_badge_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-price-menu-badge' => 'background-color: {{VALUE}};',
				],
			]
		);

		// Price
		$this->add_control(
			'awea_pm_heading_price',
			[
				'label'     => esc_html__( 'Price', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_pm_price_color',
			[
				'label'     => esc_html__( 'Price Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-price' => 'color: var(--awea-pm-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_pm_orig_price_color',
			[
				'label'     => esc_html__( 'Old Price Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_TEXT ],
				'selectors' => [
					'{{WRAPPER}} .awea-price-original' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_pm_price_typography',
				'selector' => '{{WRAPPER}} .awea-price',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		// Connecting Line
		$this->add_control(
			'awea_pm_heading_leader',
			[
				'label'     => esc_html__( 'Price Line', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_pm_leader_style',
			[
				'label'     => esc_html__( 'Line Style', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'dotted',
				'options'   => [
					'dotted' => esc_html__( 'Dotted', 'awesome-widgets-elementor' ),
					'dashed' => esc_html__( 'Dashed', 'awesome-widgets-elementor' ),
					'solid'  => esc_html__( 'Solid', 'awesome-widgets-elementor' ),
					'none'   => esc_html__( 'None', 'awesome-widgets-elementor' ),
				],
				'selectors' => [
					'{{WRAPPER}} .awea-price-menu-header::after' => 'border-bottom-style: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_pm_leader_color',
			[
				'label'     => esc_html__( 'Line Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-price-menu-header::after' => 'border-bottom-color: {{VALUE}};',
				],
				'condition' => [ 'awea_pm_leader_style!' => 'none' ],
			]
		);

		$this->add_responsive_control(
			'awea_pm_leader_thickness',
			[
				'label'      => esc_html__( 'Thickness', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 1, 'max' => 6 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 2 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-price-menu-header::after' => 'border-bottom-width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'awea_pm_leader_style!' => 'none' ],
			]
		);

		// Description & Small Note
		$this->add_control(
			'awea_pm_heading_desc',
			[
				'label'     => esc_html__( 'Description & Note', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_pm_desc_color',
			[
				'label'     => esc_html__( 'Description Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_TEXT ],
				'selectors' => [
					'{{WRAPPER}} .awea-description' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_pm_desc_typography',
				'selector' => '{{WRAPPER}} .awea-description',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_TEXT ],
			]
		);

		$this->add_responsive_control(
			'awea_pm_desc_margin_top',
			[
				'label'      => esc_html__( 'Space Above', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 24 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 6 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-description' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_pm_meta_color',
			[
				'label'     => esc_html__( 'Small Note Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-pm-meta' => 'color: {{VALUE}};',
				],
			]
		);

		// Rows & Dividers
		$this->add_control(
			'awea_pm_heading_row_spacing',
			[
				'label'     => esc_html__( 'Rows & Dividers', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'awea_pm_col_gap',
			[
				'label'      => esc_html__( 'Column Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 12, 'max' => 80 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 36 ],
				'condition'  => [ 'awea_pm_columns!' => '1' ],
				'selectors'  => [
					'{{WRAPPER}} ul.awea-price-menu-list' => 'column-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_pm_row_gap',
			[
				'label'      => esc_html__( 'Row Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 10, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-price-menu'        => 'padding-bottom: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} ul.awea-price-menu-list' => 'row-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_pm_row_divider_color',
			[
				'label'     => esc_html__( 'Divider Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-price-menu' => 'border-bottom-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_pm_feat_row_bg',
			[
				'label'     => esc_html__( 'Highlight Row Fill', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-price-menu.awea-pm-featured' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Output lightweight scroll entrance script once per page when no external handle is enqueued.
	 */
	protected function print_frontend_script() {
		static $printed = false;
		if ( $printed || wp_script_is( 'awesome-price-menu', 'enqueued' ) ) {
			return;
		}
		$printed = true;
		?>
		<script id="awea-pm-inline-controller">
		(function() {
			function initPriceMenuScope(scope) {
				if (!scope || scope.dataset.aweaBound === '1') return;
				scope.dataset.aweaBound = '1';

				var rows = scope.querySelectorAll('.awea-price-menu');
				rows.forEach(function(row, idx) {
					row.style.setProperty('--awea-pm-index', String(idx));
				});

				if ('IntersectionObserver' in window) {
					var io = new IntersectionObserver(function(entries) {
						entries.forEach(function(entry) {
							if (entry.isIntersecting) {
								entry.target.classList.add('is-visible');
								io.unobserve(entry.target);
							}
						});
					}, { threshold: 0.08 });

					rows.forEach(function(row) {
						var rect = row.getBoundingClientRect();
						if (rect.top < window.innerHeight * 0.96 && rect.bottom > 0) {
							row.classList.add('is-visible');
						} else {
							io.observe(row);
						}
					});
				} else {
					rows.forEach(function(row) { row.classList.add('is-visible'); });
				}
			}

			function initAll(rootScope) {
				var root = (rootScope && rootScope.querySelectorAll) ? rootScope : document;
				root.querySelectorAll('.awea-pm-box').forEach(initPriceMenuScope);
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function() { initAll(document); });
			} else {
				initAll(document);
			}

			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/awesome-price-menu.default', function($scope) {
					initAll($scope && $scope[0] ? $scope[0] : document);
				});
			}
		})();
		</script>
		<?php
	}

	protected function render() {
		$settings    = $this->get_settings_for_display();
		$items       = ! empty( $settings['awea_pm_items'] ) && is_array( $settings['awea_pm_items'] ) ? $settings['awea_pm_items'] : [];
		$title_tag   = Utils::validate_html_tag( ! empty( $settings['awea_pm_title_tag'] ) ? $settings['awea_pm_title_tag'] : 'h4' );
		$show_header = 'yes' === ( $settings['awea_pm_show_header'] ?? '' );
		$cat_sub     = isset( $settings['awea_pm_cat_subtitle'] ) ? (string) $settings['awea_pm_cat_subtitle'] : '';
		$cat_title   = isset( $settings['awea_pm_cat_title'] ) ? (string) $settings['awea_pm_cat_title'] : '';
		$cat_tag     = Utils::validate_html_tag( ! empty( $settings['awea_pm_cat_tag'] ) ? $settings['awea_pm_cat_tag'] : 'h3' );
		$thumb_size  = ! empty( $settings['awea_pm_thumbnail_size_size'] ) ? $settings['awea_pm_thumbnail_size_size'] : 'thumbnail';

		if ( empty( $items ) ) {
			return;
		}
		?>
		<div class="awea-pm-box">
			<?php if ( $show_header && ( '' !== trim( $cat_sub ) || '' !== trim( $cat_title ) ) ) : ?>
				<div class="awea-pm-cat-header">
					<?php if ( '' !== trim( $cat_sub ) ) : ?>
						<span class="awea-pm-cat-sub"><?php echo esc_html( $cat_sub ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== trim( $cat_title ) ) : ?>
						<<?php Utils::print_validated_html_tag( $cat_tag ); ?> class="awea-pm-cat-title">
							<?php echo esc_html( $cat_title ); ?>
						</<?php Utils::print_validated_html_tag( $cat_tag ); ?>>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<ul class="awea-price-menu-list" role="list">
				<?php foreach ( $items as $index => $item ) :
					if ( ! is_array( $item ) ) {
						continue;
					}
					$id         = ! empty( $item['_id'] ) ? sanitize_html_class( $item['_id'] ) : (string) intval( $index );
					$media_type = ! empty( $item['awea_pm_media_type'] ) ? $item['awea_pm_media_type'] : 'image';
					$title      = isset( $item['awea_pm_item_title'] ) ? (string) $item['awea_pm_item_title'] : '';
					$badge      = isset( $item['awea_pm_item_badge'] ) ? (string) $item['awea_pm_item_badge'] : '';
					$orig_price = isset( $item['awea_pm_item_original_price'] ) ? (string) $item['awea_pm_item_original_price'] : '';
					$price      = isset( $item['awea_pm_item_price'] ) ? (string) $item['awea_pm_item_price'] : '';
					$desc       = isset( $item['awea_pm_item_description'] ) ? (string) $item['awea_pm_item_description'] : '';
					$meta       = isset( $item['awea_pm_item_meta'] ) ? (string) $item['awea_pm_item_meta'] : '';
					$featured   = 'yes' === ( $item['awea_pm_item_featured'] ?? '' );
					$has_link   = ! empty( $item['awea_pm_item_link']['url'] );
					$link_key   = 'awea_pm_link_' . $id . '_' . intval( $index );

					$has_img  = ( 'image' === $media_type && ! empty( $item['awea_pm_item_image']['url'] ) );
					$has_icon = ( 'icon' === $media_type && ! empty( $item['awea_pm_item_icon']['value'] ) );

					$price_setting_key = $this->get_repeater_setting_key( 'awea_pm_item_price', 'awea_pm_items', $index );
					$desc_setting_key  = $this->get_repeater_setting_key( 'awea_pm_item_description', 'awea_pm_items', $index );

					$this->add_inline_editing_attributes( $price_setting_key, 'none' );
					$this->add_inline_editing_attributes( $desc_setting_key, 'basic' );

					$this->add_render_attribute( $price_setting_key, 'class', 'awea-price' );
					$this->add_render_attribute( $desc_setting_key, 'class', 'awea-description' );

					if ( $has_link ) {
						$this->add_link_attributes( $link_key, $item['awea_pm_item_link'] );
					}

					$item_classes = [ 'awea-price-menu' ];
					if ( '' !== $id ) {
						$item_classes[] = 'elementor-repeater-item-' . $id;
					}
					if ( $featured ) {
						$item_classes[] = 'awea-pm-featured';
					}
					?>
					<li class="<?php echo esc_attr( implode( ' ', $item_classes ) ); ?>" style="--awea-pm-index: <?php echo intval( $index ); ?>;" role="listitem">

						<?php if ( $has_img ) : ?>
							<div class="awea-price-menu-thumb">
								<?php
								if ( ! empty( $item['awea_pm_item_image']['id'] ) ) {
									$img_alt = Control_Media::get_image_alt( $item['awea_pm_item_image'] );
									$img_alt = '' !== $img_alt ? $img_alt : $title;
									echo wp_get_attachment_image( (int) $item['awea_pm_item_image']['id'], $thumb_size, false, [ 'alt' => $img_alt, 'loading' => 'lazy' ] );
								} else {
									echo '<img src="' . esc_url( (string) $item['awea_pm_item_image']['url'] ) . '" alt="' . esc_attr( $title ) . '" loading="lazy" />';
								}
								?>
							</div>
						<?php elseif ( $has_icon ) : ?>
							<div class="awea-price-menu-thumb is-icon" aria-hidden="true">
								<?php Icons_Manager::render_icon( $item['awea_pm_item_icon'], [ 'aria-hidden' => 'true' ] ); ?>
							</div>
						<?php endif; ?>

						<div class="awea-price-menu-details">
							<div class="awea-price-menu-header">
								<?php if ( '' !== trim( $title ) ) : ?>
									<<?php Utils::print_validated_html_tag( $title_tag ); ?> class="awea-price-menu-title">
										<?php if ( $has_link ) : ?>
											<a <?php $this->print_render_attribute_string( $link_key ); ?>><?php echo esc_html( $title ); ?></a>
										<?php else : ?>
											<?php echo esc_html( $title ); ?>
										<?php endif; ?>
										<?php if ( '' !== trim( $badge ) ) : ?>
											<span class="awea-price-menu-badge"><?php echo esc_html( $badge ); ?></span>
										<?php endif; ?>
									</<?php Utils::print_validated_html_tag( $title_tag ); ?>>
								<?php endif; ?>

								<?php if ( '' !== trim( $orig_price ) || '' !== trim( $price ) ) : ?>
									<span class="awea-price-group">
										<?php if ( '' !== trim( $orig_price ) ) : ?>
											<del class="awea-price-original"><?php echo esc_html( $orig_price ); ?></del>
										<?php endif; ?>
										<?php if ( '' !== trim( $price ) ) : ?>
											<span <?php $this->print_render_attribute_string( $price_setting_key ); ?>>
												<?php echo esc_html( $price ); ?>
											</span>
										<?php endif; ?>
									</span>
								<?php endif; ?>
							</div>

							<?php if ( '' !== trim( $desc ) ) : ?>
								<p <?php $this->print_render_attribute_string( $desc_setting_key ); ?>>
									<?php echo wp_kses_post( $desc ); ?>
								</p>
							<?php endif; ?>

							<?php if ( '' !== trim( $meta ) ) : ?>
								<span class="awea-pm-meta"><?php echo esc_html( $meta ); ?></span>
							<?php endif; ?>
						</div>

					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<?php
		$this->print_frontend_script();
	}

	/**
	 * Instant Live Editor Preview (Backbone.js Template).
	 */
	protected function content_template() {
		?>
		<#
		var items = settings.awea_pm_items || [];
		if ( ! items.length ) {
			return;
		}
		var tag     = elementor.helpers.validateHTMLTag( settings.awea_pm_title_tag || 'h4' );
		var catTag  = elementor.helpers.validateHTMLTag( settings.awea_pm_cat_tag || 'h3' );
		var showHdr = 'yes' === settings.awea_pm_show_header;
		#>
		<div class="awea-pm-box">
			<# if ( showHdr && ( settings.awea_pm_cat_subtitle || settings.awea_pm_cat_title ) ) { #>
				<div class="awea-pm-cat-header">
					<# if ( settings.awea_pm_cat_subtitle ) { #>
						<span class="awea-pm-cat-sub">{{ _.escape( settings.awea_pm_cat_subtitle ) }}</span>
					<# } #>
					<# if ( settings.awea_pm_cat_title ) { #>
						<{{{ catTag }}} class="awea-pm-cat-title">{{ _.escape( settings.awea_pm_cat_title ) }}</{{{ catTag }}}>
					<# } #>
				</div>
			<# } #>

			<ul class="awea-price-menu-list" role="list">
				<# _.each( items, function( item ) {
					var mType    = item.awea_pm_media_type || 'image';
					var imgUrl   = item.awea_pm_item_image && item.awea_pm_item_image.url ? item.awea_pm_item_image.url : '';
					var iconHTML = mType === 'icon' && item.awea_pm_item_icon ? elementor.helpers.renderIcon( view, item.awea_pm_item_icon, { 'aria-hidden': true }, 'i', 'object' ) : null;
					var featCls  = 'yes' === item.awea_pm_item_featured ? ' awea-pm-featured' : '';
				#>
					<li class="awea-price-menu elementor-repeater-item-{{ item._id }}{{ featCls }}" role="listitem">
						<# if ( mType === 'image' && imgUrl ) { #>
							<div class="awea-price-menu-thumb">
								<img src="{{ imgUrl }}" alt="{{ _.escape( item.awea_pm_item_title || '' ) }}" loading="lazy" />
							</div>
						<# } else if ( mType === 'icon' && iconHTML && iconHTML.rendered ) { #>
							<div class="awea-price-menu-thumb is-icon" aria-hidden="true">
								{{{ iconHTML.value }}}
							</div>
						<# } #>

						<div class="awea-price-menu-details">
							<div class="awea-price-menu-header">
								<# if ( item.awea_pm_item_title ) { #>
									<{{{ tag }}} class="awea-price-menu-title">
										<# if ( item.awea_pm_item_link && item.awea_pm_item_link.url ) { #>
											<a href="{{ item.awea_pm_item_link.url }}">{{ _.escape( item.awea_pm_item_title ) }}</a>
										<# } else { #>
											{{ _.escape( item.awea_pm_item_title ) }}
										<# } #>
										<# if ( item.awea_pm_item_badge ) { #>
											<span class="awea-price-menu-badge">{{ _.escape( item.awea_pm_item_badge ) }}</span>
										<# } #>
									</{{{ tag }}}>
								<# } #>

								<# if ( item.awea_pm_item_original_price || item.awea_pm_item_price ) { #>
									<span class="awea-price-group">
										<# if ( item.awea_pm_item_original_price ) { #>
											<del class="awea-price-original">{{ _.escape( item.awea_pm_item_original_price ) }}</del>
										<# } #>
										<# if ( item.awea_pm_item_price ) { #>
											<span class="awea-price">{{ _.escape( item.awea_pm_item_price ) }}</span>
										<# } #>
									</span>
								<# } #>
							</div>

							<# if ( item.awea_pm_item_description ) { #>
								<p class="awea-description">{{{ item.awea_pm_item_description }}}</p>
							<# } #>

							<# if ( item.awea_pm_item_meta ) { #>
								<span class="awea-pm-meta">{{ _.escape( item.awea_pm_item_meta ) }}</span>
							<# } #>
						</div>
					</li>
				<# } ); #>
			</ul>
		</div>
		<?php
	}
}