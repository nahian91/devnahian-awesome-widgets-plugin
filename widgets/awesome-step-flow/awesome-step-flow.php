<?php
/**
 * Awesome Step Flow Widget.
 *
 * @package AwesomeWidgetsElementor
 * @since   3.0.0
 */

namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Widget_Base;
use Elementor\Repeater;
use Elementor\Icons_Manager;
use Elementor\Utils;

class Widget_Awesome_Step_Flow extends Widget_Base {

	public function get_name() {
		return 'awesome-step-flow';
	}

	public function get_title() {
		return esc_html__( 'Step Flow', 'awesome-widgets-elementor' );
	}

	public function get_icon() {
		return 'eicon-flow';
	}

	public function get_categories() {
		return [ 'awesome-widgets-elementor' ];
	}

	public function get_keywords() {
		return [ 'awea', 'step', 'flow', 'process', 'timeline', 'roadmap', 'workflow', 'how it works' ];
	}

	public function get_style_depends() {
		return [ 'awesome-step-flow' ];
	}

	public function get_script_depends() {
		return [ 'awesome-step-flow' ];
	}

	protected function register_controls() {

		/* ==========================================================================
		   CONTENT: 1. HEADER
		   ========================================================================== */
		$this->start_controls_section(
			'awea_sf_section_header',
			[
				'label' => esc_html__( 'Header', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_sf_show_header',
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
			'awea_sf_eyebrow',
			[
				'label'       => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'HOW IT WORKS', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'condition'   => [ 'awea_sf_show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_sf_heading',
			[
				'label'       => esc_html__( 'Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Three Simple Steps', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'condition'   => [ 'awea_sf_show_header' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 2. STEPS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_sf_section_steps',
			[
				'label' => esc_html__( 'Steps', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_sf_auto_num',
			[
				'label'   => esc_html__( 'Numbering', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'custom',
				'options' => [
					'custom' => esc_html__( 'Manual', 'awesome-widgets-elementor' ),
					'pad'    => esc_html__( 'Auto (01, 02)', 'awesome-widgets-elementor' ),
					'plain'  => esc_html__( 'Auto (1, 2)', 'awesome-widgets-elementor' ),
					'none'   => esc_html__( 'Hide Numbers', 'awesome-widgets-elementor' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->start_controls_tabs( 'awea_sf_step_tabs' );

		// --- TAB 1: INFO ---
		$repeater->start_controls_tab(
			'awea_sf_tab_details',
			[ 'label' => esc_html__( 'Info', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_sf_icon',
			[
				'label'   => esc_html__( 'Icon', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [
					'value'   => 'fas fa-cube',
					'library' => 'fa-solid',
				],
			]
		);

		$repeater->add_control(
			'awea_sf_badge',
			[
				'label'       => esc_html__( 'Number', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '01',
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_sf_subtitle',
			[
				'label'       => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'PHASE 01', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_sf_title',
			[
				'label'       => esc_html__( 'Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Discovery', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_sf_desc',
			[
				'label'   => esc_html__( 'Description', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => esc_html__( 'Analyze core objectives and map user pathways across your product.', 'awesome-widgets-elementor' ),
				'dynamic' => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'awea_sf_link_text',
			[
				'label'       => esc_html__( 'Link Text', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Learn More', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'separator'   => 'before',
			]
		);

		$repeater->add_control(
			'awea_sf_link',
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
			'awea_sf_tab_colors',
			[ 'label' => esc_html__( 'Style', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_sf_item_featured',
			[
				'label'        => esc_html__( 'Highlight Step', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$repeater->add_control(
			'awea_sf_item_accent',
			[
				'label'     => esc_html__( 'Accent Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--awea-sf-item-accent: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_sf_item_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.awea-sf-card-yes {{CURRENT_ITEM}}' => 'background-color: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_sf_item_border',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.awea-sf-card-yes {{CURRENT_ITEM}}' => 'border-color: {{VALUE}};',
				],
			]
		);

		$repeater->end_controls_tab();

		$repeater->end_controls_tabs();

		$this->add_control(
			'awea_sf_steps',
			[
				'label'       => esc_html__( 'Steps List', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ awea_sf_badge }}} — {{{ awea_sf_title }}}',
				'default'     => [
					[
						'awea_sf_badge' => '01',
						'awea_sf_title' => esc_html__( 'Discovery', 'awesome-widgets-elementor' ),
						'awea_sf_desc'  => esc_html__( 'Analyze core objectives and map user pathways across your product.', 'awesome-widgets-elementor' ),
						'awea_sf_icon'  => [ 'value' => 'fas fa-cube', 'library' => 'fa-solid' ],
					],
					[
						'awea_sf_badge'         => '02',
						'awea_sf_title'         => esc_html__( 'Architecture', 'awesome-widgets-elementor' ),
						'awea_sf_desc'          => esc_html__( 'Design modular workflows, state pipelines, and clean component systems.', 'awesome-widgets-elementor' ),
						'awea_sf_icon'          => [ 'value' => 'fas fa-layer-group', 'library' => 'fa-solid' ],
						'awea_sf_item_featured' => 'yes',
					],
					[
						'awea_sf_badge' => '03',
						'awea_sf_title' => esc_html__( 'Deployment', 'awesome-widgets-elementor' ),
						'awea_sf_desc'  => esc_html__( 'Ship to production with automated checks and real-time observability.', 'awesome-widgets-elementor' ),
						'awea_sf_icon'  => [ 'value' => 'fas fa-rocket', 'library' => 'fa-solid' ],
					],
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 3. LAYOUT & MOTION
		   ========================================================================== */
		$this->start_controls_section(
			'awea_sf_section_layout',
			[
				'label' => esc_html__( 'Layout', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_sf_style_preset',
			[
				'label'        => esc_html__( 'Site Style Preset', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'custom',
				'description'  => esc_html__( 'Choose a curated style preset for any site or select Custom for manual control.', 'awesome-widgets-elementor' ),
				'options'      => [
					'custom'    => esc_html__( 'Custom (Manual Controls)', 'awesome-widgets-elementor' ),
					'saas'      => esc_html__( 'SaaS / Tech (Beam + Crisp Steps)', 'awesome-widgets-elementor' ),
					'agency'    => esc_html__( 'Creative Agency (Lift + Icon Tilt)', 'awesome-widgets-elementor' ),
					'corporate' => esc_html__( 'Corporate / Process (Calm & Structured)', 'awesome-widgets-elementor' ),
					'ecommerce' => esc_html__( 'E-Commerce / Flow (Lift + Accent)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-sf-preset-',
			]
		);

		$this->add_control(
			'awea_sf_entrance_anim',
			[
				'label'        => esc_html__( 'Scroll Entrance', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'fade-up',
				'options'      => [
					'none'      => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'fade-up'   => esc_html__( 'Staggered Fade Up', 'awesome-widgets-elementor' ),
					'blur-fade' => esc_html__( 'Focus Blur Reveal', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-sf-enter-',
			]
		);

		$this->add_control(
			'awea_sf_direction',
			[
				'label'        => esc_html__( 'Direction', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::CHOOSE,
				'default'      => 'horizontal',
				'toggle'       => false,
				'separator'    => 'before',
				'options'      => [
					'horizontal' => [
						'title' => esc_html__( 'Horizontal', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-h-align-stretch',
					],
					'vertical'   => [
						'title' => esc_html__( 'Vertical', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-v-align-stretch',
					],
				],
				'prefix_class' => 'awea-sf-dir-',
			]
		);

		$this->add_control(
			'awea_sf_line_style',
			[
				'label'        => esc_html__( 'Line Style', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'beam',
				'options'      => [
					'beam'   => esc_html__( 'Moving Beam', 'awesome-widgets-elementor' ),
					'solid'  => esc_html__( 'Solid Line', 'awesome-widgets-elementor' ),
					'dashed' => esc_html__( 'Dashed Line', 'awesome-widgets-elementor' ),
					'arrow'  => esc_html__( 'Arrow Line', 'awesome-widgets-elementor' ),
					'none'   => esc_html__( 'None', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-sf-line-',
			]
		);

		$this->add_control(
			'awea_sf_icon_style',
			[
				'label'        => esc_html__( 'Icon Style', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'soft',
				'options'      => [
					'soft'     => esc_html__( 'Soft Tint', 'awesome-widgets-elementor' ),
					'solid'    => esc_html__( 'Solid Fill', 'awesome-widgets-elementor' ),
					'outlined' => esc_html__( 'Outlined', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-sf-icon-',
			]
		);

		$this->add_control(
			'awea_sf_box_shape',
			[
				'label'        => esc_html__( 'Box Shape', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'rounded',
				'options'      => [
					'rounded' => esc_html__( 'Rounded', 'awesome-widgets-elementor' ),
					'circle'  => esc_html__( 'Circle', 'awesome-widgets-elementor' ),
					'square'  => esc_html__( 'Square', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-sf-shape-',
			]
		);

		$this->add_control(
			'awea_sf_card_mode',
			[
				'label'        => esc_html__( 'Card Box', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
				'prefix_class' => 'awea-sf-card-',
			]
		);

		$this->add_control(
			'awea_sf_hover_motion',
			[
				'label'        => esc_html__( 'Step Hover', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'lift',
				'condition'    => [ 'awea_sf_style_preset' => 'custom' ],
				'options'      => [
					'none'  => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'lift'  => esc_html__( 'Move Up', 'awesome-widgets-elementor' ),
					'scale' => esc_html__( 'Zoom In', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-sf-motion-',
			]
		);

		$this->add_control(
			'awea_sf_title_tag',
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

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 1. HEADER
		   ========================================================================== */
		$this->start_controls_section(
			'awea_sf_style_header',
			[
				'label'     => esc_html__( 'Header', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'awea_sf_show_header' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'awea_sf_header_align',
			[
				'label'     => esc_html__( 'Alignment', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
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
				'default'   => 'center',
				'selectors' => [
					'{{WRAPPER}} .awea-sf-header' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_sf_eyebrow_color',
			[
				'label'     => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-sf-eyebrow' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_sf_eyebrow_typo',
				'selector' => '{{WRAPPER}} .awea-sf-eyebrow',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_control(
			'awea_sf_heading_color',
			[
				'label'     => esc_html__( 'Heading Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .awea-sf-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_sf_heading_typo',
				'selector' => '{{WRAPPER}} .awea-sf-heading',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_responsive_control(
			'awea_sf_header_space',
			[
				'label'      => esc_html__( 'Space Below', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 12, 'max' => 80 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 40 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-sf-header' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 2. LAYOUT & CARD
		   ========================================================================== */
		$this->start_controls_section(
			'awea_sf_style_layout',
			[
				'label' => esc_html__( 'Layout & Card', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_sf_max_width',
			[
				'label'      => esc_html__( 'Max Width', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vw' ],
				'range'      => [
					'px' => [ 'min' => 300, 'max' => 1400 ],
					'%'  => [ 'min' => 40, 'max' => 100 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 1140 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-sf-wrap' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_sf_card_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'rem', '%' ],
				'default'    => [
					'top'      => '28',
					'right'    => '24',
					'bottom'   => '28',
					'left'     => '24',
					'unit'     => 'px',
					'isLinked' => false,
				],
				'condition'  => [ 'awea_sf_card_mode' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}}.awea-sf-card-yes .awea-sf-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_sf_card_radius',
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
				'condition'  => [ 'awea_sf_card_mode' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}}.awea-sf-card-yes .awea-sf-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs(
			'awea_sf_card_tabs',
			[ 'condition' => [ 'awea_sf_card_mode' => 'yes' ] ]
		);

		$this->start_controls_tab(
			'awea_sf_card_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_sf_card_bg_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}}.awea-sf-card-yes .awea-sf-item',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'           => 'awea_sf_card_border',
				'selector'       => '{{WRAPPER}}.awea-sf-card-yes .awea-sf-item',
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
				'name'     => 'awea_sf_card_shadow',
				'selector' => '{{WRAPPER}}.awea-sf-card-yes .awea-sf-item',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_sf_card_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_sf_card_bg_hover_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}}.awea-sf-card-yes .awea-sf-item:hover',
			]
		);

		$this->add_control(
			'awea_sf_card_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}}.awea-sf-card-yes .awea-sf-item:hover' => 'border-color: var(--awea-sf-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_sf_card_shadow_hover',
				'selector' => '{{WRAPPER}}.awea-sf-card-yes .awea-sf-item:hover',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_sf_card_featured',
			[ 'label' => esc_html__( 'Highlighted', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_sf_card_bg_featured',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}}.awea-sf-card-yes .awea-sf-item.awea-sf-featured',
			]
		);

		$this->add_control(
			'awea_sf_card_border_featured',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}}.awea-sf-card-yes .awea-sf-item.awea-sf-featured' => 'border-color: var(--awea-sf-item-accent, {{VALUE}});',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 3. LINE
		   ========================================================================== */
		$this->start_controls_section(
			'awea_sf_style_line',
			[
				'label'     => esc_html__( 'Line', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'awea_sf_line_style!' => 'none' ],
			]
		);

		$this->add_control(
			'awea_sf_track_color',
			[
				'label'     => esc_html__( 'Base Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-sf-line' => 'background-color: {{VALUE}}; border-color: {{VALUE}}; color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_sf_beam_color',
			[
				'label'     => esc_html__( 'Beam Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'condition' => [ 'awea_sf_line_style' => 'beam' ],
				'selectors' => [
					'{{WRAPPER}} .awea-sf-beam' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_sf_line_size',
			[
				'label'      => esc_html__( 'Thickness', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 1, 'max' => 6 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 2 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-sf-wrap' => '--awea-sf-line-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_sf_beam_speed',
			[
				'label'      => esc_html__( 'Speed (s)', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 's' ],
				'range'      => [ 's' => [ 'min' => 1, 'max' => 8, 'step' => 0.5 ] ],
				'default'    => [ 'unit' => 's', 'size' => 3 ],
				'condition'  => [ 'awea_sf_line_style' => 'beam' ],
				'selectors'  => [
					'{{WRAPPER}} .awea-sf-beam' => 'animation-duration: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 4. ICON & BADGE
		   ========================================================================== */
		$this->start_controls_section(
			'awea_sf_style_icon',
			[
				'label' => esc_html__( 'Icon & Badge', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_sf_box_size',
			[
				'label'      => esc_html__( 'Box Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 48, 'max' => 130 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 76 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-sf-box'                        => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}}.awea-sf-dir-horizontal .awea-sf-line' => 'margin-top: calc({{SIZE}}{{UNIT}} / 2);',
				],
			]
		);

		$this->add_responsive_control(
			'awea_sf_box_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'condition'  => [ 'awea_sf_box_shape' => 'rounded' ],
				'default'    => [
					'top'      => '18',
					'right'    => '18',
					'bottom'   => '18',
					'left'     => '18',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}}.awea-sf-shape-rounded .awea-sf-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_sf_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 14, 'max' => 48 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-sf-box i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .awea-sf-box svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_sf_icon_tabs' );

		$this->start_controls_tab(
			'awea_sf_icon_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_sf_icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-sf-box'     => 'color: var(--awea-sf-item-accent, {{VALUE}});',
					'{{WRAPPER}} .awea-sf-box svg' => 'fill: var(--awea-sf-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_sf_icon_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-sf-box' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'awea_sf_box_border',
				'selector' => '{{WRAPPER}} .awea-sf-box',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_sf_icon_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_sf_icon_color_hover',
			[
				'label'     => esc_html__( 'Icon Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-sf-item:hover .awea-sf-box'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .awea-sf-item:hover .awea-sf-box svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_sf_icon_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-sf-item:hover .awea-sf-box' => 'background-color: var(--awea-sf-item-accent, {{VALUE}}); border-color: var(--awea-sf-item-accent, {{VALUE}});',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_control(
			'awea_sf_badge_heading',
			[
				'label'     => esc_html__( 'Number Badge', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'awea_sf_badge_size',
			[
				'label'      => esc_html__( 'Badge Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 20, 'max' => 46 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 28 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-sf-num' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_sf_badge_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-sf-num' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_sf_badge_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-sf-num' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_sf_badge_bg_hover',
			[
				'label'     => esc_html__( 'Hover Fill', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-sf-item:hover .awea-sf-num' => 'background-color: var(--awea-sf-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_sf_badge_typo',
				'selector' => '{{WRAPPER}} .awea-sf-num',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_responsive_control(
			'awea_sf_badge_radius',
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
					'{{WRAPPER}} .awea-sf-num' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 5. TEXT & LINK
		   ========================================================================== */
		$this->start_controls_section(
			'awea_sf_style_text',
			[
				'label' => esc_html__( 'Text & Link', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_sf_text_space',
			[
				'label'      => esc_html__( 'Space Below Icon', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 48 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 20 ],
				'condition'  => [ 'awea_sf_direction' => 'horizontal' ],
				'selectors'  => [
					'{{WRAPPER}}.awea-sf-dir-horizontal .awea-sf-body' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_sf_subtitle_color',
			[
				'label'     => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-sf-subtitle' => 'color: var(--awea-sf-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_sf_subtitle_typo',
				'selector' => '{{WRAPPER}} .awea-sf-subtitle',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_control(
			'awea_sf_title_heading',
			[
				'label'     => esc_html__( 'Heading', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_sf_title_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-sf-title, {{WRAPPER}} .awea-sf-title a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_sf_title_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-sf-item:hover .awea-sf-title, {{WRAPPER}} .awea-sf-item:hover .awea-sf-title a' => 'color: var(--awea-sf-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_sf_title_typo',
				'selector' => '{{WRAPPER}} .awea-sf-title',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'awea_sf_title_shadow',
				'selector' => '{{WRAPPER}} .awea-sf-title',
			]
		);

		$this->add_responsive_control(
			'awea_sf_title_space',
			[
				'label'      => esc_html__( 'Space Below', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 8 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-sf-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_sf_desc_heading',
			[
				'label'     => esc_html__( 'Description', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_sf_desc_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_TEXT ],
				'selectors' => [
					'{{WRAPPER}} .awea-sf-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_sf_desc_typo',
				'selector' => '{{WRAPPER}} .awea-sf-desc',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_TEXT ],
			]
		);

		$this->add_control(
			'awea_sf_link_color',
			[
				'label'     => esc_html__( 'Link Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .awea-sf-cta' => 'color: var(--awea-sf-item-accent, {{VALUE}});',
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
		if ( $printed || wp_script_is( 'awesome-step-flow', 'enqueued' ) ) {
			return;
		}
		$printed = true;
		?>
		<script id="awea-sf-inline-controller">
		(function() {
			function initStepFlowScope(scope) {
				if (!scope || scope.dataset.aweaBound === '1') return;
				scope.dataset.aweaBound = '1';

				var items = scope.querySelectorAll('.awea-sf-item');
				items.forEach(function(item, idx) {
					item.style.setProperty('--awea-sf-index', String(idx));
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

					items.forEach(function(item) {
						var rect = item.getBoundingClientRect();
						if (rect.top < window.innerHeight * 0.96 && rect.bottom > 0) {
							item.classList.add('is-visible');
						} else {
							io.observe(item);
						}
					});
				} else {
					items.forEach(function(item) { item.classList.add('is-visible'); });
				}
			}

			function initAll(rootScope) {
				var root = (rootScope && rootScope.querySelectorAll) ? rootScope : document;
				root.querySelectorAll('.awea-sf-container').forEach(initStepFlowScope);
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function() { initAll(document); });
			} else {
				initAll(document);
			}

			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/awesome-step-flow.default', function($scope) {
					initAll($scope && $scope[0] ? $scope[0] : document);
				});
			}
		})();
		</script>
		<?php
	}

	protected function render() {
		$settings    = $this->get_settings_for_display();
		$steps       = ! empty( $settings['awea_sf_steps'] ) && is_array( $settings['awea_sf_steps'] ) ? $settings['awea_sf_steps'] : [];
		$auto_num    = ! empty( $settings['awea_sf_auto_num'] ) ? $settings['awea_sf_auto_num'] : 'custom';
		$title_tag   = Utils::validate_html_tag( ! empty( $settings['awea_sf_title_tag'] ) ? $settings['awea_sf_title_tag'] : 'h3' );
		$line_style  = ! empty( $settings['awea_sf_line_style'] ) ? $settings['awea_sf_line_style'] : 'beam';
		$show_header = 'yes' === ( $settings['awea_sf_show_header'] ?? '' );
		$eyebrow     = isset( $settings['awea_sf_eyebrow'] ) ? (string) $settings['awea_sf_eyebrow'] : '';
		$heading     = isset( $settings['awea_sf_heading'] ) ? (string) $settings['awea_sf_heading'] : '';

		if ( empty( $steps ) ) {
			return;
		}

		$total_steps = count( $steps );
		?>
		<div class="awea-sf-container">
			<?php if ( $show_header && ( '' !== trim( $eyebrow ) || '' !== trim( $heading ) ) ) : ?>
				<div class="awea-sf-header">
					<?php if ( '' !== trim( $eyebrow ) ) : ?>
						<span class="awea-sf-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== trim( $heading ) ) : ?>
						<h2 class="awea-sf-heading"><?php echo esc_html( $heading ); ?></h2>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="awea-sf-wrap">
				<?php foreach ( $steps as $index => $item ) :
					if ( ! is_array( $item ) ) {
						continue;
					}
					$id             = ! empty( $item['_id'] ) ? sanitize_html_class( $item['_id'] ) : (string) intval( $index );
					$subtitle       = isset( $item['awea_sf_subtitle'] ) ? (string) $item['awea_sf_subtitle'] : '';
					$title          = isset( $item['awea_sf_title'] ) ? (string) $item['awea_sf_title'] : '';
					$desc           = isset( $item['awea_sf_desc'] ) ? (string) $item['awea_sf_desc'] : '';
					$link_text      = isset( $item['awea_sf_link_text'] ) ? (string) $item['awea_sf_link_text'] : '';
					$featured       = 'yes' === ( $item['awea_sf_item_featured'] ?? '' );
					$has_url        = ! empty( $item['awea_sf_link']['url'] );
					$title_link_key = 'awea_sf_tlink_' . $id . '_' . intval( $index );
					$cta_link_key   = 'awea_sf_clink_' . $id . '_' . intval( $index );

					if ( 'pad' === $auto_num ) {
						$badge = sprintf( '%02d', intval( $index ) + 1 );
					} elseif ( 'plain' === $auto_num ) {
						$badge = (string) ( intval( $index ) + 1 );
					} elseif ( 'none' === $auto_num ) {
						$badge = '';
					} else {
						$badge = isset( $item['awea_sf_badge'] ) ? (string) $item['awea_sf_badge'] : '';
					}

					$title_key = $this->get_repeater_setting_key( 'awea_sf_title', 'awea_sf_steps', $index );
					$desc_key  = $this->get_repeater_setting_key( 'awea_sf_desc', 'awea_sf_steps', $index );

					$this->add_inline_editing_attributes( $title_key, 'none' );
					$this->add_inline_editing_attributes( $desc_key, 'basic' );

					$this->add_render_attribute( $title_key, 'class', 'awea-sf-title' );
					$this->add_render_attribute( $desc_key, 'class', 'awea-sf-desc' );

					if ( $has_url ) {
						$this->add_link_attributes( $title_link_key, $item['awea_sf_link'] );
						$this->add_link_attributes( $cta_link_key, $item['awea_sf_link'] );
						$this->add_render_attribute( $cta_link_key, 'class', 'awea-sf-cta' );
					}

					$item_classes = [ 'awea-sf-item' ];
					if ( '' !== $id ) {
						$item_classes[] = 'elementor-repeater-item-' . $id;
					}
					if ( $featured ) {
						$item_classes[] = 'awea-sf-featured';
					}
					?>
					<div class="<?php echo esc_attr( implode( ' ', $item_classes ) ); ?>" style="--awea-sf-index: <?php echo intval( $index ); ?>;">
						<div class="awea-sf-box">
							<?php
							if ( ! empty( $item['awea_sf_icon']['value'] ) ) {
								Icons_Manager::render_icon( $item['awea_sf_icon'], [ 'aria-hidden' => 'true' ] );
							}
							?>
							<?php if ( '' !== trim( $badge ) ) : ?>
								<span class="awea-sf-num"><?php echo esc_html( $badge ); ?></span>
							<?php endif; ?>
						</div>

						<div class="awea-sf-body">
							<?php if ( '' !== trim( $subtitle ) ) : ?>
								<span class="awea-sf-subtitle"><?php echo esc_html( $subtitle ); ?></span>
							<?php endif; ?>

							<?php if ( '' !== trim( $title ) ) : ?>
								<<?php Utils::print_validated_html_tag( $title_tag ); ?> <?php $this->print_render_attribute_string( $title_key ); ?>>
									<?php if ( $has_url ) : ?>
										<a <?php $this->print_render_attribute_string( $title_link_key ); ?>>
											<?php echo esc_html( $title ); ?>
										</a>
									<?php else : ?>
										<?php echo esc_html( $title ); ?>
									<?php endif; ?>
								</<?php Utils::print_validated_html_tag( $title_tag ); ?>>
							<?php endif; ?>

							<?php if ( '' !== trim( $desc ) ) : ?>
								<p <?php $this->print_render_attribute_string( $desc_key ); ?>>
									<?php echo wp_kses_post( $desc ); ?>
								</p>
							<?php endif; ?>

							<?php if ( '' !== trim( $link_text ) && $has_url ) : ?>
								<a <?php $this->print_render_attribute_string( $cta_link_key ); ?>>
									<span><?php echo esc_html( $link_text ); ?></span>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<line x1="5" y1="12" x2="19" y2="12"></line>
										<polyline points="12 5 19 12 12 19"></polyline>
									</svg>
								</a>
							<?php endif; ?>
						</div>
					</div>

					<?php if ( 'none' !== $line_style && $index !== $total_steps - 1 ) : ?>
						<div class="awea-sf-line" aria-hidden="true">
							<?php if ( 'beam' === $line_style ) : ?>
								<div class="awea-sf-beam"></div>
							<?php elseif ( 'arrow' === $line_style ) : ?>
								<span class="awea-sf-line-arrow"></span>
							<?php endif; ?>
						</div>
					<?php endif; ?>

				<?php endforeach; ?>
			</div>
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
		var steps = settings.awea_sf_steps || [];
		if ( ! steps.length ) {
			return;
		}
		var tag        = elementor.helpers.validateHTMLTag( settings.awea_sf_title_tag || 'h3' );
		var lineStyle  = settings.awea_sf_line_style || 'beam';
		var autoNum    = settings.awea_sf_auto_num || 'custom';
		var showHeader = 'yes' === settings.awea_sf_show_header;
		#>
		<div class="awea-sf-container">
			<# if ( showHeader && ( settings.awea_sf_eyebrow || settings.awea_sf_heading ) ) { #>
				<div class="awea-sf-header">
					<# if ( settings.awea_sf_eyebrow ) { #>
						<span class="awea-sf-eyebrow">{{ _.escape( settings.awea_sf_eyebrow ) }}</span>
					<# } #>
					<# if ( settings.awea_sf_heading ) { #>
						<h2 class="awea-sf-heading">{{ _.escape( settings.awea_sf_heading ) }}</h2>
					<# } #>
				</div>
			<# } #>

			<div class="awea-sf-wrap">
				<# _.each( steps, function( item, index ) {
					var iconHTML = elementor.helpers.renderIcon( view, item.awea_sf_icon, { 'aria-hidden': true }, 'i' , 'object' );
					var hasUrl   = item.awea_sf_link && item.awea_sf_link.url;
					var featCls  = 'yes' === item.awea_sf_item_featured ? ' awea-sf-featured' : '';
					var badge    = item.awea_sf_badge || '';
					if ( 'pad' === autoNum ) {
						badge = String( index + 1 ).padStart( 2, '0' );
					} else if ( 'plain' === autoNum ) {
						badge = String( index + 1 );
					} else if ( 'none' === autoNum ) {
						badge = '';
					}
				#>
					<div class="awea-sf-item elementor-repeater-item-{{ item._id }}{{ featCls }}">
						<div class="awea-sf-box">
							<# if ( iconHTML && iconHTML.rendered ) { #>
								{{{ iconHTML.value }}}
							<# } #>
							<# if ( badge ) { #>
								<span class="awea-sf-num">{{ _.escape( badge ) }}</span>
							<# } #>
						</div>

						<div class="awea-sf-body">
							<# if ( item.awea_sf_subtitle ) { #>
								<span class="awea-sf-subtitle">{{ _.escape( item.awea_sf_subtitle ) }}</span>
							<# } #>

							<# if ( item.awea_sf_title ) { #>
								<{{{ tag }}} class="awea-sf-title">
									<# if ( hasUrl ) { #>
										<a href="{{ item.awea_sf_link.url }}">{{ _.escape( item.awea_sf_title ) }}</a>
									<# } else { #>
										{{ _.escape( item.awea_sf_title ) }}
									<# } #>
								</{{{ tag }}}>
							<# } #>

							<# if ( item.awea_sf_desc ) { #>
								<p class="awea-sf-desc">{{{ item.awea_sf_desc }}}</p>
							<# } #>

							<# if ( item.awea_sf_link_text && hasUrl ) { #>
								<a href="{{ item.awea_sf_link.url }}" class="awea-sf-cta">
									<span>{{ _.escape( item.awea_sf_link_text ) }}</span>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<line x1="5" y1="12" x2="19" y2="12"></line>
										<polyline points="12 5 19 12 12 19"></polyline>
									</svg>
								</a>
							<# } #>
						</div>
					</div>

					<# if ( 'none' !== lineStyle && index !== steps.length - 1 ) { #>
						<div class="awea-sf-line" aria-hidden="true">
							<# if ( 'beam' === lineStyle ) { #>
								<div class="awea-sf-beam"></div>
							<# } else if ( 'arrow' === lineStyle ) { #>
								<span class="awea-sf-line-arrow"></span>
							<# } #>
						</div>
					<# } #>
				<# } ); #>
			</div>
		</div>
		<?php
	}
}