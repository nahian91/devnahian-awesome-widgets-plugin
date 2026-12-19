<?php
/**
 * Awesome Timeline Widget.
 *
 * @package AwesomeWidgetsElementor
 * @since   3.0.0
 */

namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Control_Media;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Widget_Base;
use Elementor\Repeater;
use Elementor\Icons_Manager;
use Elementor\Utils;

class Widget_Awesome_Timeline extends Widget_Base {

	public function get_name() {
		return 'awesome-timeline';
	}

	public function get_title() {
		return esc_html__( 'Timeline', 'awesome-widgets-elementor' );
	}

	public function get_icon() {
		return 'eicon-time-line';
	}

	public function get_categories() {
		return [ 'awesome-widgets-elementor' ];
	}

	public function get_keywords() {
		return [ 'awea', 'timeline', 'roadmap', 'history', 'steps', 'process', 'milestones' ];
	}

	public function get_style_depends() {
		return [ 'awesome-timeline' ];
	}

	public function get_script_depends() {
		return [ 'awesome-timeline' ];
	}

	protected function register_controls() {

		/* ==========================================================================
		   CONTENT: 1. HEADER
		   ========================================================================== */
		$this->start_controls_section(
			'awea_tl_section_header',
			[
				'label' => esc_html__( 'Header', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_tl_show_header',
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
			'awea_tl_eyebrow',
			[
				'label'       => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'OUR ROADMAP', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'condition'   => [ 'awea_tl_show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_tl_heading',
			[
				'label'       => esc_html__( 'Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'How We Build & Launch', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'condition'   => [ 'awea_tl_show_header' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 2. STEPS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_tl_section_items',
			[
				'label' => esc_html__( 'Steps', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->start_controls_tabs( 'awea_tl_item_tabs' );

		// --- TAB 1: TEXT ---
		$repeater->start_controls_tab(
			'awea_tl_tab_content',
			[ 'label' => esc_html__( 'Text', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_tl_tag',
			[
				'label'       => esc_html__( 'Date / Tag', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Phase 01', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_tl_title',
			[
				'label'       => esc_html__( 'Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Discovery & Deep Audit', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_tl_desc',
			[
				'label'   => esc_html__( 'Description', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => esc_html__( 'Exhaustive architectural review across existing database schemas, APIs, and frontend rendering pipelines.', 'awesome-widgets-elementor' ),
				'dynamic' => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'awea_tl_bullets',
			[
				'label'       => esc_html__( 'Bullet Points', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => '',
				'placeholder' => esc_html__( "System audit\nSpeed report", 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'awea_tl_link_text',
			[
				'label'       => esc_html__( 'Link Text', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'View Details', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'separator'   => 'before',
			]
		);

		$repeater->add_control(
			'awea_tl_link_url',
			[
				'label'       => esc_html__( 'Link', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'placeholder' => 'https://example.com',
				'condition'   => [ 'awea_tl_link_text!' => '' ],
			]
		);

		$repeater->end_controls_tab();

		// --- TAB 2: ICON & PHOTO ---
		$repeater->start_controls_tab(
			'awea_tl_tab_media',
			[ 'label' => esc_html__( 'Media', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_tl_node_type',
			[
				'label'   => esc_html__( 'Circle Type', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::CHOOSE,
				'default' => 'icon',
				'toggle'  => false,
				'options' => [
					'icon'   => [
						'title' => esc_html__( 'Icon', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-star',
					],
					'number' => [
						'title' => esc_html__( 'Number', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-number-field',
					],
					'dot'    => [
						'title' => esc_html__( 'Dot', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-circle',
					],
				],
			]
		);

		$repeater->add_control(
			'awea_tl_icon',
			[
				'label'     => esc_html__( 'Icon', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-check',
					'library' => 'fa-solid',
				],
				'condition' => [ 'awea_tl_node_type' => 'icon' ],
			]
		);

		$repeater->add_control(
			'awea_tl_node_num',
			[
				'label'     => esc_html__( 'Number / Text', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '01',
				'condition' => [ 'awea_tl_node_type' => 'number' ],
			]
		);

		$repeater->add_control(
			'awea_tl_image',
			[
				'label'     => esc_html__( 'Photo', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'   => [ 'active' => true ],
				'separator' => 'before',
			]
		);

		$repeater->end_controls_tab();

		// --- TAB 3: STYLE ---
		$repeater->start_controls_tab(
			'awea_tl_tab_highlight',
			[ 'label' => esc_html__( 'Style', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_tl_item_featured',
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
			'awea_tl_item_accent',
			[
				'label'     => esc_html__( 'Accent Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--awea-tl-item-accent: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_tl_item_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .awea-tl-card' => 'background-color: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_tl_item_border',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .awea-tl-card' => 'border-color: {{VALUE}};',
				],
			]
		);

		$repeater->end_controls_tab();

		$repeater->end_controls_tabs();

		$this->add_control(
			'awea_tl_items',
			[
				'label'       => esc_html__( 'Steps List', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ awea_tl_tag }}} — {{{ awea_tl_title }}}',
				'default'     => [
					[
						'awea_tl_tag'   => esc_html__( 'Phase 01', 'awesome-widgets-elementor' ),
						'awea_tl_title' => esc_html__( 'Discovery & Deep Audit', 'awesome-widgets-elementor' ),
						'awea_tl_desc'  => esc_html__( 'Exhaustive architectural review across existing database schemas, APIs, and frontend rendering pipelines.', 'awesome-widgets-elementor' ),
						'awea_tl_icon'  => [ 'value' => 'fas fa-search', 'library' => 'fa-solid' ],
					],
					[
						'awea_tl_tag'           => esc_html__( 'Phase 02', 'awesome-widgets-elementor' ),
						'awea_tl_title'         => esc_html__( 'Structural Logic Mapping', 'awesome-widgets-elementor' ),
						'awea_tl_desc'          => esc_html__( 'Defining modular application foundations, relational schemas, user journey nodes, and service connectivity.', 'awesome-widgets-elementor' ),
						'awea_tl_icon'          => [ 'value' => 'fas fa-layer-group', 'library' => 'fa-solid' ],
						'awea_tl_item_featured' => 'yes',
					],
					[
						'awea_tl_tag'   => esc_html__( 'Phase 03', 'awesome-widgets-elementor' ),
						'awea_tl_title' => esc_html__( 'System Deployment & QA', 'awesome-widgets-elementor' ),
						'awea_tl_desc'  => esc_html__( 'Zero-downtime transition to production infrastructure backed by automated stress and security audits.', 'awesome-widgets-elementor' ),
						'awea_tl_icon'  => [ 'value' => 'fas fa-rocket', 'library' => 'fa-solid' ],
					],
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 3. LAYOUT & MOTION
		   ========================================================================== */
		$this->start_controls_section(
			'awea_tl_section_layout',
			[
				'label' => esc_html__( 'Layout', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_tl_style_preset',
			[
				'label'        => esc_html__( 'Site Style Preset', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'custom',
				'description'  => esc_html__( 'Choose a curated style preset for any site or select Custom for manual control.', 'awesome-widgets-elementor' ),
				'options'      => [
					'custom'    => esc_html__( 'Custom (Manual Controls)', 'awesome-widgets-elementor' ),
					'saas'      => esc_html__( 'SaaS / Tech (Glow + Crisp Nodes)', 'awesome-widgets-elementor' ),
					'agency'    => esc_html__( 'Creative Agency (Lift + Accent Spine)', 'awesome-widgets-elementor' ),
					'corporate' => esc_html__( 'Corporate / History (Calm & Structured)', 'awesome-widgets-elementor' ),
					'ecommerce' => esc_html__( 'E-Commerce / Roadmap (Lift + Accent)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-tl-preset-',
			]
		);

		$this->add_control(
			'awea_tl_entrance_anim',
			[
				'label'        => esc_html__( 'Reveal Style', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'fade-up',
				'options'      => [
					'fade-up'   => esc_html__( 'Staggered Fade Up', 'awesome-widgets-elementor' ),
					'blur-fade' => esc_html__( 'Focus Blur Reveal', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-tl-enter-',
			]
		);

		$this->add_control(
			'awea_tl_layout_mode',
			[
				'label'        => esc_html__( 'Layout Style', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'alternating',
				'separator'    => 'before',
				'options'      => [
					'alternating' => esc_html__( 'Both Sides', 'awesome-widgets-elementor' ),
					'left'        => esc_html__( 'Line Left', 'awesome-widgets-elementor' ),
					'right'       => esc_html__( 'Line Right', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-tl-mode-',
			]
		);

		$this->add_control(
			'awea_tl_node_shape',
			[
				'label'        => esc_html__( 'Circle Shape', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'circle',
				'options'      => [
					'circle'  => esc_html__( 'Circle', 'awesome-widgets-elementor' ),
					'rounded' => esc_html__( 'Rounded', 'awesome-widgets-elementor' ),
					'square'  => esc_html__( 'Square', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-tl-nshape-',
			]
		);

		$this->add_control(
			'awea_tl_line_style',
			[
				'label'     => esc_html__( 'Line Style', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'solid',
				'options'   => [
					'solid'  => esc_html__( 'Solid', 'awesome-widgets-elementor' ),
					'dashed' => esc_html__( 'Dashed', 'awesome-widgets-elementor' ),
					'dotted' => esc_html__( 'Dotted', 'awesome-widgets-elementor' ),
				],
				'selectors' => [
					'{{WRAPPER}} .awea-tl-wrap::before' => 'border-left-style: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'      => 'awea_tl_img_size',
				'default'   => 'large',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_tl_title_tag',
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
			'awea_tl_hover_motion',
			[
				'label'        => esc_html__( 'Card Hover', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'lift',
				'separator'    => 'before',
				'condition'    => [ 'awea_tl_style_preset' => 'custom' ],
				'options'      => [
					'none'  => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'lift'  => esc_html__( 'Move Up', 'awesome-widgets-elementor' ),
					'scale' => esc_html__( 'Zoom In', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-tl-motion-',
			]
		);

		$this->add_control(
			'awea_tl_accent_bar',
			[
				'label'        => esc_html__( 'Color Line', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'none',
				'options'      => [
					'none'         => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'top-hover'    => esc_html__( 'Top (Hover)', 'awesome-widgets-elementor' ),
					'top-always'   => esc_html__( 'Top (Always)', 'awesome-widgets-elementor' ),
					'bottom-hover' => esc_html__( 'Bottom (Hover)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-tl-bar-',
			]
		);

		$this->add_control(
			'awea_tl_scroll_anim',
			[
				'label'        => esc_html__( 'Scroll Reveal', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'prefix_class' => 'awea-tl-anim-',
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 1. HEADER
		   ========================================================================== */
		$this->start_controls_section(
			'awea_tl_style_header',
			[
				'label'     => esc_html__( 'Header', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'awea_tl_show_header' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'awea_tl_header_align',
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
					'{{WRAPPER}} .awea-tl-header' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_tl_eyebrow_color',
			[
				'label'     => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-tl-eyebrow' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_tl_eyebrow_typo',
				'selector' => '{{WRAPPER}} .awea-tl-eyebrow',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_control(
			'awea_tl_heading_color',
			[
				'label'     => esc_html__( 'Heading Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .awea-tl-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_tl_heading_typo',
				'selector' => '{{WRAPPER}} .awea-tl-heading',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_responsive_control(
			'awea_tl_header_space',
			[
				'label'      => esc_html__( 'Space Below', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 12, 'max' => 80 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 40 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-tl-header' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 2. SPACING
		   ========================================================================== */
		$this->start_controls_section(
			'awea_tl_style_layout',
			[
				'label' => esc_html__( 'Spacing', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_tl_max_width',
			[
				'label'      => esc_html__( 'Max Width', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vw' ],
				'range'      => [
					'px' => [ 'min' => 360, 'max' => 1500 ],
					'%'  => [ 'min' => 40, 'max' => 100 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 1060 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-tl-wrap' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_tl_row_gap',
			[
				'label'      => esc_html__( 'Step Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 12, 'max' => 100 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 32 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-tl-item' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_tl_spine_gap',
			[
				'label'      => esc_html__( 'Line Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 16, 'max' => 80 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 38 ],
				'selectors'  => [
					'{{WRAPPER}}.awea-tl-mode-alternating .awea-tl-item:nth-child(odd) .awea-tl-card'  => 'margin-right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}}.awea-tl-mode-alternating .awea-tl-item:nth-child(even) .awea-tl-card' => 'margin-left: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}}.awea-tl-mode-left .awea-tl-item'                                       => 'padding-left: calc({{SIZE}}{{UNIT}} + 18px);',
					'{{WRAPPER}}.awea-tl-mode-right .awea-tl-item'                                      => 'padding-right: calc({{SIZE}}{{UNIT}} + 18px);',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 3. LINE & CIRCLES
		   ========================================================================== */
		$this->start_controls_section(
			'awea_tl_style_spine',
			[
				'label' => esc_html__( 'Line & Circles', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_tl_spine_color',
			[
				'label'     => esc_html__( 'Line Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-tl-wrap::before' => 'border-left-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_tl_spine_width',
			[
				'label'      => esc_html__( 'Line Width', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 1, 'max' => 8 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 2 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-tl-wrap::before' => 'border-left-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_tl_node_size',
			[
				'label'      => esc_html__( 'Circle Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 18, 'max' => 56 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 34 ],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .awea-tl-dot' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_tl_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 28 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 13 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-tl-dot i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .awea-tl-dot svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_tl_node_offset',
			[
				'label'      => esc_html__( 'Top Offset', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 28 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-tl-dot' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_tl_node_halo_color',
			[
				'label'     => esc_html__( 'Outer Ring', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-tl-wrap' => '--awea-tl-halo: {{VALUE}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_tl_node_tabs' );

		$this->start_controls_tab(
			'awea_tl_node_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_tl_dot_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-tl-dot' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_tl_dot_border',
			[
				'label'     => esc_html__( 'Border & Icon', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-tl-dot' => 'border-color: var(--awea-tl-item-accent, {{VALUE}}); color: var(--awea-tl-item-accent, {{VALUE}});',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_tl_node_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_tl_dot_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-tl-item:hover .awea-tl-dot' => 'background-color: var(--awea-tl-item-accent, {{VALUE}}); border-color: var(--awea-tl-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_tl_dot_icon_hover',
			[
				'label'     => esc_html__( 'Icon Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-tl-item:hover .awea-tl-dot' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 4. CARDS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_tl_style_cards',
			[
				'label' => esc_html__( 'Cards', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_tl_card_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'rem', '%' ],
				'default'    => [
					'top'      => '28',
					'right'    => '28',
					'bottom'   => '28',
					'left'     => '28',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-tl-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_tl_card_radius',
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
					'{{WRAPPER}} .awea-tl-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_tl_accent_bar_color',
			[
				'label'     => esc_html__( 'Color Line', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'condition' => [ 'awea_tl_accent_bar!' => 'none' ],
				'selectors' => [
					'{{WRAPPER}} .awea-tl-accent-bar' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_tl_card_tabs' );

		$this->start_controls_tab(
			'awea_tl_card_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_tl_card_bg_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-tl-card',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'           => 'awea_tl_card_border',
				'selector'       => '{{WRAPPER}} .awea-tl-card',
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
				'name'     => 'awea_tl_card_shadow',
				'selector' => '{{WRAPPER}} .awea-tl-card',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_tl_card_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_tl_card_bg_hover_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-tl-item:hover .awea-tl-card',
			]
		);

		$this->add_control(
			'awea_tl_card_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-tl-item:hover .awea-tl-card' => 'border-color: var(--awea-tl-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_tl_card_shadow_hover',
				'selector' => '{{WRAPPER}} .awea-tl-item:hover .awea-tl-card',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_tl_card_featured',
			[ 'label' => esc_html__( 'Highlighted', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_tl_card_bg_featured',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-tl-featured .awea-tl-card',
			]
		);

		$this->add_control(
			'awea_tl_card_border_featured',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-tl-featured .awea-tl-card' => 'border-color: var(--awea-tl-item-accent, {{VALUE}});',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 5. TEXT & PHOTO
		   ========================================================================== */
		$this->start_controls_section(
			'awea_tl_style_text',
			[
				'label' => esc_html__( 'Text & Photo', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_tl_tag_heading',
			[
				'label' => esc_html__( 'Date / Tag', 'awesome-widgets-elementor' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'awea_tl_tag_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-tl-tag' => 'color: var(--awea-tl-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_tl_tag_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-tl-tag' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_tl_tag_typo',
				'selector' => '{{WRAPPER}} .awea-tl-tag',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_control(
			'awea_tl_title_heading',
			[
				'label'     => esc_html__( 'Heading', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_tl_title_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-tl-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_tl_title_typo',
				'selector' => '{{WRAPPER}} .awea-tl-title',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'awea_tl_title_shadow',
				'selector' => '{{WRAPPER}} .awea-tl-title',
			]
		);

		$this->add_responsive_control(
			'awea_tl_title_space',
			[
				'label'      => esc_html__( 'Space Below', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 10 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-tl-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_tl_desc_heading',
			[
				'label'     => esc_html__( 'Description', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_tl_desc_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_TEXT ],
				'selectors' => [
					'{{WRAPPER}} .awea-tl-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_tl_desc_typo',
				'selector' => '{{WRAPPER}} .awea-tl-desc',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_TEXT ],
			]
		);

		$this->add_control(
			'awea_tl_media_heading',
			[
				'label'     => esc_html__( 'Step Photo', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'awea_tl_media_height',
			[
				'label'      => esc_html__( 'Photo Height', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 100, 'max' => 450 ] ],
				'selectors'  => [
					'{{WRAPPER}} .awea-tl-media img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_tl_media_radius',
			[
				'label'      => esc_html__( 'Photo Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 32 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 12 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-tl-media' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_tl_link_heading',
			[
				'label'     => esc_html__( 'Link', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_tl_link_typo',
				'selector' => '{{WRAPPER}} .awea-tl-link',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_ACCENT ],
			]
		);

		$this->add_control(
			'awea_tl_link_color',
			[
				'label'     => esc_html__( 'Link Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-tl-link' => 'color: var(--awea-tl-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_tl_link_hover_color',
			[
				'label'     => esc_html__( 'Hover Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-tl-link:hover, {{WRAPPER}} .awea-tl-link:focus-visible' => 'color: {{VALUE}};',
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
		if ( $printed || wp_script_is( 'awesome-timeline', 'enqueued' ) ) {
			return;
		}
		$printed = true;
		?>
		<script id="awea-tl-inline-controller">
		(function() {
			function initTimelineScope(scope) {
				if (!scope || scope.dataset.aweaBound === '1') return;
				scope.dataset.aweaBound = '1';

				var items = scope.querySelectorAll('.awea-tl-item');
				items.forEach(function(item, idx) {
					item.style.setProperty('--awea-tl-index', String(idx));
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
				root.querySelectorAll('.awea-tl-container').forEach(initTimelineScope);
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function() { initAll(document); });
			} else {
				initAll(document);
			}

			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/awesome-timeline.default', function($scope) {
					initAll($scope && $scope[0] ? $scope[0] : document);
				});
			}
		})();
		</script>
		<?php
	}

	protected function render() {
		$settings    = $this->get_settings_for_display();
		$items       = ! empty( $settings['awea_tl_items'] ) && is_array( $settings['awea_tl_items'] ) ? $settings['awea_tl_items'] : [];
		$show_header = 'yes' === ( $settings['awea_tl_show_header'] ?? '' );
		$eyebrow     = isset( $settings['awea_tl_eyebrow'] ) ? (string) $settings['awea_tl_eyebrow'] : '';
		$heading     = isset( $settings['awea_tl_heading'] ) ? (string) $settings['awea_tl_heading'] : '';

		if ( empty( $items ) ) {
			return;
		}

		$tag = Utils::validate_html_tag( ! empty( $settings['awea_tl_title_tag'] ) ? $settings['awea_tl_title_tag'] : 'h3' );
		?>
		<div class="awea-tl-container">
			<?php if ( $show_header && ( '' !== trim( $eyebrow ) || '' !== trim( $heading ) ) ) : ?>
				<div class="awea-tl-header">
					<?php if ( '' !== trim( $eyebrow ) ) : ?>
						<span class="awea-tl-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== trim( $heading ) ) : ?>
						<h2 class="awea-tl-heading"><?php echo esc_html( $heading ); ?></h2>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="awea-tl-wrap">
				<?php foreach ( $items as $index => $item ) :
					if ( ! is_array( $item ) ) {
						continue;
					}
					$id        = ! empty( $item['_id'] ) ? sanitize_html_class( $item['_id'] ) : (string) intval( $index );
					$badge     = isset( $item['awea_tl_tag'] ) ? (string) $item['awea_tl_tag'] : '';
					$title     = isset( $item['awea_tl_title'] ) ? (string) $item['awea_tl_title'] : '';
					$desc      = isset( $item['awea_tl_desc'] ) ? (string) $item['awea_tl_desc'] : '';
					$featured  = 'yes' === ( $item['awea_tl_item_featured'] ?? '' );
					$node_type = ! empty( $item['awea_tl_node_type'] ) ? $item['awea_tl_node_type'] : 'icon';
					$has_icon  = ( 'icon' === $node_type && ! empty( $item['awea_tl_icon']['value'] ) );
					$node_num  = isset( $item['awea_tl_node_num'] ) ? (string) $item['awea_tl_node_num'] : '';
					$img_item  = ! empty( $item['awea_tl_image'] ) && is_array( $item['awea_tl_image'] ) ? $item['awea_tl_image'] : [];
					$img_url   = ! empty( $img_item['url'] ) ? (string) $img_item['url'] : '';
					$link_text = isset( $item['awea_tl_link_text'] ) ? (string) $item['awea_tl_link_text'] : '';
					$has_link  = ( '' !== trim( $link_text ) ) && ! empty( $item['awea_tl_link_url']['url'] );
					$link_key  = 'awea_tl_link_' . $id . '_' . intval( $index );

					$raw_bullets = isset( $item['awea_tl_bullets'] ) ? trim( (string) $item['awea_tl_bullets'] ) : '';
					$bullets     = '' !== $raw_bullets ? array_filter( array_map( 'trim', explode( "\n", $raw_bullets ) ) ) : [];

					$tag_setting_key   = $this->get_repeater_setting_key( 'awea_tl_tag', 'awea_tl_items', $index );
					$title_setting_key = $this->get_repeater_setting_key( 'awea_tl_title', 'awea_tl_items', $index );
					$desc_setting_key  = $this->get_repeater_setting_key( 'awea_tl_desc', 'awea_tl_items', $index );

					$this->add_inline_editing_attributes( $tag_setting_key, 'none' );
					$this->add_inline_editing_attributes( $title_setting_key, 'none' );
					$this->add_inline_editing_attributes( $desc_setting_key, 'basic' );

					$this->add_render_attribute( $tag_setting_key, 'class', 'awea-tl-tag' );
					$this->add_render_attribute( $title_setting_key, 'class', 'awea-tl-title' );
					$this->add_render_attribute( $desc_setting_key, 'class', 'awea-tl-desc' );

					if ( $has_link ) {
						$this->add_link_attributes( $link_key, $item['awea_tl_link_url'] );
						$this->add_render_attribute( $link_key, 'class', 'awea-tl-link' );
					}

					$item_classes = [ 'awea-tl-item' ];
					if ( '' !== $id ) {
						$item_classes[] = 'elementor-repeater-item-' . $id;
					}
					if ( $featured ) {
						$item_classes[] = 'awea-tl-featured';
					}

					$img_html = '';
					if ( '' !== trim( $img_url ) ) {
						if ( ! empty( $img_item['id'] ) ) {
							$img_data = [
								'awea_tl_image'                     => $img_item,
								'awea_tl_img_size_size'             => ! empty( $settings['awea_tl_img_size_size'] ) ? $settings['awea_tl_img_size_size'] : 'large',
								'awea_tl_img_size_custom_dimension' => ! empty( $settings['awea_tl_img_size_custom_dimension'] ) && is_array( $settings['awea_tl_img_size_custom_dimension'] ) ? $settings['awea_tl_img_size_custom_dimension'] : [],
							];
							$img_html = Group_Control_Image_Size::get_attachment_image_html( $img_data, 'awea_tl_img_size', 'awea_tl_image' );
						}
						if ( '' === trim( (string) $img_html ) ) {
							$img_alt  = Control_Media::get_image_alt( $img_item );
							$img_alt  = '' !== $img_alt ? $img_alt : $title;
							$img_html = sprintf( '<img src="%s" alt="%s" loading="lazy" />', esc_url( $img_url ), esc_attr( $img_alt ) );
						}
					}
					?>
					<div class="<?php echo esc_attr( implode( ' ', $item_classes ) ); ?>" style="--awea-tl-index: <?php echo intval( $index ); ?>;">

						<div class="awea-tl-dot" aria-hidden="true">
							<?php if ( $has_icon ) : ?>
								<?php Icons_Manager::render_icon( $item['awea_tl_icon'], [ 'aria-hidden' => 'true' ] ); ?>
							<?php elseif ( 'number' === $node_type && '' !== trim( $node_num ) ) : ?>
								<span class="awea-tl-dot-num"><?php echo esc_html( $node_num ); ?></span>
							<?php else : ?>
								<span class="awea-tl-dot-core"></span>
							<?php endif; ?>
						</div>

						<article class="awea-tl-card">
							<span class="awea-tl-accent-bar" aria-hidden="true"></span>

							<?php if ( '' !== trim( $badge ) ) : ?>
								<span <?php $this->print_render_attribute_string( $tag_setting_key ); ?>>
									<?php echo esc_html( $badge ); ?>
								</span>
							<?php endif; ?>

							<?php if ( '' !== trim( $title ) ) : ?>
								<<?php Utils::print_validated_html_tag( $tag ); ?> <?php $this->print_render_attribute_string( $title_setting_key ); ?>>
									<?php echo esc_html( $title ); ?>
								</<?php Utils::print_validated_html_tag( $tag ); ?>>
							<?php endif; ?>

							<?php if ( '' !== trim( $desc ) ) : ?>
								<p <?php $this->print_render_attribute_string( $desc_setting_key ); ?>>
									<?php echo wp_kses_post( $desc ); ?>
								</p>
							<?php endif; ?>

							<?php if ( ! empty( $bullets ) ) : ?>
								<ul class="awea-tl-bullets">
									<?php foreach ( $bullets as $bullet ) : ?>
										<li><?php echo esc_html( $bullet ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>

							<?php if ( '' !== trim( (string) $img_html ) ) : ?>
								<div class="awea-tl-media">
									<?php echo wp_kses_post( $img_html ); ?>
								</div>
							<?php endif; ?>

							<?php if ( $has_link ) : ?>
								<a <?php $this->print_render_attribute_string( $link_key ); ?>>
									<span><?php echo esc_html( $link_text ); ?></span>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<line x1="5" y1="12" x2="19" y2="12"></line>
										<polyline points="12 5 19 12 12 19"></polyline>
									</svg>
								</a>
							<?php endif; ?>
						</article>

					</div>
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
		var items = settings.awea_tl_items || [];
		if ( ! items.length ) {
			return;
		}
		var tag        = elementor.helpers.validateHTMLTag( settings.awea_tl_title_tag || 'h3' );
		var showHeader = 'yes' === settings.awea_tl_show_header;
		#>
		<div class="awea-tl-container">
			<# if ( showHeader && ( settings.awea_tl_eyebrow || settings.awea_tl_heading ) ) { #>
				<div class="awea-tl-header">
					<# if ( settings.awea_tl_eyebrow ) { #>
						<span class="awea-tl-eyebrow">{{ _.escape( settings.awea_tl_eyebrow ) }}</span>
					<# } #>
					<# if ( settings.awea_tl_heading ) { #>
						<h2 class="awea-tl-heading">{{ _.escape( settings.awea_tl_heading ) }}</h2>
					<# } #>
				</div>
			<# } #>

			<div class="awea-tl-wrap">
				<# _.each( items, function( item ) {
					var nType    = item.awea_tl_node_type || 'icon';
					var iconHTML = 'icon' === nType ? elementor.helpers.renderIcon( view, item.awea_tl_icon, { 'aria-hidden': true }, 'i', 'object' ) : null;
					var featCls  = 'yes' === item.awea_tl_item_featured ? ' awea-tl-featured' : '';
					var imgUrl   = ( item.awea_tl_image && item.awea_tl_image.url ) ? item.awea_tl_image.url : '';
					var bullets  = ( item.awea_tl_bullets || '' ).split( '\n' ).map( function( b ) { return b.trim(); } ).filter( Boolean );
					var hasLink  = item.awea_tl_link_text && item.awea_tl_link_url && item.awea_tl_link_url.url;
				#>
					<div class="awea-tl-item elementor-repeater-item-{{ item._id }}{{ featCls }}">
						<div class="awea-tl-dot" aria-hidden="true">
							<# if ( 'icon' === nType && iconHTML && iconHTML.rendered ) { #>
								{{{ iconHTML.value }}}
							<# } else if ( 'number' === nType && item.awea_tl_node_num ) { #>
								<span class="awea-tl-dot-num">{{ _.escape( item.awea_tl_node_num ) }}</span>
							<# } else { #>
								<span class="awea-tl-dot-core"></span>
							<# } #>
						</div>

						<article class="awea-tl-card">
							<span class="awea-tl-accent-bar" aria-hidden="true"></span>
							<# if ( item.awea_tl_tag ) { #>
								<span class="awea-tl-tag">{{ _.escape( item.awea_tl_tag ) }}</span>
							<# } #>
							<# if ( item.awea_tl_title ) { #>
								<{{{ tag }}} class="awea-tl-title">{{ _.escape( item.awea_tl_title ) }}</{{{ tag }}}>
							<# } #>
							<# if ( item.awea_tl_desc ) { #>
								<p class="awea-tl-desc">{{{ item.awea_tl_desc }}}</p>
							<# } #>
							<# if ( bullets.length ) { #>
								<ul class="awea-tl-bullets">
									<# _.each( bullets, function( b ) { #>
										<li>{{ _.escape( b ) }}</li>
									<# } ); #>
								</ul>
							<# } #>
							<# if ( imgUrl ) { #>
								<div class="awea-tl-media">
									<img src="{{ imgUrl }}" alt="{{ _.escape( item.awea_tl_title || '' ) }}" loading="lazy" />
								</div>
							<# } #>
							<# if ( hasLink ) { #>
								<a href="{{ item.awea_tl_link_url.url }}" class="awea-tl-link">
									<span>{{ _.escape( item.awea_tl_link_text ) }}</span>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<line x1="5" y1="12" x2="19" y2="12"></line>
										<polyline points="12 5 19 12 12 19"></polyline>
									</svg>
								</a>
							<# } #>
						</article>
					</div>
				<# } ); #>
			</div>
		</div>
		<?php
	}
}