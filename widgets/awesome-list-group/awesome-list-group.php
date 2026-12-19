<?php
/**
 * Awesome List Group Widget.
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
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Widget_Base;
use Elementor\Repeater;
use Elementor\Icons_Manager;
use Elementor\Utils;

class Widget_Awesome_List_Group extends Widget_Base {

	public function get_name() {
		return 'awesome-list-group';
	}

	public function get_title() {
		return esc_html__( 'List Group', 'awesome-widgets-elementor' );
	}

	public function get_icon() {
		return 'eicon-bullet-list';
	}

	public function get_categories() {
		return [ 'awesome-widgets-elementor' ];
	}

	public function get_keywords() {
		return [ 'awea', 'list', 'group', 'features', 'checklist', 'directory', 'icon list', 'menu' ];
	}

	public function get_style_depends() {
		return [ 'awesome-list-group' ];
	}

	public function get_script_depends() {
		return [ 'awesome-list-group' ];
	}

	protected function register_controls() {

		/* ==========================================================================
		   CONTENT: 1. HEADER
		   ========================================================================== */
		$this->start_controls_section(
			'awea_lg_section_header',
			[
				'label' => esc_html__( 'Header', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_lg_show_header',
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
			'awea_lg_eyebrow',
			[
				'label'       => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'CAPABILITIES', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'condition'   => [ 'awea_lg_show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_lg_heading',
			[
				'label'       => esc_html__( 'Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Built for Enterprise Scale', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'condition'   => [ 'awea_lg_show_header' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 2. ITEMS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_lg_section_items',
			[
				'label' => esc_html__( 'Items', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->start_controls_tabs( 'awea_lg_repeater_tabs' );

		// --- TAB 1: INFO ---
		$repeater->start_controls_tab(
			'awea_lg_tab_content',
			[ 'label' => esc_html__( 'Info', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_lg_media_type',
			[
				'label'   => esc_html__( 'Media', 'awesome-widgets-elementor' ),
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
					'image'  => [
						'title' => esc_html__( 'Photo', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-image',
					],
					'none'   => [
						'title' => esc_html__( 'None', 'awesome-widgets-elementor' ),
						'icon'  => 'eicon-ban',
					],
				],
			]
		);

		$repeater->add_control(
			'awea_lg_icon',
			[
				'label'     => esc_html__( 'Icon', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-check',
					'library' => 'fa-solid',
				],
				'condition' => [ 'awea_lg_media_type' => 'icon' ],
			]
		);

		$repeater->add_control(
			'awea_lg_num_text',
			[
				'label'     => esc_html__( 'Number / Text', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '01',
				'dynamic'   => [ 'active' => true ],
				'condition' => [ 'awea_lg_media_type' => 'number' ],
			]
		);

		$repeater->add_control(
			'awea_lg_image',
			[
				'label'     => esc_html__( 'Photo', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::MEDIA,
				'default'   => [ 'url' => Utils::get_placeholder_image_src() ],
				'dynamic'   => [ 'active' => true ],
				'condition' => [ 'awea_lg_media_type' => 'image' ],
			]
		);

		$repeater->add_control(
			'awea_lg_subtitle',
			[
				'label'       => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'SECURITY', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'separator'   => 'before',
			]
		);

		$repeater->add_control(
			'awea_lg_title',
			[
				'label'       => esc_html__( 'Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'High-Throughput Architecture', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_lg_desc',
			[
				'label'   => esc_html__( 'Description', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => esc_html__( 'Engineered for sub-millisecond responses and high concurrency with zero runtime overhead.', 'awesome-widgets-elementor' ),
				'dynamic' => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'awea_lg_badge',
			[
				'label'       => esc_html__( 'Tag', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'New', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'awea_lg_link',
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
			'awea_lg_tab_highlight',
			[ 'label' => esc_html__( 'Style', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_lg_item_featured',
			[
				'label'        => esc_html__( 'Highlight Row', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$repeater->add_control(
			'awea_lg_item_accent',
			[
				'label'     => esc_html__( 'Accent Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--awea-lg-item-accent: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_lg_item_icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .awea-lg-icon'     => 'color: {{VALUE}}; border-color: {{VALUE}};',
					'{{WRAPPER}} {{CURRENT_ITEM}} .awea-lg-icon svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_lg_item_icon_bg',
			[
				'label'     => esc_html__( 'Icon Box', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .awea-lg-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_lg_item_badge_color',
			[
				'label'     => esc_html__( 'Tag Text', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .awea-lg-badge' => 'color: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'awea_lg_item_badge_bg',
			[
				'label'     => esc_html__( 'Tag Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .awea-lg-badge' => 'background-color: {{VALUE}};',
				],
			]
		);

		$repeater->end_controls_tab();

		$repeater->end_controls_tabs();

		$this->add_control(
			'awea_lg_items',
			[
				'label'       => esc_html__( 'Row List', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ awea_lg_title }}}',
				'default'     => [
					[
						'awea_lg_title' => esc_html__( 'Sourced from Certified Partners', 'awesome-widgets-elementor' ),
						'awea_lg_desc'  => esc_html__( 'Direct procurement from verified sustainable farms and ethical suppliers globally.', 'awesome-widgets-elementor' ),
						'awea_lg_badge' => esc_html__( 'Verified', 'awesome-widgets-elementor' ),
						'awea_lg_icon'  => [ 'value' => 'fas fa-shield-alt', 'library' => 'fa-solid' ],
					],
					[
						'awea_lg_title'         => esc_html__( 'Real-Time Telemetry Tracking', 'awesome-widgets-elementor' ),
						'awea_lg_desc'          => esc_html__( 'Continuous metric reporting and end-to-end milestone notifications at every step.', 'awesome-widgets-elementor' ),
						'awea_lg_icon'          => [ 'value' => 'fas fa-chart-line', 'library' => 'fa-solid' ],
						'awea_lg_item_featured' => 'yes',
					],
					[
						'awea_lg_title' => esc_html__( 'Automated Compliance Engine', 'awesome-widgets-elementor' ),
						'awea_lg_desc'  => esc_html__( 'Zero-friction validation against industry standards with encrypted record persistence.', 'awesome-widgets-elementor' ),
						'awea_lg_badge' => esc_html__( 'Core', 'awesome-widgets-elementor' ),
						'awea_lg_icon'  => [ 'value' => 'fas fa-microchip', 'library' => 'fa-solid' ],
					],
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 3. LAYOUT & MOTION
		   ========================================================================== */
		$this->start_controls_section(
			'awea_lg_section_layout',
			[
				'label' => esc_html__( 'Layout', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_lg_style_preset',
			[
				'label'        => esc_html__( 'Site Style Preset', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'custom',
				'description'  => esc_html__( 'Choose a curated style preset for any site or select Custom for manual control.', 'awesome-widgets-elementor' ),
				'options'      => [
					'custom'    => esc_html__( 'Custom (Manual Controls)', 'awesome-widgets-elementor' ),
					'saas'      => esc_html__( 'SaaS / Tech (Glow + Crisp Rows)', 'awesome-widgets-elementor' ),
					'agency'    => esc_html__( 'Creative Agency (Slide + Icon Tilt)', 'awesome-widgets-elementor' ),
					'corporate' => esc_html__( 'Corporate / Directory (Calm & Structured)', 'awesome-widgets-elementor' ),
					'ecommerce' => esc_html__( 'E-Commerce / Features (Lift + Accent)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-lg-preset-',
			]
		);

		$this->add_control(
			'awea_lg_entrance_anim',
			[
				'label'        => esc_html__( 'Scroll Entrance', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'fade-up',
				'options'      => [
					'none'      => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'fade-up'   => esc_html__( 'Staggered Fade Up', 'awesome-widgets-elementor' ),
					'blur-fade' => esc_html__( 'Focus Blur Reveal', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-lg-enter-',
			]
		);

		$this->add_control(
			'awea_lg_mode',
			[
				'label'        => esc_html__( 'List Style', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'connected',
				'separator'    => 'before',
				'options'      => [
					'connected' => esc_html__( 'Grouped Box', 'awesome-widgets-elementor' ),
					'separated' => esc_html__( 'Separate Cards', 'awesome-widgets-elementor' ),
					'frameless' => esc_html__( 'Clean Lines', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-lg-mode-',
			]
		);

		$this->add_responsive_control(
			'awea_lg_columns',
			[
				'label'          => esc_html__( 'Columns', 'awesome-widgets-elementor' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '1',
				'tablet_default' => '1',
				'mobile_default' => '1',
				'options'        => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
				],
				'condition'      => [ 'awea_lg_mode' => 'separated' ],
				'selectors'      => [
					'{{WRAPPER}}.awea-lg-mode-separated .awea-lg-wrap' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'    => 'awea_lg_image_size',
				'default' => 'thumbnail',
			]
		);

		$this->add_control(
			'awea_lg_icon_view',
			[
				'label'        => esc_html__( 'Icon Style', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'stacked',
				'options'      => [
					'stacked' => esc_html__( 'Soft Tint', 'awesome-widgets-elementor' ),
					'solid'   => esc_html__( 'Solid Fill', 'awesome-widgets-elementor' ),
					'framed'  => esc_html__( 'Outlined', 'awesome-widgets-elementor' ),
					'minimal' => esc_html__( 'Plain Icon', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-lg-icon-',
			]
		);

		$this->add_control(
			'awea_lg_icon_shape',
			[
				'label'        => esc_html__( 'Icon Shape', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'rounded',
				'options'      => [
					'rounded' => esc_html__( 'Rounded', 'awesome-widgets-elementor' ),
					'circle'  => esc_html__( 'Circle', 'awesome-widgets-elementor' ),
					'square'  => esc_html__( 'Square', 'awesome-widgets-elementor' ),
				],
				'condition'    => [ 'awea_lg_icon_view!' => 'minimal' ],
				'prefix_class' => 'awea-lg-ishape-',
			]
		);

		$this->add_control(
			'awea_lg_icon_align',
			[
				'label'     => esc_html__( 'Icon Align', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::CHOOSE,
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
				'default'   => 'center',
				'selectors' => [
					'{{WRAPPER}} .awea-lg-item' => 'align-items: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_lg_hover_motion',
			[
				'label'        => esc_html__( 'Row Hover', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'slide',
				'separator'    => 'before',
				'condition'    => [ 'awea_lg_style_preset' => 'custom' ],
				'options'      => [
					'none'  => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'slide' => esc_html__( 'Slide Right', 'awesome-widgets-elementor' ),
					'lift'  => esc_html__( 'Move Up', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-lg-motion-',
			]
		);

		$this->add_control(
			'awea_lg_show_arrow',
			[
				'label'        => esc_html__( 'Link Arrow', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'awea_lg_title_tag',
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
			'awea_lg_style_header',
			[
				'label'     => esc_html__( 'Header', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'awea_lg_show_header' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'awea_lg_header_align',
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
				'default'   => 'left',
				'selectors' => [
					'{{WRAPPER}} .awea-lg-header' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_lg_eyebrow_color',
			[
				'label'     => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-lg-eyebrow' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_lg_eyebrow_typo',
				'selector' => '{{WRAPPER}} .awea-lg-eyebrow',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_control(
			'awea_lg_heading_color',
			[
				'label'     => esc_html__( 'Heading Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .awea-lg-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_lg_heading_typo',
				'selector' => '{{WRAPPER}} .awea-lg-heading',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_responsive_control(
			'awea_lg_header_space',
			[
				'label'      => esc_html__( 'Space Below', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-lg-header' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 2. OUTER BOX
		   ========================================================================== */
		$this->start_controls_section(
			'awea_lg_style_container',
			[
				'label'     => esc_html__( 'Outer Box', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'awea_lg_mode' => 'connected' ],
			]
		);

		$this->add_responsive_control(
			'awea_lg_box_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'rem' ],
				'default'    => [
					'top'      => '12',
					'right'    => '12',
					'bottom'   => '12',
					'left'     => '12',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}}.awea-lg-mode-connected .awea-lg-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_lg_box_radius',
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
					'{{WRAPPER}}.awea-lg-mode-connected .awea-lg-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_lg_box_bg_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}}.awea-lg-mode-connected .awea-lg-wrap',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'           => 'awea_lg_box_border',
				'selector'       => '{{WRAPPER}}.awea-lg-mode-connected .awea-lg-wrap',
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

		$this->add_control(
			'awea_lg_divider_color',
			[
				'label'     => esc_html__( 'Divider Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.awea-lg-mode-connected .awea-lg-item:not(:last-child)' => 'border-bottom-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_lg_box_shadow',
				'selector' => '{{WRAPPER}}.awea-lg-mode-connected .awea-lg-wrap',
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 3. ROWS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_lg_style_items',
			[
				'label' => esc_html__( 'Rows', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_lg_card_col_gap',
			[
				'label'      => esc_html__( 'Column Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 48 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 14 ],
				'condition'  => [ 'awea_lg_mode' => 'separated' ],
				'selectors'  => [
					'{{WRAPPER}}.awea-lg-mode-separated .awea-lg-wrap' => 'column-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_lg_card_row_gap',
			[
				'label'      => esc_html__( 'Row Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 48 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 14 ],
				'condition'  => [ 'awea_lg_mode' => 'separated' ],
				'selectors'  => [
					'{{WRAPPER}}.awea-lg-mode-separated .awea-lg-wrap' => 'row-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_lg_item_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'rem' ],
				'default'    => [
					'top'      => '20',
					'right'    => '22',
					'bottom'   => '20',
					'left'     => '22',
					'unit'     => 'px',
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-lg-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_lg_item_radius',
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
					'{{WRAPPER}} .awea-lg-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_lg_item_tabs' );

		$this->start_controls_tab(
			'awea_lg_item_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'awea_lg_item_bg_group',
				'types'     => [ 'classic', 'gradient' ],
				'condition' => [ 'awea_lg_mode' => 'separated' ],
				'selector'  => '{{WRAPPER}}.awea-lg-mode-separated .awea-lg-item',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'           => 'awea_lg_item_border',
				'selector'       => '{{WRAPPER}}.awea-lg-mode-separated .awea-lg-item',
				'condition'      => [ 'awea_lg_mode' => 'separated' ],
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
				'name'      => 'awea_lg_item_shadow',
				'selector'  => '{{WRAPPER}}.awea-lg-mode-separated .awea-lg-item',
				'condition' => [ 'awea_lg_mode' => 'separated' ],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_lg_item_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_lg_item_bg_hover_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-lg-item:hover',
			]
		);

		$this->add_control(
			'awea_lg_item_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'condition' => [ 'awea_lg_mode' => 'separated' ],
				'selectors' => [
					'{{WRAPPER}}.awea-lg-mode-separated .awea-lg-item:hover' => 'border-color: var(--awea-lg-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'      => 'awea_lg_item_shadow_hover',
				'selector'  => '{{WRAPPER}}.awea-lg-mode-separated .awea-lg-item:hover',
				'condition' => [ 'awea_lg_mode' => 'separated' ],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 4. ICON & MEDIA
		   ========================================================================== */
		$this->start_controls_section(
			'awea_lg_style_icon',
			[
				'label' => esc_html__( 'Icon & Media', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_lg_icon_box_size',
			[
				'label'      => esc_html__( 'Box Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 36, 'max' => 84 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 50 ],
				'condition'  => [ 'awea_lg_icon_view!' => 'minimal' ],
				'selectors'  => [
					'{{WRAPPER}} .awea-lg-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_lg_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 12, 'max' => 42 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 18 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-lg-icon i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .awea-lg-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_lg_num_typo',
				'label'    => esc_html__( 'Number Font', 'awesome-widgets-elementor' ),
				'selector' => '{{WRAPPER}} .awea-lg-num-txt',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_responsive_control(
			'awea_lg_icon_gap',
			[
				'label'      => esc_html__( 'Icon Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 18 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-lg-item' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_lg_icon_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'condition'  => [
					'awea_lg_icon_view!' => 'minimal',
					'awea_lg_icon_shape' => 'rounded',
				],
				'default'    => [
					'top'      => '14',
					'right'    => '14',
					'bottom'   => '14',
					'left'     => '14',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}}.awea-lg-ishape-rounded .awea-lg-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_lg_icon_tabs' );

		$this->start_controls_tab(
			'awea_lg_icon_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_lg_icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-lg-icon'     => 'color: var(--awea-lg-item-accent, {{VALUE}}); border-color: var(--awea-lg-item-accent, {{VALUE}});',
					'{{WRAPPER}} .awea-lg-icon svg' => 'fill: var(--awea-lg-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_lg_icon_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => [ 'awea_lg_icon_view!' => 'minimal' ],
				'selectors' => [
					'{{WRAPPER}} .awea-lg-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_lg_icon_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_lg_icon_color_hover',
			[
				'label'     => esc_html__( 'Icon Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-lg-item:hover .awea-lg-icon'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .awea-lg-item:hover .awea-lg-icon svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_lg_icon_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'condition' => [ 'awea_lg_icon_view!' => 'minimal' ],
				'selectors' => [
					'{{WRAPPER}} .awea-lg-item:hover .awea-lg-icon' => 'background-color: var(--awea-lg-item-accent, {{VALUE}}); border-color: var(--awea-lg-item-accent, {{VALUE}});',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 5. TEXT & TAG
		   ========================================================================== */
		$this->start_controls_section(
			'awea_lg_style_text',
			[
				'label' => esc_html__( 'Text & Tag', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_lg_subtitle_heading',
			[
				'label' => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_lg_subtitle_typo',
				'selector' => '{{WRAPPER}} .awea-lg-subtitle',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_control(
			'awea_lg_subtitle_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_SECONDARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-lg-subtitle' => 'color: var(--awea-lg-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_lg_title_heading',
			[
				'label'     => esc_html__( 'Heading', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_lg_title_typo',
				'selector' => '{{WRAPPER}} .awea-lg-title',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'awea_lg_title_shadow',
				'selector' => '{{WRAPPER}} .awea-lg-title',
			]
		);

		$this->add_control(
			'awea_lg_title_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-lg-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_lg_title_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-lg-item:hover .awea-lg-title' => 'color: var(--awea-lg-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_responsive_control(
			'awea_lg_title_space',
			[
				'label'      => esc_html__( 'Space Below', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 24 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 4 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-lg-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_lg_desc_heading',
			[
				'label'     => esc_html__( 'Description', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_lg_desc_typo',
				'selector' => '{{WRAPPER}} .awea-lg-desc',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_TEXT ],
			]
		);

		$this->add_control(
			'awea_lg_desc_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_TEXT ],
				'selectors' => [
					'{{WRAPPER}} .awea-lg-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_lg_badge_heading',
			[
				'label'     => esc_html__( 'Tag', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_lg_badge_typo',
				'selector' => '{{WRAPPER}} .awea-lg-badge',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_control(
			'awea_lg_badge_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-lg-badge' => 'color: var(--awea-lg-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_lg_badge_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-lg-badge' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_lg_badge_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .awea-lg-badge' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_lg_badge_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .awea-lg-badge' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
		if ( $printed || wp_script_is( 'awesome-list-group', 'enqueued' ) ) {
			return;
		}
		$printed = true;
		?>
		<script id="awea-lg-inline-controller">
		(function() {
			function initListGroupScope(scope) {
				if (!scope || scope.dataset.aweaBound === '1') return;
				scope.dataset.aweaBound = '1';

				var items = scope.querySelectorAll('.awea-lg-item');
				items.forEach(function(item, idx) {
					item.style.setProperty('--awea-lg-index', String(idx));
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
				root.querySelectorAll('.awea-lg-container').forEach(initListGroupScope);
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function() { initAll(document); });
			} else {
				initAll(document);
			}

			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/awesome-list-group.default', function($scope) {
					initAll($scope && $scope[0] ? $scope[0] : document);
				});
			}
		})();
		</script>
		<?php
	}

	protected function render() {
		$settings    = $this->get_settings_for_display();
		$items       = ! empty( $settings['awea_lg_items'] ) && is_array( $settings['awea_lg_items'] ) ? $settings['awea_lg_items'] : [];
		$title_tag   = Utils::validate_html_tag( ! empty( $settings['awea_lg_title_tag'] ) ? $settings['awea_lg_title_tag'] : 'h3' );
		$show_header = 'yes' === ( $settings['awea_lg_show_header'] ?? '' );
		$eyebrow     = isset( $settings['awea_lg_eyebrow'] ) ? (string) $settings['awea_lg_eyebrow'] : '';
		$heading     = isset( $settings['awea_lg_heading'] ) ? (string) $settings['awea_lg_heading'] : '';
		$show_arrow  = 'yes' === ( $settings['awea_lg_show_arrow'] ?? 'yes' );

		if ( empty( $items ) ) {
			return;
		}
		?>
		<div class="awea-lg-container">
			<?php if ( $show_header && ( '' !== trim( $eyebrow ) || '' !== trim( $heading ) ) ) : ?>
				<div class="awea-lg-header">
					<?php if ( '' !== trim( $eyebrow ) ) : ?>
						<span class="awea-lg-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== trim( $heading ) ) : ?>
						<h2 class="awea-lg-heading"><?php echo esc_html( $heading ); ?></h2>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="awea-lg-wrap">
				<?php foreach ( $items as $index => $item ) :
					if ( ! is_array( $item ) ) {
						continue;
					}
					$id         = ! empty( $item['_id'] ) ? sanitize_html_class( $item['_id'] ) : (string) intval( $index );
					$media_type = ! empty( $item['awea_lg_media_type'] ) ? $item['awea_lg_media_type'] : 'icon';
					$subtitle   = isset( $item['awea_lg_subtitle'] ) ? (string) $item['awea_lg_subtitle'] : '';
					$title      = isset( $item['awea_lg_title'] ) ? (string) $item['awea_lg_title'] : '';
					$desc       = isset( $item['awea_lg_desc'] ) ? (string) $item['awea_lg_desc'] : '';
					$badge      = isset( $item['awea_lg_badge'] ) ? (string) $item['awea_lg_badge'] : '';
					$featured   = 'yes' === ( $item['awea_lg_item_featured'] ?? '' );
					$has_url    = ! empty( $item['awea_lg_link']['url'] );
					$link_key   = 'awea_lg_link_' . $id . '_' . intval( $index );
					$tag        = $has_url ? 'a' : 'article';

					$has_icon  = ( 'icon' === $media_type && ! empty( $item['awea_lg_icon']['value'] ) );
					$has_num   = ( 'number' === $media_type && '' !== trim( (string) ( $item['awea_lg_num_text'] ?? '' ) ) );
					$has_img   = ( 'image' === $media_type && ! empty( $item['awea_lg_image']['url'] ) );
					$has_media = ( $has_icon || $has_num || $has_img );

					$img_html = '';
					if ( $has_img ) {
						$img_item = is_array( $item['awea_lg_image'] ) ? $item['awea_lg_image'] : [];
						if ( ! empty( $img_item['id'] ) ) {
							$img_data            = $settings;
							$img_data['temp_lg'] = $img_item;
							$img_html            = Group_Control_Image_Size::get_attachment_image_html( $img_data, 'awea_lg_image_size', 'temp_lg' );
						} else {
							$img_alt  = Control_Media::get_image_alt( $img_item );
							$img_alt  = '' !== $img_alt ? $img_alt : $title;
							$img_html = sprintf( '<img src="%s" alt="%s" loading="lazy" />', esc_url( (string) $img_item['url'] ), esc_attr( $img_alt ) );
						}
					}

					$subtitle_setting_key = $this->get_repeater_setting_key( 'awea_lg_subtitle', 'awea_lg_items', $index );
					$title_setting_key    = $this->get_repeater_setting_key( 'awea_lg_title', 'awea_lg_items', $index );
					$desc_setting_key     = $this->get_repeater_setting_key( 'awea_lg_desc', 'awea_lg_items', $index );
					$badge_setting_key    = $this->get_repeater_setting_key( 'awea_lg_badge', 'awea_lg_items', $index );

					$this->add_inline_editing_attributes( $subtitle_setting_key, 'none' );
					$this->add_inline_editing_attributes( $title_setting_key, 'none' );
					$this->add_inline_editing_attributes( $desc_setting_key, 'basic' );
					$this->add_inline_editing_attributes( $badge_setting_key, 'none' );

					$this->add_render_attribute( $subtitle_setting_key, 'class', 'awea-lg-subtitle' );
					$this->add_render_attribute( $title_setting_key, 'class', 'awea-lg-title' );
					$this->add_render_attribute( $desc_setting_key, 'class', 'awea-lg-desc' );
					$this->add_render_attribute( $badge_setting_key, 'class', 'awea-lg-badge' );

					$item_classes = [ 'awea-lg-item' ];
					if ( '' !== $id ) {
						$item_classes[] = 'elementor-repeater-item-' . $id;
					}
					if ( $featured ) {
						$item_classes[] = 'awea-lg-featured';
					}

					if ( $has_url ) {
						$this->add_link_attributes( $link_key, $item['awea_lg_link'] );
					}
					$this->add_render_attribute( $link_key, 'class', $item_classes );
					$this->add_render_attribute( $link_key, 'style', '--awea-lg-index: ' . intval( $index ) . ';' );
					?>
					<<?php Utils::print_validated_html_tag( $tag ); ?> <?php $this->print_render_attribute_string( $link_key ); ?>>

						<?php if ( $has_media ) : ?>
							<div class="awea-lg-icon <?php echo $has_img ? 'is-photo' : ''; ?>" aria-hidden="true">
								<?php
								if ( $has_icon ) {
									Icons_Manager::render_icon( $item['awea_lg_icon'], [ 'aria-hidden' => 'true' ] );
								} elseif ( $has_num ) {
									echo '<span class="awea-lg-num-txt">' . esc_html( (string) $item['awea_lg_num_text'] ) . '</span>';
								} elseif ( $has_img ) {
									echo wp_kses_post( $img_html );
								}
								?>
							</div>
						<?php endif; ?>

						<div class="awea-lg-body">
							<?php if ( '' !== trim( $subtitle ) ) : ?>
								<span <?php $this->print_render_attribute_string( $subtitle_setting_key ); ?>>
									<?php echo esc_html( $subtitle ); ?>
								</span>
							<?php endif; ?>

							<?php if ( '' !== trim( $title ) ) : ?>
								<<?php Utils::print_validated_html_tag( $title_tag ); ?> <?php $this->print_render_attribute_string( $title_setting_key ); ?>>
									<?php echo esc_html( $title ); ?>
								</<?php Utils::print_validated_html_tag( $title_tag ); ?>>
							<?php endif; ?>

							<?php if ( '' !== trim( $desc ) ) : ?>
								<p <?php $this->print_render_attribute_string( $desc_setting_key ); ?>>
									<?php echo wp_kses_post( $desc ); ?>
								</p>
							<?php endif; ?>
						</div>

						<?php if ( '' !== trim( $badge ) || ( $has_url && $show_arrow ) ) : ?>
							<div class="awea-lg-meta">
								<?php if ( '' !== trim( $badge ) ) : ?>
									<span <?php $this->print_render_attribute_string( $badge_setting_key ); ?>>
										<?php echo esc_html( $badge ); ?>
									</span>
								<?php endif; ?>

								<?php if ( $has_url && $show_arrow ) : ?>
									<span class="awea-lg-arrow" aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
											<polyline points="9 18 15 12 9 6"></polyline>
										</svg>
									</span>
								<?php endif; ?>
							</div>
						<?php endif; ?>

					</<?php Utils::print_validated_html_tag( $tag ); ?>>
				<?php endforeach; ?>
			</div>
		</div>

		<?php
		$this->print_frontend_script();
	}
}