<?php
/**
 * Awesome Slider Studio Widget (Zero-Shadow Architectural Edition).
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
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Background;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Widget_Base;
use Elementor\Repeater;
use Elementor\Utils;

class Widget_Awesome_Slider extends Widget_Base {

	public function get_name() {
		return 'awesome-slider';
	}

	public function get_title() {
		return esc_html__( 'Slider', 'awesome-widgets-elementor' );
	}

	public function get_icon() {
		return 'eicon-slider-full-screen';
	}

	public function get_categories() {
		return [ 'awesome-widgets-elementor' ];
	}

	public function get_keywords() {
		return [ 'awea', 'slider', 'carousel', 'hero', 'banner', 'slideshow' ];
	}

	public function get_style_depends() {
		return [ 'awesome-slider' ];
	}

	public function get_script_depends() {
		return [ 'awesome-slider' ];
	}

	protected function register_controls() {

		/* ==========================================================================
		   CONTENT: 1. SLIDES (REPEATER)
		   ========================================================================== */
		$this->start_controls_section(
			'awea_section_slides',
			[
				'label' => esc_html__( 'Slides', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->start_controls_tabs( 'awea_slide_tabs' );

		// --- TAB 1: CONTENT ---
		$repeater->start_controls_tab(
			'awea_tab_content',
			[ 'label' => esc_html__( 'Content', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_image',
			[
				'label'   => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'awea_subtitle',
			[
				'label'       => esc_html__( 'Subtitle', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Creative Branding & Strategy', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_title',
			[
				'label'       => esc_html__( 'Title', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => esc_html__( 'We Build Memorable Brands', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_desc',
			[
				'label'   => esc_html__( 'Description', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'Helping businesses stand out with strategic branding, design, and messaging.', 'awesome-widgets-elementor' ),
				'dynamic' => [ 'active' => true ],
			]
		);

		$repeater->end_controls_tab();

		// --- TAB 2: BUTTONS ---
		$repeater->start_controls_tab(
			'awea_tab_buttons',
			[ 'label' => esc_html__( 'Buttons', 'awesome-widgets-elementor' ) ]
		);

		$repeater->add_control(
			'awea_btn1_text',
			[
				'label'       => esc_html__( 'Primary Label', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Explore Work', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_btn1_url',
			[
				'label'       => esc_html__( 'Primary URL', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default'     => [ 'url' => '#' ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_btn2_text',
			[
				'label'       => esc_html__( 'Secondary Label', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Contact Us', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'separator'   => 'before',
			]
		);

		$repeater->add_control(
			'awea_btn2_url',
			[
				'label'       => esc_html__( 'Secondary URL', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default'     => [ 'url' => '#' ],
				'label_block' => true,
			]
		);

		$repeater->end_controls_tab();

		$repeater->end_controls_tabs();

		$this->add_control(
			'awea_slides',
			[
				'label'       => esc_html__( 'List', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ awea_title }}}',
				'default'     => [
					[
						'awea_subtitle'  => esc_html__( 'Creative Branding', 'awesome-widgets-elementor' ),
						'awea_title'     => esc_html__( 'We Build Memorable Brands', 'awesome-widgets-elementor' ),
						'awea_desc'      => esc_html__( 'Helping businesses stand out with strategic branding, design, and messaging.', 'awesome-widgets-elementor' ),
						'awea_btn1_text' => esc_html__( 'Our Work', 'awesome-widgets-elementor' ),
						'awea_btn2_text' => esc_html__( 'Get Started', 'awesome-widgets-elementor' ),
					],
					[
						'awea_subtitle'  => esc_html__( 'Digital Marketing', 'awesome-widgets-elementor' ),
						'awea_title'     => esc_html__( 'Grow Your Business Online', 'awesome-widgets-elementor' ),
						'awea_desc'      => esc_html__( 'From SEO to targeted marketing campaigns, we drive qualified traffic.', 'awesome-widgets-elementor' ),
						'awea_btn1_text' => esc_html__( 'Learn More', 'awesome-widgets-elementor' ),
						'awea_btn2_text' => esc_html__( 'Consultation', 'awesome-widgets-elementor' ),
					],
				],
			]
		);

		$this->add_control(
			'awea_title_tag',
			[
				'label'     => esc_html__( 'Title Tag', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h2',
				'options'   => [
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'div'  => 'div',
					'span' => 'span',
					'p'    => 'p',
				],
				'separator' => 'before',
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 2. SETTINGS & MOTION
		   ========================================================================== */
		$this->start_controls_section(
			'awea_section_settings',
			[
				'label' => esc_html__( 'Settings', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_slr_style_preset',
			[
				'label'        => esc_html__( 'Site Style Preset', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'custom',
				'description'  => esc_html__( 'Choose a curated style preset for any site or select Custom for manual control.', 'awesome-widgets-elementor' ),
				'options'      => [
					'custom'    => esc_html__( 'Custom (Manual Controls)', 'awesome-widgets-elementor' ),
					'saas'      => esc_html__( 'SaaS / Tech (Crisp + Staggered Reveal)', 'awesome-widgets-elementor' ),
					'agency'    => esc_html__( 'Creative Agency (Ken Burns + Lift)', 'awesome-widgets-elementor' ),
					'corporate' => esc_html__( 'Corporate / Architectural (Calm & Clean)', 'awesome-widgets-elementor' ),
					'ecommerce' => esc_html__( 'E-Commerce / Hero (Accent + Lift)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-slr-preset-',
			]
		);

		$this->add_control(
			'awea_slr_content_anim',
			[
				'label'        => esc_html__( 'Slide Text Reveal', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'fade-up',
				'options'      => [
					'none'      => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'fade-up'   => esc_html__( 'Staggered Fade Up', 'awesome-widgets-elementor' ),
					'blur-fade' => esc_html__( 'Focus Blur Reveal', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-slr-anim-',
			]
		);

		$this->add_control(
			'awea_slr_ken_burns',
			[
				'label'        => esc_html__( 'Background Motion', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'awea-slr-kb-',
			]
		);

		$this->add_control(
			'awea_slider_arrows',
			[
				'label'        => esc_html__( 'Arrows', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'awea_slider_dots',
			[
				'label'        => esc_html__( 'Dots', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'awea_slider_loop',
			[
				'label'        => esc_html__( 'Loop', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'awea_slider_autoplay',
			[
				'label'        => esc_html__( 'Autoplay', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'awea_slider_pause',
			[
				'label'        => esc_html__( 'Pause', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'awea_slider_autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_slider_autoplay_speed',
			[
				'label'     => esc_html__( 'Interval (ms)', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 8000,
				'min'       => 1000,
				'max'       => 20000,
				'step'      => 500,
				'condition' => [ 'awea_slider_autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_slider_anim_speed',
			[
				'label'   => esc_html__( 'Speed (ms)', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 1000,
				'min'     => 200,
				'max'     => 3000,
				'step'    => 100,
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 1. LAYOUT
		   ========================================================================== */
		$this->start_controls_section(
			'awea_style_layout',
			[
				'label' => esc_html__( 'Layout', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_slider_height',
			[
				'label'          => esc_html__( 'Height', 'awesome-widgets-elementor' ),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => [ 'px', 'vh', 'em' ],
				'range'          => [
					'px' => [ 'min' => 300, 'max' => 1200 ],
					'vh' => [ 'min' => 40, 'max' => 100 ],
				],
				'default'        => [ 'unit' => 'vh', 'size' => 85 ],
				'tablet_default' => [ 'unit' => 'vh', 'size' => 70 ],
				'mobile_default' => [ 'unit' => 'px', 'size' => 520 ],
				'selectors'      => [
					'{{WRAPPER}} .awea-slide-box' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_overlay_background',
				'label'    => esc_html__( 'Overlay', 'awesome-widgets-elementor' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-slide-box::before',
			]
		);

		$this->add_control(
			'awea_overlay_opacity',
			[
				'label'     => esc_html__( 'Opacity', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 0, 'max' => 1, 'step' => 0.05 ] ],
				'default'   => [ 'size' => 0.55 ],
				'selectors' => [
					'{{WRAPPER}} .awea-slide-box::before' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_slider_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'default'    => [
					'top'      => '140',
					'right'    => '60',
					'bottom'   => '140',
					'left'     => '60',
					'unit'     => 'px',
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-slide-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator'  => 'before',
			]
		);

		$this->add_responsive_control(
			'awea_slider_align',
			[
				'label'                => esc_html__( 'Align', 'awesome-widgets-elementor' ),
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
				'default'              => 'center',
				'selectors_dictionary' => [
					'left'   => 'text-align: left; --awea-slr-justify: flex-start; --awea-slr-ml: 0; --awea-slr-mr: auto;',
					'center' => 'text-align: center; --awea-slr-justify: center; --awea-slr-ml: auto; --awea-slr-mr: auto;',
					'right'  => 'text-align: right; --awea-slr-justify: flex-end; --awea-slr-ml: auto; --awea-slr-mr: 0;',
				],
				'selectors'            => [
					'{{WRAPPER}} .awea-slide-content' => '{{VALUE}}',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 2. TYPOGRAPHY
		   ========================================================================== */
		$this->start_controls_section(
			'awea_style_typography',
			[
				'label' => esc_html__( 'Typography', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		// Subtitle
		$this->add_control(
			'awea_heading_subtitle',
			[
				'label' => esc_html__( 'Subtitle', 'awesome-widgets-elementor' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'awea_subtitle_color',
			[
				'label'     => esc_html__( 'Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [
					'default' => Global_Colors::COLOR_ACCENT,
				],
				'selectors' => [
					'{{WRAPPER}} .awea-slide-subtitle' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_subtitle_typo',
				'selector' => '{{WRAPPER}} .awea-slide-subtitle',
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_SECONDARY,
				],
			]
		);

		// Title
		$this->add_control(
			'awea_heading_title',
			[
				'label'     => esc_html__( 'Title', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_title_color',
			[
				'label'     => esc_html__( 'Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .awea-slide-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_title_typo',
				'selector' => '{{WRAPPER}} .awea-slide-title',
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'awea_title_shadow',
				'selector' => '{{WRAPPER}} .awea-slide-title',
			]
		);

		// Description
		$this->add_control(
			'awea_heading_desc',
			[
				'label'     => esc_html__( 'Description', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_desc_color',
			[
				'label'     => esc_html__( 'Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(255, 255, 255, 0.88)',
				'selectors' => [
					'{{WRAPPER}} .awea-slide-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_desc_typo',
				'selector' => '{{WRAPPER}} .awea-slide-desc',
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 3. BUTTONS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_style_buttons',
			[
				'label' => esc_html__( 'Buttons', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_btn_gap',
			[
				'label'      => esc_html__( 'Spacing', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 16 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-slide-btn-row' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		// Primary Button
		$this->add_control(
			'awea_heading_btn1_style',
			[
				'label' => esc_html__( 'Primary Button', 'awesome-widgets-elementor' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_btn1_typo',
				'selector' => '{{WRAPPER}} .awea-slide-btn-bg',
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_SECONDARY,
				],
			]
		);

		$this->start_controls_tabs( 'awea_btn1_tabs' );

		$this->start_controls_tab(
			'awea_btn1_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_btn1_color',
			[
				'label'     => esc_html__( 'Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .awea-slide-btn-bg' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_btn1_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [
					'default' => Global_Colors::COLOR_PRIMARY,
				],
				'selectors' => [
					'{{WRAPPER}} .awea-slide-btn-bg' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_btn1_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_btn1_color_hover',
			[
				'label'     => esc_html__( 'Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .awea-slide-btn-bg:hover, {{WRAPPER}} .awea-slide-btn-bg:focus-visible' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_btn1_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [
					'default' => Global_Colors::COLOR_ACCENT,
				],
				'selectors' => [
					'{{WRAPPER}} .awea-slide-btn-bg:hover, {{WRAPPER}} .awea-slide-btn-bg:focus-visible' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		// Secondary Button
		$this->add_control(
			'awea_heading_btn2_style',
			[
				'label'     => esc_html__( 'Secondary Button', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_btn2_typo',
				'selector' => '{{WRAPPER}} .awea-slide-btn-border',
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_SECONDARY,
				],
			]
		);

		$this->start_controls_tabs( 'awea_btn2_tabs' );

		$this->start_controls_tab(
			'awea_btn2_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_btn2_color',
			[
				'label'     => esc_html__( 'Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .awea-slide-btn-border' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_btn2_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'transparent',
				'selectors' => [
					'{{WRAPPER}} .awea-slide-btn-border' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'           => 'awea_btn2_border',
				'selector'       => '{{WRAPPER}} .awea-slide-btn-border',
				'fields_options' => [
					'border' => [ 'default' => 'solid' ],
					'width'  => [
						'default' => [ 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ],
					],
					'color'  => [ 'default' => 'rgba(255, 255, 255, 0.3)' ],
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_btn2_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_btn2_color_hover',
			[
				'label'     => esc_html__( 'Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#0f172a',
				'selectors' => [
					'{{WRAPPER}} .awea-slide-btn-border:hover, {{WRAPPER}} .awea-slide-btn-border:focus-visible' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_btn2_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .awea-slide-btn-border:hover, {{WRAPPER}} .awea-slide-btn-border:focus-visible' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_btn2_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .awea-slide-btn-border:hover, {{WRAPPER}} .awea-slide-btn-border:focus-visible' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Output lightweight OwlCarousel initialization script once per page when no external handle is enqueued.
	 */
	protected function print_frontend_script() {
		static $printed = false;
		if ( $printed || wp_script_is( 'awesome-slider', 'enqueued' ) ) {
			return;
		}
		$printed = true;
		?>
		<script id="awea-slr-inline-controller">
		(function() {
			function bindHeroSliderInScope(scopeEl) {
				if (!window.jQuery || !scopeEl) return;
				var $ = window.jQuery;
				var $slider = $(scopeEl).find('.awea-slider');
				if (!$slider.length || typeof $slider.owlCarousel !== 'function') return;

				$slider.each(function() {
					var $el = $(this);
					if ($el.data('aweaSlrBound') === '1') return;
					$el.data('aweaSlrBound', '1');

					var showArrows = $el.data('arrows') === true || $el.data('arrows') === 'true';
					var showDots   = $el.data('dots') === true || $el.data('dots') === 'true';
					var loop       = $el.data('loop') === true || $el.data('loop') === 'true';
					var pauseHover = $el.data('pause') === true || $el.data('pause') === 'true';
					var autoplay   = $el.data('autoplay') === true || $el.data('autoplay') === 'true';
					var autoDelay  = parseInt($el.data('delay'), 10) || 8000;
					var animSpeed  = parseInt($el.data('speed'), 10) || 1000;
					var isRtl      = document.dir === 'rtl' || document.documentElement.dir === 'rtl';

					$el.owlCarousel({
						rtl: isRtl,
						items: 1,
						nav: showArrows,
						dots: showDots,
						loop: loop,
						autoplay: autoplay,
						autoplayTimeout: autoDelay,
						smartSpeed: animSpeed,
						autoplayHoverPause: pauseHover,
						margin: 0,
						navText: [
							'<div class="awea-carousel-arrow-border" aria-label="Previous"><i class="fas fa-chevron-left" aria-hidden="true"></i></div>',
							'<div class="awea-carousel-arrow-border" aria-label="Next"><i class="fas fa-chevron-right" aria-hidden="true"></i></div>'
						],
						responsive: {
							0: { items: 1, nav: false },
							769: { items: 1, nav: showArrows }
						}
					});
				});
			}

			function initAll(scope) {
				bindHeroSliderInScope(scope || document);
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function() { initAll(document); });
			} else {
				initAll(document);
			}

			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/awesome-slider.default', function($scope) {
					initAll($scope && $scope[0] ? $scope[0] : document);
				});
			} else if (window.jQuery) {
				window.jQuery(window).on('elementor/frontend/init', function() {
					if (window.elementorFrontend && window.elementorFrontend.hooks) {
						window.elementorFrontend.hooks.addAction('frontend/element_ready/awesome-slider.default', function($scope) {
							initAll($scope && $scope[0] ? $scope[0] : document);
						});
					}
				});
			}
		})();
		</script>
		<?php
	}

	protected function render() {
		$settings  = $this->get_settings_for_display();
		$slides    = ! empty( $settings['awea_slides'] ) && is_array( $settings['awea_slides'] ) ? $settings['awea_slides'] : [];
		$title_tag = Utils::validate_html_tag( ! empty( $settings['awea_title_tag'] ) ? $settings['awea_title_tag'] : 'h2' );

		if ( empty( $slides ) ) {
			return;
		}

		$arrows     = ( 'yes' === ( $settings['awea_slider_arrows'] ?? 'no' ) ) ? 'true' : 'false';
		$dots       = ( 'yes' === ( $settings['awea_slider_dots'] ?? 'no' ) ) ? 'true' : 'false';
		$loop       = ( 'yes' === ( $settings['awea_slider_loop'] ?? 'no' ) ) ? 'true' : 'false';
		$pause      = ( 'yes' === ( $settings['awea_slider_pause'] ?? 'no' ) ) ? 'true' : 'false';
		$autoplay   = ( 'yes' === ( $settings['awea_slider_autoplay'] ?? 'no' ) ) ? 'true' : 'false';
		$delay      = ! empty( $settings['awea_slider_autoplay_speed'] ) ? absint( $settings['awea_slider_autoplay_speed'] ) : 8000;
		$anim_speed = ! empty( $settings['awea_slider_anim_speed'] ) ? absint( $settings['awea_slider_anim_speed'] ) : 1000;
		$unique_id  = sanitize_html_class( wp_unique_id( 'awea-slr-' ) );
		?>
		<div class="awea-slider-wrap" style="--awea-slr-kb-duration: <?php echo esc_attr( (string) $delay ); ?>ms;">
			<div class="awea-slider owl-carousel"
				 id="<?php echo esc_attr( $unique_id ); ?>"
				 data-arrows="<?php echo esc_attr( $arrows ); ?>"
				 data-dots="<?php echo esc_attr( $dots ); ?>"
				 data-loop="<?php echo esc_attr( $loop ); ?>"
				 data-pause="<?php echo esc_attr( $pause ); ?>"
				 data-autoplay="<?php echo esc_attr( $autoplay ); ?>"
				 data-delay="<?php echo esc_attr( (string) $delay ); ?>"
				 data-speed="<?php echo esc_attr( (string) $anim_speed ); ?>">

				<?php foreach ( $slides as $index => $slide ) :
					if ( ! is_array( $slide ) ) {
						continue;
					}
					$img_url   = ! empty( $slide['awea_image']['url'] ) ? (string) $slide['awea_image']['url'] : '';
					$subtitle  = isset( $slide['awea_subtitle'] ) ? (string) $slide['awea_subtitle'] : '';
					$title     = isset( $slide['awea_title'] ) ? (string) $slide['awea_title'] : '';
					$desc      = isset( $slide['awea_desc'] ) ? (string) $slide['awea_desc'] : '';

					$btn1_text = isset( $slide['awea_btn1_text'] ) ? (string) $slide['awea_btn1_text'] : '';
					$btn2_text = isset( $slide['awea_btn2_text'] ) ? (string) $slide['awea_btn2_text'] : '';
					$btn1_url  = isset( $slide['awea_btn1_url']['url'] ) ? trim( (string) $slide['awea_btn1_url']['url'] ) : '';
					$btn2_url  = isset( $slide['awea_btn2_url']['url'] ) ? trim( (string) $slide['awea_btn2_url']['url'] ) : '';

					$btn1_key = 'awea_btn1_' . intval( $index );
					$btn2_key = 'awea_btn2_' . intval( $index );

					if ( '' !== $btn1_url ) {
						$this->add_link_attributes( $btn1_key, $slide['awea_btn1_url'] );
					}
					if ( '' !== $btn2_url ) {
						$this->add_link_attributes( $btn2_key, $slide['awea_btn2_url'] );
					}

					$this->add_render_attribute( $btn1_key, 'class', 'awea-slide-btn-bg' );
					$this->add_render_attribute( $btn2_key, 'class', 'awea-slide-btn-border' );
					?>
					<div class="awea-slide-box">
						<?php if ( '' !== trim( $img_url ) ) : ?>
							<div class="awea-slide-bg" style="background-image: url('<?php echo esc_url( $img_url ); ?>');" aria-hidden="true"></div>
						<?php endif; ?>

						<div class="awea-slide-content">

							<?php if ( '' !== trim( $subtitle ) ) : ?>
								<span class="awea-slide-subtitle"><?php echo esc_html( $subtitle ); ?></span>
							<?php endif; ?>

							<?php if ( '' !== trim( $title ) ) : ?>
								<<?php Utils::print_validated_html_tag( $title_tag ); ?> class="awea-slide-title">
									<?php echo wp_kses_post( $title ); ?>
								</<?php Utils::print_validated_html_tag( $title_tag ); ?>>
							<?php endif; ?>

							<?php if ( '' !== trim( $desc ) ) : ?>
								<div class="awea-slide-desc">
									<?php echo wp_kses_post( $desc ); ?>
								</div>
							<?php endif; ?>

							<?php if ( ( '' !== trim( $btn1_text ) && '' !== $btn1_url ) || ( '' !== trim( $btn2_text ) && '' !== $btn2_url ) ) : ?>
								<div class="awea-slide-btn-row">
									<?php if ( '' !== trim( $btn1_text ) && '' !== $btn1_url ) : ?>
										<a <?php $this->print_render_attribute_string( $btn1_key ); ?>>
											<span><?php echo esc_html( $btn1_text ); ?></span>
										</a>
									<?php endif; ?>

									<?php if ( '' !== trim( $btn2_text ) && '' !== $btn2_url ) : ?>
										<a <?php $this->print_render_attribute_string( $btn2_key ); ?>>
											<span><?php echo esc_html( $btn2_text ); ?></span>
										</a>
									<?php endif; ?>
								</div>
							<?php endif; ?>

						</div>
					</div>
				<?php endforeach; ?>

			</div>
		</div>

		<?php
		$this->print_frontend_script();
	}
}