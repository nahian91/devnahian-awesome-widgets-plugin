<?php
/**
 * Awesome Countdown Widget.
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
use Elementor\Icons_Manager;
use Elementor\Utils;

class Widget_Awesome_Countdown extends Widget_Base {

	public function get_name() {
		return 'awea_countdown';
	}

	public function get_title() {
		return esc_html__( 'Countdown', 'awesome-widgets-elementor' );
	}

	public function get_icon() {
		return 'eicon-countdown';
	}

	public function get_categories() {
		return [ 'awesome-widgets-elementor' ];
	}

	public function get_keywords() {
		return [ 'awea', 'countdown', 'timer', 'clock', 'launch', 'sale', 'urgent', 'event' ];
	}

	public function get_style_depends() {
		return [ 'awea_countdown' ];
	}

	public function get_script_depends() {
		return [ 'awea_countdown' ];
	}

	protected function register_controls() {

		/* ==========================================================================
		   CONTENT: 1. TIMER
		   ========================================================================== */
		$this->start_controls_section(
			'awea_cd_section_timer',
			[
				'label' => esc_html__( 'Timer', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_cd_timer_type',
			[
				'label'   => esc_html__( 'Timer Mode', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'fixed',
				'options' => [
					'fixed'     => esc_html__( 'Fixed Date', 'awesome-widgets-elementor' ),
					'evergreen' => esc_html__( 'Evergreen (Per Visit)', 'awesome-widgets-elementor' ),
				],
			]
		);

		$this->add_control(
			'awea_cd_due_date',
			[
				'label'       => esc_html__( 'End Date', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::DATE_TIME,
				'default'     => wp_date( 'Y-m-d H:i', strtotime( '+1 month' ) ),
				'condition'   => [ 'awea_cd_timer_type' => 'fixed' ],
				'description' => sprintf(
					/* translators: %s: Site current timezone string */
					esc_html__( 'Timezone: %s', 'awesome-widgets-elementor' ),
					'<strong>' . esc_html( wp_timezone_string() ) . '</strong>'
				),
			]
		);

		$this->add_control(
			'awea_cd_eg_hours',
			[
				'label'     => esc_html__( 'Hours', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 720,
				'default'   => 12,
				'condition' => [ 'awea_cd_timer_type' => 'evergreen' ],
			]
		);

		$this->add_control(
			'awea_cd_eg_minutes',
			[
				'label'     => esc_html__( 'Minutes', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 59,
				'default'   => 30,
				'condition' => [ 'awea_cd_timer_type' => 'evergreen' ],
			]
		);

		$this->add_control(
			'awea_cd_expire_type',
			[
				'label'     => esc_html__( 'After End', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'message',
				'separator' => 'before',
				'options'   => [
					'message'  => esc_html__( 'Show Message', 'awesome-widgets-elementor' ),
					'redirect' => esc_html__( 'Open Link', 'awesome-widgets-elementor' ),
					'hide'     => esc_html__( 'Hide Timer', 'awesome-widgets-elementor' ),
					'none'     => esc_html__( 'Stay at Zero', 'awesome-widgets-elementor' ),
				],
			]
		);

		$this->add_control(
			'awea_cd_expire_message',
			[
				'label'     => esc_html__( 'End Message', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::TEXTAREA,
				'rows'      => 2,
				'default'   => esc_html__( 'This event or offer has concluded.', 'awesome-widgets-elementor' ),
				'dynamic'   => [ 'active' => true ],
				'condition' => [ 'awea_cd_expire_type' => 'message' ],
			]
		);

		$this->add_control(
			'awea_cd_expire_link',
			[
				'label'       => esc_html__( 'Link', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'placeholder' => 'https://example.com',
				'condition'   => [ 'awea_cd_expire_type' => 'redirect' ],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 2. UNITS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_cd_section_units',
			[
				'label' => esc_html__( 'Units', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_cd_show_days',
			[
				'label'        => esc_html__( 'Days', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'awea_cd_label_days',
			[
				'label'     => esc_html__( 'Days Label', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Days', 'awesome-widgets-elementor' ),
				'dynamic'   => [ 'active' => true ],
				'condition' => [ 'awea_cd_show_days' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_cd_show_hours',
			[
				'label'        => esc_html__( 'Hours', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'awea_cd_label_hours',
			[
				'label'     => esc_html__( 'Hours Label', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Hours', 'awesome-widgets-elementor' ),
				'dynamic'   => [ 'active' => true ],
				'condition' => [ 'awea_cd_show_hours' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_cd_show_minutes',
			[
				'label'        => esc_html__( 'Minutes', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'awea_cd_label_minutes',
			[
				'label'     => esc_html__( 'Minutes Label', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Mins', 'awesome-widgets-elementor' ),
				'dynamic'   => [ 'active' => true ],
				'condition' => [ 'awea_cd_show_minutes' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_cd_show_seconds',
			[
				'label'        => esc_html__( 'Seconds', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'awea_cd_label_seconds',
			[
				'label'     => esc_html__( 'Seconds Label', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Secs', 'awesome-widgets-elementor' ),
				'dynamic'   => [ 'active' => true ],
				'condition' => [ 'awea_cd_show_seconds' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_cd_leading_zero',
			[
				'label'        => esc_html__( 'Leading Zero', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'awea_cd_show_separators',
			[
				'label'        => esc_html__( 'Separators', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'awea_cd_sep_char',
			[
				'label'     => esc_html__( 'Symbol', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => ':',
				'options'   => [
					':' => esc_html__( 'Colon ( : )', 'awesome-widgets-elementor' ),
					'/' => esc_html__( 'Slash ( / )', 'awesome-widgets-elementor' ),
					'•' => esc_html__( 'Dot ( • )', 'awesome-widgets-elementor' ),
					'—' => esc_html__( 'Dash ( — )', 'awesome-widgets-elementor' ),
				],
				'condition' => [ 'awea_cd_show_separators' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_cd_sep_blink',
			[
				'label'        => esc_html__( 'Blink Symbol', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'awea-cd-blink-',
				'condition'    => [ 'awea_cd_show_separators' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 3. HEADER & BUTTON
		   ========================================================================== */
		$this->start_controls_section(
			'awea_cd_section_extra',
			[
				'label' => esc_html__( 'Header & Button', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_cd_show_header',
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
			'awea_cd_subtitle',
			[
				'label'       => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'LIMITED TIME OFFER', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'condition'   => [ 'awea_cd_show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_cd_title',
			[
				'label'       => esc_html__( 'Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Launch Sale Ends Soon', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'condition'   => [ 'awea_cd_show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_cd_show_btn',
			[
				'label'        => esc_html__( 'Show Button', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'awea_cd_btn_text',
			[
				'label'     => esc_html__( 'Button Text', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Claim Offer Now', 'awesome-widgets-elementor' ),
				'dynamic'   => [ 'active' => true ],
				'condition' => [ 'awea_cd_show_btn' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_cd_btn_link',
			[
				'label'     => esc_html__( 'Link', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::URL,
				'dynamic'   => [ 'active' => true ],
				'default'   => [ 'url' => '#' ],
				'condition' => [ 'awea_cd_show_btn' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_cd_btn_icon',
			[
				'label'     => esc_html__( 'Button Icon', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-arrow-right',
					'library' => 'fa-solid',
				],
				'condition' => [ 'awea_cd_show_btn' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 4. LAYOUT & MOTION
		   ========================================================================== */
		$this->start_controls_section(
			'awea_cd_section_layout',
			[
				'label' => esc_html__( 'Layout', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_cd_style_preset',
			[
				'label'        => esc_html__( 'Site Style Preset', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'custom',
				'description'  => esc_html__( 'Choose a curated style preset for any site or select Custom for manual control.', 'awesome-widgets-elementor' ),
				'options'      => [
					'custom'    => esc_html__( 'Custom (Manual Controls)', 'awesome-widgets-elementor' ),
					'saas'      => esc_html__( 'SaaS / Tech (Glow + Smooth Tick)', 'awesome-widgets-elementor' ),
					'agency'    => esc_html__( 'Creative Agency (Lift + Accent)', 'awesome-widgets-elementor' ),
					'corporate' => esc_html__( 'Corporate / Event (Calm & Structured)', 'awesome-widgets-elementor' ),
					'ecommerce' => esc_html__( 'E-Commerce / Sale (Glow + Sheen)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-cd-preset-',
			]
		);

		$this->add_control(
			'awea_cd_entrance_anim',
			[
				'label'        => esc_html__( 'Scroll Entrance', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'fade-up',
				'options'      => [
					'none'      => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'fade-up'   => esc_html__( 'Staggered Fade Up', 'awesome-widgets-elementor' ),
					'blur-fade' => esc_html__( 'Focus Blur Reveal', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-cd-enter-',
			]
		);

		$this->add_control(
			'awea_cd_box_style',
			[
				'label'        => esc_html__( 'Box Style', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'card',
				'separator'    => 'before',
				'options'      => [
					'card'    => esc_html__( 'Card Box', 'awesome-widgets-elementor' ),
					'tinted'  => esc_html__( 'Soft Tint', 'awesome-widgets-elementor' ),
					'split'   => esc_html__( 'Split Flip', 'awesome-widgets-elementor' ),
					'minimal' => esc_html__( 'No Box', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-cd-style-',
			]
		);

		$this->add_control(
			'awea_cd_hover_motion',
			[
				'label'        => esc_html__( 'Box Hover', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'lift',
				'condition'    => [ 'awea_cd_style_preset' => 'custom' ],
				'options'      => [
					'none'  => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'lift'  => esc_html__( 'Move Up', 'awesome-widgets-elementor' ),
					'scale' => esc_html__( 'Zoom In', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-cd-motion-',
			]
		);

		$this->add_control(
			'awea_cd_accent_bar',
			[
				'label'        => esc_html__( 'Color Line', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'none',
				'options'      => [
					'none'          => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'top-always'    => esc_html__( 'Top (Always)', 'awesome-widgets-elementor' ),
					'top-hover'     => esc_html__( 'Top (Hover)', 'awesome-widgets-elementor' ),
					'bottom-always' => esc_html__( 'Bottom (Always)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-cd-bar-',
				'condition'    => [ 'awea_cd_box_style!' => 'minimal' ],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 1. BOXES
		   ========================================================================== */
		$this->start_controls_section(
			'awea_cd_style_cells',
			[
				'label' => esc_html__( 'Boxes', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_cd_cells_alignment',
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
					'{{WRAPPER}} .awea-timer-row' => 'justify-content: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_cd_cell_direction',
			[
				'label'     => esc_html__( 'Order', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'column',
				'options'   => [
					'column'         => esc_html__( 'Number Top', 'awesome-widgets-elementor' ),
					'column-reverse' => esc_html__( 'Label Top', 'awesome-widgets-elementor' ),
					'row'            => esc_html__( 'Side by Side', 'awesome-widgets-elementor' ),
				],
				'selectors' => [
					'{{WRAPPER}} .awea-time-cell' => 'flex-direction: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_cd_cells_gap',
			[
				'label'      => esc_html__( 'Box Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 0, 'max' => 50 ],
					'rem' => [ 'min' => 0, 'max' => 4 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 16 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-timer-row' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_cd_cell_min_width',
			[
				'label'      => esc_html__( 'Min Width', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 60, 'max' => 280 ],
					'%'  => [ 'min' => 15, 'max' => 50 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 120 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-time-cell' => 'min-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_cd_cell_max_width',
			[
				'label'      => esc_html__( 'Max Width', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 80, 'max' => 400 ],
					'%'  => [ 'min' => 20, 'max' => 100 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 220 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-time-cell' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_cd_cell_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'rem' ],
				'default'    => [
					'top'      => '28',
					'right'    => '20',
					'bottom'   => '24',
					'left'     => '20',
					'unit'     => 'px',
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-time-cell' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_cd_cell_radius',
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
					'{{WRAPPER}} .awea-time-cell' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_cd_accent_bar_color',
			[
				'label'     => esc_html__( 'Color Line', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'condition' => [
					'awea_cd_box_style!' => 'minimal',
					'awea_cd_accent_bar!' => 'none',
				],
				'selectors' => [
					'{{WRAPPER}} .awea-cd-accent-bar' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_cd_accent_bar_size',
			[
				'label'      => esc_html__( 'Line Thickness', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 2, 'max' => 10 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 4 ],
				'condition'  => [
					'awea_cd_box_style!' => 'minimal',
					'awea_cd_accent_bar!' => 'none',
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-countdown-wrap' => '--awea-cd-bar-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_cd_cell_tabs' );

		$this->start_controls_tab(
			'awea_cd_cell_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_cd_cell_bg_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-time-cell',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'awea_cd_cell_border',
				'selector' => '{{WRAPPER}} .awea-time-cell',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_cd_cell_shadow',
				'selector' => '{{WRAPPER}} .awea-time-cell',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_cd_cell_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_cd_cell_bg_hover_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-time-cell:hover',
			]
		);

		$this->add_control(
			'awea_cd_cell_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-time-cell:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_cd_cell_shadow_hover',
				'selector' => '{{WRAPPER}} .awea-time-cell:hover',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 2. NUMBERS & LABELS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_cd_style_digits',
			[
				'label' => esc_html__( 'Numbers & Labels', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_cd_digit_heading',
			[
				'label' => esc_html__( 'Numbers', 'awesome-widgets-elementor' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'awea_cd_digit_color',
			[
				'label'     => esc_html__( 'Number Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-digit' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_cd_secs_color',
			[
				'label'     => esc_html__( 'Seconds Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-val-seconds' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_cd_digit_typo',
				'selector' => '{{WRAPPER}} .awea-digit',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'awea_cd_digit_shadow',
				'selector' => '{{WRAPPER}} .awea-digit',
			]
		);

		$this->add_responsive_control(
			'awea_cd_digit_space',
			[
				'label'      => esc_html__( 'Inner Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 6 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-time-cell' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_cd_unit_heading',
			[
				'label'     => esc_html__( 'Unit Labels', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_cd_unit_color',
			[
				'label'     => esc_html__( 'Label Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_SECONDARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-unit' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_cd_unit_typo',
				'selector' => '{{WRAPPER}} .awea-unit',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 3. SEPARATORS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_cd_style_separators',
			[
				'label'     => esc_html__( 'Separators', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'awea_cd_show_separators' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'awea_cd_sep_size',
			[
				'label'      => esc_html__( 'Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 14, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 28 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-colon-sep' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_cd_sep_color',
			[
				'label'     => esc_html__( 'Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-colon-sep' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 4. HEADER & BUTTON
		   ========================================================================== */
		$this->start_controls_section(
			'awea_cd_style_extra',
			[
				'label' => esc_html__( 'Header & Button', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_cd_sub_color',
			[
				'label'     => esc_html__( 'Small Heading', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'condition' => [ 'awea_cd_show_header' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .awea-cd-sub' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'awea_cd_sub_typo',
				'selector'  => '{{WRAPPER}} .awea-cd-sub',
				'global'    => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
				'condition' => [ 'awea_cd_show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_cd_title_color',
			[
				'label'     => esc_html__( 'Heading Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'condition' => [ 'awea_cd_show_header' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .awea-cd-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'awea_cd_title_typo',
				'selector'  => '{{WRAPPER}} .awea-cd-title',
				'global'    => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
				'condition' => [ 'awea_cd_show_header' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'awea_cd_header_space',
			[
				'label'      => esc_html__( 'Header Gap', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'condition'  => [ 'awea_cd_show_header' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .awea-cd-header' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_cd_btn_heading',
			[
				'label'     => esc_html__( 'Button', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [ 'awea_cd_show_btn' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'awea_cd_btn_full_width',
			[
				'label'                => esc_html__( 'Full Width', 'awesome-widgets-elementor' ),
				'type'                 => Controls_Manager::SWITCHER,
				'label_on'             => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'            => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value'         => 'yes',
				'default'              => '',
				'mobile_default'       => 'yes',
				'condition'            => [ 'awea_cd_show_btn' => 'yes' ],
				'selectors_dictionary' => [
					'yes' => '100%',
					''    => 'auto',
				],
				'selectors'            => [
					'{{WRAPPER}} .awea-cd-btn' => 'width: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_cd_btn_space',
			[
				'label'      => esc_html__( 'Space Above', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 28 ],
				'condition'  => [ 'awea_cd_show_btn' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .awea-cd-btn-wrap' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'awea_cd_btn_typo',
				'selector'  => '{{WRAPPER}} .awea-cd-btn',
				'global'    => [ 'default' => Global_Typography::TYPOGRAPHY_ACCENT ],
				'condition' => [ 'awea_cd_show_btn' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_cd_btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => [ 'awea_cd_show_btn' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .awea-cd-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_cd_btn_color_hover',
			[
				'label'     => esc_html__( 'Text Hover Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => [ 'awea_cd_show_btn' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .awea-cd-btn:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_cd_btn_bg',
			[
				'label'     => esc_html__( 'Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'condition' => [ 'awea_cd_show_btn' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .awea-cd-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_cd_btn_bg_hover',
			[
				'label'     => esc_html__( 'Hover Fill', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'condition' => [ 'awea_cd_show_btn' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .awea-cd-btn:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_cd_btn_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'default'    => [
					'top'      => '14',
					'right'    => '28',
					'bottom'   => '14',
					'left'     => '28',
					'unit'     => 'px',
					'isLinked' => false,
				],
				'condition'  => [ 'awea_cd_show_btn' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .awea-cd-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_cd_btn_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [
					'top'      => '12',
					'right'    => '12',
					'bottom'   => '12',
					'left'     => '12',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'condition'  => [ 'awea_cd_show_btn' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .awea-cd-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 5. END MESSAGE
		   ========================================================================== */
		$this->start_controls_section(
			'awea_cd_style_expired',
			[
				'label'     => esc_html__( 'End Message', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'awea_cd_expire_type' => 'message' ],
			]
		);

		$this->add_responsive_control(
			'awea_cd_expired_padding',
			[
				'label'      => esc_html__( 'Padding', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'rem' ],
				'default'    => [
					'top'      => '24',
					'right'    => '24',
					'bottom'   => '24',
					'left'     => '24',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-countdown-expired' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_cd_expired_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-countdown-expired' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_cd_expired_bg_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-countdown-expired',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_cd_expired_typo',
				'selector' => '{{WRAPPER}} .awea-countdown-expired',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'awea_cd_expired_border',
				'selector' => '{{WRAPPER}} .awea-countdown-expired',
			]
		);

		$this->add_responsive_control(
			'awea_cd_expired_radius',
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
					'{{WRAPPER}} .awea-countdown-expired' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Output lightweight countdown + entrance script once per page when no external handle is enqueued.
	 */
	protected function print_frontend_script() {
		static $printed = false;
		if ( $printed || wp_script_is( 'awea_countdown', 'enqueued' ) ) {
			return;
		}
		$printed = true;
		?>
		<script id="awea-cd-inline-controller">
		(function() {
			function pulseTick(digitEl) {
				if (!digitEl) return;
				digitEl.classList.remove('is-ticking');
				void digitEl.offsetWidth;
				digitEl.classList.add('is-ticking');
			}

			function initCountdownEl(el) {
				if (!el || el.dataset.aweaBound === '1') return;
				el.dataset.aweaBound = '1';

				var cells = el.querySelectorAll('.awea-time-cell');
				cells.forEach(function(cell, idx) {
					cell.style.setProperty('--awea-cd-index', String(idx));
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

					cells.forEach(function(cell) {
						var rect = cell.getBoundingClientRect();
						if (rect.top < window.innerHeight * 0.96 && rect.bottom > 0) {
							cell.classList.add('is-visible');
						} else {
							io.observe(cell);
						}
					});
				} else {
					cells.forEach(function(cell) { cell.classList.add('is-visible'); });
				}

				var mode        = el.getAttribute('data-mode') || 'fixed';
				var egSeconds   = parseInt(el.getAttribute('data-eg-seconds'), 10) || 0;
				var widgetKey   = el.getAttribute('data-widget-key') || el.id;
				var targetTs    = parseInt(el.getAttribute('data-target'), 10) || 0;
				var serverTs    = parseInt(el.getAttribute('data-server'), 10) || Math.floor(Date.now() / 1000);
				var usePad      = el.getAttribute('data-pad') === '1';
				var expireType  = el.getAttribute('data-expire') || 'none';
				var redirectUrl = el.getAttribute('data-redirect') || '';
				var clockOffset = serverTs - Math.floor(Date.now() / 1000);

				if (mode === 'evergreen' && egSeconds > 0) {
					var storageKey = 'awea_cd_eg_' + widgetKey + '_' + egSeconds;
					var nowClient = Math.floor(Date.now() / 1000);
					var saved = 0;
					try {
						saved = parseInt(localStorage.getItem(storageKey), 10) || 0;
					} catch (e) {}
					if (saved > nowClient) {
						targetTs = saved;
					} else {
						targetTs = nowClient + egSeconds;
						try {
							localStorage.setItem(storageKey, String(targetTs));
						} catch (e) {}
					}
					clockOffset = 0;
				}

				var timerRow   = el.querySelector('.awea-timer-row');
				var expiredBox = el.querySelector('.awea-countdown-expired');
				var daysEl     = el.querySelector('.awea-val-days');
				var hoursEl    = el.querySelector('.awea-val-hours');
				var minsEl     = el.querySelector('.awea-val-minutes');
				var secsEl     = el.querySelector('.awea-val-seconds');
				var isFirstRun = true;

				function formatNum(n) {
					return (usePad && n < 10) ? '0' + n : String(n);
				}

				function setDigitIfChanged(node, nextVal) {
					if (!node) return;
					if (node.textContent !== nextVal) {
						node.textContent = nextVal;
						if (!isFirstRun) {
							pulseTick(node);
						}
					}
				}

				function handleExpiry() {
					if (expireType === 'message') {
						if (timerRow) timerRow.classList.add('awea-is-hidden');
						if (expiredBox) expiredBox.classList.add('awea-is-visible');
					} else if (expireType === 'hide') {
						if (timerRow) timerRow.classList.add('awea-is-hidden');
					} else if (expireType === 'redirect' && redirectUrl) {
						var isEditor = document.body.classList.contains('elementor-editor-active');
						if (!isEditor && /^https?:\/\//i.test(redirectUrl)) {
							window.location.assign(redirectUrl);
						}
					}
				}

				function update() {
					var nowTs = Math.floor(Date.now() / 1000) + clockOffset;
					var diff  = Math.max(0, targetTs - nowTs);

					var d = Math.floor(diff / 86400);
					var h = Math.floor((diff % 86400) / 3600);
					var m = Math.floor((diff % 3600) / 60);
					var s = Math.floor(diff % 60);

					setDigitIfChanged(daysEl, formatNum(d));
					setDigitIfChanged(hoursEl, formatNum(h));
					setDigitIfChanged(minsEl, formatNum(m));
					setDigitIfChanged(secsEl, formatNum(s));
					isFirstRun = false;

					if (diff <= 0) {
						clearInterval(interval);
						handleExpiry();
					}
				}

				var interval = setInterval(function() {
					if (!document.body.contains(el)) {
						clearInterval(interval);
						return;
					}
					update();
				}, 1000);

				update();
			}

			function initAll(scope) {
				var root = (scope && scope.querySelectorAll) ? scope : document;
				root.querySelectorAll('.awea-countdown-wrap').forEach(initCountdownEl);
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function() { initAll(document); });
			} else {
				initAll(document);
			}

			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/awea_countdown.default', function($scope) {
					initAll($scope && $scope[0] ? $scope[0] : document);
				});
			}
		})();
		</script>
		<?php
	}

	protected function render() {
		$settings     = $this->get_settings_for_display();
		$timer_type   = ! empty( $settings['awea_cd_timer_type'] ) ? $settings['awea_cd_timer_type'] : 'fixed';
		$due_date_raw = ! empty( $settings['awea_cd_due_date'] ) ? (string) $settings['awea_cd_due_date'] : '';
		$widget_key   = sanitize_html_class( (string) $this->get_id() );
		$unique_id    = sanitize_html_class( wp_unique_id( 'awea-cd-' ) );

		$site_timezone = wp_timezone();
		$current_time  = (int) wp_date( 'U' );

		if ( 'evergreen' === $timer_type ) {
			$eg_h        = max( 0, (int) ( $settings['awea_cd_eg_hours'] ?? 12 ) );
			$eg_m        = max( 0, (int) ( $settings['awea_cd_eg_minutes'] ?? 30 ) );
			$eg_duration = ( $eg_h * 3600 ) + ( $eg_m * 60 );
			$target_time = $current_time + $eg_duration;
		} else {
			$eg_duration = 0;
			$datetime    = '' !== trim( $due_date_raw ) ? date_create( $due_date_raw, $site_timezone ) : false;
			$target_time = $datetime ? $datetime->getTimestamp() : strtotime( '+1 month' );
		}

		$diff = max( 0, (int) $target_time - $current_time );

		$days    = (int) floor( $diff / 86400 );
		$hours   = (int) floor( ( $diff % 86400 ) / 3600 );
		$minutes = (int) floor( ( $diff % 3600 ) / 60 );
		$seconds = (int) floor( $diff % 60 );

		$leading_zero = 'yes' === ( $settings['awea_cd_leading_zero'] ?? 'yes' );
		$format       = $leading_zero ? '%02d' : '%d';

		$show_days    = 'yes' === ( $settings['awea_cd_show_days'] ?? 'no' );
		$show_hours   = 'yes' === ( $settings['awea_cd_show_hours'] ?? 'no' );
		$show_mins    = 'yes' === ( $settings['awea_cd_show_minutes'] ?? 'no' );
		$show_secs    = 'yes' === ( $settings['awea_cd_show_seconds'] ?? 'no' );
		$show_seps    = 'yes' === ( $settings['awea_cd_show_separators'] ?? 'no' );
		$sep_char     = ! empty( $settings['awea_cd_sep_char'] ) ? (string) $settings['awea_cd_sep_char'] : ':';
		$expire_type  = ! empty( $settings['awea_cd_expire_type'] ) ? $settings['awea_cd_expire_type'] : 'message';
		$raw_redirect = ! empty( $settings['awea_cd_expire_link']['url'] ) ? (string) $settings['awea_cd_expire_link']['url'] : '';
		$redirect_url = '' !== trim( $raw_redirect ) ? esc_url_raw( $raw_redirect, [ 'http', 'https' ] ) : '';

		$show_header = 'yes' === ( $settings['awea_cd_show_header'] ?? '' );
		$subtitle    = isset( $settings['awea_cd_subtitle'] ) ? (string) $settings['awea_cd_subtitle'] : '';
		$title       = isset( $settings['awea_cd_title'] ) ? (string) $settings['awea_cd_title'] : '';
		$show_btn    = 'yes' === ( $settings['awea_cd_show_btn'] ?? '' );
		$btn_text    = isset( $settings['awea_cd_btn_text'] ) ? (string) $settings['awea_cd_btn_text'] : '';
		$btn_link    = ! empty( $settings['awea_cd_btn_link']['url'] ) ? $settings['awea_cd_btn_link'] : [ 'url' => '#' ];
		$has_btn_ico = ! empty( $settings['awea_cd_btn_icon']['value'] );

		if ( $show_btn && '' !== trim( $btn_text ) ) {
			$this->add_link_attributes( 'awea_cd_cta', $btn_link );
		}

		$active_units = [];
		if ( $show_days ) {
			$active_units[] = 'days';
		}
		if ( $show_hours ) {
			$active_units[] = 'hours';
		}
		if ( $show_mins ) {
			$active_units[] = 'minutes';
		}
		if ( $show_secs ) {
			$active_units[] = 'seconds';
		}
		$last_unit = ! empty( $active_units ) ? end( $active_units ) : '';
		?>
		<div class="awea-countdown-wrap"
			 id="<?php echo esc_attr( $unique_id ); ?>"
			 data-widget-key="<?php echo esc_attr( $widget_key ); ?>"
			 data-mode="<?php echo esc_attr( $timer_type ); ?>"
			 data-eg-seconds="<?php echo esc_attr( (string) $eg_duration ); ?>"
			 data-target="<?php echo esc_attr( (string) $target_time ); ?>"
			 data-server="<?php echo esc_attr( (string) $current_time ); ?>"
			 data-pad="<?php echo $leading_zero ? '1' : '0'; ?>"
			 data-expire="<?php echo esc_attr( $expire_type ); ?>"
			 data-redirect="<?php echo esc_url( $redirect_url ); ?>">

			<?php if ( $show_header && ( '' !== trim( $subtitle ) || '' !== trim( $title ) ) ) : ?>
				<div class="awea-cd-header">
					<?php if ( '' !== trim( $subtitle ) ) : ?>
						<span class="awea-cd-sub"><?php echo esc_html( $subtitle ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== trim( $title ) ) : ?>
						<h3 class="awea-cd-title"><?php echo esc_html( $title ); ?></h3>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="awea-timer-row <?php echo ( $diff <= 0 && in_array( $expire_type, [ 'message', 'hide' ], true ) ) ? 'awea-is-hidden' : ''; ?>" role="timer">

				<?php if ( $show_days ) : ?>
					<div class="awea-time-cell awea-unit-days" style="--awea-cd-index: 0;">
						<span class="awea-cd-accent-bar" aria-hidden="true"></span>
						<span class="awea-digit awea-val-days"><?php echo esc_html( sprintf( $format, $days ) ); ?></span>
						<span class="awea-unit"><?php echo esc_html( (string) ( $settings['awea_cd_label_days'] ?? '' ) ); ?></span>
					</div>
					<?php if ( $show_seps && 'days' !== $last_unit ) : ?>
						<span class="awea-colon-sep" aria-hidden="true"><?php echo esc_html( $sep_char ); ?></span>
					<?php endif; ?>
				<?php endif; ?>

				<?php if ( $show_hours ) : ?>
					<div class="awea-time-cell awea-unit-hours" style="--awea-cd-index: 1;">
						<span class="awea-cd-accent-bar" aria-hidden="true"></span>
						<span class="awea-digit awea-val-hours"><?php echo esc_html( sprintf( $format, $hours ) ); ?></span>
						<span class="awea-unit"><?php echo esc_html( (string) ( $settings['awea_cd_label_hours'] ?? '' ) ); ?></span>
					</div>
					<?php if ( $show_seps && 'hours' !== $last_unit ) : ?>
						<span class="awea-colon-sep" aria-hidden="true"><?php echo esc_html( $sep_char ); ?></span>
					<?php endif; ?>
				<?php endif; ?>

				<?php if ( $show_mins ) : ?>
					<div class="awea-time-cell awea-unit-minutes" style="--awea-cd-index: 2;">
						<span class="awea-cd-accent-bar" aria-hidden="true"></span>
						<span class="awea-digit awea-val-minutes"><?php echo esc_html( sprintf( $format, $minutes ) ); ?></span>
						<span class="awea-unit"><?php echo esc_html( (string) ( $settings['awea_cd_label_minutes'] ?? '' ) ); ?></span>
					</div>
					<?php if ( $show_seps && 'minutes' !== $last_unit ) : ?>
						<span class="awea-colon-sep" aria-hidden="true"><?php echo esc_html( $sep_char ); ?></span>
					<?php endif; ?>
				<?php endif; ?>

				<?php if ( $show_secs ) : ?>
					<div class="awea-time-cell awea-unit-seconds" style="--awea-cd-index: 3;">
						<span class="awea-cd-accent-bar" aria-hidden="true"></span>
						<span class="awea-digit awea-val-seconds"><?php echo esc_html( sprintf( $format, $seconds ) ); ?></span>
						<span class="awea-unit"><?php echo esc_html( (string) ( $settings['awea_cd_label_seconds'] ?? '' ) ); ?></span>
					</div>
				<?php endif; ?>

			</div>

			<?php if ( 'message' === $expire_type ) : ?>
				<div class="awea-countdown-expired <?php echo ( $diff <= 0 ) ? 'awea-is-visible' : ''; ?>" aria-live="polite">
					<?php echo wp_kses_post( (string) ( $settings['awea_cd_expire_message'] ?? '' ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $show_btn && '' !== trim( $btn_text ) ) : ?>
				<div class="awea-cd-btn-wrap">
					<a class="awea-cd-btn" <?php $this->print_render_attribute_string( 'awea_cd_cta' ); ?>>
						<span><?php echo esc_html( $btn_text ); ?></span>
						<?php if ( $has_btn_ico ) : ?>
							<span class="awea-cd-btn-ico" aria-hidden="true">
								<?php Icons_Manager::render_icon( $settings['awea_cd_btn_icon'], [ 'aria-hidden' => 'true' ] ); ?>
							</span>
						<?php endif; ?>
					</a>
				</div>
			<?php endif; ?>

		</div>

		<?php
		$this->print_frontend_script();
	}
}