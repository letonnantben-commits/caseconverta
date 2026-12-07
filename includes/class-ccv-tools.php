<?php
/**
 * Tool registry and visibility rules.
 *
 * @package CaseConverta
 */

defined( 'ABSPATH' ) || exit;

final class CCV_Tools {

	/**
	 * All conversion tools, in display order. Conversion logic lives in the JS file and
	 * is keyed by the same IDs.
	 *
	 * @return array<string, array{name:string, description:string, help:string, icon:string, gradient:string}>
	 */
	public static function all() {
		static $cache = array();

		$locale = determine_locale();
		if ( isset( $cache[ $locale ] ) ) {
			return $cache[ $locale ];
		}

		$tools = array(
			'uppercase'   => array(
				'name'        => __( 'Uppercase', 'caseconverta' ),
				'description' => __( 'ALL CHARACTERS IN UPPERCASE', 'caseconverta' ),
				'help'        => __( 'Turns every letter into a capital. Ideal for headings, acronyms and emphasis.', 'caseconverta' ),
				'icon'        => 'UP',
				'gradient'    => 'blue',
			),
			'lowercase'   => array(
				'name'        => __( 'Lowercase', 'caseconverta' ),
				'description' => __( 'all characters in lowercase', 'caseconverta' ),
				'help'        => __( 'Converts every letter to lowercase. Handy for fixing text typed with Caps Lock on.', 'caseconverta' ),
				'icon'        => 'LO',
				'gradient'    => 'purple',
			),
			'title'       => array(
				'name'        => __( 'Title Case', 'caseconverta' ),
				'description' => __( 'Capitalize First Letter Of Each Word', 'caseconverta' ),
				'help'        => __( 'Capitalizes the first letter of every word. Great for titles, headlines and names.', 'caseconverta' ),
				'icon'        => 'Ti',
				'gradient'    => 'emerald',
			),
			'sentence'    => array(
				'name'        => __( 'Sentence case', 'caseconverta' ),
				'description' => __( 'Capitalize first letter of sentences', 'caseconverta' ),
				'help'        => __( 'Capitalizes only the first letter of each sentence, like regular prose.', 'caseconverta' ),
				'icon'        => 'Se',
				'gradient'    => 'amber',
			),
			'camel'       => array(
				'name'        => __( 'camelCase', 'caseconverta' ),
				'description' => __( 'firstWordLowercaseOthersCapitalized', 'caseconverta' ),
				'help'        => __( 'Joins words, first one lowercase, the next ones capitalized. Common for JavaScript and Java variables.', 'caseconverta' ),
				'icon'        => 'cC',
				'gradient'    => 'cyan',
			),
			'pascal'      => array(
				'name'        => __( 'PascalCase', 'caseconverta' ),
				'description' => __( 'EachWordCapitalized', 'caseconverta' ),
				'help'        => __( 'Joins words and capitalizes each of them. Used for class and component names.', 'caseconverta' ),
				'icon'        => 'PC',
				'gradient'    => 'violet',
			),
			'snake'       => array(
				'name'        => __( 'snake_case', 'caseconverta' ),
				'description' => __( 'words_separated_by_underscores', 'caseconverta' ),
				'help'        => __( 'Lowercase words joined with underscores. Popular in Python, databases and file names.', 'caseconverta' ),
				'icon'        => 'SC',
				'gradient'    => 'lime',
			),
			'kebab'       => array(
				'name'        => __( 'kebab-case', 'caseconverta' ),
				'description' => __( 'words-separated-by-hyphens', 'caseconverta' ),
				'help'        => __( 'Lowercase words joined with hyphens. Perfect for URLs, slugs and CSS classes.', 'caseconverta' ),
				'icon'        => 'KC',
				'gradient'    => 'rose',
			),
			'constant'    => array(
				'name'        => 'CONSTANT_CASE',
				'description' => __( 'WORDS_IN_UPPERCASE_WITH_UNDERSCORES', 'caseconverta' ),
				'help'        => __( 'Uppercase words joined with underscores. Used for constants and environment variables.', 'caseconverta' ),
				'icon'        => 'CC',
				'gradient'    => 'orange',
			),
			'dot'         => array(
				'name'        => 'dot.case',
				'description' => __( 'words.separated.by.dots', 'caseconverta' ),
				'help'        => __( 'Lowercase words joined with dots. Used for configuration keys and package names.', 'caseconverta' ),
				'icon'        => 'DC',
				'gradient'    => 'teal',
			),
			'alternating' => array(
				'name'        => __( 'aLtErNaTiNg CaSe', 'caseconverta' ),
				'description' => __( 'aLtErNaTiNg BeTwEeN cAsEs', 'caseconverta' ),
				'help'        => __( 'Alternates lowercase and uppercase letters for a playful, sarcastic style.', 'caseconverta' ),
				'icon'        => 'Al',
				'gradient'    => 'fuchsia',
			),
			'inverse'     => array(
				'name'        => __( 'iNVERSE cASE', 'caseconverta' ),
				'description' => __( 'sWAP UPPERCASE AND LOWERCASE', 'caseconverta' ),
				'help'        => __( 'Swaps the case of every letter: capitals become lowercase and vice versa.', 'caseconverta' ),
				'icon'        => 'Iv',
				'gradient'    => 'indigo',
			),
		);

		$tools = apply_filters( 'caseconverta_registered_tools', $tools );

		// Strings are only translated once the text domain is loaded (init).
		if ( did_action( 'init' ) ) {
			$cache[ $locale ] = $tools;
		}
		return $tools;
	}

	/**
	 * @return string[]
	 */
	public static function ids() {
		return array_keys( self::all() );
	}

	/**
	 * Tool ID => name, for select controls.
	 *
	 * @return array<string, string>
	 */
	public static function options() {
		return wp_list_pluck( self::all(), 'name' );
	}

	/**
	 * Normalizes a list of tool IDs (array or comma-separated string) to valid IDs,
	 * in registry order. Accepts a few aliases ("camelcase", "snake_case", "title-case"…).
	 *
	 * @param mixed $value Raw list.
	 * @return string[]
	 */
	public static function sanitize_list( $value ) {
		if ( is_string( $value ) ) {
			$value = explode( ',', $value );
		}
		if ( ! is_array( $value ) ) {
			return array();
		}

		$wanted = array();
		foreach ( $value as $item ) {
			$id = self::normalize_id( $item );
			if ( '' !== $id ) {
				$wanted[ $id ] = true;
			}
		}

		return array_values( array_filter( self::ids(), static function ( $id ) use ( $wanted ) {
			return isset( $wanted[ $id ] );
		} ) );
	}

	/**
	 * @param mixed $raw Raw ID.
	 */
	private static function normalize_id( $raw ) {
		if ( ! is_scalar( $raw ) ) {
			return '';
		}
		$id = strtolower( trim( (string) $raw ) );
		if ( in_array( $id, self::ids(), true ) ) {
			return $id;
		}
		$id = preg_replace( '/[\s_.\-]*(case)$/', '', $id );
		$id = preg_replace( '/[^a-z]/', '', $id );

		$aliases = array(
			'upper' => 'uppercase',
			'lower' => 'lowercase',
			'alt'   => 'alternating',
			'swap'  => 'inverse',
		);
		if ( isset( $aliases[ $id ] ) ) {
			$id = $aliases[ $id ];
		}

		return in_array( $id, self::ids(), true ) ? $id : '';
	}

	/**
	 * Tools hidden on a given post through the "CaseConverta" box.
	 *
	 * @param int $post_id Post ID.
	 * @return string[]
	 */
	public static function hidden_on_post( $post_id ) {
		if ( ! $post_id ) {
			return array();
		}
		return self::sanitize_list( get_post_meta( $post_id, CCV_META, true ) );
	}

	/**
	 * ID of the page being viewed. Uses the queried object first so that rules apply even
	 * when the converter sits in an Elementor Theme Builder template.
	 */
	public static function current_post_id() {
		$object = get_queried_object();
		if ( $object instanceof WP_Post ) {
			return (int) $object->ID;
		}
		// Elementor re-renders widgets through AJAX/REST with the edited post set up as
		// the global post. On archives, the loop post is not "the page": no page rules.
		if ( wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			$id = get_the_ID();
			return $id ? (int) $id : 0;
		}
		return 0;
	}

	/**
	 * Final list of tools to display.
	 *
	 * Order of precedence:
	 *   1. tools disabled in Settings › CaseConverta never show;
	 *   2. `show` (explicit list) keeps only those tools;
	 *   3. `hide` (widget / shortcode) removes tools;
	 *   4. tools hidden for the current page (meta box) are removed, unless page_rules is off.
	 *
	 * @param array $args { show, hide, page_rules, post_id }.
	 * @return array<string, array> Tool definitions keyed by ID.
	 */
	public static function resolve( array $args ) {
		$args = wp_parse_args(
			$args,
			array(
				'show'       => array(),
				'hide'       => array(),
				'page_rules' => true,
				'post_id'    => null,
			)
		);

		$settings = CCV_Plugin::settings();
		$ids      = array_diff( self::ids(), $settings['disabled_tools'] );

		$show = self::sanitize_list( $args['show'] );
		if ( $show ) {
			$ids = array_intersect( $ids, $show );
		}

		$hide = self::sanitize_list( $args['hide'] );
		if ( $args['page_rules'] ) {
			$post_id = null === $args['post_id'] ? self::current_post_id() : (int) $args['post_id'];
			$hide    = array_merge( $hide, self::hidden_on_post( $post_id ) );
		}

		$ids   = array_diff( $ids, $hide );
		$tools = array_intersect_key( self::all(), array_flip( $ids ) );

		return apply_filters( 'caseconverta_tools', $tools, $args );
	}
}
