<?php
/**
 * Plugin Name:       CaseConverta – Case Converter
 * Description:       SEO-friendly text case converter (uppercase, lowercase, title case, camelCase, snake_case…) with an Elementor widget, a shortcode and per-page tool visibility.
 * Version:           1.6.1
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            CaseConverta
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       caseconverta
 * Domain Path:       /languages
 *
 * @package CaseConverta
 */

defined( 'ABSPATH' ) || exit;

define( 'CCV_VERSION', '1.6.1' );
define( 'CCV_FILE', __FILE__ );
define( 'CCV_DIR', plugin_dir_path( __FILE__ ) );
define( 'CCV_URL', plugin_dir_url( __FILE__ ) );
define( 'CCV_OPTION', 'caseconverta_settings' );
define( 'CCV_META', '_caseconverta_hidden_tools' );

require_once CCV_DIR . 'includes/class-ccv-plugin.php';
require_once CCV_DIR . 'includes/class-ccv-tools.php';
require_once CCV_DIR . 'includes/class-ccv-renderer.php';
require_once CCV_DIR . 'includes/class-ccv-admin.php';
require_once CCV_DIR . 'includes/class-ccv-elementor.php';

CCV_Plugin::instance();
