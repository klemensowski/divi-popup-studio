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
			if ( empty( $modules[ $slug ] ) || ! is_object( $modules[ $slug ] ) ) {
				continue;
			}

			if ( ! isset( $modules[ $slug ]->settings_modal_toggles ) || ! is_array( $modules[ $slug ]->settings_modal_toggles ) ) {
				$modules[ $slug ]->settings_modal_toggles = array();
			}

			if ( ! isset( $modules[ $slug ]->settings_modal_toggles['general'] ) || ! is_array( $modules[ $slug ]->settings_modal_toggles['general'] ) ) {
				$modules[ $slug ]->settings_modal_toggles['general'] = array();
			}

			if ( ! isset( $modules[ $slug ]->settings_modal_toggles['general']['toggles'] ) || ! is_array( $modules[ $slug ]->settings_modal_toggles['general']['toggles'] ) ) {
				$modules[ $slug ]->settings_modal_toggles['general']['toggles'] = array();
			}

			$modules[ $slug ]->settings_modal_toggles['general']['toggles']['dps_popup_studio'] = esc_html__( 'Pop-up Studio Settings', 'divi-popup-studio' );

			if ( ! isset( $modules[ $slug ]->fields_unprocessed ) || ! is_array( $modules[ $slug ]->fields_unprocessed ) ) {
				$modules[ $slug ]->fields_unprocessed = array();
			}

			foreach ( self::get_popup_fields() as $key => $field ) {
				$modules[ $slug ]->fields_unprocessed[ $key ] = $field;
			}
		}

		return $modules;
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

		if ( 'on' !== self::prop( $props, 'dps_popup_enabled', 'off' ) ) {
			return $output;
		}

		if ( self::is_builder_context() ) {
			return $output;
		}

		$id = sanitize_title( self::prop( $props, 'dps_popup_id', '' ) );

		if ( empty( $id ) ) {
			$id = 'dps-popup-' . substr( md5( wp_json_encode( $props ) . $render_slug ), 0, 10 );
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
