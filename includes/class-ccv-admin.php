<?php
/**
 * Settings page (global defaults) and per-page meta box.
 *
 * @package CaseConverta
 */

defined( 'ABSPATH' ) || exit;

final class CCV_Admin {

	/** @var CCV_Admin|null */
	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post', array( $this, 'save_meta_box' ), 10, 2 );
		add_filter( 'plugin_action_links_' . plugin_basename( CCV_FILE ), array( $this, 'action_links' ) );
	}

	/* ---------- Settings page ---------- */

	public function add_menu() {
		add_options_page(
			__( 'CaseConverta', 'caseconverta' ),
			__( 'CaseConverta', 'caseconverta' ),
			'manage_options',
			'caseconverta',
			array( $this, 'render_settings_page' )
		);
	}

	public function action_links( $links ) {
		$url = admin_url( 'options-general.php?page=caseconverta' );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'caseconverta' ) . '</a>' );
		return $links;
	}

	public function register_settings() {
		register_setting(
			'caseconverta',
			CCV_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
				'default'           => CCV_Plugin::defaults(),
			)
		);
	}

	/**
	 * @param mixed $input Raw option value.
	 */
	public function sanitize_settings( $input ) {
		$input = is_array( $input ) ? $input : array();
		$clean = CCV_Plugin::defaults();

		if ( isset( $input['_form'] ) ) {
			// Submitted from the settings page: checkboxes list the *enabled* tools.
			$enabled                 = CCV_Tools::sanitize_list( isset( $input['enabled_tools'] ) ? (array) $input['enabled_tools'] : array() );
			$clean['disabled_tools'] = array_values( array_diff( CCV_Tools::ids(), $enabled ) );
			foreach ( array( 'preview', 'stats', 'schema', 'load_everywhere' ) as $key ) {
				$clean[ $key ] = empty( $input[ $key ] ) ? 0 : 1;
			}
		} else {
			// Programmatic update (or second pass of add_option): keep stored values.
			$clean['disabled_tools'] = CCV_Tools::sanitize_list( isset( $input['disabled_tools'] ) ? $input['disabled_tools'] : array() );
			foreach ( array( 'preview', 'stats', 'schema', 'load_everywhere' ) as $key ) {
				if ( isset( $input[ $key ] ) ) {
					$clean[ $key ] = empty( $input[ $key ] ) ? 0 : 1;
				}
			}
		}

		$clean['schema_name']        = isset( $input['schema_name'] ) ? sanitize_text_field( $input['schema_name'] ) : '';
		$clean['schema_description'] = isset( $input['schema_description'] ) ? sanitize_textarea_field( $input['schema_description'] ) : '';

		return $clean;
	}

	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = CCV_Plugin::settings();
		$tools    = CCV_Tools::all();
		$name     = CCV_OPTION;
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'CaseConverta – Case Converter', 'caseconverta' ); ?></h1>

			<form method="post" action="options.php">
				<?php settings_fields( 'caseconverta' ); ?>
				<input type="hidden" name="<?php echo esc_attr( $name ); ?>[_form]" value="1">

				<h2 class="title"><?php esc_html_e( 'Tools enabled site-wide', 'caseconverta' ); ?></h2>
				<p><?php esc_html_e( 'Unchecked tools are hidden everywhere. You can also hide tools on a single page (“CaseConverta” box in the page editor) or on a single widget/shortcode.', 'caseconverta' ); ?></p>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Tools', 'caseconverta' ); ?></th>
						<td>
							<fieldset>
								<legend class="screen-reader-text"><?php esc_html_e( 'Tools', 'caseconverta' ); ?></legend>
								<?php foreach ( $tools as $id => $tool ) : ?>
									<label style="display:block;margin-bottom:6px">
										<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[enabled_tools][]" value="<?php echo esc_attr( $id ); ?>" <?php checked( ! in_array( $id, $settings['disabled_tools'], true ) ); ?>>
										<strong><?php echo esc_html( $tool['name'] ); ?></strong>
										<code><?php echo esc_html( $id ); ?></code>
									</label>
								<?php endforeach; ?>
							</fieldset>
						</td>
					</tr>
				</table>

				<h2 class="title"><?php esc_html_e( 'Display', 'caseconverta' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Formats before typing', 'caseconverta' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[preview]" value="1" <?php checked( $settings['preview'] ); ?>>
								<?php esc_html_e( 'Show the format cards (name + explanation) before the visitor types anything', 'caseconverta' ); ?>
							</label>
							<p class="description"><?php esc_html_e( 'Recommended for SEO: search engines can read every format and its description. When unchecked, cards appear only once text is typed (original behaviour).', 'caseconverta' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Counters', 'caseconverta' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[stats]" value="1" <?php checked( $settings['stats'] ); ?>>
								<?php esc_html_e( 'Show character and word counters', 'caseconverta' ); ?>
							</label>
						</td>
					</tr>
				</table>

				<h2 class="title"><?php esc_html_e( 'SEO', 'caseconverta' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Structured data', 'caseconverta' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[schema]" value="1" <?php checked( $settings['schema'] ); ?>>
								<?php esc_html_e( 'Output Schema.org “WebApplication” JSON-LD (once per page)', 'caseconverta' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="ccv-schema-name"><?php esc_html_e( 'Application name', 'caseconverta' ); ?></label></th>
						<td>
							<input type="text" class="regular-text" id="ccv-schema-name" name="<?php echo esc_attr( $name ); ?>[schema_name]" value="<?php echo esc_attr( $settings['schema_name'] ); ?>" placeholder="<?php esc_attr_e( 'Case Converter', 'caseconverta' ); ?>">
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="ccv-schema-desc"><?php esc_html_e( 'Application description', 'caseconverta' ); ?></label></th>
						<td>
							<textarea class="large-text" rows="3" id="ccv-schema-desc" name="<?php echo esc_attr( $name ); ?>[schema_description]" placeholder="<?php esc_attr_e( 'Free online tool to convert text to uppercase, lowercase, title case, sentence case, camelCase, snake_case, kebab-case and more.', 'caseconverta' ); ?>"><?php echo esc_textarea( $settings['schema_description'] ); ?></textarea>
						</td>
					</tr>
				</table>

				<h2 class="title"><?php esc_html_e( 'Performance', 'caseconverta' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Asset loading', 'caseconverta' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[load_everywhere]" value="1" <?php checked( $settings['load_everywhere'] ); ?>>
								<?php esc_html_e( 'Load CSS/JS on every page', 'caseconverta' ); ?>
							</label>
							<p class="description"><?php esc_html_e( 'Leave unchecked: assets (≈ 40 KB, deferred JS) only load on pages that contain the converter. Check it only if the converter sits in a header/footer/popup template and looks unstyled.', 'caseconverta' ); ?></p>
						</td>
					</tr>
				</table>

				<?php submit_button(); ?>
			</form>

			<hr>
			<h2><?php esc_html_e( 'How to use', 'caseconverta' ); ?></h2>
			<p>
				<?php esc_html_e( 'Elementor: search for the “Case Converter” widget. Anywhere else: use the shortcode', 'caseconverta' ); ?>
				<code>[caseconverta]</code>
			</p>
			<table class="widefat striped" style="max-width:900px">
				<thead><tr><th><?php esc_html_e( 'Shortcode attribute', 'caseconverta' ); ?></th><th><?php esc_html_e( 'Example', 'caseconverta' ); ?></th></tr></thead>
				<tbody>
					<tr><td><?php esc_html_e( 'Hide some tools', 'caseconverta' ); ?></td><td><code>[caseconverta hide="alternating,inverse"]</code></td></tr>
					<tr><td><?php esc_html_e( 'Show only some tools', 'caseconverta' ); ?></td><td><code>[caseconverta show="uppercase,lowercase,title"]</code></td></tr>
					<tr><td><?php esc_html_e( 'Ignore the page rules', 'caseconverta' ); ?></td><td><code>[caseconverta page_rules="no"]</code></td></tr>
					<tr><td><?php esc_html_e( 'Heading and intro', 'caseconverta' ); ?></td><td><code>[caseconverta title="Case Converter" title_tag="h1" intro="Convert any text in one click."]</code></td></tr>
					<tr><td><?php esc_html_e( 'Heading levels', 'caseconverta' ); ?></td><td><code>[caseconverta formats_tag="h2" card_tag="h3"]</code></td></tr>
					<tr><td><?php esc_html_e( 'Texts', 'caseconverta' ); ?></td><td><code>[caseconverta placeholder="…" subtitle="…"]</code></td></tr>
					<tr><td><?php esc_html_e( 'Heading alignment', 'caseconverta' ); ?></td><td><code>[caseconverta title="Case Converter" align="center"]</code></td></tr>
					<tr><td><?php esc_html_e( 'Options', 'caseconverta' ); ?></td><td><code>[caseconverta header="no" stats="no" preview="no" schema="no"]</code></td></tr>
				</tbody>
			</table>
			<p class="description">
				<?php esc_html_e( 'Tool IDs:', 'caseconverta' ); ?>
				<code><?php echo esc_html( implode( ', ', CCV_Tools::ids() ) ); ?></code>
			</p>

			<?php $this->render_rules_overview(); ?>
		</div>
		<?php
	}

	private function render_rules_overview() {
		$posts = get_posts(
			array(
				'post_type'        => $this->post_types(),
				'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'posts_per_page'   => 200,
				'meta_key'         => CCV_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'orderby'          => 'title',
				'order'            => 'ASC',
				'suppress_filters' => false,
			)
		);
		$tools = CCV_Tools::options();
		?>
		<h2><?php esc_html_e( 'Pages with hidden tools', 'caseconverta' ); ?></h2>
		<?php if ( empty( $posts ) ) : ?>
			<p><?php esc_html_e( 'No page-specific rule yet. Open a page in the WordPress editor and use the “CaseConverta” box in the sidebar.', 'caseconverta' ); ?></p>
		<?php else : ?>
			<table class="widefat striped" style="max-width:900px">
				<thead><tr><th><?php esc_html_e( 'Page', 'caseconverta' ); ?></th><th><?php esc_html_e( 'Hidden tools', 'caseconverta' ); ?></th></tr></thead>
				<tbody>
				<?php foreach ( $posts as $post ) : ?>
					<?php
					$hidden = CCV_Tools::hidden_on_post( $post->ID );
					if ( ! $hidden ) {
						continue;
					}
					$labels = array_map(
						static function ( $id ) use ( $tools ) {
							return $tools[ $id ];
						},
						$hidden
					);
					$edit   = get_edit_post_link( $post->ID );
					?>
					<tr>
						<td>
							<?php if ( $edit ) : ?>
								<a href="<?php echo esc_url( $edit ); ?>"><?php echo esc_html( get_the_title( $post ) ? get_the_title( $post ) : '#' . $post->ID ); ?></a>
							<?php else : ?>
								<?php echo esc_html( get_the_title( $post ) ); ?>
							<?php endif; ?>
						</td>
						<td><?php echo esc_html( implode( ', ', $labels ) ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
		<?php
	}

	/* ---------- Per-page meta box ---------- */

	/**
	 * @return string[]
	 */
	private function post_types() {
		$types = get_post_types( array( 'public' => true ), 'names' );
		unset( $types['attachment'], $types['elementor_library'] );
		return array_values( apply_filters( 'caseconverta_meta_box_post_types', $types ) );
	}

	public function add_meta_box() {
		foreach ( $this->post_types() as $type ) {
			add_meta_box(
				'caseconverta-tools',
				__( 'CaseConverta – hide tools', 'caseconverta' ),
				array( $this, 'render_meta_box' ),
				$type,
				'side',
				'default'
			);
		}
	}

	/**
	 * @param WP_Post $post Current post.
	 */
	public function render_meta_box( $post ) {
		$hidden   = CCV_Tools::hidden_on_post( $post->ID );
		$disabled = CCV_Plugin::settings()['disabled_tools'];

		wp_nonce_field( 'caseconverta_meta', 'caseconverta_meta_nonce' );
		?>
		<p class="description" style="margin-top:0">
			<?php esc_html_e( 'Checked tools are hidden on this page only, for every converter it shows (shortcode, Elementor widget, Elementor template).', 'caseconverta' ); ?>
		</p>
		<input type="hidden" name="caseconverta_hidden_tools_present" value="1">
		<?php foreach ( CCV_Tools::all() as $id => $tool ) : ?>
			<?php $is_global_off = in_array( $id, $disabled, true ); ?>
			<?php if ( $is_global_off && in_array( $id, $hidden, true ) ) : ?>
				<?php // Disabled checkboxes are not submitted: keep this page rule if the tool is re-enabled later. ?>
				<input type="hidden" name="caseconverta_hidden_tools[]" value="<?php echo esc_attr( $id ); ?>">
			<?php endif; ?>
			<label style="display:block;margin:4px 0;<?php echo $is_global_off ? 'opacity:.55' : ''; ?>">
				<input type="checkbox" name="caseconverta_hidden_tools[]" value="<?php echo esc_attr( $id ); ?>" <?php checked( in_array( $id, $hidden, true ) || $is_global_off ); ?> <?php disabled( $is_global_off ); ?>>
				<?php echo esc_html( $tool['name'] ); ?>
				<?php if ( $is_global_off ) : ?>
					<em>(<?php esc_html_e( 'disabled site-wide', 'caseconverta' ); ?>)</em>
				<?php endif; ?>
			</label>
		<?php endforeach; ?>
		<?php
	}

	/**
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 */
	public function save_meta_box( $post_id, $post ) {
		if ( ! isset( $_POST['caseconverta_meta_nonce'], $_POST['caseconverta_hidden_tools_present'] ) ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['caseconverta_meta_nonce'] ) ), 'caseconverta_meta' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$raw    = isset( $_POST['caseconverta_hidden_tools'] ) ? (array) wp_unslash( $_POST['caseconverta_hidden_tools'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized below.
		$hidden = CCV_Tools::sanitize_list( array_map( 'sanitize_key', $raw ) );

		if ( $hidden ) {
			update_post_meta( $post_id, CCV_META, $hidden );
		} else {
			delete_post_meta( $post_id, CCV_META );
		}
	}
}
