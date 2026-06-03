<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once DPS_PLUGIN_DIR . 'includes/class-dps-admin.php';
require_once DPS_PLUGIN_DIR . 'includes/class-dps-divi.php';

class DPS_Plugin {
	/**
	 * Bootstrap plugin services.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'load_textdomain' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_frontend_assets' ) );

		DPS_Admin::init();
		DPS_Divi::init();
	}

	/**
	 * Load translations.
	 *
	 * @return void
	 */
	public static function load_textdomain() {
		load_plugin_textdomain( 'divi-popup-studio', false, dirname( plugin_basename( DPS_PLUGIN_FILE ) ) . '/languages' );
	}

	/**
	 * Default global display settings.
	 *
	 * @return array
	 */
	public static function get_default_settings() {
		return array(
			'overlay_color'     => 'rgba(0, 0, 0, 0.72)',
			'overlay_opacity'   => '1',
			'animation'         => 'fade_in',
			'duration'          => '420',
			'easing'            => 'ease_out',
			'popup_shadow'      => 'soft',
			'popup_radius'      => '12',
			'close_on_overlay'  => 'on',
			'close_on_escape'   => 'on',
			'show_close_button' => 'on',
			'scroll_lock'       => 'on',
			'one_at_a_time'     => 'on',
		);
	}

	/**
	 * Merge saved settings with defaults.
	 *
	 * @return array
	 */
	public static function get_settings() {
		$saved = get_option( DPS_SETTINGS_OPTION, array() );

		if ( ! is_array( $saved ) ) {
			$saved = array();
		}

		$settings = wp_parse_args( $saved, self::get_default_settings() );

		if ( ! in_array( $settings['animation'], array( 'bounce', 'flip_vertical', 'flip_horizontal', 'spin_in', 'fade_in', 'slide_top', 'slide_bottom', 'slide_left', 'slide_right' ), true ) ) {
			$settings['animation'] = 'fade_in';
		}

		if ( ! in_array( $settings['easing'], array( 'ease_in', 'ease_out', 'ease_in_out' ), true ) ) {
			$settings['easing'] = 'ease_out';
		}

		if ( ! in_array( $settings['popup_shadow'], array( 'none', 'soft', 'medium', 'strong' ), true ) ) {
			$settings['popup_shadow'] = 'soft';
		}

		return $settings;
	}

	/**
	 * Enqueue frontend behavior.
	 *
	 * @return void
	 */
	public static function enqueue_frontend_assets() {
		if ( is_admin() ) {
			return;
		}

		wp_enqueue_style(
			'dps-frontend',
			DPS_PLUGIN_URL . 'assets/css/frontend.css',
			array(),
			DPS_VERSION
		);

		if ( self::is_builder_request() ) {
			return;
		}

		wp_enqueue_script(
			'dps-frontend',
			DPS_PLUGIN_URL . 'assets/js/frontend.js',
			array(),
			DPS_VERSION,
			true
		);

		wp_localize_script(
			'dps-frontend',
			'DPSSettings',
			array(
				'defaults' => self::get_settings(),
			)
		);
	}

	/**
	 * Detect frontend requests made by the Divi Visual Builder.
	 *
	 * @return bool
	 */
	public static function is_builder_request() {
		if ( isset( $_GET['et_fb'] ) || isset( $_GET['et_bfb'] ) || isset( $_GET['et_pb_preview'] ) || isset( $_GET['divi_builder'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return true;
		}

		if ( defined( 'ET_FB_ENABLED' ) && ET_FB_ENABLED ) {
			return true;
		}

		if ( function_exists( 'et_core_is_fb_enabled' ) && et_core_is_fb_enabled() ) {
			return true;
		}

		$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( wp_doing_ajax() && $action && ( false !== strpos( $action, 'et_fb' ) || false !== strpos( $action, 'et_pb' ) || false !== strpos( $action, 'et_builder' ) || false !== strpos( $action, 'divi' ) ) ) {
			return true;
		}

		return false;
	}
}
