<?php
/**
 * Elementor integration (loaded only when Elementor is active).
 *
 * @package CaseConverta
 */

defined( 'ABSPATH' ) || exit;

final class CCV_Elementor {

	/** @var CCV_Elementor|null */
	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'boot' ), 20 );
	}

	public function boot() {
		if ( ! did_action( 'elementor/loaded' ) || ! defined( 'ELEMENTOR_VERSION' ) ) {
			return;
		}

		if ( version_compare( ELEMENTOR_VERSION, '3.5.0', '>=' ) ) {
			add_action( 'elementor/widgets/register', array( $this, 'register_widget' ) );
		} else {
			add_action( 'elementor/widgets/widgets_registered', array( $this, 'register_widget_legacy' ) );
		}

		// Make the assets available inside the editor preview iframe.
		add_action( 'elementor/preview/enqueue_styles', array( 'CCV_Plugin', 'enqueue_assets' ) );
	}

	private function load_widget_class() {
		if ( ! class_exists( 'CCV_Elementor_Widget' ) ) {
			require_once CCV_DIR . 'includes/elementor/class-ccv-elementor-widget.php';
		}
	}

	/**
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_widget( $widgets_manager ) {
		$this->load_widget_class();
		$widgets_manager->register( new CCV_Elementor_Widget() );
	}

	public function register_widget_legacy() {
		$this->load_widget_class();
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new CCV_Elementor_Widget() );
	}
}
