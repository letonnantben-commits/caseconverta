<?php
/**
 * Server-side HTML output (crawlable markup) and JSON-LD.
 *
 * @package CaseConverta
 */

defined( 'ABSPATH' ) || exit;

final class CCV_Renderer {

	/** @var bool */
	private static $schema_printed = false;

	const HEADING_TAGS = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p' );

	/**
	 * Render a converter instance.
	 *
	 * @param array $args See defaults below.
	 */
	public static function render( array $args = array() ) {
		$settings = CCV_Plugin::settings();

		$args = wp_parse_args(
			$args,
			array(
				'show'        => '',
				'hide'        => '',
				'page_rules'  => true,
				'post_id'     => null,
				'title'       => '',
				'title_tag'   => 'h2',
				'intro'       => '',
				'placeholder' => __( 'Type or paste your text here...', 'caseconverta' ),
				'subtitle'    => __( 'Copy any format with a single click.', 'caseconverta' ),
				'formats_tag' => 'h2',
				'card_tag'    => 'h3',
				'align'       => '',
				'header'      => true,
				'stats'       => ! empty( $settings['stats'] ),
				'preview'     => ! empty( $settings['preview'] ),
				'schema'      => ! empty( $settings['schema'] ),
				'class'       => '',
			)
		);

		$tools = CCV_Tools::resolve(
			array(
				'show'       => $args['show'],
				'hide'       => $args['hide'],
				'page_rules' => $args['page_rules'],
				'post_id'    => $args['post_id'],
			)
		);

		if ( empty( $tools ) ) {
			if ( current_user_can( 'edit_posts' ) ) {
				return '<p class="ccv-admin-notice">' . esc_html__( 'CaseConverta: every tool is hidden on this page. Check the widget, the page box or Settings › CaseConverta.', 'caseconverta' ) . '</p>';
			}
			return '';
		}

		CCV_Plugin::enqueue_assets();

		$uid         = wp_unique_id( 'ccv-' );
		$title_tag   = self::tag( $args['title_tag'], 'h2' );
		$formats_tag = self::tag( $args['formats_tag'], 'h2' );
		$card_tag    = self::tag( $args['card_tag'], 'h3' );
		$preview     = (bool) $args['preview'];
		$count       = count( $tools );
		$classes     = array_filter( array_merge( array( 'ccv-root' ), array_map( 'sanitize_html_class', preg_split( '/\s+/', (string) $args['class'] ) ) ) );

		$single = 1 === $count;
		if ( $single ) {
			$classes[] = 'ccv-root--single';
		}

		if ( in_array( $args['align'], array( 'left', 'center', 'right' ), true ) ) {
			$classes[] = 'ccv-align-' . $args['align'];
		}

		$label_attr = '' !== trim( $args['title'] )
			? 'aria-labelledby="' . esc_attr( $uid . '-title' ) . '"'
			: 'aria-label="' . esc_attr__( 'Case converter', 'caseconverta' ) . '"';

		ob_start();
		?>
<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" id="<?php echo esc_attr( $uid ); ?>" <?php echo $label_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?> data-preview="<?php echo $preview ? 'yes' : 'no'; ?>">
	<div class="ccv-container">
		<?php if ( '' !== trim( $args['title'] ) ) : ?>
			<<?php echo $title_tag; ?> class="ccv-title" id="<?php echo esc_attr( $uid . '-title' ); ?>"><?php echo esc_html( $args['title'] ); ?></<?php echo $title_tag; ?>>
		<?php endif; ?>

		<?php if ( '' !== trim( $args['intro'] ) ) : ?>
			<div class="ccv-intro"><?php echo wp_kses_post( wpautop( $args['intro'] ) ); ?></div>
		<?php endif; ?>

		<?php
		// Phrases for the animated placeholder: the configurable placeholder first.
		$phrases = array(
			(string) $args['placeholder'],
			__( 'turn "user profile card" into userProfileCard…', 'caseconverta' ),
			__( 'fix a headline written in ALL CAPS…', 'caseconverta' ),
			__( 'make a slug like my-new-blog-post…', 'caseconverta' ),
		);
		?>
		<div class="ccv-frame">
			<span class="ccv-ring" aria-hidden="true"></span>
			<div class="ccv-input-card">
				<?php if ( $args['stats'] ) : ?>
				<div class="ccv-stats">
					<div class="ccv-stats-left">
						<span class="ccv-live"><span class="ccv-live-dot" aria-hidden="true"></span><?php esc_html_e( 'Live', 'caseconverta' ); ?></span>
						<div class="ccv-stat"><strong class="ccv-stat-chars">0</strong> <span class="ccv-muted ccv-stat-chars-label"><?php echo esc_html( _n( 'character', 'characters', 0, 'caseconverta' ) ); ?></span></div>
						<div class="ccv-stat"><strong class="ccv-stat-words">0</strong> <span class="ccv-muted ccv-stat-words-label"><?php echo esc_html( _n( 'word', 'words', 0, 'caseconverta' ) ); ?></span></div>
					</div>
					<?php self::controls(); ?>
				</div>
				<?php else : ?>
				<div class="ccv-stats ccv-stats--compact">
					<?php self::controls(); ?>
				</div>
				<?php endif; ?>

				<div class="ccv-input-wrap">
					<label class="ccv-sr-only" for="<?php echo esc_attr( $uid . '-text' ); ?>"><?php esc_html_e( 'Text to convert', 'caseconverta' ); ?></label>
					<?php /* data-lenis-prevent: smooth-scroll libraries (Lenis…) must not hijack this box's scrolling. */ ?>
					<textarea id="<?php echo esc_attr( $uid . '-text' ); ?>" class="ccv-text" placeholder="<?php echo esc_attr( $args['placeholder'] ); ?>" spellcheck="false" autocomplete="off" data-lenis-prevent data-ccv-phrases="<?php echo esc_attr( wp_json_encode( $phrases ) ); ?>"></textarea>
					<div class="ccv-typing" aria-hidden="true" hidden><span class="ccv-typing-text"></span><span class="ccv-typing-caret"></span></div>
				</div>
			</div>
		</div>

		<noscript><p class="ccv-noscript"><?php esc_html_e( 'Please enable JavaScript to use the text converter.', 'caseconverta' ); ?></p></noscript>

		<div class="ccv-formats-section"<?php echo $preview ? '' : ' hidden'; ?>>
			<?php if ( $args['header'] ) : ?>
			<div class="ccv-formats-header">
				<<?php echo $formats_tag; ?> class="ccv-format-count">
					<?php
					/* translators: %s: number of formats. */
					echo esc_html( sprintf( _n( '%s Format Available', '%s Formats Available', $count, 'caseconverta' ), number_format_i18n( $count ) ) );
					?>
				</<?php echo $formats_tag; ?>>
				<p class="ccv-muted ccv-format-sub"><?php echo esc_html( $args['subtitle'] ); ?></p>
			</div>
			<?php endif; ?>

			<?php /* The count class lets 1 or 2 tools share the full width (see CSS). */ ?>
			<ul class="ccv-grid ccv-grid--count-<?php echo (int) $count; ?>" role="list">
				<?php foreach ( $tools as $id => $tool ) : ?>
				<li class="ccv-card" data-tool="<?php echo esc_attr( $id ); ?>">
					<div class="ccv-card-header ccv-g-<?php echo esc_attr( $tool['gradient'] ); ?>">
						<div class="ccv-card-title">
							<span class="ccv-icon-box" aria-hidden="true"><?php echo esc_html( $tool['icon'] ); ?></span>
							<div class="ccv-card-meta">
								<<?php echo $card_tag; ?> class="ccv-card-name"><?php echo esc_html( $tool['name'] ); ?></<?php echo $card_tag; ?>>
								<p class="ccv-card-desc"><?php echo esc_html( $tool['description'] ); ?></p>
							</div>
						</div>
						<button type="button" class="ccv-copy-btn" disabled
							<?php /* translators: %s: format name. */ ?>
							aria-label="<?php echo esc_attr( sprintf( __( 'Copy %s result', 'caseconverta' ), $tool['name'] ) ); ?>">
							<span class="ccv-copy-icon"><?php echo self::icon( 'copy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
							<span class="ccv-copy-label"><span class="ccv-copy-text"><?php esc_html_e( 'Copy', 'caseconverta' ); ?></span><span class="ccv-copied-text" aria-hidden="true"><?php esc_html_e( 'Copied', 'caseconverta' ); ?></span></span>
						</button>
					</div>
					<div class="ccv-card-body is-placeholder"><?php echo esc_html( $tool['help'] ); ?></div>
					<div class="ccv-card-actions" hidden>
						<button type="button" class="ccv-text-btn"><?php esc_html_e( 'View full text', 'caseconverta' ); ?></button>
					</div>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
		<?php
		// Collapse whitespace so wpautop()/wptexturize() run by themes or builders cannot inject <p>/<br>.
		$html = preg_replace( '/\s*\n\s*/', ' ', ob_get_clean() );
		$html = trim( preg_replace( '/>\s+</', '><', $html ) );

		if ( $args['schema'] && ! self::$schema_printed ) {
			$html                .= self::schema( $tools );
			self::$schema_printed = true;
		}

		return $html;
	}

	private static function controls() {
		?>
		<div class="ccv-controls">
			<button class="ccv-btn ccv-paste-btn is-visible" type="button" title="<?php esc_attr_e( 'Paste text', 'caseconverta' ); ?>" aria-label="<?php esc_attr_e( 'Paste text', 'caseconverta' ); ?>">
				<?php echo self::icon( 'paste' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
			</button>
			<button class="ccv-btn ccv-clear-btn" type="button" aria-label="<?php esc_attr_e( 'Clear', 'caseconverta' ); ?>">
				<?php echo self::icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
				<span class="ccv-btn-label"><?php esc_html_e( 'Clear', 'caseconverta' ); ?></span>
			</button>
			<button class="ccv-btn ccv-btn--primary ccv-select-btn" type="button"><?php esc_html_e( 'Select', 'caseconverta' ); ?></button>
		</div>
		<?php
	}

	/**
	 * @param string $name Icon name.
	 */
	public static function icon( $name ) {
		switch ( $name ) {
			case 'paste':
				return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-2"></path><rect x="4" y="2" width="12" height="14" rx="2"></rect><path d="M8 6h4"></path></svg>';
			case 'close':
				return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
			case 'copy':
			default:
				return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="9" y="9" width="10" height="10" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>';
		}
	}

	/**
	 * @param string $tag      Requested tag.
	 * @param string $fallback Fallback tag.
	 */
	private static function tag( $tag, $fallback ) {
		$tag = strtolower( (string) $tag );
		return in_array( $tag, self::HEADING_TAGS, true ) ? $tag : $fallback;
	}

	/**
	 * JSON-LD WebApplication markup, printed once per page.
	 *
	 * @param array $tools Displayed tools.
	 */
	private static function schema( array $tools ) {
		$settings = CCV_Plugin::settings();
		$object   = get_queried_object();
		$url      = $object instanceof WP_Post ? get_permalink( $object ) : home_url( '/' );

		$name = '' !== trim( $settings['schema_name'] ) ? $settings['schema_name'] : __( 'Case Converter', 'caseconverta' );
		$desc = '' !== trim( $settings['schema_description'] )
			? $settings['schema_description']
			: __( 'Free online tool to convert text to uppercase, lowercase, title case, sentence case, camelCase, snake_case, kebab-case and more.', 'caseconverta' );

		$data = array(
			'@context'            => 'https://schema.org',
			'@type'               => 'WebApplication',
			'name'                => $name,
			'description'         => $desc,
			'url'                 => $url,
			'applicationCategory' => 'UtilitiesApplication',
			'operatingSystem'     => 'Any',
			'browserRequirements' => 'Requires JavaScript',
			'isAccessibleForFree' => true,
			'inLanguage'          => get_bloginfo( 'language' ),
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array_values( wp_list_pluck( $tools, 'name' ) ),
		);

		$data = apply_filters( 'caseconverta_schema', $data, $tools );
		if ( empty( $data ) ) {
			return '';
		}

		return '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>';
	}
}
