<?php
/**
 * Awesome Product Carousel Widget.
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
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Css_Filter;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Widget_Base;
use Elementor\Utils;

class Widget_Awesome_Product_Carousel extends Widget_Base {

	public function get_name() {
		return 'awesome-product-carousel';
	}

	public function get_title() {
		return esc_html__( 'Product Carousel', 'awesome-widgets-elementor' );
	}

	public function get_icon() {
		return 'eicon-carousel-loop';
	}

	public function get_categories() {
		return [ 'awesome-woo', 'awesome-widgets-elementor' ];
	}

	public function get_keywords() {
		return [ 'awea', 'woocommerce', 'product', 'carousel', 'slider', 'shop', 'store' ];
	}

	public function get_style_depends() {
		return [ 'awesome-product-carousel' ];
	}

	public function get_script_depends() {
		return [ 'awesome-product-carousel' ];
	}

	protected function register_controls() {

		/* ==========================================================================
		   CONTENT: 1. PRODUCT QUERY
		   ========================================================================== */
		$this->start_controls_section(
			'awea_prc_section_query',
			[
				'label' => esc_html__( 'Product Query', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_prc_post_count',
			[
				'label'   => esc_html__( 'Number of Products', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 8,
				'min'     => 1,
				'max'     => 50,
			]
		);

		$cat_options = [];
		if ( class_exists( 'WooCommerce' ) && taxonomy_exists( 'product_cat' ) ) {
			$categories = get_terms(
				[
					'taxonomy'   => 'product_cat',
					'hide_empty' => false,
				]
			);
			if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
				foreach ( $categories as $cat ) {
					$cat_options[ $cat->term_id ] = $cat->name;
				}
			}
		}

		$this->add_control(
			'awea_prc_product_categories',
			[
				'label'       => esc_html__( 'Filter by Categories', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'multiple'    => true,
				'options'     => $cat_options,
				'description' => esc_html__( 'Leave empty to show products from all categories.', 'awesome-widgets-elementor' ),
			]
		);

		$this->add_control(
			'awea_prc_orderby',
			[
				'label'   => esc_html__( 'Sort Products By', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => [
					'date'       => esc_html__( 'Publish Date', 'awesome-widgets-elementor' ),
					'title'      => esc_html__( 'Product Name', 'awesome-widgets-elementor' ),
					'price'      => esc_html__( 'Price', 'awesome-widgets-elementor' ),
					'popularity' => esc_html__( 'Best Selling', 'awesome-widgets-elementor' ),
					'rating'     => esc_html__( 'Top Rated', 'awesome-widgets-elementor' ),
					'rand'       => esc_html__( 'Random Order', 'awesome-widgets-elementor' ),
				],
			]
		);

		$this->add_control(
			'awea_prc_order',
			[
				'label'   => esc_html__( 'Sort Direction', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => [
					'DESC' => esc_html__( 'Descending (High / Newest)', 'awesome-widgets-elementor' ),
					'ASC'  => esc_html__( 'Ascending (Low / Oldest)', 'awesome-widgets-elementor' ),
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 2. CARD ELEMENTS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_prc_section_settings',
			[
				'label' => esc_html__( 'Card Elements', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_prc_show_sale_badge',
			[
				'label'        => esc_html__( 'Show Sale Tag', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'awea_prc_sale_text',
			[
				'label'     => esc_html__( 'Sale Tag Text', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Sale', 'awesome-widgets-elementor' ),
				'dynamic'   => [ 'active' => true ],
				'condition' => [ 'awea_prc_show_sale_badge' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_prc_show_category',
			[
				'label'        => esc_html__( 'Show Category Name', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'awea_prc_show_rating',
			[
				'label'        => esc_html__( 'Show Star Rating', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'awea_prc_show_button',
			[
				'label'        => esc_html__( 'Show Add to Cart Button', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'awea_prc_title_tag',
			[
				'label'     => esc_html__( 'Product Heading Tag', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => [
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
				'separator' => 'before',
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 3. CAROUSEL SETTINGS & MOTION
		   ========================================================================== */
		$this->start_controls_section(
			'awea_prc_section_slider',
			[
				'label' => esc_html__( 'Carousel Settings', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_prc_style_preset',
			[
				'label'        => esc_html__( 'Site Style Preset', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'custom',
				'description'  => esc_html__( 'Choose a curated style preset for any site or select Custom for manual control.', 'awesome-widgets-elementor' ),
				'options'      => [
					'custom'    => esc_html__( 'Custom (Manual Controls)', 'awesome-widgets-elementor' ),
					'saas'      => esc_html__( 'SaaS / Tech (Glow + Crisp Cards)', 'awesome-widgets-elementor' ),
					'agency'    => esc_html__( 'Creative Agency (Lift + Photo Zoom)', 'awesome-widgets-elementor' ),
					'corporate' => esc_html__( 'Corporate / Catalog (Calm & Clean)', 'awesome-widgets-elementor' ),
					'ecommerce' => esc_html__( 'E-Commerce / Store (Lift + Accent)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-prc-preset-',
			]
		);

		$this->add_control(
			'awea_prc_hover_motion',
			[
				'label'        => esc_html__( 'Card Hover Motion', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'lift',
				'condition'    => [ 'awea_prc_style_preset' => 'custom' ],
				'options'      => [
					'none'  => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'lift'  => esc_html__( 'Move Up', 'awesome-widgets-elementor' ),
					'scale' => esc_html__( 'Zoom In', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-prc-motion-',
			]
		);

		$this->add_control(
			'awea_prc_entrance_anim',
			[
				'label'        => esc_html__( 'Entrance Reveal', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'fade-up',
				'options'      => [
					'none'      => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'fade-up'   => esc_html__( 'Fade Up', 'awesome-widgets-elementor' ),
					'blur-fade' => esc_html__( 'Focus Blur Reveal', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-prc-enter-',
			]
		);

		$this->add_responsive_control(
			'awea_prc_slides_per_view',
			[
				'label'          => esc_html__( 'Slides to Show', 'awesome-widgets-elementor' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'separator'      => 'before',
				'options'        => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
				],
			]
		);

		$this->add_responsive_control(
			'awea_prc_slide_gap',
			[
				'label'      => esc_html__( 'Space Between Slides', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
			]
		);

		$this->add_control(
			'awea_prc_carousel_arrows',
			[
				'label'        => esc_html__( 'Show Navigation Arrows', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'awea_prc_carousel_dots',
			[
				'label'        => esc_html__( 'Show Pagination Dots', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'awea_prc_carousel_loop',
			[
				'label'        => esc_html__( 'Infinite Loop', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'awea_prc_carousel_autoplay',
			[
				'label'        => esc_html__( 'Autoplay Slides', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'awea_prc_carousel_pause',
			[
				'label'        => esc_html__( 'Pause on Hover', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'awea_prc_carousel_autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_prc_carousel_autoplay_speed',
			[
				'label'     => esc_html__( 'Autoplay Delay (ms)', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 5000,
				'min'       => 1000,
				'max'       => 15000,
				'step'      => 500,
				'condition' => [ 'awea_prc_carousel_autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_prc_carousel_transition_speed',
			[
				'label'   => esc_html__( 'Slide Speed (ms)', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 450,
				'min'     => 100,
				'max'     => 2000,
				'step'    => 50,
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 1. CARD BOX
		   ========================================================================== */
		$this->start_controls_section(
			'awea_prc_style_card',
			[
				'label' => esc_html__( 'Card Box', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_prc_card_padding',
			[
				'label'      => esc_html__( 'Inner Spacing', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem' ],
				'default'    => [
					'top'      => '24',
					'right'    => '24',
					'bottom'   => '24',
					'left'     => '24',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-product-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_prc_card_radius',
			[
				'label'      => esc_html__( 'Corner Roundness', 'awesome-widgets-elementor' ),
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
					'{{WRAPPER}} .awea-product-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_prc_card_tabs' );

		$this->start_controls_tab(
			'awea_prc_card_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_prc_card_bg_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-product-card',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'           => 'awea_prc_card_border',
				'selector'       => '{{WRAPPER}} .awea-product-card',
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
				'name'     => 'awea_prc_card_shadow',
				'selector' => '{{WRAPPER}} .awea-product-card',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_prc_card_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_prc_card_bg_hover_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-product-card:hover',
			]
		);

		$this->add_control(
			'awea_prc_card_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-card:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_prc_card_shadow_hover',
				'selector' => '{{WRAPPER}} .awea-product-card:hover',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 2. PRODUCT PHOTO
		   ========================================================================== */
		$this->start_controls_section(
			'awea_prc_style_image',
			[
				'label' => esc_html__( 'Product Photo', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'    => 'awea_prc_image_size',
				'default' => 'woocommerce_thumbnail',
			]
		);

		$this->add_responsive_control(
			'awea_prc_image_aspect_ratio',
			[
				'label'     => esc_html__( 'Photo Shape Ratio', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '1/1',
				'options'   => [
					'1/1'  => '1:1 (Square)',
					'4/5'  => '4:5 (Portrait)',
					'3/4'  => '3:4 (Classic)',
					'16/9' => '16:9 (Widescreen)',
				],
				'selectors' => [
					'{{WRAPPER}} .awea-product-img-wrap' => 'aspect-ratio: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_prc_image_radius',
			[
				'label'      => esc_html__( 'Corner Roundness', 'awesome-widgets-elementor' ),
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
					'{{WRAPPER}} .awea-product-img-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'awea_prc_img_filter',
				'label'    => esc_html__( 'Photo Filters', 'awesome-widgets-elementor' ),
				'selector' => '{{WRAPPER}} .awea-product-img',
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 3. SALE TAG
		   ========================================================================== */
		$this->start_controls_section(
			'awea_prc_style_badge',
			[
				'label'     => esc_html__( 'Sale Tag', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'awea_prc_show_sale_badge' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_prc_sale_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-product-sale-badge' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_prc_sale_bg',
			[
				'label'     => esc_html__( 'Background Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-sale-badge' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_prc_sale_typo',
				'selector' => '{{WRAPPER}} .awea-product-sale-badge',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 4. TEXT & PRICE
		   ========================================================================== */
		$this->start_controls_section(
			'awea_prc_style_text',
			[
				'label' => esc_html__( 'Text & Price', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_prc_cat_color',
			[
				'label'     => esc_html__( 'Category Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'condition' => [ 'awea_prc_show_category' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .awea-prc-cat' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'awea_prc_cat_typo',
				'label'     => esc_html__( 'Category Font', 'awesome-widgets-elementor' ),
				'selector'  => '{{WRAPPER}} .awea-prc-cat',
				'global'    => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
				'condition' => [ 'awea_prc_show_category' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_prc_title_color',
			[
				'label'     => esc_html__( 'Product Name Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .awea-product-title a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_prc_title_hover',
			[
				'label'     => esc_html__( 'Product Name Hover', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-card:hover .awea-product-title a, {{WRAPPER}} .awea-product-title a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_prc_title_typo',
				'label'    => esc_html__( 'Product Name Font', 'awesome-widgets-elementor' ),
				'selector' => '{{WRAPPER}} .awea-product-title a',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'awea_prc_title_shadow',
				'selector' => '{{WRAPPER}} .awea-product-title',
			]
		);

		$this->add_control(
			'awea_prc_price_color',
			[
				'label'     => esc_html__( 'Price Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .awea-product-price, {{WRAPPER}} .awea-product-price ins' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_prc_price_typo',
				'label'    => esc_html__( 'Price Font', 'awesome-widgets-elementor' ),
				'selector' => '{{WRAPPER}} .awea-product-price',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_control(
			'awea_prc_star_color',
			[
				'label'     => esc_html__( 'Star Rating Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#f59e0b',
				'separator' => 'before',
				'condition' => [ 'awea_prc_show_rating' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .awea-prc-rating .star-rating span::before' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 5. ACTION BUTTON
		   ========================================================================== */
		$this->start_controls_section(
			'awea_prc_style_button',
			[
				'label'     => esc_html__( 'Action Button', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'awea_prc_show_button' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_prc_btn_typo',
				'selector' => '{{WRAPPER}} .awea-product-cart-btn',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_ACCENT ],
			]
		);

		$this->start_controls_tabs( 'awea_prc_btn_state_tabs' );

		$this->start_controls_tab(
			'awea_prc_btn_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_prc_btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-product-cart-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_prc_btn_bg_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-product-cart-btn',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_prc_btn_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_prc_btn_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-product-card:hover .awea-product-cart-btn, {{WRAPPER}} .awea-product-cart-btn:focus-visible' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_prc_btn_bg_hover_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-product-card:hover .awea-product-cart-btn, {{WRAPPER}} .awea-product-cart-btn:focus-visible',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'awea_prc_btn_padding',
			[
				'label'      => esc_html__( 'Inner Spacing', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem' ],
				'default'    => [
					'top'      => '12',
					'right'    => '24',
					'bottom'   => '12',
					'left'     => '24',
					'unit'     => 'px',
					'isLinked' => false,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-product-cart-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator'  => 'before',
			]
		);

		$this->add_responsive_control(
			'awea_prc_btn_radius',
			[
				'label'      => esc_html__( 'Corner Roundness', 'awesome-widgets-elementor' ),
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
					'{{WRAPPER}} .awea-product-cart-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 6. ARROWS & DOTS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_prc_section_style_arrows',
			[
				'label' => esc_html__( 'Arrows & Dots', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_prc_arrow_size',
			[
				'label'      => esc_html__( 'Arrow Button Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 32, 'max' => 64 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 42 ],
				'condition'  => [ 'awea_prc_carousel_arrows' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .awea-product-carousel-wrap .awea-carousel-arrow-border' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_prc_arrow_color',
			[
				'label'     => esc_html__( 'Arrow Icon Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'condition' => [ 'awea_prc_carousel_arrows' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-carousel-wrap .awea-carousel-arrow-border i' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_prc_arrow_bg',
			[
				'label'     => esc_html__( 'Arrow Background', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => [ 'awea_prc_carousel_arrows' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-carousel-wrap .awea-carousel-arrow-border' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'awea_prc_arrow_border',
				'selector'  => '{{WRAPPER}} .awea-product-carousel-wrap .awea-carousel-arrow-border',
				'condition' => [ 'awea_prc_carousel_arrows' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_prc_dots_color',
			[
				'label'     => esc_html__( 'Dot Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'condition' => [ 'awea_prc_carousel_dots' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-carousel .owl-dots button.owl-dot' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_prc_dots_active_color',
			[
				'label'     => esc_html__( 'Active Dot Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'condition' => [ 'awea_prc_carousel_dots' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-carousel .owl-dots button.owl-dot.active' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Output lightweight OwlCarousel & cart sync script once per page when no external handle is enqueued.
	 */
	protected function print_frontend_script() {
		static $printed = false;
		if ( $printed || wp_script_is( 'awesome-product-carousel', 'enqueued' ) ) {
			return;
		}
		$printed = true;
		?>
		<script id="awea-prc-inline-controller">
		(function() {
			function bindProductCarouselInScope(scopeEl) {
				if (!window.jQuery || !scopeEl) return;
				var $ = window.jQuery;
				var $carousel = $(scopeEl).find('.awea-product-carousel');
				if (!$carousel.length || typeof $carousel.owlCarousel !== 'function') return;

				$carousel.each(function() {
					var $el = $(this);
					if ($el.data('aweaPrcBound') === '1') return;
					$el.data('aweaPrcBound', '1');

					var itemsDesktop = parseInt($el.data('items-desktop'), 10) || 3;
					var itemsTablet  = parseInt($el.data('items-tablet'), 10) || 2;
					var itemsMobile  = parseInt($el.data('items-mobile'), 10) || 1;
					var gapDesktop   = parseInt($el.data('gap-desktop'), 10) || 24;
					var gapTablet    = parseInt($el.data('gap-tablet'), 10) || 20;
					var gapMobile    = parseInt($el.data('gap-mobile'), 10) || 16;
					var isRtl        = document.dir === 'rtl' || document.documentElement.dir === 'rtl';

					function equalizeHeights() {
						setTimeout(function() {
							var maxHeight = 0;
							var cards = $el.find('.awea-product-card');
							cards.css('height', 'auto');
							cards.each(function() {
								var h = $(this).outerHeight();
								if (h > maxHeight) maxHeight = h;
							});
							if (maxHeight > 0) cards.css('height', maxHeight + 'px');
						}, 100);
					}

					$el.owlCarousel({
						rtl: isRtl,
						nav: $el.data('arrows') === 'yes',
						dots: $el.data('dots') === 'yes',
						loop: $el.data('loop') === 'yes',
						autoplay: $el.data('autoplay') === 'yes',
						autoplayTimeout: parseInt($el.data('timeout'), 10) || 5000,
						smartSpeed: parseInt($el.data('speed'), 10) || 450,
						autoplayHoverPause: $el.data('pause') === 'yes',
						navText: [
							'<div class="awea-carousel-arrow-border" aria-label="Previous"><i class="fas fa-chevron-left" aria-hidden="true"></i></div>',
							'<div class="awea-carousel-arrow-border" aria-label="Next"><i class="fas fa-chevron-right" aria-hidden="true"></i></div>'
						],
						responsive: {
							0: { items: itemsMobile, margin: gapMobile },
							768: { items: itemsTablet, margin: gapTablet },
							1025: { items: itemsDesktop, margin: gapDesktop }
						},
						onInitialized: equalizeHeights,
						onResized: equalizeHeights,
						onRefreshed: equalizeHeights
					});
				});
			}

			function initAll(scope) {
				bindProductCarouselInScope(scope || document);
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function() { initAll(document); });
			} else {
				initAll(document);
			}

			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/awesome-product-carousel.default', function($scope) {
					initAll($scope && $scope[0] ? $scope[0] : document);
				});
			}

			if (window.jQuery) {
				window.jQuery(window).on('elementor/frontend/init', function() {
					if (window.elementorFrontend && window.elementorFrontend.hooks) {
						window.elementorFrontend.hooks.addAction('frontend/element_ready/awesome-product-carousel.default', function($scope) {
							initAll($scope && $scope[0] ? $scope[0] : document);
						});
					}
				});

				if (!window.__aweaProdCarouselCartBound) {
					window.__aweaProdCarouselCartBound = true;
					window.jQuery(function($) {
						$(document.body).on('added_to_cart', function(event, fragments, cart_hash, $button) {
							if ($button && $button.length) {
								$button.closest('.awea-product-card').addClass('product-in-cart');
							}
						});
					});
				}
			}
		})();
		</script>
		<?php
	}

	protected function render() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			echo '<div class="awea-notice-error"><p>' . esc_html__( 'WooCommerce must be installed and active to use the Product Carousel widget.', 'awesome-widgets-elementor' ) . '</p></div>';
			return;
		}

		$settings     = $this->get_settings_for_display();
		$num_products = ! empty( $settings['awea_prc_post_count'] ) ? absint( $settings['awea_prc_post_count'] ) : 8;
		$order        = ! empty( $settings['awea_prc_order'] ) ? $settings['awea_prc_order'] : 'DESC';
		$orderby      = ! empty( $settings['awea_prc_orderby'] ) ? $settings['awea_prc_orderby'] : 'date';
		$categories   = ! empty( $settings['awea_prc_product_categories'] ) && is_array( $settings['awea_prc_product_categories'] ) ? $settings['awea_prc_product_categories'] : [];
		$show_sale    = ( 'yes' === ( $settings['awea_prc_show_sale_badge'] ?? 'yes' ) );
		$sale_text    = ! empty( $settings['awea_prc_sale_text'] ) ? (string) $settings['awea_prc_sale_text'] : esc_html__( 'Sale', 'awesome-widgets-elementor' );
		$show_cat     = ( 'yes' === ( $settings['awea_prc_show_category'] ?? 'yes' ) );
		$show_rating  = ( 'yes' === ( $settings['awea_prc_show_rating'] ?? 'no' ) );
		$show_btn     = ( 'yes' === ( $settings['awea_prc_show_button'] ?? 'yes' ) );
		$title_tag    = Utils::validate_html_tag( ! empty( $settings['awea_prc_title_tag'] ) ? $settings['awea_prc_title_tag'] : 'h3' );
		$thumb_size   = ! empty( $settings['awea_prc_image_size_size'] ) ? $settings['awea_prc_image_size_size'] : 'woocommerce_thumbnail';

		$items_desktop = ! empty( $settings['awea_prc_slides_per_view'] ) ? (int) $settings['awea_prc_slides_per_view'] : 3;
		$items_tablet  = ! empty( $settings['awea_prc_slides_per_view_tablet'] ) ? (int) $settings['awea_prc_slides_per_view_tablet'] : 2;
		$items_mobile  = ! empty( $settings['awea_prc_slides_per_view_mobile'] ) ? (int) $settings['awea_prc_slides_per_view_mobile'] : 1;

		$gap_desktop = isset( $settings['awea_prc_slide_gap']['size'] ) ? (int) $settings['awea_prc_slide_gap']['size'] : 24;
		$gap_tablet  = isset( $settings['awea_prc_slide_gap_tablet']['size'] ) ? (int) $settings['awea_prc_slide_gap_tablet']['size'] : 20;
		$gap_mobile  = isset( $settings['awea_prc_slide_gap_mobile']['size'] ) ? (int) $settings['awea_prc_slide_gap_mobile']['size'] : 16;

		$arrows     = ( 'yes' === ( $settings['awea_prc_carousel_arrows'] ?? 'no' ) ) ? 'yes' : 'no';
		$dots       = ( 'yes' === ( $settings['awea_prc_carousel_dots'] ?? 'no' ) ) ? 'yes' : 'no';
		$loop       = ( 'yes' === ( $settings['awea_prc_carousel_loop'] ?? 'no' ) ) ? 'yes' : 'no';
		$autoplay   = ( 'yes' === ( $settings['awea_prc_carousel_autoplay'] ?? 'no' ) ) ? 'yes' : 'no';
		$pause      = ( 'yes' === ( $settings['awea_prc_carousel_pause'] ?? 'no' ) ) ? 'yes' : 'no';
		$auto_speed = ! empty( $settings['awea_prc_carousel_autoplay_speed'] ) ? absint( $settings['awea_prc_carousel_autoplay_speed'] ) : 5000;
		$anim_speed = ! empty( $settings['awea_prc_carousel_transition_speed'] ) ? absint( $settings['awea_prc_carousel_transition_speed'] ) : 450;
		$unique_id  = sanitize_html_class( wp_unique_id( 'awea-prc-' ) );

		$args = [
			'posts_per_page'      => $num_products,
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'order'               => $order,
			'ignore_sticky_posts' => 1,
			'no_found_rows'       => true,
		];

		if ( 'price' === $orderby ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$args['meta_key'] = '_price';
			$args['orderby']  = 'meta_value_num';
		} elseif ( 'popularity' === $orderby ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$args['meta_key'] = 'total_sales';
			$args['orderby']  = 'meta_value_num';
		} elseif ( 'rating' === $orderby ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$args['meta_key'] = '_wc_average_rating';
			$args['orderby']  = 'meta_value_num';
		} else {
			$args['orderby'] = $orderby;
		}

		if ( ! empty( $categories ) ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			$args['tax_query'] = [
				[
					'taxonomy' => 'product_cat',
					'field'    => 'term_id',
					'terms'    => array_map( 'absint', $categories ),
				],
			];
		}

		$query = new \WP_Query( $args );

		if ( ! $query->have_posts() ) {
			return;
		}

		$cart_product_ids = [];
		if ( function_exists( 'WC' ) && WC()->cart ) {
			foreach ( WC()->cart->get_cart() as $cart_item ) {
				if ( isset( $cart_item['product_id'] ) ) {
					$cart_product_ids[ (int) $cart_item['product_id'] ] = true;
				}
			}
		}
		?>
		<div class="awea-product-carousel-wrap">
			<div class="awea-product-carousel owl-carousel"
				 id="<?php echo esc_attr( $unique_id ); ?>"
				 data-items-desktop="<?php echo esc_attr( (string) $items_desktop ); ?>"
				 data-items-tablet="<?php echo esc_attr( (string) $items_tablet ); ?>"
				 data-items-mobile="<?php echo esc_attr( (string) $items_mobile ); ?>"
				 data-gap-desktop="<?php echo esc_attr( (string) $gap_desktop ); ?>"
				 data-gap-tablet="<?php echo esc_attr( (string) $gap_tablet ); ?>"
				 data-gap-mobile="<?php echo esc_attr( (string) $gap_mobile ); ?>"
				 data-arrows="<?php echo esc_attr( $arrows ); ?>"
				 data-dots="<?php echo esc_attr( $dots ); ?>"
				 data-loop="<?php echo esc_attr( $loop ); ?>"
				 data-autoplay="<?php echo esc_attr( $autoplay ); ?>"
				 data-pause="<?php echo esc_attr( $pause ); ?>"
				 data-speed="<?php echo esc_attr( (string) $anim_speed ); ?>"
				 data-timeout="<?php echo esc_attr( (string) $auto_speed ); ?>">

				<?php
				while ( $query->have_posts() ) :
					$query->the_post();
					$product_id = get_the_ID();
					$product    = wc_get_product( $product_id );
					if ( ! $product ) {
						continue;
					}
					$is_on_sale   = $product->is_on_sale();
					$in_cart      = isset( $cart_product_ids[ $product_id ] );
					$supports_ajx = $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock();
					$btn_classes  = [ 'awea-product-cart-btn', 'awea-add-to-cart-btn', 'product_type_' . sanitize_html_class( $product->get_type() ) ];
					if ( $supports_ajx ) {
						$btn_classes[] = 'ajax_add_to_cart';
						$btn_classes[] = 'add_to_cart_button';
					}

					$card_classes = [ 'awea-product-card' ];
					if ( $in_cart ) {
						$card_classes[] = 'product-in-cart';
					}

					$thumb_id = has_post_thumbnail() ? (int) get_post_thumbnail_id( $product_id ) : 0;
					$img_alt  = $thumb_id ? (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) : '';
					$img_alt  = '' !== trim( $img_alt ) ? $img_alt : get_the_title();
					?>
					<div class="awea-product-slide">
						<article class="<?php echo esc_attr( implode( ' ', $card_classes ) ); ?>">

							<div class="awea-product-img-wrap">
								<?php if ( $show_sale && $is_on_sale ) : ?>
									<span class="awea-product-sale-badge"><?php echo esc_html( $sale_text ); ?></span>
								<?php endif; ?>

								<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="awea-product-img-link" aria-label="<?php the_title_attribute(); ?>">
									<?php if ( $thumb_id ) : ?>
										<?php echo wp_get_attachment_image( $thumb_id, $thumb_size, false, [ 'class' => 'awea-product-img', 'alt' => $img_alt, 'loading' => 'lazy' ] ); ?>
									<?php else : ?>
										<img src="<?php echo esc_url( Utils::get_placeholder_image_src() ); ?>" class="awea-product-img" alt="<?php echo esc_attr( $img_alt ); ?>" loading="lazy" />
									<?php endif; ?>
								</a>
							</div>

							<div class="awea-product-body">
								<?php if ( $show_cat ) :
									$cat_text = wp_strip_all_tags( (string) wc_get_product_category_list( $product_id, ', ', '', '' ) );
									if ( '' !== trim( $cat_text ) ) :
										?>
										<p class="awea-prc-cat"><?php echo esc_html( $cat_text ); ?></p>
										<?php
									endif;
								endif; ?>

								<<?php Utils::print_validated_html_tag( $title_tag ); ?> class="awea-product-title">
									<a href="<?php echo esc_url( get_the_permalink() ); ?>"><?php the_title(); ?></a>
								</<?php Utils::print_validated_html_tag( $title_tag ); ?>>

								<?php if ( $show_rating && wc_review_ratings_enabled() && $product->get_average_rating() > 0 ) : ?>
									<div class="awea-prc-rating">
										<?php echo wc_get_rating_html( $product->get_average_rating(), $product->get_rating_count() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</div>
								<?php endif; ?>

								<div class="awea-product-price">
									<?php echo $product->get_price_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
							</div>

							<?php if ( $show_btn ) : ?>
								<div class="awea-product-footer">
									<a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#' ); ?>"
									   class="awea-product-cart-btn awea-view-cart-btn"
									   aria-label="<?php esc_attr_e( 'View Cart', 'awesome-widgets-elementor' ); ?>">
										<i class="fas fa-check" aria-hidden="true"></i>
										<span><?php esc_html_e( 'View Cart', 'awesome-widgets-elementor' ); ?></span>
									</a>

									<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
									   class="<?php echo esc_attr( implode( ' ', $btn_classes ) ); ?>"
									   data-product_id="<?php echo esc_attr( (string) $product_id ); ?>"
									   data-product_sku="<?php echo esc_attr( (string) $product->get_sku() ); ?>"
									   data-quantity="1"
									   aria-label="<?php esc_attr_e( 'Add to Cart', 'awesome-widgets-elementor' ); ?>"
									   rel="nofollow">
										<i class="fas fa-shopping-bag" aria-hidden="true"></i>
										<span><?php echo esc_html( (string) $product->add_to_cart_text() ); ?></span>
									</a>
								</div>
							<?php endif; ?>

						</article>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
				?>

			</div>
		</div>

		<?php
		$this->print_frontend_script();
	}
}