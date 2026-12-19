<?php
/**
 * Plugin Name:       Awesome Widgets for Elementor
 * Description:       Easily create stunning websites with advanced design options and increased functionality.
 * Version:           1.6.2
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Abdullah Nahian
 * Text Domain:       awesome-widgets-elementor
 * Domain Path:       /languages
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package AwesomeWidgetsElementor
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// -----------------------------------------------------------------------------
// Constants
// -----------------------------------------------------------------------------

if ( ! defined( 'AWEA_VERSION' ) ) {
	define( 'AWEA_VERSION', '1.6.1' );
}

if ( ! defined( 'AWEA_FILE' ) ) {
	define( 'AWEA_FILE', __FILE__ );
}

if ( ! defined( 'AWEA_PATH' ) ) {
	define( 'AWEA_PATH', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'AWEA_URL' ) ) {
	define( 'AWEA_URL', plugin_dir_url( __FILE__ ) );
}

if ( ! defined( 'AWEA_BASENAME' ) ) {
	define( 'AWEA_BASENAME', plugin_basename( __FILE__ ) );
}

// -----------------------------------------------------------------------------
// Activation Hook
// -----------------------------------------------------------------------------

/**
 * Register plugin activation hook to set default enabled options.
 */
function awea_activate_plugin() {
	if ( file_exists( AWEA_PATH . 'includes/class-settings.php' ) ) {
		require_once AWEA_PATH . 'includes/class-settings.php';
		if ( class_exists( '\Elementor\AWEA_Settings' ) && method_exists( '\Elementor\AWEA_Settings', 'set_default_options' ) ) {
			\Elementor\AWEA_Settings::set_default_options();
		}
	}
}
register_activation_hook( __FILE__, 'awea_activate_plugin' );

// -----------------------------------------------------------------------------
// Core Bootstrap
// -----------------------------------------------------------------------------

/**
 * Bootstrap the plugin after all active plugins are loaded.
 *
 * @return void
 */
function awea_init_plugin() {
	load_plugin_textdomain(
		'awesome-widgets-elementor',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);

	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', 'awea_fail_elementor_missing' );
		return;
	}

	require_once AWEA_PATH . 'includes/class-plugin-core.php';
	require_once AWEA_PATH . 'includes/class-widget-loader.php';
	require_once AWEA_PATH . 'includes/class-settings.php';

	$widget_dir     = AWEA_PATH . 'widgets/*';
	$widget_folders = glob( $widget_dir, GLOB_ONLYDIR );
	$widget_slugs   = ! empty( $widget_folders ) ? array_map( 'basename', $widget_folders ) : array();

	new \Elementor\AWEA_Settings( $widget_slugs );
	new \Elementor\AWEA_Widget_Loader();

	if ( class_exists( '\Elementor\AWEA' ) && method_exists( '\Elementor\AWEA', 'instance' ) ) {
		\Elementor\AWEA::instance();
	}
}
add_action( 'plugins_loaded', 'awea_init_plugin' );

/**
 * Admin notice shown when Elementor is not installed or inactive.
 *
 * @return void
 */
function awea_fail_elementor_missing() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$elementor_path    = 'elementor/elementor.php';
	$installed_plugins = get_plugins();
	$is_installed      = isset( $installed_plugins[ $elementor_path ] );

	if ( $is_installed ) {
		$activation_url = wp_nonce_url(
			'plugins.php?action=activate&plugin=' . $elementor_path . '&plugin_status=all&paged=1&s',
			'activate-plugin_' . $elementor_path
		);
		$message = sprintf(
			/* translators: 1: Plugin name, 2: Action link */
			esc_html__( '"%1$s" requires "Elementor" to be active. %2$s', 'awesome-widgets-elementor' ),
			'<strong>' . esc_html__( 'Awesome Widgets for Elementor', 'awesome-widgets-elementor' ) . '</strong>',
			'<a href="' . esc_url( $activation_url ) . '">' . esc_html__( 'Activate Elementor', 'awesome-widgets-elementor' ) . '</a>'
		);
	} else {
		$install_url = wp_nonce_url(
			self_admin_url( 'update.php?action=install-plugin&plugin=elementor' ),
			'install-plugin_elementor'
		);
		$message = sprintf(
			/* translators: 1: Plugin name, 2: Action link */
			esc_html__( '"%1$s" requires "Elementor" to be installed. %2$s', 'awesome-widgets-elementor' ),
			'<strong>' . esc_html__( 'Awesome Widgets for Elementor', 'awesome-widgets-elementor' ) . '</strong>',
			'<a href="' . esc_url( $install_url ) . '">' . esc_html__( 'Install Elementor', 'awesome-widgets-elementor' ) . '</a>'
		);
	}

	printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post( $message ) );
}

// -----------------------------------------------------------------------------
// Editor Panel "AWE" Badge on All Awesome Widgets
// -----------------------------------------------------------------------------

add_action( 'elementor/editor/before_enqueue_scripts', function () {
	wp_add_inline_script(
		'elementor-editor',
		"
		jQuery(window).on('elementor:init', function() {
			var targetCategories = ['Awesome Widgets', 'Awesome Header', 'Awesome Header & Footer', 'Awesome Woo'];

			function addBadgeToCard(\$card) {
				if (!\$card.length || \$card.find('.awea-panel-text-badge').length) return;
				\$card.append('<span class=\"awea-panel-text-badge\">AWE</span>');
			}

			function renderAllAweaBadges() {
				jQuery('.elementor-panel-category').each(function() {
					var \$cat = jQuery(this);
					var catTitle = (\$cat.find('.elementor-panel-category-title').text() || '').trim();
					var isTargetCat = targetCategories.some(function(name) {
						return catTitle.indexOf(name) !== -1;
					});

					if (isTargetCat) {
						\$cat.find('.elementor-element').each(function() {
							addBadgeToCard(jQuery(this));
						});
					}
				});

				// Also catch search results in the panel that belong to our categories
				if (window.elementor && elementor.widgetsCache) {
					jQuery('#elementor-panel-elements .elementor-element').each(function() {
						var \$el = jQuery(this);
						var title = (\$el.find('.title').text() || '').trim();
						if (!title) return;
						var found = false;
						Object.keys(elementor.widgetsCache).forEach(function(key) {
							var w = elementor.widgetsCache[key];
							if (w && w.title === title && Array.isArray(w.categories)) {
								var match = w.categories.some(function(c) {
									return c === 'awesome-widgets-elementor' || c === 'awesome-header-footer';
								});
								if (match) found = true;
							}
						});
						if (found) {
							addBadgeToCard(\$el);
						}
					});
				}
			}

			var panel = document.getElementById('elementor-panel');
			if (panel) {
				var timer = null;
				var observer = new MutationObserver(function() {
					clearTimeout(timer);
					timer = setTimeout(renderAllAweaBadges, 70);
				});
				observer.observe(panel, { childList: true, subtree: true });
			}

			setTimeout(renderAllAweaBadges, 400);
			setTimeout(renderAllAweaBadges, 1200);
		});
		"
	);
} );

add_action( 'elementor/editor/after_enqueue_styles', function () {
	wp_add_inline_style(
		'elementor-editor',
		"
		#elementor-panel .elementor-element {
			position: relative;
		}
		.awea-panel-text-badge {
			position: absolute;
			top: 6px;
			right: 6px;
			z-index: 5;
			padding: 2px 5px;
			border-radius: 4px;
			background-color: #eef2ff;
			color: #4f46e5;
			font-size: 9px;
			font-weight: 700;
			line-height: 1;
			letter-spacing: 0.04em;
			pointer-events: none;
		}
		"
	);
} );