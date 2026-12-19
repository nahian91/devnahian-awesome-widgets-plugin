<?php
/**
 * Awesome Product List Widget.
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
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Widget_Base;
use Elementor\Utils;

class Widget_Awesome_Product_List extends Widget_Base {

	public function get_name() {
		return 'awesome-product-list';
	}

	public function get_title() {
		return esc_html__( 'Product List', 'awesome-widgets-elementor' );
	}

	public function get_icon() {
		return 'eicon-price-list';
	}

	public function get_categories() {
		return [ 'awesome-woo', 'awesome-widgets-elementor' ];
	}

	public function get_keywords() {
		return [ 'awea', 'woocommerce', 'product list', 'vertical list', 'catalog', 'store', 'shop' ];
	}

	public function get_style_depends() {
		return [ 'awesome-product-list' ];
	}

	public function get_script_depends() {
		return [ 'awesome-product-list' ];
	}

	protected function register_controls() {

		/* ==========================================================================
		   CONTENT: 1. PRODUCT QUERY
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pl_section_query',
			[
				'label' => esc_html__( 'Product Query', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_pl_product_count',
			[
				'label'   => esc_html__( 'Number of Products', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 5,
				'min'     => 1,
				'max'     => 50,
			]
		);

		$cat_options = [];
		if ( taxonomy_exists( 'product_cat' ) ) {
			$prod_cats = get_terms(
				[
					'taxonomy'   => 'product_cat',
					'hide_empty' => false,
				]
			);
			if ( ! empty( $prod_cats ) && ! is_wp_error( $prod_cats ) ) {
				foreach ( $prod_cats as $cat ) {
					$cat_options[ $cat->term_id ] = $cat->name;
				}
			}
		}

		$this->add_control(
			'awea_pl_product_cats',
			[
				'label'       => esc_html__( 'Filter by Categories', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'multiple'    => true,
				'options'     => $cat_options,
			]
		);

		$this->add_control(
			'awea_pl_product_orderby',
			[
				'label'   => esc_html__( 'Sort Products By', 'awesome-widgets-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'latest',
				'options' => [
					'latest'        => esc_html__( 'Newest Arrivals', 'awesome-widgets-elementor' ),
					'top_rated'     => esc_html__( 'Best Selling', 'awesome-widgets-elementor' ),
					'featured'      => esc_html__( 'Featured Products', 'awesome-widgets-elementor' ),
					'on_sale'       => esc_html__( 'On Sale Only', 'awesome-widgets-elementor' ),
					'price_low'     => esc_html__( 'Price: Low to High', 'awesome-widgets-elementor' ),
					'price_high'    => esc_html__( 'Price: High to Low', 'awesome-widgets-elementor' ),
					'most_reviewed' => esc_html__( 'Most Reviewed', 'awesome-widgets-elementor' ),
					'random'        => esc_html__( 'Random Order', 'awesome-widgets-elementor' ),
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   CONTENT: 2. LIST ELEMENTS, PRESETS & MOTION
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pl_section_elements',
			[
				'label' => esc_html__( 'List Elements', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'awea_pl_style_preset',
			[
				'label'        => esc_html__( 'Site Style Preset', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'custom',
				'description'  => esc_html__( 'Choose a curated style preset for any site or select Custom for manual control.', 'awesome-widgets-elementor' ),
				'options'      => [
					'custom'    => esc_html__( 'Custom (Manual Controls)', 'awesome-widgets-elementor' ),
					'saas'      => esc_html__( 'SaaS / Tech (Glow + Crisp Rows)', 'awesome-widgets-elementor' ),
					'agency'    => esc_html__( 'Creative Agency (Glide + Photo Zoom)', 'awesome-widgets-elementor' ),
					'corporate' => esc_html__( 'Corporate / Catalog (Calm & Clean)', 'awesome-widgets-elementor' ),
					'ecommerce' => esc_html__( 'E-Commerce / Store (Glide + Accent)', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-pl-preset-',
			]
		);

		$this->add_control(
			'awea_pl_hover_motion',
			[
				'label'        => esc_html__( 'Row Hover Motion', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'glide',
				'condition'    => [ 'awea_pl_style_preset' => 'custom' ],
				'options'      => [
					'none'  => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'glide' => esc_html__( 'Subtle Glide', 'awesome-widgets-elementor' ),
					'lift'  => esc_html__( 'Soft Lift', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-pl-motion-',
			]
		);

		$this->add_control(
			'awea_pl_entrance_anim',
			[
				'label'        => esc_html__( 'Scroll Entrance', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'fade-up',
				'options'      => [
					'none'      => esc_html__( 'None', 'awesome-widgets-elementor' ),
					'fade-up'   => esc_html__( 'Staggered Fade Up', 'awesome-widgets-elementor' ),
					'blur-fade' => esc_html__( 'Focus Blur Reveal', 'awesome-widgets-elementor' ),
				],
				'prefix_class' => 'awea-pl-enter-',
			]
		);

		$this->add_control(
			'awea_pl_section_title',
			[
				'label'       => esc_html__( 'List Heading', 'awesome-widgets-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Featured Products', 'awesome-widgets-elementor' ),
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'separator'   => 'before',
			]
		);

		$this->add_control(
			'awea_pl_title_tag',
			[
				'label'   => esc_html__( 'List Heading Tag', 'awesome-widgets-elementor' ),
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

		$this->add_responsive_control(
			'awea_pl_columns',
			[
				'label'          => esc_html__( 'Columns', 'awesome-widgets-elementor' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '1',
				'tablet_default' => '1',
				'mobile_default' => '1',
				'options'        => [
					'1' => '1',
					'2' => '2',
				],
				'prefix_class'   => 'awea-pl-cols%s-',
				'selectors'      => [
					'{{WRAPPER}} .awea-product-list-items' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				],
			]
		);

		$this->add_control(
			'awea_pl_show_sale_badge',
			[
				'label'        => esc_html__( 'Show Sale Tag', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'awea_pl_sale_text',
			[
				'label'     => esc_html__( 'Sale Tag Text', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Sale', 'awesome-widgets-elementor' ),
				'dynamic'   => [ 'active' => true ],
				'condition' => [ 'awea_pl_show_sale_badge' => 'yes' ],
			]
		);

		$this->add_control(
			'awea_pl_show_rating',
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
			'awea_pl_show_action_button',
			[
				'label'        => esc_html__( 'Show Add to Cart Button', 'awesome-widgets-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'awesome-widgets-elementor' ),
				'label_off'    => esc_html__( 'No', 'awesome-widgets-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 1. BOX & ROWS
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pl_style_card',
			[
				'label' => esc_html__( 'Box & Rows', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'awea_pl_col_gap',
			[
				'label'      => esc_html__( 'Space Between Columns', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 12, 'max' => 64 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 28 ],
				'condition'  => [ 'awea_pl_columns!' => '1' ],
				'selectors'  => [
					'{{WRAPPER}} .awea-product-list-items' => 'column-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_pl_row_gap',
			[
				'label'      => esc_html__( 'Space Between Rows', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 48 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 16 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-product-list-items' => 'row-gap: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .awea-product-list-row'   => 'padding-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'awea_pl_row_divider_color',
			[
				'label'     => esc_html__( 'Row Divider Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-product-list-row' => 'border-bottom-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_pl_container_padding',
			[
				'label'      => esc_html__( 'Inner Spacing', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem' ],
				'default'    => [
					'top'      => '32',
					'right'    => '32',
					'bottom'   => '32',
					'left'     => '32',
					'unit'     => 'px',
					'isLinked' => true,
				],
				'selectors'  => [
					'{{WRAPPER}} .awea-product-list-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_pl_container_radius',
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
					'{{WRAPPER}} .awea-product-list-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'awea_pl_card_tabs' );

		$this->start_controls_tab(
			'awea_pl_card_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_pl_container_bg_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-product-list-wrap',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'           => 'awea_pl_container_border',
				'selector'       => '{{WRAPPER}} .awea-product-list-wrap',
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
				'name'     => 'awea_pl_container_shadow',
				'selector' => '{{WRAPPER}} .awea-product-list-wrap',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_pl_card_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'awea_pl_container_bg_hover_group',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .awea-product-list-wrap:hover',
			]
		);

		$this->add_control(
			'awea_pl_container_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-list-wrap:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'awea_pl_container_shadow_hover',
				'selector' => '{{WRAPPER}} .awea-product-list-wrap:hover',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 2. PRODUCT PHOTO
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pl_style_image',
			[
				'label' => esc_html__( 'Product Photo', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'    => 'awea_pl_image_size',
				'default' => 'woocommerce_thumbnail',
			]
		);

		$this->add_responsive_control(
			'awea_pl_thumb_size',
			[
				'label'      => esc_html__( 'Photo Size', 'awesome-widgets-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 50, 'max' => 160 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 84 ],
				'selectors'  => [
					'{{WRAPPER}} .awea-product-list-thumb' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'awea_pl_thumb_radius',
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
					'{{WRAPPER}} .awea-product-list-thumb' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 3. TEXT & PRICE
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pl_style_text',
			[
				'label' => esc_html__( 'Text & Price', 'awesome-widgets-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'awea_pl_heading_sec_title',
			[
				'label' => esc_html__( 'List Heading', 'awesome-widgets-elementor' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'awea_pl_sec_title_color',
			[
				'label'     => esc_html__( 'Heading Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-list-header' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_pl_sec_title_typo',
				'selector' => '{{WRAPPER}} .awea-product-list-header',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name'     => 'awea_pl_sec_title_shadow',
				'selector' => '{{WRAPPER}} .awea-product-list-header',
			]
		);

		$this->add_control(
			'awea_pl_heading_item_title',
			[
				'label'     => esc_html__( 'Product Name', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->start_controls_tabs( 'awea_pl_title_tabs' );

		$this->start_controls_tab(
			'awea_pl_title_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_pl_title_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-list-title a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_pl_title_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_pl_title_hover_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-list-row:hover .awea-product-list-title a, {{WRAPPER}} .awea-product-list-title a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_pl_title_typo',
				'selector' => '{{WRAPPER}} .awea-product-list-title a',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
			]
		);

		$this->add_control(
			'awea_pl_heading_item_price',
			[
				'label'     => esc_html__( 'Price', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'awea_pl_price_color',
			[
				'label'     => esc_html__( 'Price Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-list-price, {{WRAPPER}} .awea-product-list-price ins' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_pl_price_typo',
				'selector' => '{{WRAPPER}} .awea-product-list-price',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_SECONDARY ],
			]
		);

		$this->add_control(
			'awea_pl_star_color',
			[
				'label'     => esc_html__( 'Star Rating Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#f59e0b',
				'separator' => 'before',
				'condition' => [ 'awea_pl_show_rating' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-list-rating .star-rating span::before' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* ==========================================================================
		   STYLE: 4. ACTION BUTTON
		   ========================================================================== */
		$this->start_controls_section(
			'awea_pl_style_button',
			[
				'label'     => esc_html__( 'Action Button', 'awesome-widgets-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'awea_pl_show_action_button' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'awea_pl_btn_typo',
				'selector' => '{{WRAPPER}} .awea-product-list-wrap .awea-product-grid-btn',
				'global'   => [ 'default' => Global_Typography::TYPOGRAPHY_ACCENT ],
			]
		);

		$this->start_controls_tabs( 'awea_pl_btn_tabs' );

		$this->start_controls_tab(
			'awea_pl_btn_normal',
			[ 'label' => esc_html__( 'Normal', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_pl_btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_PRIMARY ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-list-wrap .awea-product-grid-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_pl_btn_bg',
			[
				'label'     => esc_html__( 'Background Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-product-list-wrap .awea-product-grid-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'awea_pl_btn_hover',
			[ 'label' => esc_html__( 'Hover', 'awesome-widgets-elementor' ) ]
		);

		$this->add_control(
			'awea_pl_btn_hover_color',
			[
				'label'     => esc_html__( 'Text Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .awea-product-list-wrap .awea-product-grid-btn:hover, {{WRAPPER}} .awea-product-list-wrap .awea-product-grid-btn:focus-visible' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'awea_pl_btn_hover_bg',
			[
				'label'     => esc_html__( 'Background Color', 'awesome-widgets-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => [ 'default' => Global_Colors::COLOR_ACCENT ],
				'selectors' => [
					'{{WRAPPER}} .awea-product-list-wrap .awea-product-grid-btn:hover, {{WRAPPER}} .awea-product-list-wrap .awea-product-grid-btn:focus-visible' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Output lightweight scroll entrance + WooCommerce cart sync script once per page when no external handle is enqueued.
	 */
	protected function print_frontend_script() {
		static $printed = false;
		if ( $printed || wp_script_is( 'awesome-product-list', 'enqueued' ) ) {
			return;
		}
		$printed = true;
		?>
		<script id="awea-pl-inline-controller">
		(function() {
			function initProductListScope(scope) {
				if (!scope || scope.dataset.aweaBound === '1') return;
				scope.dataset.aweaBound = '1';

				var rows = scope.querySelectorAll('.awea-product-list-row');
				rows.forEach(function(row, idx) {
					row.style.setProperty('--awea-pl-index', String(idx));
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
				root.querySelectorAll('.awea-product-list-wrap').forEach(initProductListScope);
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function() { initAll(document); });
			} else {
				initAll(document);
			}

			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/awesome-product-list.default', function($scope) {
					initAll($scope && $scope[0] ? $scope[0] : document);
				});
			}

			if (typeof window.jQuery !== 'undefined' && !window.__aweaProdListCartBound) {
				window.__aweaProdListCartBound = true;
				window.jQuery(function($) {
					$(document.body).on('added_to_cart', function(event, fragments, cart_hash, $button) {
						if ($button && $button.length) {
							$button.closest('.awea-product-list-row').addClass('product-in-cart');
						}
					});
				});
			}
		})();
		</script>
		<?php
	}

	protected function render() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			echo '<div class="awea-notice-error"><p>' . esc_html__( 'WooCommerce must be installed and active to use the Product List widget.', 'awesome-widgets-elementor' ) . '</p></div>';
			return;
		}

		$settings    = $this->get_settings_for_display();
		$sec_title   = isset( $settings['awea_pl_section_title'] ) ? (string) $settings['awea_pl_section_title'] : '';
		$sec_tag     = Utils::validate_html_tag( ! empty( $settings['awea_pl_title_tag'] ) ? $settings['awea_pl_title_tag'] : 'h3' );
		$count       = ! empty( $settings['awea_pl_product_count'] ) ? absint( $settings['awea_pl_product_count'] ) : 5;
		$orderby     = ! empty( $settings['awea_pl_product_orderby'] ) ? $settings['awea_pl_product_orderby'] : 'latest';
		$prod_cats   = ! empty( $settings['awea_pl_product_cats'] ) && is_array( $settings['awea_pl_product_cats'] ) ? $settings['awea_pl_product_cats'] : [];
		$show_sale   = ( 'yes' === ( $settings['awea_pl_show_sale_badge'] ?? 'yes' ) );
		$sale_text   = ! empty( $settings['awea_pl_sale_text'] ) ? (string) $settings['awea_pl_sale_text'] : esc_html__( 'Sale', 'awesome-widgets-elementor' );
		$show_rating = ( 'yes' === ( $settings['awea_pl_show_rating'] ?? 'no' ) );
		$show_action = ( 'yes' === ( $settings['awea_pl_show_action_button'] ?? 'no' ) );
		$thumb_size  = ! empty( $settings['awea_pl_image_size_size'] ) ? $settings['awea_pl_image_size_size'] : 'woocommerce_thumbnail';

		$args = [
			'post_type'      => 'product',
			'posts_per_page' => $count,
			'post_status'    => 'publish',
			'no_found_rows'  => true,
		];

		$tax_query = [];

		if ( ! empty( $prod_cats ) ) {
			$tax_query[] = [
				'taxonomy' => 'product_cat',
				'field'    => 'term_id',
				'terms'    => array_map( 'absint', $prod_cats ),
			];
		}

		switch ( $orderby ) {
			case 'top_rated':
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				$args['meta_key'] = 'total_sales';
				$args['orderby']  = 'meta_value_num';
				$args['order']    = 'DESC';
				break;
			case 'random':
				$args['orderby'] = 'rand';
				break;
			case 'featured':
				$tax_query[] = [
					'taxonomy' => 'product_visibility',
					'field'    => 'slug',
					'terms'    => [ 'featured' ],
					'operator' => 'IN',
				];
				break;
			case 'price_low':
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				$args['meta_key'] = '_price';
				$args['orderby']  = 'meta_value_num';
				$args['order']    = 'ASC';
				break;
			case 'price_high':
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				$args['meta_key'] = '_price';
				$args['orderby']  = 'meta_value_num';
				$args['order']    = 'DESC';
				break;
			case 'most_reviewed':
				$args['orderby'] = 'comment_count';
				$args['order']   = 'DESC';
				break;
			case 'on_sale':
				$sale_ids         = wc_get_product_ids_on_sale();
				$args['post__in'] = ! empty( $sale_ids ) ? $sale_ids : [ 0 ];
				break;
			case 'latest':
			default:
				$args['orderby'] = 'date';
				$args['order']   = 'DESC';
				break;
		}

		if ( ! empty( $tax_query ) ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			$args['tax_query'] = $tax_query;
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
		<div class="awea-product-list-wrap">

			<?php if ( '' !== trim( $sec_title ) ) : ?>
				<<?php Utils::print_validated_html_tag( $sec_tag ); ?> class="awea-product-list-header">
					<?php echo esc_html( $sec_title ); ?>
				</<?php Utils::print_validated_html_tag( $sec_tag ); ?>>
			<?php endif; ?>

			<div class="awea-product-list-items" role="list">
				<?php
				$idx = 0;
				while ( $query->have_posts() ) :
					$query->the_post();
					$product_id = get_the_ID();
					$product    = wc_get_product( $product_id );
					if ( ! $product ) {
						continue;
					}

					$in_cart      = isset( $cart_product_ids[ $product_id ] );
					$supports_ajx = $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock();
					$btn_classes  = [ 'awea-product-grid-btn', 'awea-add-to-cart', 'product_type_' . sanitize_html_class( $product->get_type() ) ];
					if ( $supports_ajx ) {
						$btn_classes[] = 'ajax_add_to_cart';
						$btn_classes[] = 'add_to_cart_button';
					}

					$thumb_id = has_post_thumbnail() ? (int) get_post_thumbnail_id( $product_id ) : 0;
					$img_alt  = $thumb_id ? (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) : '';
					$img_alt  = '' !== trim( $img_alt ) ? $img_alt : get_the_title();
					?>
					<div class="awea-product-list-row <?php echo $in_cart ? 'product-in-cart' : ''; ?>" style="--awea-pl-index: <?php echo intval( $idx ); ?>;" role="listitem">

						<div class="awea-product-list-thumb">
							<?php if ( $show_sale && $product->is_on_sale() ) : ?>
								<span class="awea-pl-sale-badge"><?php echo esc_html( $sale_text ); ?></span>
							<?php endif; ?>

							<a href="<?php echo esc_url( get_the_permalink() ); ?>" aria-label="<?php the_title_attribute(); ?>">
								<?php if ( $thumb_id ) : ?>
									<?php echo wp_get_attachment_image( $thumb_id, $thumb_size, false, [ 'alt' => $img_alt, 'loading' => 'lazy' ] ); ?>
								<?php else : ?>
									<img src="<?php echo esc_url( Utils::get_placeholder_image_src() ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>" loading="lazy" />
								<?php endif; ?>
							</a>
						</div>

						<div class="awea-product-list-content">
							<h4 class="awea-product-list-title">
								<a href="<?php echo esc_url( get_the_permalink() ); ?>"><?php the_title(); ?></a>
							</h4>

							<?php if ( $show_rating && wc_review_ratings_enabled() && $product->get_average_rating() > 0 ) : ?>
								<div class="awea-product-list-rating">
									<?php echo wc_get_rating_html( $product->get_average_rating(), $product->get_rating_count() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
							<?php endif; ?>

							<div class="awea-product-list-meta">
								<span class="awea-product-list-price"><?php echo $product->get_price_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>

								<?php if ( $show_action ) : ?>
									<div class="awea-product-list-action">
										<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
										   data-product_id="<?php echo esc_attr( (string) $product_id ); ?>"
										   data-product_sku="<?php echo esc_attr( (string) $product->get_sku() ); ?>"
										   data-quantity="1"
										   class="<?php echo esc_attr( implode( ' ', $btn_classes ) ); ?>"
										   rel="nofollow">
											<?php echo esc_html( (string) $product->add_to_cart_text() ); ?>
										</a>

										<a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#' ); ?>" class="awea-product-grid-btn awea-view-cart">
											<?php esc_html_e( 'View Cart', 'awesome-widgets-elementor' ); ?>
										</a>
									</div>
								<?php endif; ?>
							</div>
						</div>

					</div>
					<?php
					$idx++;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>

		<?php
		$this->print_frontend_script();
	}
}