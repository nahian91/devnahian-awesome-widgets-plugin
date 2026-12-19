<?php
/**
 * Awesome Image Box Widget.
 *
 * @package AwesomeWidgetsElementor
 * @since   3.3.0
 */

namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Control_Media;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Widget_Base;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Utils;

class Widget_Awesome_Image_Box extends Widget_Base {

	public function get_name() {
		return 'awesome-image-box';
	}

	public function get_title() {
		return esc_html__( 'Image Box', 'awesome-widgets-elementor' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return [ 'awesome-widgets-elementor' ];
	}

	public function get_keywords() {
		return [ 'awea', 'image box', 'grid', 'card', 'feature', 'media', 'horizontal', 'portfolio', 'service' ];
	}

	public function get_style_depends() {
		return [ 'awesome-image-box' ];
	}

	public function get_script_depends() {
		return [ 'awesome-image-box' ];
	}

	protected function register_controls() {

		/* ==========================================================================
		   CONTENT: 1. CARDS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_ib_section_items',
			[
				'label' => esc_html__( 'Cards', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->start_controls_tabs( 'awea_ib_item_tabs' );

		// --- TAB 1: IMAGE ---
		$repeater->start_controls_tab(
			'awea_ib_tab_image',
			[ 'label' => esc_html__( 'Image', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_ib_image',
			[
				'label'   => esc_html__( 'Photo', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'awea_ib_badge',
			[
				'label'       => esc_html__( 'Corner Tag', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'dynamic'     => [ 'active' => true ],
				'placeholder' => esc_html__( 'Featured', 'awesome-widgets-elementor' ),
			]
		);

		$repeater->end_controls_tab();

		// --- TAB 2: TEXT ---
		$repeater->start_controls_tab(
			'awea_ib_tab_text',
			[ 'label' => esc_html__( 'Text', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_ib_subtitle',
			[
				'label'       => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'ARCHITECTURE', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_ib_title',
			[
				'label'       => esc_html__( 'Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Lumina Spatial Systems', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_ib_desc',
			[
				'label'   => esc_html__( 'Description', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => esc_html__( 'Clean architectural layout crafted for clarity, speed, and harmonic visual balance.', 'awesome-widgets-elementor' ),
				'dynamic' => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'awea_ib_features',
			[
				'label'       => esc_html__( 'Bullet Points', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => '',
				'placeholder' => esc_html__( "High-resolution visuals\nResponsive framing\nFast lazy loading", 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'awea_ib_meta_note',
			[
				'label'       => esc_html__( 'Bottom Note', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Updated May 2026', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->end_controls_tab();

		// --- TAB 3: BUTTON ---
		$repeater->start_controls_tab(
			'awea_ib_tab_button',
			[ 'label' => esc_html__( 'Button', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_ib_btn_link',
			[
				'label'   => esc_html__( 'Link', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => [ 'active' => true ],
				'default' => [ 'url' => '#' ],
			]
		);

		$repeater->add_control(
			'awea_ib_btn_show',
			[
				'label'        => esc_html__( 'Show Button', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$repeater->add_control(
			'awea_ib_btn_text',
			[
				'label'     => esc_html__( 'Button Text', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Explore More', 'awesome-widgets-elementor' ),
				'dynamic'   => [ 'active' => true ],
				'condition' => [ 'awea_ib_btn_show' => 'yes' ],
			]
		);

		$repeater->add_control(
			'awea_ib_btn_icon',
			[
				'label'     => esc_html__( 'Button Icon', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-arrow-right',
					'library' => 'fa-solid',
				],
				'condition' => [ 'awea_ib_btn_show' => 'yes' ],
			]
		);

		$repeater->add_control(
			'awea_ib_btn_icon_pos',
			[
				'label'     => esc_html__( 'Icon Side', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'right',
				'options'   => [
					'left'  => esc_html__( 'Left', 'awesome-widgets-elementor' ),
					'right' => esc_html__( 'Right', 'awesome-widgets-elementor' ),
				],
				'condition' => [ 'awea_ib_btn_show' => 'yes' ],
			]
		);

		$repeater->end_controls_tab();

		// --- TAB 4: STYLE ---
		$repeater->start_controls_tab(
			'awea_ib_tab_highlight',
			[ 'label' => esc_html__( 'Style', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_ib_item_featured',
			[
				'label'        => esc_html__( 'Highlight Card', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$repeater->add_control(
			'awea_ib_col_span',
			[
				'label'     => esc_html__( 'Card Width', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '1',
				'options'   => [
					'1' => esc_html__( '1 Column', 'awesome-widgets-elementor' ),
					'2' => esc_html__( '2 Columns', 'awesome-widgets-elementor' ),
					'3' => esc_html__( '3 Columns', 'awesome-widgets-elementor' ),
				],
				'selectors' => [
					'(desktop){{WRAPPER}} {{CURRENT_ITEM}}' => 'grid-column: span {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_ib_row_span',
			[
				'label'     => esc_html__( 'Card Height', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '1',
				'options'   => [
					'1' => esc_html__( '1 Row', 'awesome-widgets-elementor' ),
					'2' => esc_html__( '2 Rows', 'awesome-widgets-elementor' ),
				],
				'selectors' => [
					'(desktop){{WRAPPER}} {{CURRENT_ITEM}}' => 'grid-row: span {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_ib_item_accent',
			[
				'label'     => esc_html__( 'Accent Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--awea-ib-item-accent: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_ib_item_card_bg',
			[
				'label'     => esc_html__( 'Card Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}}' => 'background-color: {{VALUE}}; --awea-ib-card-bg: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_ib_item_border_color',
			[
				'label'     => esc_html__( 'Card Border', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}}' => 'border-color: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_ib_item_badge_bg',
			[
				'label'     => esc_html__( 'Tag Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .awea-ib-badge' => 'background-color: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_ib_item_badge_color',
			[
				'label'     => esc_html__( 'Tag Text', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .awea-ib-badge' => 'color: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_ib_item_btn_bg',
			[
				'label'     => esc_html__( 'Button Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .awea-ib-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$repeater->end_controls_tab();

		$repeater->end_controls_tabs();

		$this->add_control(
			'awea_ib_items',
			[
				'label'       => esc_html__( 'Card List', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ awea_ib_title }}} <# if ( awea_ib_badge ) { #> — [{{{ awea_ib_badge }}}]<# } #>',
				'default'     => [
					[
						'awea_ib_badge'    => esc_html__( 'Design', 'awesome-widgets-elementor' ),
						'awea_ib_subtitle' => esc_html__( 'STUDIO', 'awesome-widgets-elementor' ),
						'awea_ib_title'    => esc_html__( 'Lumina Spatial Systems', 'awesome-widgets-elementor' ),
						'awea_ib_desc'     => esc_html__( 'Clean architectural layout crafted for clarity, speed, and harmonic visual balance.', 'awesome-widgets-elementor' ),
						'awea_ib_btn_text' => esc_html__( 'Explore Studio', 'awesome-widgets-elementor' ),
					],
					[
						'awea_ib_badge'         => esc_html__( 'Popular', 'awesome-widgets-elementor' ),
						'awea_ib_subtitle'      => esc_html__( 'EXPERIENCE', 'awesome-widgets-elementor' ),
						'awea_ib_title'         => esc_html__( 'Fluid Interaction', 'awesome-widgets-elementor' ),
						'awea_ib_desc'          => esc_html__( 'Tactile micro-interactions engineered with smooth spring curves that feel crisp and effortless.', 'awesome-widgets-elementor' ),
						'awea_ib_btn_text'      => esc_html__( 'View Showcase', 'awesome-widgets-elementor' ),
						'awea_ib_item_featured' => 'yes',
					],
					[
						'awea_ib_badge'    => esc_html__( 'System', 'awesome-widgets-elementor' ),
						'awea_ib_subtitle' => esc_html__( 'FRAMEWORK', 'awesome-widgets-elementor' ),
						'awea_ib_title'    => esc_html__( 'Modular Precision', 'awesome-widgets-elementor' ),
						'awea_ib_desc'     => esc_html__( 'Responsive grid primitives built to stay aligned across desktop, tablet, and mobile screens.', 'awesome-widgets-elementor' ),
						'awea_ib_btn_text' => esc_html__( 'Read Specs', 'awesome-widgets-elementor' ),
					],
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 2. LAYOUT
		   ========================================================================== */
		$this->start_controls_section(
			'awea_ib_section_layout',
			[
				'label' => esc_html__( 'Layout', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_responsive_control(
			'awea_ib_columns',
			[
				'label'          => esc_html__( 'Columns', 'awesome-widgets-elementor' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'6' => '6',
				],
				'selectors'      => [
					'{{WRAPPER}} .awea-ib-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_col_gap',
			[
				'label'      => esc_html__( 'Column Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 0, 'max' => 80 ],
					'rem' => [ 'min' => 0, 'max' => 5 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-grid' => 'column-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_row_gap',
			[
				'label'      => esc_html__( 'Row Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 0, 'max' => 80 ],
					'rem' => [ 'min' => 0, 'max' => 5 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-grid' => 'row-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_equal_height',
			[
				'label'                => esc_html__( 'Same Height Cards', 'awesome-widgets-elementor' ),
				'type'                 => Controls_Manager::SWITCHER,
				'label_on'             => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'            => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value'         => 'yes',
				'default'              => 'yes',
				'selectors_dictionary' => [
					'yes' => 'stretch',
					''    => 'start',
				],
				'selectors'            => [
					'{{WRAPPER}} .awea-ib-grid' => 'align-items: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_btn_bottom_anchor',
			[
				'label'                => esc_html__( 'Buttons at Bottom', 'awesome-widgets-elementor' ),
				'type'                 => Controls_Manager::SWITCHER,
				'label_on'             => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'            => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value'         => 'yes',
				'default'              => 'yes',
				'selectors_dictionary' => [
					'yes' => 'auto',
					''    => '0',
				],
				'selectors'            => [
					'{{WRAPPER}} .awea-ib-footer-wrap' => 'margin-top: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_edge_image',
			[
				'label'        => esc_html__( 'Full-Bleed Image', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'awea-ib-edge-',
			]
		);

		$this->add_responsive_control(
			'awea_ib_img_pos',
			[
				'label'                => esc_html__( 'Image Position', 'awesome-widgets-elementor' ),
				'type'                 => Controls_Manager::CHOOSE,
				'default'              => 'top',
				'mobile_default'       => 'top',
				'toggle'               => false,
				'separator'            => 'before',
				'options'              => [
					'left'  => [
						'title' => esc_html__( 'Left', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-h-align-left',
					],
					'top'   => [
						'title' => esc_html__( 'Top', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-v-align-top',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-h-align-right',
					],
				],
				'selectors_dictionary' => [
					'top'   => 'flex-direction: column;',
					'left'  => 'flex-direction: row;',
					'right' => 'flex-direction: row-reverse;',
				],
				'selectors'            => [
					'{{WRAPPER}} .awea-ib-card' => '{{VALUE}}',
				],
				'prefix_class'         => 'awea-ib-pos%s-',
			]
		);

		$this->add_responsive_control(
			'awea_ib_img_width',
			[
				'label'      => esc_html__( 'Image Width', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%', 'px' ],
				'range'      => [
					'%'  => [ 'min' => 20, 'max' => 65 ],
					'px' => [ 'min' => 80, 'max' => 450 ],
				],
				'default'    => [ 'unit' => '%', 'size' => 42 ],
				'condition'  => [ 'awea_ib_img_pos!' => 'top' ],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-media' => 'width: {{SIZE}}{{UNIT}}; min-height: 100%;',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'    => 'awea_ib_img_size',
				'default' => 'large',
			]
		);

		$this->add_responsive_control(
			'awea_ib_img_ratio',
			[
				'label'     => esc_html__( 'Image Ratio', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '16/10',
				'options'   => [
					'16/9'  => '16:9',
					'16/10' => '16:10',
					'4/3'   => '4:3',
					'1/1'   => '1:1',
					'3/4'   => '3:4',
					'auto'  => esc_html__( 'Original', 'awesome-widgets-elementor' ),
				],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-media' => 'aspect-ratio: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_feature_icon',
			[
				'label'     => esc_html__( 'Bullet Icon', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-check-circle',
					'library' => 'fa-solid',
				],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_ib_link_mode',
			[
				'label'   => esc_html__( 'Clickable Area', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'button',
				'options' => [
					'button' => esc_html__( 'Button Only', 'awesome-widgets-elementor' ),
					'title'  => esc_html__( 'Heading & Button', 'awesome-widgets-elementor' ),
					'card'   => esc_html__( 'Whole Card', 'awesome-widgets-elementor' ),
				],
			]
		);

		$this->add_control(
			'awea_ib_title_tag',
			[
				'label'   => esc_html__( 'Heading Tag', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [
					'h1'   => 'H1',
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

		$this->add_control(
			'awea_ib_title_clamp',
			[
				'label'     => esc_html__( 'Max Heading Lines', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 5,
				'default'   => 0,
				'selectors' => [
					'{{WRAPPER}} .awea-ib-title' => 'display: -webkit-box; -webkit-line-clamp: {{VALUE}}; -webkit-box-orient: vertical; overflow: hidden;',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 3. EFFECTS & ANIMATIONS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_ib_section_effects',
			[
				'label' => esc_html__( 'Effects & Animations', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_ib_style_preset',
			[
				'label'        => esc_html__( 'Site Style Preset', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'custom',
				'description'  => esc_html__( 'Choose a curated motion preset or select Custom to control each effect individually.', 'awesome-widgets-elementor' ),
				'options'      => [
					'custom'    => esc_html__( 'Custom (Manual Controls)', 'awesome-widgets-elementor' ),
					'saas'      => esc_html__( 'SaaS / Tech (Tilt + Spotlight)', 'awesome-widgets-elementor' ),
					'agency'    => esc_html__( 'Creative Agency (Lift + Sheen + Tilt)', 'awesome-widgets-elementor' ),
					'corporate' => esc_html__( 'Corporate (Subtle Lift + Zoom)', 'awesome-widgets-elementor' ),
					'ecommerce' => esc_html__( 'E-Commerce / Pricing (Glow + Sheen)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-ib-preset-',
			]
		);

		$this->add_control(
			'awea_ib_hover_motion',
			[
				'label'        => esc_html__( 'Card Hover Motion', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'lift',
				'separator'    => 'before',
				'condition'    => [ 'awea_ib_style_preset' => 'custom' ],
				'options'      => [
					'none'  => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'lift'  => esc_html__( 'Move Up', 'awesome-widgets-elementor' ),
					'scale' => esc_html__( 'Zoom In', 'awesome-widgets-elementor' ),
					'tilt'  => esc_html__( '3D Perspective Tilt', 'awesome-widgets-elementor' ),
					'glow'  => esc_html__( 'Neon Border Glow', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-ib-motion-',
			]
		);

		$this->add_control(
			'awea_ib_lift_distance',
			[
				'label'      => esc_html__( 'Move Distance', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 2, 'max' => 24 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 6 ],
				'condition'  => [
					'awea_ib_style_preset' => 'custom',
					'awea_ib_hover_motion' => 'lift',
				],
				'selectors'  => [
					'{{WRAPPER}}' => '--awea-ib-lift: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_spotlight',
			[
				'label'        => esc_html__( 'Cursor Spotlight Glow', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'awea_ib_style_preset' => 'custom' ],
				'prefix_class' => 'awea-ib-spotlight-',
			]
		);

		$this->add_control(
			'awea_ib_spotlight_size',
			[
				'label'      => esc_html__( 'Spotlight Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 120, 'max' => 500 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 280 ],
				'condition'  => [
					'awea_ib_style_preset' => 'custom',
					'awea_ib_spotlight'    => 'yes',
				],
				'selectors'  => [
					'{{WRAPPER}}' => '--awea-ib-spot-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_sheen_sweep',
			[
				'label'        => esc_html__( 'Glass Sheen Sweep', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [ 'awea_ib_style_preset' => 'custom' ],
				'prefix_class' => 'awea-ib-sheen-',
			]
		);

		$this->add_control(
			'awea_ib_img_hover_anim',
			[
				'label'        => esc_html__( 'Image Hover', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'zoom-in',
				'separator'    => 'before',
				'condition'    => [ 'awea_ib_style_preset' => 'custom' ],
				'options'      => [
					'none'      => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'zoom-in'   => esc_html__( 'Zoom In', 'awesome-widgets-elementor' ),
					'zoom-out'  => esc_html__( 'Zoom Out', 'awesome-widgets-elementor' ),
					'tilt'      => esc_html__( 'Zoom & Tilt', 'awesome-widgets-elementor' ),
					'ken-burns' => esc_html__( 'Ambient Ken Burns', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-ib-imganim-',
			]
		);

		$this->add_control(
			'awea_ib_entrance_anim',
			[
				'label'        => esc_html__( 'Scroll Entrance', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'fade-up',
				'separator'    => 'before',
				'options'      => [
					'none'      => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'fade-up'   => esc_html__( 'Staggered Fade Up', 'awesome-widgets-elementor' ),
					'zoom-in'   => esc_html__( 'Staggered Scale In', 'awesome-widgets-elementor' ),
					'blur-fade' => esc_html__( 'Focus Blur Reveal', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-ib-entrance-',
			]
		);

		$this->add_control(
			'awea_ib_accent_bar',
			[
				'label'        => esc_html__( 'Color Line', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'none',
				'separator'    => 'before',
				'options'      => [
					'none'         => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'top-hover'    => esc_html__( 'Top (Hover)', 'awesome-widgets-elementor' ),
					'top-always'   => esc_html__( 'Top (Always)', 'awesome-widgets-elementor' ),
					'bottom-hover' => esc_html__( 'Bottom (Hover)', 'awesome-widgets-elementor' ),
					'left-hover'   => esc_html__( 'Left (Hover)', 'awesome-widgets-elementor' ),
					'left-always'  => esc_html__( 'Left (Always)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-ib-bar-',
			]
		);

		$this->add_control(
			'awea_ib_stagger_offset',
			[
				'label'        => esc_html__( 'Step Offset', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
				'separator'    => 'before',
				'prefix_class' => 'awea-ib-stagger-',
			]
		);

		$this->add_responsive_control(
			'awea_ib_stagger_amount',
			[
				'label'      => esc_html__( 'Step Distance', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 10, 'max' => 80 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 28 ],
				'condition'  => [ 'awea_ib_stagger_offset' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}}' => '--awea-ib-stagger: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 1. CARD
		   ========================================================================== */
		$this->start_controls_section(
			'awea_ib_style_card',
			[
				'label' => esc_html__( 'Card', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_ib_align',
			[
				'label'                => esc_html__( 'Alignment', 'awesome-widgets-elementor' ),
				'type'                 => Controls_Manager::CHOOSE,
				'options'              => [
					'left'   => [
						'title' => esc_html__( 'Left', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'default'              => 'left',
				'selectors_dictionary' => [
					'left'   => 'text-align: left; align-items: flex-start; --awea-ib-btn-align: flex-start;',
					'center' => 'text-align: center; align-items: center; --awea-ib-btn-align: center;',
					'right'  => 'text-align: right; align-items: flex-end; --awea-ib-btn-align: flex-end;',
				],
				'selectors'            => [
					'{{WRAPPER}} .awea-ib-card' => '{{VALUE}}',
					'{{WRAPPER}} .awea-ib-body' => '{{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_card_min_height',
			[
				'label'      => esc_html__( 'Min Height', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 800 ],
					'vh' => [ 'min' => 0, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-card' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_card_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'rem', '%' ],
				'default'    => [
					'top'      => '22',
					'right'    => '22',
					'bottom'   => '22',
					'left'     => '22',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}}:not(.awea-ib-edge-yes) .awea-ib-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}}.awea-ib-edge-yes .awea-ib-body'       => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_card_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [
					'top'      => '16',
					'right'    => '16',
					'bottom'   => '16',
					'left'     => '16',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_card_backdrop_blur',
			[
				'label'      => esc_html__( 'Blur Effect', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 0 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-card' => 'backdrop-filter: blur({{SIZE}}{{UNIT}}); -webkit-backdrop-filter: blur({{SIZE}}{{UNIT}});',
				],
			]
		);

		$this->add_control(
			'awea_ib_accent_bar_color',
			[
				'label'     => esc_html__( 'Line Start', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'condition' => [ 'awea_ib_accent_bar!' => 'none' ],
				'selectors' => [
					'{{WRAPPER}}'                     => '--awea-ib-bar-start: {{VALUE}};',
					'{{WRAPPER}} .awea-ib-accent-bar' => 'background: var(--awea-ib-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_ib_accent_bar_color_2',
			[
				'label'     => esc_html__( 'Line End', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'condition' => [ 'awea_ib_accent_bar!' => 'none' ],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-accent-bar' => 'background: linear-gradient(90deg, var(--awea-ib-item-accent, var(--awea-ib-bar-start, var(--awea-ib-accent))), {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_ib_accent_bar_thickness',
			[
				'label'      => esc_html__( 'Thickness', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 2, 'max' => 10 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 4 ],
				'condition'  => [ 'awea_ib_accent_bar!' => 'none' ],
				'selectors'  => [
					'{{WRAPPER}}' => '--awea-ib-bar-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_ib_card_tabs' );

		$this->start_controls_tab(
			'awea_ib_card_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_ib_card_bg_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-ib-card',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'           => 'awea_ib_card_border',
				'selector'       => '{{WRAPPER}} .awea-ib-card',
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
				'name'     => 'awea_ib_card_shadow',
				'selector' => '{{WRAPPER}} .awea-ib-card',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_ib_card_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_ib_card_bg_hover_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-ib-card:hover',
			]
		);

		$this->add_control(
			'awea_ib_card_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-card:hover' => 'border-color: var(--awea-ib-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_ib_card_shadow_hover',
				'selector' => '{{WRAPPER}} .awea-ib-card:hover',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_ib_card_featured',
			[ 'label' => esc_html__( 'Highlighted', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_ib_card_bg_featured',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-ib-card.awea-ib-featured',
			]
		);

		$this->add_control(
			'awea_ib_card_border_featured',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-card.awea-ib-featured' => 'border-color: var(--awea-ib-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_ib_card_shadow_featured',
				'selector' => '{{WRAPPER}} .awea-ib-card.awea-ib-featured',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 2. IMAGE
		   ========================================================================== */
		$this->start_controls_section(
			'awea_ib_style_image',
			[
				'label' => esc_html__( 'Image', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_ib_img_fit',
			[
				'label'     => esc_html__( 'Image Fit', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'cover',
				'options'   => [
					'cover'   => esc_html__( 'Cover', 'awesome-widgets-elementor' ),
					'contain' => esc_html__( 'Contain', 'awesome-widgets-elementor' ),
				],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-media img' => 'object-fit: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_img_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'condition'  => [ 'awea_ib_edge_image!' => 'yes' ],
				'default'    => [
					'top'      => '12',
					'right'    => '12',
					'bottom'   => '12',
					'left'     => '12',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-media' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_img_space',
			[
				'label'      => esc_html__( 'Space Below', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 20 ],
				'condition'  => [ 'awea_ib_edge_image!' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-card' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'awea_ib_img_border',
				'selector'  => '{{WRAPPER}} .awea-ib-media',
				'condition' => [ 'awea_ib_edge_image!' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'      => 'awea_ib_img_shadow',
				'selector'  => '{{WRAPPER}} .awea-ib-media',
				'condition' => [ 'awea_ib_edge_image!' => 'yes' ],
			]
		);

		$this->start_controls_tabs( 'awea_ib_img_tabs' );

		$this->start_controls_tab(
			'awea_ib_img_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_ib_img_overlay',
			[
				'label'     => esc_html__( 'Tint Overlay', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-ib-media::after' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'awea_ib_img_filter',
				'label'    => esc_html__( 'Filter', 'awesome-widgets-elementor' ),
				'selector' => '{{WRAPPER}} .awea-ib-media img',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_ib_img_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_ib_img_overlay_hover',
			[
				'label'     => esc_html__( 'Tint Overlay', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-ib-card:hover .awea-ib-media::after' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'awea_ib_img_filter_hover',
				'label'    => esc_html__( 'Filter', 'awesome-widgets-elementor' ),
				'selector' => '{{WRAPPER}} .awea-ib-card:hover .awea-ib-media img',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 3. CORNER TAG
		   ========================================================================== */
		$this->start_controls_section(
			'awea_ib_style_badge',
			[
				'label' => esc_html__( 'Corner Tag', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_ib_badge_pos',
			[
				'label'                => esc_html__( 'Position', 'awesome-widgets-elementor' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'top-left',
				'options'              => [
					'top-left'     => esc_html__( 'Top Left', 'awesome-widgets-elementor' ),
					'top-right'    => esc_html__( 'Top Right', 'awesome-widgets-elementor' ),
					'bottom-left'  => esc_html__( 'Bottom Left', 'awesome-widgets-elementor' ),
					'bottom-right' => esc_html__( 'Bottom Right', 'awesome-widgets-elementor' ),
				],
				'selectors_dictionary' => [
					'top-left'     => 'top: 12px; left: 12px; right: auto; bottom: auto;',
					'top-right'    => 'top: 12px; right: 12px; left: auto; bottom: auto;',
					'bottom-left'  => 'bottom: 12px; left: 12px; top: auto; right: auto;',
					'bottom-right' => 'bottom: 12px; right: 12px; top: auto; left: auto;',
				],
				'selectors'            => [
					'{{WRAPPER}} .awea-ib-badge' => '{{VALUE}}',
				],
			]
		);

		$this->add_control(
			'awea_ib_badge_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-ib-badge' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_badge_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-badge' => 'background-color: var(--awea-ib-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_ib_badge_typo',
				'selector' => '{{WRAPPER}} .awea-ib-badge',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'awea_ib_badge_border',
				'selector' => '{{WRAPPER}} .awea-ib-badge',
			]
		);

		$this->add_responsive_control(
			'awea_ib_badge_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'default'    => [
					'top'      => '5',
					'right'    => '12',
					'bottom'   => '5',
					'left'     => '12',
					'unit'     => 'px',
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-badge' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_badge_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [
					'top'      => '100',
					'right'    => '100',
					'bottom'   => '100',
					'left'     => '100',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-badge' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 4. HEADINGS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_ib_style_title',
			[
				'label' => esc_html__( 'Headings', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_ib_heading_subtitle_style',
			[
				'label' => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'awea_ib_subtitle_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_SECONDARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-subtitle' => 'color: var(--awea-ib-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_ib_subtitle_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-ib-card:hover .awea-ib-subtitle' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_ib_subtitle_typo',
				'selector' => '{{WRAPPER}} .awea-ib-subtitle',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_responsive_control(
			'awea_ib_subtitle_space',
			[
				'label'      => esc_html__( 'Space Below', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 6 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-subtitle' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_heading_title_style',
			[
				'label'     => esc_html__( 'Heading', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_ib_title_typo',
				'selector' => '{{WRAPPER}} .awea-ib-title',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'awea_ib_title_shadow',
				'selector' => '{{WRAPPER}} .awea-ib-title',
			]
		);

		$this->add_responsive_control(
			'awea_ib_title_space',
			[
				'label'      => esc_html__( 'Space Below', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 10 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_ib_title_tabs' );

		$this->start_controls_tab(
			'awea_ib_title_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_ib_title_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-title, {{WRAPPER}} .awea-ib-title a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_ib_title_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_ib_title_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-card:hover .awea-ib-title, {{WRAPPER}} .awea-ib-card:hover .awea-ib-title a' => 'color: var(--awea-ib-item-accent, {{VALUE}});',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 5. TEXT & BULLETS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_ib_style_desc',
			[
				'label' => esc_html__( 'Text & Bullets', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_ib_desc_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_TEXT ],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_desc_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-ib-card:hover .awea-ib-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_ib_desc_typo',
				'selector' => '{{WRAPPER}} .awea-ib-desc',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_TEXT ],
			]
		);

		$this->add_responsive_control(
			'awea_ib_desc_space',
			[
				'label'      => esc_html__( 'Space Below', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 20 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-desc' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_heading_features_style',
			[
				'label'     => esc_html__( 'Bullets', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_ib_feat_icon_color',
			[
				'label'     => esc_html__( 'Bullet Icon', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-feat-ico'     => 'color: var(--awea-ib-item-accent, {{VALUE}});',
					'{{WRAPPER}} .awea-ib-feat-ico svg' => 'fill: var(--awea-ib-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_feat_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 10, 'max' => 26 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 14 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-feat-ico i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .awea-ib-feat-ico svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_feat_text_color',
			[
				'label'     => esc_html__( 'Bullet Text', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_TEXT ],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-features li' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_feat_text_color_hover',
			[
				'label'     => esc_html__( 'Bullet Hover Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-ib-card:hover .awea-ib-features li' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_ib_feat_typo',
				'selector' => '{{WRAPPER}} .awea-ib-features li',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_TEXT ],
			]
		);

		$this->add_control(
			'awea_ib_feat_divider',
			[
				'label'        => esc_html__( 'Divider Line', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'awea-ib-feat-div-',
			]
		);

		$this->add_control(
			'awea_ib_feat_divider_color',
			[
				'label'     => esc_html__( 'Line Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => [ 'awea_ib_feat_divider' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}}.awea-ib-feat-div-yes .awea-ib-features li:not(:last-child)' => 'border-bottom-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_feat_gap',
			[
				'label'      => esc_html__( 'Bullet Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 2, 'max' => 24 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 8 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-features' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_feat_bottom_space',
			[
				'label'      => esc_html__( 'Space Below', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 22 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-features' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_meta_color',
			[
				'label'     => esc_html__( 'Bottom Note', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .awea-ib-meta' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_meta_color_hover',
			[
				'label'     => esc_html__( 'Note Hover Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-ib-card:hover .awea-ib-meta' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 6. BUTTON
		   ========================================================================== */
		$this->start_controls_section(
			'awea_ib_style_button',
			[
				'label' => esc_html__( 'Button', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_ib_btn_full_width',
			[
				'label'                => esc_html__( 'Full Width', 'awesome-widgets-elementor' ),
				'type'                 => Controls_Manager::SWITCHER,
				'label_on'             => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'            => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value'         => 'yes',
				'default'              => '',
				'mobile_default'       => 'yes',
				'selectors_dictionary' => [
					'yes' => '100%',
					''    => 'auto',
				],
				'selectors'            => [
					'{{WRAPPER}} .awea-ib-btn' => 'width: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_ib_btn_typo',
				'selector' => '{{WRAPPER}} .awea-ib-btn',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_ACCENT ],
			]
		);

		$this->add_responsive_control(
			'awea_ib_btn_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 28 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 12 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-ico i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .awea-ib-ico svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_btn_icon_gap',
			[
				'label'      => esc_html__( 'Icon Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 2, 'max' => 24 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 8 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-btn' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_btn_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'default'    => [
					'top'      => '11',
					'right'    => '20',
					'bottom'   => '11',
					'left'     => '20',
					'unit'     => 'px',
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-ib-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_ib_btn_radius',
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
					'{{WRAPPER}} .awea-ib-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_ib_btn_tabs' );

		$this->start_controls_tab(
			'awea_ib_btn_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_ib_btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-ib-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_btn_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'awea_ib_btn_border',
				'selector' => '{{WRAPPER}} .awea-ib-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_ib_btn_shadow',
				'selector' => '{{WRAPPER}} .awea-ib-btn',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_ib_btn_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_ib_btn_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-ib-btn:hover, {{WRAPPER}} .awea-ib-card:hover .awea-ib-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_ib_btn_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-btn:hover, {{WRAPPER}} .awea-ib-card:hover .awea-ib-btn' => 'background-color: var(--awea-ib-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_ib_btn_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-ib-btn:hover, {{WRAPPER}} .awea-ib-card:hover .awea-ib-btn' => 'border-color: var(--awea-ib-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_ib_btn_shadow_hover',
				'selector' => '{{WRAPPER}} .awea-ib-btn:hover, {{WRAPPER}} .awea-ib-card:hover .awea-ib-btn',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Output the widget's lightweight frontend controller script once per page
	 * when no external handle is already enqueued.
	 */
	protected function print_frontend_script() {
		static $printed = false;
		if ( $printed || wp_script_is( 'awesome-image-box', 'enqueued' ) ) {
			return;
		}
		$printed = true;
		?>
		<script id="awea-ib-inline-controller">
		(function(){
			function bindAweaImageGrid(grid) {
				if (!grid) return;
				var cards = grid.querySelectorAll('.awea-ib-card');
				if (!cards.length) return;

				if ('IntersectionObserver' in window) {
					var io = new IntersectionObserver(function(entries){
						entries.forEach(function(entry){
							if (entry.isIntersecting) {
								entry.target.classList.add('is-visible');
								io.unobserve(entry.target);
							}
						});
					}, { threshold: 0.12 });

					cards.forEach(function(card){
						if (!card.classList.contains('is-visible')) {
							var rect = card.getBoundingClientRect();
							if (rect.top < window.innerHeight * 0.96 && rect.bottom > 0) {
								card.classList.add('is-visible');
							} else {
								io.observe(card);
							}
						}
					});
				} else {
					cards.forEach(function(card){ card.classList.add('is-visible'); });
				}

				cards.forEach(function(card){
					if (card.dataset.aweaBound === '1') return;
					card.dataset.aweaBound = '1';

					card.addEventListener('pointermove', function(e){
						if (e.pointerType !== 'mouse') return;
						var widget = card.closest('.elementor-widget');
						var isTilt = widget && (
							widget.classList.contains('awea-ib-motion-tilt') ||
							widget.classList.contains('awea-ib-preset-saas')
						);
						var isSpot = widget && (
							widget.classList.contains('awea-ib-spotlight-yes') ||
							widget.classList.contains('awea-ib-preset-saas') ||
							widget.classList.contains('awea-ib-preset-agency')
						);
						if (!isTilt && !isSpot) return;

						var rect = card.getBoundingClientRect();
						if (!rect.width || !rect.height) return;

						var x = Math.max(0, Math.min(e.clientX - rect.left, rect.width));
						var y = Math.max(0, Math.min(e.clientY - rect.top, rect.height));
						card.style.setProperty('--mx', x.toFixed(1) + 'px');
						card.style.setProperty('--my', y.toFixed(1) + 'px');

						if (isTilt) {
							var rx = ((y / rect.height) - 0.5) * -7;
							var ry = ((x / rect.width) - 0.5) * 7;
							card.style.setProperty('--rx', rx.toFixed(2) + 'deg');
							card.style.setProperty('--ry', ry.toFixed(2) + 'deg');
						}
					}, { passive: true });

					card.addEventListener('pointerleave', function(){
						card.style.setProperty('--rx', '0deg');
						card.style.setProperty('--ry', '0deg');
					}, { passive: true });
				});
			}

			function initAll(scope) {
				var root = (scope && scope.querySelectorAll) ? scope : document;
				root.querySelectorAll('.awea-ib-grid').forEach(bindAweaImageGrid);
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function(){ initAll(document); });
			} else {
				initAll(document);
			}

			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/awesome-image-box.default', function($scope){
					initAll($scope && $scope[0] ? $scope[0] : document);
				});
			}
		})();
		</script>
		<?php
	}

	protected function render() {
		$settings  = $this->get_settings_for_display();
		$items     = ! empty( $settings['awea_ib_items'] ) && is_array( $settings['awea_ib_items'] ) ? $settings['awea_ib_items'] : [];
		$title_tag = Utils::validate_html_tag( ! empty( $settings['awea_ib_title_tag'] ) ? $settings['awea_ib_title_tag'] : 'h3' );
		$link_mode = ! empty( $settings['awea_ib_link_mode'] ) ? $settings['awea_ib_link_mode'] : 'button';
		$feat_icon = ! empty( $settings['awea_ib_feature_icon'] ) && is_array( $settings['awea_ib_feature_icon'] ) ? $settings['awea_ib_feature_icon'] : [];

		if ( empty( $items ) ) {
			return;
		}
		?>
		<div class="awea-ib-grid">
			<?php foreach ( $items as $index => $item ) :
				if ( ! is_array( $item ) ) {
					continue;
				}

				$id       = ! empty( $item['_id'] ) ? sanitize_html_class( $item['_id'] ) : (string) intval( $index );
				$card_key = 'awea_ib_card_' . $id . '_' . intval( $index );
				$link_key = 'awea_ib_link_' . $id . '_' . intval( $index );

				$subtitle  = isset( $item['awea_ib_subtitle'] ) ? (string) $item['awea_ib_subtitle'] : '';
				$title     = isset( $item['awea_ib_title'] ) ? (string) $item['awea_ib_title'] : '';
				$desc      = isset( $item['awea_ib_desc'] ) ? (string) $item['awea_ib_desc'] : '';
				$meta_note = isset( $item['awea_ib_meta_note'] ) ? (string) $item['awea_ib_meta_note'] : '';
				$badge     = isset( $item['awea_ib_badge'] ) ? (string) $item['awea_ib_badge'] : '';
				$featured  = ( 'yes' === ( $item['awea_ib_item_featured'] ?? '' ) );

				$raw_features = isset( $item['awea_ib_features'] ) ? trim( (string) $item['awea_ib_features'] ) : '';
				$features     = '' !== $raw_features ? array_filter( array_map( 'trim', explode( "\n", $raw_features ) ) ) : [];

				$raw_url  = isset( $item['awea_ib_btn_link']['url'] ) ? trim( (string) $item['awea_ib_btn_link']['url'] ) : '';
				$url_data = '' !== $raw_url ? $item['awea_ib_btn_link'] : [ 'url' => '#' ];
				$has_url  = ( '' !== $raw_url );

				$btn_show = ( 'yes' === ( $item['awea_ib_btn_show'] ?? '' ) );
				$btn_text = isset( $item['awea_ib_btn_text'] ) ? (string) $item['awea_ib_btn_text'] : '';
				$btn_pos  = ! empty( $item['awea_ib_btn_icon_pos'] ) ? $item['awea_ib_btn_icon_pos'] : 'right';
				$has_icon = ! empty( $item['awea_ib_btn_icon']['value'] );

				$is_card_link  = ( 'card' === $link_mode && $has_url );
				$is_title_link = ( ( 'title' === $link_mode || ( 'button' === $link_mode && ! $btn_show ) ) && $has_url );

				$aria_label = '' !== trim( $title ) ? $title : ( '' !== trim( $btn_text ) ? $btn_text : esc_html__( 'Card link', 'awesome-widgets-elementor' ) );

				$subtitle_setting_key = $this->get_repeater_setting_key( 'awea_ib_subtitle', 'awea_ib_items', $index );
				$title_setting_key    = $this->get_repeater_setting_key( 'awea_ib_title', 'awea_ib_items', $index );
				$desc_setting_key     = $this->get_repeater_setting_key( 'awea_ib_desc', 'awea_ib_items', $index );
				$meta_setting_key     = $this->get_repeater_setting_key( 'awea_ib_meta_note', 'awea_ib_items', $index );

				$this->add_inline_editing_attributes( $subtitle_setting_key, 'none' );
				$this->add_inline_editing_attributes( $title_setting_key, 'none' );
				$this->add_inline_editing_attributes( $desc_setting_key, 'basic' );
				$this->add_inline_editing_attributes( $meta_setting_key, 'none' );

				$this->add_render_attribute( $subtitle_setting_key, 'class', 'awea-ib-subtitle' );
				$this->add_render_attribute( $title_setting_key, 'class', 'awea-ib-title' );
				$this->add_render_attribute( $desc_setting_key, 'class', 'awea-ib-desc' );
				$this->add_render_attribute( $meta_setting_key, 'class', 'awea-ib-meta' );

				$img_item = ! empty( $item['awea_ib_image'] ) && is_array( $item['awea_ib_image'] ) ? $item['awea_ib_image'] : [];
				$img_url  = ! empty( $img_item['url'] ) ? $img_item['url'] : Utils::get_placeholder_image_src();

				if ( ! empty( $img_item['id'] ) ) {
					$img_data             = $settings;
					$img_data['temp_img'] = $img_item;
					$img_html             = Group_Control_Image_Size::get_attachment_image_html( $img_data, 'awea_ib_img_size', 'temp_img' );
				} else {
					$img_alt  = Control_Media::get_image_alt( $img_item );
					$img_alt  = '' !== $img_alt ? $img_alt : $title;
					$img_html = sprintf( '<img src="%s" alt="%s" loading="lazy" />', esc_url( $img_url ), esc_attr( $img_alt ) );
				}

				$repeater_item_class = ! empty( $item['_id'] ) ? 'elementor-repeater-item-' . sanitize_html_class( $item['_id'] ) : '';
				$card_classes        = [ 'awea-ib-card' ];
				if ( '' !== $repeater_item_class ) {
					$card_classes[] = $repeater_item_class;
				}
				if ( $is_card_link ) {
					$card_classes[] = 'awea-ib-card-clickable';
				}
				if ( $featured ) {
					$card_classes[] = 'awea-ib-featured';
				}

				$this->add_render_attribute(
					$card_key,
					[
						'class' => $card_classes,
						'style' => '--awea-ib-index: ' . intval( $index ) . ';',
					]
				);
				$this->add_link_attributes( $link_key, $url_data );
				?>
				<article <?php $this->print_render_attribute_string( $card_key ); ?>>

					<span class="awea-ib-spotlight-layer" aria-hidden="true"></span>
					<span class="awea-ib-sheen-layer" aria-hidden="true"></span>
					<span class="awea-ib-accent-bar" aria-hidden="true"></span>

					<?php if ( $is_card_link ) : ?>
						<a <?php $this->print_render_attribute_string( $link_key ); ?> class="awea-ib-cover-link" aria-label="<?php echo esc_attr( $aria_label ); ?>"></a>
					<?php endif; ?>

					<div class="awea-ib-media">
						<?php echo wp_kses_post( $img_html ); ?>

						<?php if ( '' !== trim( $badge ) ) : ?>
							<span class="awea-ib-badge"><?php echo esc_html( $badge ); ?></span>
						<?php endif; ?>
					</div>

					<div class="awea-ib-body">
						<?php if ( '' !== trim( $subtitle ) ) : ?>
							<span <?php $this->print_render_attribute_string( $subtitle_setting_key ); ?>>
								<?php echo esc_html( $subtitle ); ?>
							</span>
						<?php endif; ?>

						<?php if ( '' !== trim( $title ) ) : ?>
							<<?php Utils::print_validated_html_tag( $title_tag ); ?> <?php $this->print_render_attribute_string( $title_setting_key ); ?>>
								<?php if ( $is_title_link ) : ?>
									<a <?php $this->print_render_attribute_string( $link_key ); ?>>
										<?php echo esc_html( $title ); ?>
									</a>
								<?php else : ?>
									<?php echo esc_html( $title ); ?>
								<?php endif; ?>
							</<?php Utils::print_validated_html_tag( $title_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== trim( $desc ) ) : ?>
							<p <?php $this->print_render_attribute_string( $desc_setting_key ); ?>>
								<?php echo wp_kses_post( $desc ); ?>
							</p>
						<?php endif; ?>

						<?php if ( ! empty( $features ) ) : ?>
							<ul class="awea-ib-features">
								<?php foreach ( $features as $feat ) : ?>
									<li>
										<?php if ( ! empty( $feat_icon['value'] ) ) : ?>
											<span class="awea-ib-feat-ico" aria-hidden="true">
												<?php Icons_Manager::render_icon( $feat_icon, [ 'aria-hidden' => 'true' ] ); ?>
											</span>
										<?php endif; ?>
										<span><?php echo wp_kses_post( $feat ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<?php if ( ( $btn_show && '' !== trim( $btn_text ) ) || '' !== trim( $meta_note ) ) : ?>
							<div class="awea-ib-footer-wrap">
								<?php if ( $btn_show && '' !== trim( $btn_text ) ) : ?>
									<div class="awea-ib-btn-wrap">
										<?php if ( $is_card_link ) : ?>
											<span class="awea-ib-btn">
										<?php else : ?>
											<a <?php $this->print_render_attribute_string( $link_key ); ?> class="awea-ib-btn">
										<?php endif; ?>

											<?php if ( 'left' === $btn_pos && $has_icon ) : ?>
												<span class="awea-ib-ico awea-ib-ico-left" aria-hidden="true">
													<?php Icons_Manager::render_icon( $item['awea_ib_btn_icon'], [ 'aria-hidden' => 'true' ] ); ?>
												</span>
											<?php endif; ?>

											<span><?php echo esc_html( $btn_text ); ?></span>

											<?php if ( 'right' === $btn_pos && $has_icon ) : ?>
												<span class="awea-ib-ico awea-ib-ico-right" aria-hidden="true">
													<?php Icons_Manager::render_icon( $item['awea_ib_btn_icon'], [ 'aria-hidden' => 'true' ] ); ?>
												</span>
											<?php endif; ?>

										<?php echo $is_card_link ? '</span>' : '</a>'; ?>
									</div>
								<?php endif; ?>

								<?php if ( '' !== trim( $meta_note ) ) : ?>
									<span <?php $this->print_render_attribute_string( $meta_setting_key ); ?>>
										<?php echo esc_html( $meta_note ); ?>
									</span>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>

				</article>
			<?php endforeach; ?>
		</div>
		<?php
		$this->print_frontend_script();
	}
}