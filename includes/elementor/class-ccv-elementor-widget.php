<?php
/**
 * Elementor "Case Converter" widget.
 *
 * @package CaseConverta
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

class CCV_Elementor_Widget extends Widget_Base {

	public function get_name() {
		return 'caseconverta';
	}

	public function get_title() {
		return esc_html__( 'Case Converter', 'caseconverta' );
	}

	public function get_icon() {
		return 'eicon-text-field';
	}

	public function get_categories() {
		return array( 'general' );
	}

	public function get_keywords() {
		return array( 'case', 'converter', 'text', 'uppercase', 'lowercase', 'camelcase', 'snake', 'kebab', 'caseconverta', 'majuscule', 'minuscule' );
	}

	public function get_style_depends() {
		return array( 'caseconverta' );
	}

	public function get_script_depends() {
		return array( 'caseconverta' );
	}

	/**
	 * Output depends on page-level rules, so Elementor must not cache it.
	 */
	protected function is_dynamic_content(): bool {
		return true;
	}

	private static function tag_options( $with_paragraph = false ) {
		$tags = array(
			'h1'  => 'H1',
			'h2'  => 'H2',
			'h3'  => 'H3',
			'h4'  => 'H4',
			'h5'  => 'H5',
			'h6'  => 'H6',
			'div' => 'div',
		);
		if ( $with_paragraph ) {
			$tags['p'] = 'p';
		}
		return $tags;
	}

	private static function default_yes_no() {
		return array(
			''    => esc_html__( 'Default (global settings)', 'caseconverta' ),
			'yes' => esc_html__( 'Yes', 'caseconverta' ),
			'no'  => esc_html__( 'No', 'caseconverta' ),
		);
	}

	protected function register_controls() {
		$tools = CCV_Tools::options();

		/* ---------------- Content: tools ---------------- */
		$this->start_controls_section(
			'section_tools',
			array(
				'label' => esc_html__( 'Tools', 'caseconverta' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'tools_mode',
			array(
				'label'   => esc_html__( 'Tools to display', 'caseconverta' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => array(
					'default' => esc_html__( 'Site-wide tools (minus hidden ones)', 'caseconverta' ),
					'only'    => esc_html__( 'Only the selected tools', 'caseconverta' ),
				),
			)
		);

		$this->add_control(
			'tools_hide',
			array(
				'label'       => esc_html__( 'Hide these tools', 'caseconverta' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => $tools,
				'default'     => array(),
				'condition'   => array( 'tools_mode' => 'default' ),
			)
		);

		$this->add_control(
			'tools_only',
			array(
				'label'       => esc_html__( 'Show only these tools', 'caseconverta' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => $tools,
				'default'     => array(),
				'condition'   => array( 'tools_mode' => 'only' ),
			)
		);

		$this->add_control(
			'page_rules',
			array(
				'label'        => esc_html__( 'Apply page rules', 'caseconverta' ),
				'description'  => esc_html__( 'Also hide the tools checked in the page’s “CaseConverta” box (useful when this widget is in a Theme Builder template shared by several pages).', 'caseconverta' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'tools_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => sprintf(
					/* translators: %s: settings page URL. */
					__( 'Tools disabled site-wide are managed in <a href="%s" target="_blank">Settings › CaseConverta</a>.', 'caseconverta' ),
					esc_url( admin_url( 'options-general.php?page=caseconverta' ) )
				),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);

		$this->end_controls_section();

		/* ---------------- Content: texts & SEO ---------------- */
		$this->start_controls_section(
			'section_texts',
			array(
				'label' => esc_html__( 'Texts & SEO', 'caseconverta' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Heading', 'caseconverta' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'e.g. Free online case converter', 'caseconverta' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'     => esc_html__( 'Heading tag', 'caseconverta' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h2',
				'options'   => self::tag_options( true ),
				'condition' => array( 'title!' => '' ),
			)
		);

		$this->add_control(
			'intro',
			array(
				'label'   => esc_html__( 'Intro text', 'caseconverta' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => '',
				'rows'    => 3,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'placeholder',
			array(
				'label'       => esc_html__( 'Text area placeholder', 'caseconverta' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Type or paste your text here...', 'caseconverta' ),
				'label_block' => true,
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'       => esc_html__( 'Formats subtitle', 'caseconverta' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Copy any format with a single click.', 'caseconverta' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'formats_tag',
			array(
				'label'     => esc_html__( '“Formats available” tag', 'caseconverta' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h2',
				'options'   => self::tag_options( true ),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'card_tag',
			array(
				'label'   => esc_html__( 'Format name tag', 'caseconverta' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => self::tag_options(),
			)
		);

		$this->end_controls_section();

		/* ---------------- Content: display ---------------- */
		$this->start_controls_section(
			'section_display',
			array(
				'label' => esc_html__( 'Display', 'caseconverta' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_header',
			array(
				'label'        => esc_html__( 'Formats header', 'caseconverta' ),
				'description'  => esc_html__( '“12 Formats Available” + subtitle, above the cards.', 'caseconverta' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'preview',
			array(
				'label'       => esc_html__( 'Show formats before typing', 'caseconverta' ),
				'description' => esc_html__( 'Recommended for SEO: format names and explanations are visible and crawlable.', 'caseconverta' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'options'     => self::default_yes_no(),
			)
		);

		$this->add_control(
			'stats',
			array(
				'label'   => esc_html__( 'Character / word counters', 'caseconverta' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => self::default_yes_no(),
			)
		);

		$this->add_control(
			'schema',
			array(
				'label'   => esc_html__( 'JSON-LD structured data', 'caseconverta' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => self::default_yes_no(),
			)
		);

		$this->end_controls_section();

		/* ---------------- Style: heading & description ---------------- */
		$this->start_controls_section(
			'section_style_heading',
			array(
				'label' => esc_html__( 'Heading & description', 'caseconverta' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'heading_align',
			array(
				'label'     => esc_html__( 'Alignment', 'caseconverta' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'caseconverta' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'caseconverta' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'caseconverta' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array( '{{WRAPPER}} .ccv-title, {{WRAPPER}} .ccv-intro' => 'text-align: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'heading_title_label',
			array(
				'label'     => esc_html__( 'Heading', 'caseconverta' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Color', 'caseconverta' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ccv-title' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .ccv-title',
			)
		);

		$this->add_responsive_control(
			'title_spacing',
			array(
				'label'      => esc_html__( 'Spacing below', 'caseconverta' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'selectors'  => array( '{{WRAPPER}} .ccv-title' => 'margin-bottom: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'heading_intro_label',
			array(
				'label'     => esc_html__( 'Description (intro text)', 'caseconverta' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'intro_color',
			array(
				'label'     => esc_html__( 'Color', 'caseconverta' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ccv-intro' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'intro_typography',
				'selector' => '{{WRAPPER}} .ccv-intro',
			)
		);

		$this->add_responsive_control(
			'intro_spacing',
			array(
				'label'      => esc_html__( 'Spacing below', 'caseconverta' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'selectors'  => array( '{{WRAPPER}} .ccv-intro' => 'margin-bottom: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();

		/* ---------------- Style: container ---------------- */
		$this->start_controls_section(
			'section_style_container',
			array(
				'label' => esc_html__( 'Container', 'caseconverta' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'container_bg',
			array(
				'label'     => esc_html__( 'Background', 'caseconverta' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ccv-root' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'container_padding',
			array(
				'label'      => esc_html__( 'Padding', 'caseconverta' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array( '{{WRAPPER}} .ccv-root' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'max_width',
			array(
				'label'      => esc_html__( 'Max width', 'caseconverta' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 320, 'max' => 2000 ),
					'%'  => array( 'min' => 10, 'max' => 100 ),
				),
				'selectors'  => array( '{{WRAPPER}} .ccv-container' => 'max-width: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label'     => esc_html__( 'Text color', 'caseconverta' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ccv-root' => '--ccv-text: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'muted_color',
			array(
				'label'     => esc_html__( 'Secondary text color', 'caseconverta' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ccv-root' => '--ccv-muted: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();

		/* ---------------- Style: input ---------------- */
		$this->start_controls_section(
			'section_style_input',
			array(
				'label' => esc_html__( 'Text area & cards', 'caseconverta' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_bg',
			array(
				'label'     => esc_html__( 'Card background', 'caseconverta' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ccv-root' => '--ccv-card: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Text area radius', 'caseconverta' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array( '{{WRAPPER}} .ccv-root' => '--ccv-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'textarea_height',
			array(
				'label'      => esc_html__( 'Text area height', 'caseconverta' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 100, 'max' => 800 ),
					'vh' => array( 'min' => 10, 'max' => 90 ),
				),
				'selectors'  => array( '{{WRAPPER}} .ccv-root' => '--ccv-textarea-h: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'input_font_size',
			array(
				'label'       => esc_html__( 'Text size', 'caseconverta' ),
				'description' => esc_html__( 'Text area, and the result when only one tool is shown.', 'caseconverta' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array( 'px' => array( 'min' => 12, 'max' => 40 ) ),
				'selectors'   => array( '{{WRAPPER}} .ccv-root' => '--ccv-input-size: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'     => esc_html__( 'Columns', 'caseconverta' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''  => esc_html__( 'Default', 'caseconverta' ),
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
				'selectors' => array( '{{WRAPPER}} .ccv-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));' ),
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Gap between cards', 'caseconverta' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'selectors'  => array( '{{WRAPPER}} .ccv-root' => '--ccv-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();

		/* ---------------- Style: accents ---------------- */
		$this->start_controls_section(
			'section_style_accent',
			array(
				'label' => esc_html__( 'Accent colors', 'caseconverta' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'primary_1',
			array(
				'label'     => esc_html__( '“Select” button – background', 'caseconverta' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ccv-root' => '--ccv-select-bg: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'primary_2',
			array(
				'label'     => esc_html__( '“Select” button – hover', 'caseconverta' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ccv-root' => '--ccv-select-hover: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'link_color',
			array(
				'label'     => esc_html__( '“View full text” link', 'caseconverta' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ccv-root' => '--ccv-link: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'scroll_color',
			array(
				'label'     => esc_html__( 'Scrollbar', 'caseconverta' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ccv-root' => '--ccv-scroll: {{VALUE}}; --ccv-scroll-hover: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$args = array(
			'page_rules'  => isset( $s['page_rules'] ) && 'yes' === $s['page_rules'],
			'title'       => isset( $s['title'] ) ? (string) $s['title'] : '',
			'title_tag'   => isset( $s['title_tag'] ) ? $s['title_tag'] : 'h2',
			'intro'       => isset( $s['intro'] ) ? (string) $s['intro'] : '',
			'formats_tag' => isset( $s['formats_tag'] ) ? $s['formats_tag'] : 'h2',
			'card_tag'    => isset( $s['card_tag'] ) ? $s['card_tag'] : 'h3',
			'header'      => ! isset( $s['show_header'] ) || 'yes' === $s['show_header'],
		);

		if ( isset( $s['tools_mode'] ) && 'only' === $s['tools_mode'] ) {
			$args['show'] = isset( $s['tools_only'] ) ? (array) $s['tools_only'] : array();
			if ( empty( $args['show'] ) ) {
				// "Only" mode with nothing selected: show nothing rather than everything.
				$args['show'] = array();
				$args['hide'] = CCV_Tools::ids();
			}
		} else {
			$args['hide'] = isset( $s['tools_hide'] ) ? (array) $s['tools_hide'] : array();
		}

		foreach ( array( 'placeholder', 'subtitle' ) as $key ) {
			if ( ! empty( $s[ $key ] ) ) {
				$args[ $key ] = (string) $s[ $key ];
			}
		}

		foreach ( array( 'preview', 'stats', 'schema' ) as $key ) {
			if ( ! empty( $s[ $key ] ) ) {
				$args[ $key ] = 'yes' === $s[ $key ];
			}
		}

		echo CCV_Renderer::render( $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the renderer.
	}
}
