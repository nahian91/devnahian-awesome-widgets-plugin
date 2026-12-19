<?php
/**
 * Awesome Progress Bar Widget.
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
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Widget_Base;
use Elementor\Repeater;
use Elementor\Icons_Manager;

class Widget_Awesome_Progress_Bar extends Widget_Base {

	public function get_name() {
		return 'awesome-progress-bar';
	}

	public function get_title() {
		return esc_html__( 'Progress Bar', 'awesome-widgets-elementor' );
	}

	public function get_icon() {
		return 'eicon-skill-bar';
	}

	public function get_categories() {
		return [ 'awesome-widgets-elementor' ];
	}

	public function get_keywords() {
		return [ 'awea', 'progress bar', 'skill bar', 'circle progress', 'meter', 'percentage', 'gauge' ];
	}

	public function get_style_depends() {
		return [ 'awesome-progress-bar' ];
	}

	public function get_script_depends() {
		return [ 'awesome-progress-bar' ];
	}

	protected function register_controls() {

		/* ==========================================================================
		   CONTENT: 1. PROGRESS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pb_section_content',
			[
				'label' => esc_html__( 'Progress', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_pb_layout_style',
			[
				'label'   => esc_html__( 'Style', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'circle',
				'options' => [
					'circle' => esc_html__( 'Circle Ring', 'awesome-widgets-elementor' ),
					'gauge'  => esc_html__( 'Half Gauge', 'awesome-widgets-elementor' ),
					'line'   => esc_html__( 'Single Bar', 'awesome-widgets-elementor' ),
					'list'   => esc_html__( 'Bars List', 'awesome-widgets-elementor' ),
				],
			]
		);

		// --- Single Mode Controls ---
		$this->add_control(
			'awea_pb_icon',
			[
				'label'     => esc_html__( 'Icon', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::ICONS,
				'condition' => [ 'awea_pb_layout_style!' => 'list' ],
			]
		);

		$this->add_control(
			'awea_pb_title',
			[
				'label'       => esc_html__( 'Label', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'System Accuracy', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'condition'   => [ 'awea_pb_layout_style!' => 'list' ],
			]
		);

		$this->add_control(
			'awea_pb_subtext',
			[
				'label'       => esc_html__( 'Small Note', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Benchmark score', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'condition'   => [ 'awea_pb_layout_style' => 'line' ],
			]
		);

		$this->add_control(
			'awea_pb_percent',
			[
				'label'     => esc_html__( 'Percentage', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SLIDER,
				'default'   => [
					'unit' => '%',
					'size' => 85,
				],
				'range'     => [
					'%' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'condition' => [ 'awea_pb_layout_style!' => 'list' ],
			]
		);

		// --- Multi-Bar List Repeater ---
		$repeater = new Repeater();

		$repeater->add_control(
			'awea_pb_item_title',
			[
				'label'       => esc_html__( 'Label', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'UI / UX Architecture', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'awea_pb_item_percent',
			[
				'label'   => esc_html__( 'Percentage', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::SLIDER,
				'default' => [ 'unit' => '%', 'size' => 90 ],
				'range'   => [ '%' => [ 'min' => 0, 'max' => 100, 'step' => 1 ] ],
			]
		);

		$repeater->add_control(
			'awea_pb_item_color',
			[
				'label'     => esc_html__( 'Bar Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--awea-pb-item-accent: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_pb_items',
			[
				'label'       => esc_html__( 'Bars', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ awea_pb_item_title }}} ({{{ awea_pb_item_percent.size }}}%)',
				'condition'   => [ 'awea_pb_layout_style' => 'list' ],
				'default'     => [
					[ 'awea_pb_item_title' => esc_html__( 'Frontend Engineering', 'awesome-widgets-elementor' ), 'awea_pb_item_percent' => [ 'size' => 94 ] ],
					[ 'awea_pb_item_title' => esc_html__( 'Design Systems', 'awesome-widgets-elementor' ), 'awea_pb_item_percent' => [ 'size' => 88 ] ],
					[ 'awea_pb_item_title' => esc_html__( 'Performance Optimization', 'awesome-widgets-elementor' ), 'awea_pb_item_percent' => [ 'size' => 96 ] ],
				],
			]
		);

		$this->add_control(
			'awea_pb_suffix',
			[
				'label'     => esc_html__( 'Symbol', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '%',
				'dynamic'   => [ 'active' => true ],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_pb_duration',
			[
				'label'   => esc_html__( 'Speed (ms)', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 1800,
				'min'     => 300,
				'max'     => 8000,
				'step'    => 100,
			]
		);

		$this->add_control(
			'awea_pb_number_pos',
			[
				'label'        => esc_html__( 'Number Style', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'inline',
				'options'      => [
					'inline'  => esc_html__( 'Top Right', 'awesome-widgets-elementor' ),
					'tooltip' => esc_html__( 'Floating Pill', 'awesome-widgets-elementor' ),
					'inside'  => esc_html__( 'Inside Bar', 'awesome-widgets-elementor' ),
				],
				'condition'    => [ 'awea_pb_layout_style' => [ 'line', 'list' ] ],
				'prefix_class' => 'awea-pb-num-',
			]
		);

		$this->add_control(
			'awea_pb_shimmer',
			[
				'label'        => esc_html__( 'Shimmer Glow', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'awea_pb_layout_style' => [ 'line', 'list' ] ],
				'prefix_class' => 'awea-pb-shimmer-',
			]
		);

		$this->add_control(
			'awea_pb_striped',
			[
				'label'        => esc_html__( 'Striped Bar', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [ 'awea_pb_layout_style' => [ 'line', 'list' ] ],
				'prefix_class' => 'awea-pb-stripe-',
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 1. LAYOUT & PRESETS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pb_style_layout',
			[
				'label' => esc_html__( 'Layout', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_pb_style_preset',
			[
				'label'        => esc_html__( 'Site Style Preset', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'custom',
				'description'  => esc_html__( 'Choose a curated style preset for any site or select Custom for manual control.', 'awesome-widgets-elementor' ),
				'options'      => [
					'custom'    => esc_html__( 'Custom (Manual Controls)', 'awesome-widgets-elementor' ),
					'saas'      => esc_html__( 'SaaS / Tech (Glow + Smooth Fill)', 'awesome-widgets-elementor' ),
					'agency'    => esc_html__( 'Creative Agency (Scale + Lift)', 'awesome-widgets-elementor' ),
					'corporate' => esc_html__( 'Corporate / Metrics (Calm & Clean)', 'awesome-widgets-elementor' ),
					'ecommerce' => esc_html__( 'E-Commerce / Goals (Accent + Glow)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-pb-preset-',
			]
		);

		$this->add_control(
			'awea_pb_hover_motion',
			[
				'label'        => esc_html__( 'Hover Motion', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'lift',
				'condition'    => [ 'awea_pb_style_preset' => 'custom' ],
				'options'      => [
					'none'  => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'lift'  => esc_html__( 'Subtle Lift', 'awesome-widgets-elementor' ),
					'scale' => esc_html__( 'Zoom In', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-pb-motion-',
			]
		);

		$this->add_control(
			'awea_pb_entrance_anim',
			[
				'label'        => esc_html__( 'Scroll Entrance', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'fade-up',
				'options'      => [
					'none'      => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'fade-up'   => esc_html__( 'Staggered Fade Up', 'awesome-widgets-elementor' ),
					'blur-fade' => esc_html__( 'Focus Blur Reveal', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-pb-enter-',
			]
		);

		$this->add_responsive_control(
			'awea_pb_circle_dimension',
			[
				'label'      => esc_html__( 'Circle Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vw' ],
				'range'      => [
					'px' => [ 'min' => 100, 'max' => 500 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 200 ],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .awea-radial-container' => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'awea_pb_layout_style' => [ 'circle', 'gauge' ] ],
			]
		);

		$this->add_responsive_control(
			'awea_pb_line_max_width',
			[
				'label'      => esc_html__( 'Max Width', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 150, 'max' => 1200 ],
					'%'  => [ 'min' => 10, 'max' => 100 ],
				],
				'default'    => [ 'unit' => '%', 'size' => 100 ],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .awea-linear-container, {{WRAPPER}} .awea-pb-list' => 'max-width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'awea_pb_layout_style' => [ 'line', 'list' ] ],
			]
		);

		$this->add_responsive_control(
			'awea_pb_list_gap',
			[
				'label'      => esc_html__( 'Bar Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'condition'  => [ 'awea_pb_layout_style' => 'list' ],
				'selectors'  => [
					'{{WRAPPER}} .awea-pb-list' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_pb_container_alignment',
			[
				'label'     => esc_html__( 'Alignment', 'awesome-widgets-elementor' ),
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
				'default'   => 'center',
				'selectors' => [
					'{{WRAPPER}} .awea-progress-wrapper' => 'display: flex; justify-content: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 2. BAR & RING
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pb_style_colors',
			[
				'label' => esc_html__( 'Bar & Ring', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_pb_accent_color',
			[
				'label'     => esc_html__( 'Fill Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}}'                     => '--awea-pb-grad-start: {{VALUE}};',
					'{{WRAPPER}} .awea-progress-circle-fill' => 'stroke: {{VALUE}};',
					'{{WRAPPER}} .awea-line-fill'           => 'background-color: var(--awea-pb-item-accent, {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_pb_accent_color_2',
			[
				'label'     => esc_html__( 'Gradient End', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => [ 'awea_pb_layout_style' => [ 'line', 'list' ] ],
				'selectors' => [
					'{{WRAPPER}} .awea-line-fill' => 'background: linear-gradient(90deg, var(--awea-pb-item-accent, var(--awea-pb-grad-start, var(--awea-pb-accent))), {{VALUE}});',
				],
			]
		);

		$this->add_control(
			'awea_pb_track_color',
			[
				'label'     => esc_html__( 'Track Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-progress-track' => 'stroke: {{VALUE}};',
					'{{WRAPPER}} .awea-line-track'     => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_pb_line_cap',
			[
				'label'     => esc_html__( 'Line Ends', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'round',
				'options'   => [
					'round' => esc_html__( 'Round', 'awesome-widgets-elementor' ),
					'butt'  => esc_html__( 'Flat', 'awesome-widgets-elementor' ),
				],
				'condition' => [ 'awea_pb_layout_style' => [ 'circle', 'gauge' ] ],
				'selectors' => [
					'{{WRAPPER}} .awea-progress-svg circle, {{WRAPPER}} .awea-progress-svg path' => 'stroke-linecap: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_pb_stroke_width',
			[
				'label'      => esc_html__( 'Thickness', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 2, 'max' => 24 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 8 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-progress-svg circle, {{WRAPPER}} .awea-progress-svg path' => 'stroke-width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'awea_pb_layout_style' => [ 'circle', 'gauge' ] ],
				'separator'  => 'before',
			]
		);

		$this->add_responsive_control(
			'awea_pb_line_height',
			[
				'label'      => esc_html__( 'Bar Height', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 4, 'max' => 36 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 10 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-line-track, {{WRAPPER}} .awea-line-fill' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'awea_pb_layout_style' => [ 'line', 'list' ] ],
				'separator'  => 'before',
			]
		);

		$this->add_responsive_control(
			'awea_pb_line_radius',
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
				'condition'  => [ 'awea_pb_layout_style' => [ 'line', 'list' ] ],
				'selectors'  => [
					'{{WRAPPER}} .awea-line-track, {{WRAPPER}} .awea-line-fill' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 3. TEXT & NUMBERS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pb_style_typography',
			[
				'label' => esc_html__( 'Text & Numbers', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_pb_digit_color',
			[
				'label'     => esc_html__( 'Number Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-progress-percent' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_pb_tooltip_bg',
			[
				'label'     => esc_html__( 'Pill Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'condition' => [
					'awea_pb_layout_style' => [ 'line', 'list' ],
					'awea_pb_number_pos'   => 'tooltip',
				],
				'selectors' => [
					'{{WRAPPER}}.awea-pb-num-tooltip .awea-progress-percent'        => 'background-color: {{VALUE}};',
					'{{WRAPPER}}.awea-pb-num-tooltip .awea-progress-percent::after' => 'border-top-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_pb_digit_typo',
				'selector' => '{{WRAPPER}} .awea-progress-percent',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'awea_pb_digit_shadow',
				'selector' => '{{WRAPPER}} .awea-progress-percent',
			]
		);

		$this->add_control(
			'awea_pb_label_color',
			[
				'label'     => esc_html__( 'Label Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_SECONDARY ],
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .awea-progress-label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_pb_label_typo',
				'selector' => '{{WRAPPER}} .awea-progress-label',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_control(
			'awea_pb_ico_color',
			[
				'label'     => esc_html__( 'Icon Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .awea-pb-ico'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .awea-pb-ico svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Output lightweight progress animation + entrance script once per page when no external handle is enqueued.
	 */
	protected function print_frontend_script() {
		static $printed = false;
		if ( $printed || wp_script_is( 'awesome-progress-bar', 'enqueued' ) ) {
			return;
		}
		$printed = true;
		?>
		<script id="awea-pb-inline-controller">
		(function() {
			function initProgressBarWrapper(wrapper) {
				if (!wrapper || wrapper.dataset.aweaBound === '1') return;
				wrapper.dataset.aweaBound = '1';

				var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
				var duration     = parseInt(wrapper.getAttribute('data-duration'), 10) || 1800;
				var suffix       = wrapper.getAttribute('data-suffix') || '%';
				var style        = wrapper.getAttribute('data-style') || 'circle';
				var items        = wrapper.querySelectorAll('.awea-pb-item');

				items.forEach(function(item, idx) {
					item.style.setProperty('--awea-pb-index', String(idx));
				});

				function animateItem(item) {
					item.classList.add('is-visible');
					var target     = parseInt(item.getAttribute('data-target'), 10) || 0;
					var percentEl  = item.querySelector('.awea-progress-percent');
					var insideEl   = item.querySelector('.awea-line-inside-num');
					var fillCircle = item.querySelector('.awea-progress-circle-fill');
					var fillLine   = item.querySelector('.awea-line-fill');
					var circ       = fillCircle ? parseFloat(fillCircle.getAttribute('data-circumference')) || 263.89 : 263.89;

					function applyVal(val, pct) {
						var text = val + suffix;
						if (percentEl) {
							percentEl.textContent = text;
							percentEl.style.setProperty('--awea-pb-pos', pct + '%');
						}
						if (insideEl) insideEl.textContent = text;
						if ((style === 'circle' || style === 'gauge') && fillCircle) {
							fillCircle.style.strokeDashoffset = circ - ((pct / 100) * circ);
						} else if (fillLine) {
							fillLine.style.width = pct + '%';
						}
					}

					if (reduceMotion) {
						applyVal(target, target);
						return;
					}

					var startTime = null;
					function step(timestamp) {
						if (!document.body.contains(wrapper)) return;
						if (!startTime) startTime = timestamp;
						var elapsed  = timestamp - startTime;
						var progress = Math.min(elapsed / duration, 1);
						var eased    = 1 - Math.pow(1 - progress, 3);
						var currVal  = Math.round(target * eased);
						var currPct  = target * eased;

						applyVal(currVal, currPct);

						if (progress < 1) {
							requestAnimationFrame(step);
						} else {
							applyVal(target, target);
						}
					}
					requestAnimationFrame(step);
				}

				function runAll() {
					items.forEach(animateItem);
				}

				var rect = wrapper.getBoundingClientRect();
				if (rect.top < window.innerHeight * 0.96 && rect.bottom > 0) {
					runAll();
				} else if ('IntersectionObserver' in window) {
					var observer = new IntersectionObserver(function(entries) {
						entries.forEach(function(entry) {
							if (entry.isIntersecting) {
								runAll();
								observer.disconnect();
							}
						});
					}, { threshold: 0.15 });
					observer.observe(wrapper);
				} else {
					runAll();
				}
			}

			function initAll(scope) {
				var root = (scope && scope.querySelectorAll) ? scope : document;
				root.querySelectorAll('.awea-progress-wrapper').forEach(initProgressBarWrapper);
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function() { initAll(document); });
			} else {
				initAll(document);
			}

			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/awesome-progress-bar.default', function($scope) {
					initAll($scope && $scope[0] ? $scope[0] : document);
				});
			}
		})();
		</script>
		<?php
	}

	protected function render() {
		$settings  = $this->get_settings_for_display();
		$style     = ! empty( $settings['awea_pb_layout_style'] ) ? $settings['awea_pb_layout_style'] : 'circle';
		$target    = isset( $settings['awea_pb_percent']['size'] ) ? min( 100, max( 0, absint( $settings['awea_pb_percent']['size'] ) ) ) : 0;
		$label     = isset( $settings['awea_pb_title'] ) ? (string) $settings['awea_pb_title'] : '';
		$subtext   = isset( $settings['awea_pb_subtext'] ) ? (string) $settings['awea_pb_subtext'] : '';
		$duration  = ! empty( $settings['awea_pb_duration'] ) ? absint( $settings['awea_pb_duration'] ) : 1800;
		$suffix    = isset( $settings['awea_pb_suffix'] ) ? (string) $settings['awea_pb_suffix'] : '%';
		$has_icon  = ! empty( $settings['awea_pb_icon']['value'] );
		$items     = ! empty( $settings['awea_pb_items'] ) && is_array( $settings['awea_pb_items'] ) ? $settings['awea_pb_items'] : [];
		$unique_id = sanitize_html_class( wp_unique_id( 'awea-pb-' ) );

		$this->add_inline_editing_attributes( 'awea_pb_title', 'none' );
		$this->add_render_attribute( 'awea_pb_title', 'class', 'awea-progress-label' );
		?>
		<div class="awea-progress-wrapper awea-style-<?php echo esc_attr( $style ); ?>"
			 id="<?php echo esc_attr( $unique_id ); ?>"
			 data-duration="<?php echo esc_attr( (string) $duration ); ?>"
			 data-suffix="<?php echo esc_attr( $suffix ); ?>"
			 data-style="<?php echo esc_attr( $style ); ?>">

			<?php if ( 'circle' === $style ) : ?>
				<div class="awea-radial-container awea-pb-item" style="--awea-pb-index: 0;" data-target="<?php echo esc_attr( (string) $target ); ?>">
					<svg class="awea-progress-svg" viewBox="0 0 100 100" aria-hidden="true">
						<circle class="awea-progress-track" cx="50" cy="50" r="42"></circle>
						<circle class="awea-progress-circle-fill" cx="50" cy="50" r="42" data-circumference="263.89"></circle>
					</svg>
					<div class="awea-radial-content">
						<?php if ( $has_icon ) : ?>
							<span class="awea-pb-ico" aria-hidden="true">
								<?php Icons_Manager::render_icon( $settings['awea_pb_icon'], [ 'aria-hidden' => 'true' ] ); ?>
							</span>
						<?php endif; ?>
						<span class="awea-progress-percent">0<?php echo esc_html( $suffix ); ?></span>
						<?php if ( '' !== trim( $label ) ) : ?>
							<span <?php $this->print_render_attribute_string( 'awea_pb_title' ); ?>>
								<?php echo esc_html( $label ); ?>
							</span>
						<?php endif; ?>
					</div>
				</div>

			<?php elseif ( 'gauge' === $style ) : ?>
				<div class="awea-radial-container awea-is-gauge awea-pb-item" style="--awea-pb-index: 0;" data-target="<?php echo esc_attr( (string) $target ); ?>">
					<svg class="awea-progress-svg awea-gauge-svg" viewBox="0 0 100 58" aria-hidden="true">
						<path class="awea-progress-track" d="M 8 50 A 42 42 0 0 1 92 50"></path>
						<path class="awea-progress-circle-fill" d="M 8 50 A 42 42 0 0 1 92 50" data-circumference="131.95"></path>
					</svg>
					<div class="awea-radial-content awea-gauge-content">
						<?php if ( $has_icon ) : ?>
							<span class="awea-pb-ico" aria-hidden="true">
								<?php Icons_Manager::render_icon( $settings['awea_pb_icon'], [ 'aria-hidden' => 'true' ] ); ?>
							</span>
						<?php endif; ?>
						<span class="awea-progress-percent">0<?php echo esc_html( $suffix ); ?></span>
						<?php if ( '' !== trim( $label ) ) : ?>
							<span <?php $this->print_render_attribute_string( 'awea_pb_title' ); ?>>
								<?php echo esc_html( $label ); ?>
							</span>
						<?php endif; ?>
					</div>
				</div>

			<?php elseif ( 'list' === $style ) : ?>
				<div class="awea-pb-list">
					<?php foreach ( $items as $idx => $item ) :
						if ( ! is_array( $item ) ) {
							continue;
						}
						$i_title  = isset( $item['awea_pb_item_title'] ) ? (string) $item['awea_pb_item_title'] : '';
						$i_target = isset( $item['awea_pb_item_percent']['size'] ) ? min( 100, max( 0, absint( $item['awea_pb_item_percent']['size'] ) ) ) : 0;
						$i_id     = ! empty( $item['_id'] ) ? sanitize_html_class( $item['_id'] ) : (string) intval( $idx );
						?>
						<div class="awea-linear-container awea-pb-item elementor-repeater-item-<?php echo esc_attr( $i_id ); ?>" style="--awea-pb-index: <?php echo intval( $idx ); ?>;" data-target="<?php echo esc_attr( (string) $i_target ); ?>">
							<div class="awea-linear-meta">
								<span class="awea-progress-label"><?php echo esc_html( $i_title ); ?></span>
								<span class="awea-progress-percent">0<?php echo esc_html( $suffix ); ?></span>
							</div>
							<div class="awea-line-track" role="progressbar" aria-valuenow="<?php echo esc_attr( (string) $i_target ); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php echo esc_attr( $i_title ); ?>">
								<div class="awea-line-fill" style="width: 0%;">
									<span class="awea-line-inside-num">0<?php echo esc_html( $suffix ); ?></span>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

			<?php else : ?>
				<div class="awea-linear-container awea-pb-item" style="--awea-pb-index: 0;" data-target="<?php echo esc_attr( (string) $target ); ?>">
					<div class="awea-linear-meta">
						<span class="awea-pb-label-group">
							<?php if ( $has_icon ) : ?>
								<span class="awea-pb-ico" aria-hidden="true">
									<?php Icons_Manager::render_icon( $settings['awea_pb_icon'], [ 'aria-hidden' => 'true' ] ); ?>
								</span>
							<?php endif; ?>
							<?php if ( '' !== trim( $label ) ) : ?>
								<span <?php $this->print_render_attribute_string( 'awea_pb_title' ); ?>>
									<?php echo esc_html( $label ); ?>
								</span>
							<?php endif; ?>
						</span>
						<span class="awea-progress-percent">0<?php echo esc_html( $suffix ); ?></span>
					</div>
					<div class="awea-line-track" role="progressbar" aria-valuenow="<?php echo esc_attr( (string) $target ); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php echo esc_attr( $label ); ?>">
						<div class="awea-line-fill" style="width: 0%;">
							<span class="awea-line-inside-num">0<?php echo esc_html( $suffix ); ?></span>
						</div>
					</div>
					<?php if ( '' !== trim( $subtext ) ) : ?>
						<span class="awea-pb-subtext"><?php echo esc_html( $subtext ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>

		</div>

		<?php
		$this->print_frontend_script();
	}
}