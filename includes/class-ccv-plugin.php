<?php
/**
 * Plugin bootstrap: settings, assets, shortcode.
 *
 * @package CaseConverta
 */

defined( 'ABSPATH' ) || exit;

final class CCV_Plugin {

	/** @var CCV_Plugin|null */
	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_filter( 'load_textdomain_mofile', array( $this, 'match_language_file' ), 10, 2 );
		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_action( 'init', array( $this, 'register_shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ), 5 );
		add_action( 'wp_enqueue_scripts', array( $this, 'maybe_enqueue_assets' ), 20 );

		if ( is_admin() ) {
			CCV_Admin::instance();
		}

		CCV_Elementor::instance();
	}

	public function load_textdomain() {
		load_plugin_textdomain( 'caseconverta', false, dirname( plugin_basename( CCV_FILE ) ) . '/languages' );
	}

	/**
	 * Falls back to the bundled translation of the same language when there is none for
	 * the exact locale: "de", "de_AT" or "de_CH" load caseconverta-de_DE.mo, "zh_TW" loads
	 * zh_CN, and so on. Multisite networks often use short codes or regional variants.
	 *
	 * @param string $mofile Path of the .mo file WordPress is about to load.
	 * @param string $domain Text domain.
	 */
	public function match_language_file( $mofile, $domain ) {
		if ( 'caseconverta' !== $domain || file_exists( $mofile ) ) {
			return $mofile;
		}

		$locale = preg_replace( '/^caseconverta-|\.mo$/', '', basename( $mofile ) );
		$lang   = strtolower( preg_split( '/[_-]/', $locale )[0] );
		if ( ! preg_match( '/^[a-z]{2,3}$/', $lang ) ) {
			return $mofile;
		}

		$matches = glob( CCV_DIR . 'languages/caseconverta-' . $lang . '_*.mo' );
		return $matches ? $matches[0] : $mofile;
	}

	/**
	 * Default plugin settings.
	 */
	public static function defaults() {
		return array(
			'disabled_tools'     => array(),
			'preview'            => 1,
			'stats'              => 1,
			'schema'             => 1,
			'schema_name'        => '',
			'schema_description' => '',
			'load_everywhere'    => 0,
		);
	}

	/**
	 * Saved settings merged with defaults.
	 */
	public static function settings() {
		$saved = get_option( CCV_OPTION, array() );
		$saved = is_array( $saved ) ? $saved : array();
		$all   = wp_parse_args( $saved, self::defaults() );

		$all['disabled_tools'] = CCV_Tools::sanitize_list( $all['disabled_tools'] );
		return $all;
	}

	public function register_assets() {
		wp_register_style( 'caseconverta', CCV_URL . 'assets/css/caseconverta.css', array(), CCV_VERSION );
		wp_register_script(
			'caseconverta',
			CCV_URL . 'assets/js/caseconverta.js',
			array(),
			CCV_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_localize_script(
			'caseconverta',
			'caseconvertaData',
			array(
				// Load Inter from Google Fonts when the theme does not provide it (false to disable).
				'loadInter' => apply_filters( 'caseconverta_load_inter', true ) ? 'yes' : 'no',
				// Counter labels: "one" (1), "few" (2, Russian 2-4…) and "many" (5, 0…) forms.
				'locale'    => str_replace( '_', '-', determine_locale() ),
				'plural'    => array(
					'character' => array(
						'one'  => _n( 'character', 'characters', 1, 'caseconverta' ),
						'few'  => _n( 'character', 'characters', 2, 'caseconverta' ),
						'many' => _n( 'character', 'characters', 5, 'caseconverta' ),
					),
					'word'      => array(
						'one'  => _n( 'word', 'words', 1, 'caseconverta' ),
						'few'  => _n( 'word', 'words', 2, 'caseconverta' ),
						'many' => _n( 'word', 'words', 5, 'caseconverta' ),
					),
				),
				'i18n'      => array(
					/* translators: %s: format name, e.g. "Uppercase". */
					'copied'         => __( '%s copied!', 'caseconverta' ),
					'copyFailed'     => __( 'Copy failed', 'caseconverta' ),
					'copyLabel'      => __( 'Copy', 'caseconverta' ),
					'copiedLabel'    => __( 'Copied', 'caseconverta' ),
					'fullCopied'     => __( 'Full text copied!', 'caseconverta' ),
					'pasted'         => __( 'Text pasted', 'caseconverta' ),
					'clipboardEmpty' => __( 'Clipboard is empty', 'caseconverta' ),
					'pasteFallback'  => __( 'Use Ctrl+V or Cmd+V to paste', 'caseconverta' ),
					'preview'        => __( 'Preview', 'caseconverta' ),
					'copyFull'       => __( 'Copy full text', 'caseconverta' ),
					'closePreview'   => __( 'Close preview', 'caseconverta' ),
				),
			)
		);
	}

	/**
	 * Enqueue assets in <head> when we know the page uses the converter, to avoid
	 * late-loaded CSS (layout shift). Otherwise the renderer enqueues them on demand.
	 */
	public function maybe_enqueue_assets() {
		$settings = self::settings();
		$enqueue  = ! empty( $settings['load_everywhere'] ) || self::page_uses_converter();

		if ( apply_filters( 'caseconverta_should_enqueue', $enqueue ) ) {
			self::enqueue_assets();
		}
	}

	public static function enqueue_assets() {
		wp_enqueue_style( 'caseconverta' );
		wp_enqueue_script( 'caseconverta' );
	}

	private static function page_uses_converter() {
		if ( ! is_singular() ) {
			return false;
		}

		$post = get_queried_object();
		if ( ! $post instanceof WP_Post ) {
			return false;
		}

		if ( has_shortcode( $post->post_content, 'caseconverta' ) ) {
			return true;
		}

		$elementor_data = get_post_meta( $post->ID, '_elementor_data', true );
		if ( is_string( $elementor_data ) && '' !== $elementor_data ) {
			return false !== strpos( $elementor_data, '"widgetType":"caseconverta"' )
				|| false !== strpos( $elementor_data, '[caseconverta' );
		}

		return false;
	}

	public function register_shortcode() {
		add_shortcode( 'caseconverta', array( $this, 'shortcode' ) );
	}

	/**
	 * [caseconverta show="" hide="" page_rules="yes" title="" title_tag="h2" intro=""
	 *   placeholder="" subtitle="" formats_tag="h2" card_tag="h3"
	 *   align="left|center|right" header="yes|no" stats="yes|no" preview="yes|no" schema="yes|no" class=""]
	 *
	 * @param array|string $atts Shortcode attributes.
	 */
	public function shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'show'        => '',
				'hide'        => '',
				'page_rules'  => 'yes',
				'title'       => '',
				'title_tag'   => 'h2',
				'intro'       => '',
				'placeholder' => '',
				'subtitle'    => '',
				'formats_tag' => 'h2',
				'card_tag'    => 'h3',
				'align'       => '',
				'header'      => '',
				'stats'       => '',
				'preview'     => '',
				'schema'      => '',
				'class'       => '',
			),
			$atts,
			'caseconverta'
		);

		$args = array(
			'show'        => $atts['show'],
			'hide'        => $atts['hide'],
			'page_rules'  => self::to_bool( $atts['page_rules'], true ),
			'title'       => $atts['title'],
			'title_tag'   => $atts['title_tag'],
			'intro'       => $atts['intro'],
			'formats_tag' => $atts['formats_tag'],
			'card_tag'    => $atts['card_tag'],
			'align'       => strtolower( trim( $atts['align'] ) ),
			'class'       => $atts['class'],
		);

		foreach ( array( 'placeholder', 'subtitle' ) as $key ) {
			if ( '' !== $atts[ $key ] ) {
				$args[ $key ] = $atts[ $key ];
			}
		}
		foreach ( array( 'header', 'stats', 'preview', 'schema' ) as $key ) {
			if ( '' !== $atts[ $key ] ) {
				$args[ $key ] = self::to_bool( $atts[ $key ], true );
			}
		}

		return CCV_Renderer::render( $args );
	}

	/**
	 * @param mixed $value   Raw value ("yes", "no", "1", "0", true…).
	 * @param bool  $default Fallback.
	 */
	public static function to_bool( $value, $default = false ) {
		if ( is_bool( $value ) ) {
			return $value;
		}
		$value = strtolower( trim( (string) $value ) );
		if ( in_array( $value, array( 'yes', '1', 'true', 'on' ), true ) ) {
			return true;
		}
		if ( in_array( $value, array( 'no', '0', 'false', 'off' ), true ) ) {
			return false;
		}
		return $default;
	}
}
