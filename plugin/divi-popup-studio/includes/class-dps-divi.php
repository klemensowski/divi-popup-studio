<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DPS_Divi {
	/**
	 * Register Divi integration hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'et_pb_all_fields_unprocessed_et_pb_section', array( __CLASS__, 'add_section_fields' ) );
		add_filter( 'et_pb_all_fields_unprocessed_et_pb_row', array( __CLASS__, 'add_row_fields' ) );
		add_filter( 'et_pb_all_fields_unprocessed_et_pb_row_inner', array( __CLASS__, 'add_row_fields' ) );
		add_filter( 'et_builder_get_parent_modules', array( __CLASS__, 'inject_builder_module_settings' ), 20 );
		add_filter( 'et_module_shortcode_output', array( __CLASS__, 'filter_section_output' ), 10, 3 );
		add_filter( 'render_block', array( __CLASS__, 'filter_block_output' ), 10, 2 );
	}

	/**
	 * Add popup controls to Divi sections.
	 *
	 * @param array $fields Existing fields.
	 * @return array
	 */
	public static function add_section_fields( $fields ) {
		return self::add_popup_fields( $fields );
	}

	/**
	 * Add popup controls to Divi rows.
	 *
	 * @param array $fields Existing fields.
	 * @return array
	 */
	public static function add_row_fields( $fields ) {
		return self::add_popup_fields( $fields );
	}

	/**
	 * Add popup controls to a Divi element.
	 *
	 * @param array $fields Existing fields.
	 * @return array
	 */
	private static function add_popup_fields( $fields ) {
		foreach ( self::get_popup_fields() as $key => $field ) {
			$fields[ $key ] = $field;
		}

		return $fields;
	}

	/**
	 * Make the Visual Builder aware of the custom toggle and fields.
	 *
	 * Some Divi versions render built-in element settings from cached parent module
	 * definitions, so the field filters alone are not always enough.
	 *
	 * @param array $modules Registered Divi parent modules.
	 * @return array
	 */
	public static function inject_builder_module_settings( $modules ) {
		foreach ( array( 'et_pb_section', 'et_pb_row', 'et_pb_row_inner' ) as $slug ) {
			if ( empty( $modules[ $slug ] ) || ( ! is_object( $modules[ $slug ] ) && ! is_array( $modules[ $slug ] ) ) ) {
				continue;
			}

			if ( is_object( $modules[ $slug ] ) ) {
				if ( ! isset( $modules[ $slug ]->settings_modal_toggles ) || ! is_array( $modules[ $slug ]->settings_modal_toggles ) ) {
					$modules[ $slug ]->settings_modal_toggles = array();
				}

				self::inject_popup_toggle( $modules[ $slug ]->settings_modal_toggles );

				if ( ! isset( $modules[ $slug ]->fields_unprocessed ) || ! is_array( $modules[ $slug ]->fields_unprocessed ) ) {
					$modules[ $slug ]->fields_unprocessed = array();
				}

				foreach ( self::get_popup_fields() as $key => $field ) {
					$modules[ $slug ]->fields_unprocessed[ $key ] = $field;
				}

				continue;
			}

			if ( ! isset( $modules[ $slug ]['settings_modal_toggles'] ) || ! is_array( $modules[ $slug ]['settings_modal_toggles'] ) ) {
				$modules[ $slug ]['settings_modal_toggles'] = array();
			}

			self::inject_popup_toggle( $modules[ $slug ]['settings_modal_toggles'] );

			if ( ! isset( $modules[ $slug ]['fields_unprocessed'] ) || ! is_array( $modules[ $slug ]['fields_unprocessed'] ) ) {
				$modules[ $slug ]['fields_unprocessed'] = array();
			}

			foreach ( self::get_popup_fields() as $key => $field ) {
				$modules[ $slug ]['fields_unprocessed'][ $key ] = $field;
			}
		}

		return $modules;
	}

	/**
	 * Add the Popup Studio toggle to a Divi module settings toggle array.
	 *
	 * @param array $toggles Settings modal toggles, passed by reference.
	 * @return void
	 */
	private static function inject_popup_toggle( &$toggles ) {
		if ( ! isset( $toggles['general'] ) || ! is_array( $toggles['general'] ) ) {
			$toggles['general'] = array();
		}

		if ( ! isset( $toggles['general']['toggles'] ) || ! is_array( $toggles['general']['toggles'] ) ) {
			$toggles['general']['toggles'] = array();
		}

		$toggles['general']['toggles']['dps_popup_studio'] = esc_html__( 'Pop-up Studio Settings', 'divi-popup-studio' );
	}

	/**
	 * Shared popup fields for supported Divi elements.
	 *
	 * @return array
	 */
	private static function get_popup_fields() {
		return array(
			'dps_popup_enabled' => array(
			'label'           => esc_html__( 'Use as Popup', 'divi-popup-studio' ),
			'type'            => 'yes_no_button',
			'option_category' => 'basic_option',
			'options'         => array(
				'off' => esc_html__( 'No', 'divi-popup-studio' ),
				'on'  => esc_html__( 'Yes', 'divi-popup-studio' ),
			),
			'default'         => 'off',
			'tab_slug'        => 'general',
			'toggle_slug'     => 'dps_popup_studio',
			'description'     => esc_html__( 'Hide this element in the page layout and display it as a lightbox popup.', 'divi-popup-studio' ),
			),
			'dps_popup_id' => array(
			'label'           => esc_html__( 'Popup ID', 'divi-popup-studio' ),
			'type'            => 'text',
			'option_category' => 'basic_option',
			'tab_slug'        => 'general',
			'toggle_slug'     => 'dps_popup_studio',
			'show_if'         => array( 'dps_popup_enabled' => 'on' ),
			'description'     => esc_html__( 'Optional unique ID for manual triggers and frequency rules. Example: newsletter-popup.', 'divi-popup-studio' ),
			),
			'dps_keep_in_layout' => array(
			'label'           => esc_html__( 'Keep In Page Layout', 'divi-popup-studio' ),
			'type'            => 'yes_no_button',
			'option_category' => 'basic_option',
			'options'         => array(
				'off' => esc_html__( 'No', 'divi-popup-studio' ),
				'on'  => esc_html__( 'Yes', 'divi-popup-studio' ),
			),
			'default'         => 'off',
			'tab_slug'        => 'general',
			'toggle_slug'     => 'dps_popup_studio',
			'show_if'         => array( 'dps_popup_enabled' => 'on' ),
			'description'     => esc_html__( 'When enabled, the element stays in the page layout and a rendered copy is also used for the popup.', 'divi-popup-studio' ),
			),
			'dps_trigger' => array(
			'label'           => esc_html__( 'Popup Trigger', 'divi-popup-studio' ),
			'type'            => 'select',
			'option_category' => 'basic_option',
			'options'         => array(
				'page_load'   => esc_html__( 'Page load', 'divi-popup-studio' ),
				'time_delay'  => esc_html__( 'After time delay', 'divi-popup-studio' ),
				'scroll'      => esc_html__( 'After scroll distance', 'divi-popup-studio' ),
				'exit_intent' => esc_html__( 'Exit intent', 'divi-popup-studio' ),
				'manual'      => esc_html__( 'Manual selector', 'divi-popup-studio' ),
			),
			'default'         => 'page_load',
			'tab_slug'        => 'general',
			'toggle_slug'     => 'dps_popup_studio',
			'show_if'         => array( 'dps_popup_enabled' => 'on' ),
			),
			'dps_delay' => array(
			'label'           => esc_html__( 'Delay Seconds', 'divi-popup-studio' ),
			'type'            => 'text',
			'option_category' => 'basic_option',
			'default'         => '2',
			'tab_slug'        => 'general',
			'toggle_slug'     => 'dps_popup_studio',
			'show_if'         => array( 'dps_popup_enabled' => 'on' ),
			'description'     => esc_html__( 'Used by page-load and time-delay triggers.', 'divi-popup-studio' ),
			),
			'dps_scroll_percent' => array(
			'label'           => esc_html__( 'Scroll Percent', 'divi-popup-studio' ),
			'type'            => 'range',
			'option_category' => 'basic_option',
			'default'         => '50',
			'range_settings'  => array(
				'min'  => '1',
				'max'  => '100',
				'step' => '1',
			),
			'tab_slug'        => 'general',
			'toggle_slug'     => 'dps_popup_studio',
			'show_if'         => array( 'dps_popup_enabled' => 'on' ),
			),
			'dps_manual_selector' => array(
			'label'           => esc_html__( 'Manual Trigger Selector', 'divi-popup-studio' ),
			'type'            => 'text',
			'option_category' => 'basic_option',
			'default'         => '',
			'tab_slug'        => 'general',
			'toggle_slug'     => 'dps_popup_studio',
			'show_if'         => array( 'dps_popup_enabled' => 'on' ),
			'description'     => esc_html__( 'CSS selector that opens this popup when clicked. Example: .open-newsletter', 'divi-popup-studio' ),
			),
			'dps_frequency' => array(
			'label'           => esc_html__( 'Display Frequency', 'divi-popup-studio' ),
			'type'            => 'select',
			'option_category' => 'basic_option',
			'options'         => array(
				'always'  => esc_html__( 'Every trigger', 'divi-popup-studio' ),
				'once'    => esc_html__( 'One time', 'divi-popup-studio' ),
				'daily'   => esc_html__( 'Once per day', 'divi-popup-studio' ),
				'weekly'  => esc_html__( 'Once per week', 'divi-popup-studio' ),
				'monthly' => esc_html__( 'Once per month', 'divi-popup-studio' ),
			),
			'default'         => 'always',
			'tab_slug'        => 'general',
			'toggle_slug'     => 'dps_popup_studio',
			'show_if'         => array( 'dps_popup_enabled' => 'on' ),
			'description'     => esc_html__( 'Uses a browser cookie for one-time, daily, weekly, and monthly display limits.', 'divi-popup-studio' ),
			),
			'dps_priority' => array(
			'label'           => esc_html__( 'Popup Priority', 'divi-popup-studio' ),
			'type'            => 'text',
			'option_category' => 'basic_option',
			'default'         => '10',
			'tab_slug'        => 'general',
			'toggle_slug'     => 'dps_popup_studio',
			'show_if'         => array( 'dps_popup_enabled' => 'on' ),
			'description'     => esc_html__( 'Lower numbers open first when multiple popups trigger close together.', 'divi-popup-studio' ),
			),
			'dps_overlay_color' => array(
			'label'           => esc_html__( 'Overlay Color Override', 'divi-popup-studio' ),
			'type'            => 'color-alpha',
			'option_category' => 'basic_option',
			'default'         => '',
			'tab_slug'        => 'general',
			'toggle_slug'     => 'dps_popup_studio',
			'show_if'         => array( 'dps_popup_enabled' => 'on' ),
			),
		);
	}

	/**
	 * Replace enabled section output with hidden popup source markup.
	 *
	 * @param string $output Rendered module output.
	 * @param string $render_slug Divi module slug.
	 * @param object $module Divi module instance.
	 * @return string
	 */
	public static function filter_section_output( $output, $render_slug, $module ) {
		if ( ! in_array( $render_slug, array( 'et_pb_section', 'et_pb_row', 'et_pb_row_inner' ), true ) || empty( $output ) ) {
			return $output;
		}

		$props = is_object( $module ) && isset( $module->props ) && is_array( $module->props ) ? $module->props : array();

		return self::build_popup_output( $output, $render_slug, $props );
	}

	/**
	 * Support Divi 5/block-rendered content when popup props are exposed as block attributes.
	 *
	 * Divi 4 continues to use et_module_shortcode_output above. This fallback only
	 * acts when block attributes contain Popup Studio props, so it is inert on
	 * ordinary WordPress blocks and on Divi output already handled by the shortcode path.
	 *
	 * @param string $output Rendered block output.
	 * @param array  $block Parsed block data.
	 * @return string
	 */
	public static function filter_block_output( $output, $block ) {
		if ( empty( $output ) || false !== strpos( $output, 'dps-popup-source' ) || self::is_builder_context() ) {
			return $output;
		}

		$props = self::extract_popup_props_from_block( $block );

		if ( empty( $props ) || 'on' !== self::prop( $props, 'dps_popup_enabled', 'off' ) ) {
			return $output;
		}

		$block_name = isset( $block['blockName'] ) ? (string) $block['blockName'] : 'divi_block';

		return self::build_popup_output( $output, $block_name, $props );
	}

	/**
	 * Build frontend popup source markup from rendered element output and props.
	 *
	 * @param string $output Rendered output.
	 * @param string $source_id_source Stable source string for generated IDs.
	 * @param array  $props Divi props.
	 * @return string
	 */
	private static function build_popup_output( $output, $source_id_source, $props ) {
		if ( empty( $output ) || 'on' !== self::prop( $props, 'dps_popup_enabled', 'off' ) || self::is_builder_context() ) {
			return $output;
		}

		$id = sanitize_title( self::prop( $props, 'dps_popup_id', '' ) );

		if ( empty( $id ) ) {
			$id = 'dps-popup-' . substr( md5( wp_json_encode( $props ) . $source_id_source ), 0, 10 );
		}

		$config = array(
			'id'             => $id,
			'trigger'        => self::allowed_value( self::prop( $props, 'dps_trigger', 'page_load' ), array( 'page_load', 'time_delay', 'scroll', 'exit_intent', 'manual' ), 'page_load' ),
			'delay'          => max( 0, (float) self::prop( $props, 'dps_delay', '2' ) ),
			'scrollPercent'  => max( 1, min( 100, absint( self::prop( $props, 'dps_scroll_percent', '50' ) ) ) ),
			'manualSelector' => sanitize_text_field( self::prop( $props, 'dps_manual_selector', '' ) ),
			'frequency'      => self::allowed_value( self::prop( $props, 'dps_frequency', 'always' ), array( 'always', 'once', 'daily', 'weekly', 'monthly', 'session', 'local' ), 'always' ),
			'priority'       => (int) self::prop( $props, 'dps_priority', '10' ),
			'overlayColor'   => sanitize_text_field( self::prop( $props, 'dps_overlay_color', '' ) ),
		);

		$popup_source = sprintf(
			'<dialog class="dps-popup-source" id="%1$s-source" data-dps-popup="%2$s">%3$s</dialog>',
			esc_attr( $id ),
			esc_attr( wp_json_encode( $config ) ),
			$output
		);

		if ( 'on' === self::prop( $props, 'dps_keep_in_layout', 'off' ) ) {
			return $output . $popup_source;
		}

		return $popup_source;
	}

	/**
	 * Pull Popup Studio props out of a parsed block's nested attributes.
	 *
	 * Divi 5 stores module data in nested structures, and the exact shape has
	 * changed during its rollout. This recursive extractor only collects known
	 * dps_* keys and normalizes common responsive/value wrappers.
	 *
	 * @param array $block Parsed block data.
	 * @return array
	 */
	private static function extract_popup_props_from_block( $block ) {
		$props = array();

		if ( ! is_array( $block ) ) {
			return $props;
		}

		if ( isset( $block['attrs'] ) && is_array( $block['attrs'] ) ) {
			self::collect_popup_props( $block['attrs'], $props );
		}

		return $props;
	}

	/**
	 * Recursively collect known Popup Studio attributes.
	 *
	 * @param mixed $value Current value.
	 * @param array $props Collected props, passed by reference.
	 * @return void
	 */
	private static function collect_popup_props( $value, &$props ) {
		if ( ! is_array( $value ) ) {
			return;
		}

		$allowed_keys = array(
			'dps_popup_enabled',
			'dps_popup_id',
			'dps_keep_in_layout',
			'dps_trigger',
			'dps_delay',
			'dps_scroll_percent',
			'dps_manual_selector',
			'dps_frequency',
			'dps_priority',
			'dps_overlay_color',
		);

		foreach ( $value as $key => $child ) {
			$prop_key = is_string( $key ) ? self::normalize_prop_key( $key, $allowed_keys ) : '';

			if ( $prop_key ) {
				$props[ $prop_key ] = self::normalize_attr_value( $child );
				continue;
			}

			if ( is_array( $child ) ) {
				self::collect_popup_props( $child, $props );
			}
		}
	}

	/**
	 * Match direct and dotted attr names such as module.meta.dps_popup_enabled.
	 *
	 * @param string $key Raw key.
	 * @param array  $allowed_keys Known Popup Studio prop names.
	 * @return string
	 */
	private static function normalize_prop_key( $key, $allowed_keys ) {
		if ( in_array( $key, $allowed_keys, true ) ) {
			return $key;
		}

		foreach ( $allowed_keys as $allowed_key ) {
			if ( substr( $key, -1 * ( strlen( $allowed_key ) + 1 ) ) === '.' . $allowed_key ) {
				return $allowed_key;
			}
		}

		return '';
	}

	/**
	 * Normalize common Divi 5 responsive/value wrappers into scalar values.
	 *
	 * @param mixed $value Raw attr value.
	 * @return mixed
	 */
	private static function normalize_attr_value( $value ) {
		if ( ! is_array( $value ) ) {
			return $value;
		}

		if ( isset( $value['desktop']['value'] ) ) {
			return $value['desktop']['value'];
		}

		if ( isset( $value['value'] ) ) {
			return $value['value'];
		}

		if ( isset( $value['innerContent'] ) ) {
			return $value['innerContent'];
		}

		return '';
	}

	/**
	 * Read a Divi prop with a default.
	 *
	 * @param array  $props Props.
	 * @param string $key Key.
	 * @param mixed  $default Default value.
	 * @return mixed
	 */
	private static function prop( $props, $key, $default ) {
		return isset( $props[ $key ] ) ? $props[ $key ] : $default;
	}

	/**
	 * Sanitize against allowed values.
	 *
	 * @param string $value Value.
	 * @param array  $allowed Allowed values.
	 * @param string $default Default.
	 * @return string
	 */
	private static function allowed_value( $value, $allowed, $default ) {
		$value = sanitize_key( $value );

		return in_array( $value, $allowed, true ) ? $value : $default;
	}

	/**
	 * Detect Divi edit contexts where popup content should stay in the layout.
	 *
	 * @return bool
	 */
	private static function is_builder_context() {
		if ( is_admin() ) {
			return true;
		}

		if ( class_exists( 'DPS_Plugin' ) && DPS_Plugin::is_builder_request() ) {
			return true;
		}

		return false;
	}

}
