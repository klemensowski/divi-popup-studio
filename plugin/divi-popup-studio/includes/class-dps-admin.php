<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DPS_Admin {
	/**
	 * Register admin hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_settings_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
	}

	/**
	 * Enqueue admin settings styles and behavior.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 * @return void
	 */
	public static function enqueue_admin_assets( $hook_suffix ) {
		if ( 'settings_page_divi-popup-studio' !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			'dps-admin',
			DPS_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			DPS_VERSION
		);

		wp_enqueue_script(
			'dps-admin',
			DPS_PLUGIN_URL . 'assets/js/admin.js',
			array(),
			DPS_VERSION,
			true
		);
	}

	/**
	 * Add settings page.
	 *
	 * @return void
	 */
	public static function add_settings_page() {
		add_options_page(
			__( 'Divi Popup Studio', 'divi-popup-studio' ),
			__( 'Divi Popup Studio', 'divi-popup-studio' ),
			'manage_options',
			'divi-popup-studio',
			array( __CLASS__, 'render_settings_page' )
		);
	}

	/**
	 * Register plugin settings.
	 *
	 * @return void
	 */
	public static function register_settings() {
		register_setting(
			'dps_settings_group',
			DPS_SETTINGS_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				'default'           => DPS_Plugin::get_default_settings(),
			)
		);
	}

	/**
	 * Sanitize global settings.
	 *
	 * @param array $input Raw input.
	 * @return array
	 */
	public static function sanitize_settings( $input ) {
		$defaults = DPS_Plugin::get_default_settings();
		$input    = is_array( $input ) ? $input : array();
		$output   = array();

		$output['overlay_color']     = isset( $input['overlay_color'] ) ? self::sanitize_rgba_color( $input['overlay_color'], $defaults['overlay_color'] ) : $defaults['overlay_color'];
		$output['overlay_opacity']   = '1';
		$output['animation']         = self::sanitize_choice( $input, 'animation', array( 'bounce', 'flip_vertical', 'flip_horizontal', 'spin_in', 'fade_in', 'slide_top', 'slide_bottom', 'slide_left', 'slide_right' ), $defaults['animation'] );
		$output['duration']          = isset( $input['duration'] ) ? (string) max( 100, min( 2000, absint( $input['duration'] ) ) ) : $defaults['duration'];
		$output['easing']            = self::sanitize_choice( $input, 'easing', array( 'ease_in', 'ease_out', 'ease_in_out' ), $defaults['easing'] );
		$output['popup_shadow']      = self::sanitize_choice( $input, 'popup_shadow', array( 'none', 'soft', 'medium', 'strong' ), $defaults['popup_shadow'] );
		$output['popup_radius']      = isset( $input['popup_radius'] ) ? (string) max( 0, min( 80, absint( $input['popup_radius'] ) ) ) : $defaults['popup_radius'];
		$output['close_on_overlay']  = self::checkbox_value( $input, 'close_on_overlay' );
		$output['close_on_escape']   = self::checkbox_value( $input, 'close_on_escape' );
		$output['show_close_button'] = self::checkbox_value( $input, 'show_close_button' );
		$output['scroll_lock']       = self::checkbox_value( $input, 'scroll_lock' );
		$output['one_at_a_time']     = self::checkbox_value( $input, 'one_at_a_time' );

		if ( empty( $output['overlay_color'] ) ) {
			$output['overlay_color'] = $defaults['overlay_color'];
		}

		return $output;
	}

	/**
	 * Sanitize RGBA color strings from the admin color control.
	 *
	 * @param string $value Raw color value.
	 * @param string $default Default fallback.
	 * @return string
	 */
	private static function sanitize_rgba_color( $value, $default ) {
		$value = trim( sanitize_text_field( $value ) );

		if ( preg_match( '/^rgba\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(0|1|0?\.\d+)\s*\)$/', $value, $matches ) ) {
			$red   = max( 0, min( 255, absint( $matches[1] ) ) );
			$green = max( 0, min( 255, absint( $matches[2] ) ) );
			$blue  = max( 0, min( 255, absint( $matches[3] ) ) );
			$alpha = max( 0, min( 1, (float) $matches[4] ) );

			return sprintf( 'rgba(%d, %d, %d, %s)', $red, $green, $blue, rtrim( rtrim( number_format( $alpha, 2, '.', '' ), '0' ), '.' ) );
		}

		$hex = sanitize_hex_color( $value );

		if ( $hex ) {
			list( $red, $green, $blue ) = sscanf( $hex, '#%02x%02x%02x' );

			return sprintf( 'rgba(%d, %d, %d, 1)', $red, $green, $blue );
		}

		return $default;
	}

	/**
	 * Sanitize enum-like setting.
	 *
	 * @param array  $input Input array.
	 * @param string $key Setting key.
	 * @param array  $allowed Allowed values.
	 * @param string $default Default value.
	 * @return string
	 */
	private static function sanitize_choice( $input, $key, $allowed, $default ) {
		$value = isset( $input[ $key ] ) ? sanitize_key( $input[ $key ] ) : $default;

		return in_array( $value, $allowed, true ) ? $value : $default;
	}

	/**
	 * Normalize checkbox values.
	 *
	 * @param array  $input Input array.
	 * @param string $key Setting key.
	 * @return string
	 */
	private static function checkbox_value( $input, $key ) {
		return isset( $input[ $key ] ) && 'on' === $input[ $key ] ? 'on' : 'off';
	}

	/**
	 * Render settings page.
	 *
	 * @return void
	 */
	public static function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = DPS_Plugin::get_settings();
		$popups   = self::get_detected_popups();
		?>
		<div class="wrap dps-settings">
			<div class="dps-settings__header">
				<h1><?php esc_html_e( 'Divi Popup Studio', 'divi-popup-studio' ); ?></h1>
				<p><?php esc_html_e( 'Set default overlay, motion, and popup surface behavior for Divi sections and rows.', 'divi-popup-studio' ); ?></p>
			</div>

			<form method="post" action="options.php">
				<?php settings_fields( 'dps_settings_group' ); ?>
				<div class="dps-card">
					<h2><?php esc_html_e( 'Overlay', 'divi-popup-studio' ); ?></h2>
					<div class="dps-grid">
						<label class="dps-field dps-rgba-field">
							<span><?php esc_html_e( 'Overlay tint', 'divi-popup-studio' ); ?></span>
							<input id="dps-overlay-color" type="hidden" name="<?php echo esc_attr( DPS_SETTINGS_OPTION ); ?>[overlay_color]" value="<?php echo esc_attr( $settings['overlay_color'] ); ?>" data-dps-rgba-value />
							<div class="dps-color-row">
								<input type="color" data-dps-rgba-color />
								<input type="range" min="0" max="1" step="0.01" data-dps-rgba-alpha />
							</div>
							<output data-dps-rgba-label><?php echo esc_html( $settings['overlay_color'] ); ?></output>
						</label>
					</div>
				</div>

				<div class="dps-card">
					<h2><?php esc_html_e( 'Motion', 'divi-popup-studio' ); ?></h2>
					<div class="dps-grid">
						<label class="dps-field">
							<span><?php esc_html_e( 'Transition', 'divi-popup-studio' ); ?></span>
							<select id="dps-animation" name="<?php echo esc_attr( DPS_SETTINGS_OPTION ); ?>[animation]">
								<option value="bounce" <?php selected( $settings['animation'], 'bounce' ); ?>><?php esc_html_e( 'Bounce', 'divi-popup-studio' ); ?></option>
								<option value="flip_vertical" <?php selected( $settings['animation'], 'flip_vertical' ); ?>><?php esc_html_e( 'Flip vertical', 'divi-popup-studio' ); ?></option>
								<option value="flip_horizontal" <?php selected( $settings['animation'], 'flip_horizontal' ); ?>><?php esc_html_e( 'Flip horizontal', 'divi-popup-studio' ); ?></option>
								<option value="spin_in" <?php selected( $settings['animation'], 'spin_in' ); ?>><?php esc_html_e( 'Spin in', 'divi-popup-studio' ); ?></option>
								<option value="fade_in" <?php selected( $settings['animation'], 'fade_in' ); ?>><?php esc_html_e( 'Fade in', 'divi-popup-studio' ); ?></option>
								<option value="slide_top" <?php selected( $settings['animation'], 'slide_top' ); ?>><?php esc_html_e( 'Slide in from top', 'divi-popup-studio' ); ?></option>
								<option value="slide_bottom" <?php selected( $settings['animation'], 'slide_bottom' ); ?>><?php esc_html_e( 'Slide in from bottom', 'divi-popup-studio' ); ?></option>
								<option value="slide_left" <?php selected( $settings['animation'], 'slide_left' ); ?>><?php esc_html_e( 'Slide in from left', 'divi-popup-studio' ); ?></option>
								<option value="slide_right" <?php selected( $settings['animation'], 'slide_right' ); ?>><?php esc_html_e( 'Slide in from right', 'divi-popup-studio' ); ?></option>
							</select>
						</label>
						<label class="dps-field">
							<span><?php esc_html_e( 'Easing', 'divi-popup-studio' ); ?></span>
							<select id="dps-easing" name="<?php echo esc_attr( DPS_SETTINGS_OPTION ); ?>[easing]">
								<option value="ease_in" <?php selected( $settings['easing'], 'ease_in' ); ?>><?php esc_html_e( 'Ease-in', 'divi-popup-studio' ); ?></option>
								<option value="ease_out" <?php selected( $settings['easing'], 'ease_out' ); ?>><?php esc_html_e( 'Ease-out', 'divi-popup-studio' ); ?></option>
								<option value="ease_in_out" <?php selected( $settings['easing'], 'ease_in_out' ); ?>><?php esc_html_e( 'Ease-in-out', 'divi-popup-studio' ); ?></option>
							</select>
						</label>
						<label class="dps-field">
							<span><?php esc_html_e( 'Duration', 'divi-popup-studio' ); ?></span>
							<input id="dps-duration" type="number" min="100" max="2000" step="20" name="<?php echo esc_attr( DPS_SETTINGS_OPTION ); ?>[duration]" value="<?php echo esc_attr( $settings['duration'] ); ?>" />
						</label>
					</div>
				</div>

				<div class="dps-card">
					<h2><?php esc_html_e( 'Popup Surface', 'divi-popup-studio' ); ?></h2>
					<div class="dps-grid">
						<label class="dps-field">
							<span><?php esc_html_e( 'Shadow', 'divi-popup-studio' ); ?></span>
							<select name="<?php echo esc_attr( DPS_SETTINGS_OPTION ); ?>[popup_shadow]">
								<option value="none" <?php selected( $settings['popup_shadow'], 'none' ); ?>><?php esc_html_e( 'None', 'divi-popup-studio' ); ?></option>
								<option value="soft" <?php selected( $settings['popup_shadow'], 'soft' ); ?>><?php esc_html_e( 'Soft', 'divi-popup-studio' ); ?></option>
								<option value="medium" <?php selected( $settings['popup_shadow'], 'medium' ); ?>><?php esc_html_e( 'Medium', 'divi-popup-studio' ); ?></option>
								<option value="strong" <?php selected( $settings['popup_shadow'], 'strong' ); ?>><?php esc_html_e( 'Strong', 'divi-popup-studio' ); ?></option>
							</select>
						</label>
						<label class="dps-field">
							<span><?php esc_html_e( 'Rounded corners', 'divi-popup-studio' ); ?></span>
							<input type="number" min="0" max="80" step="1" name="<?php echo esc_attr( DPS_SETTINGS_OPTION ); ?>[popup_radius]" value="<?php echo esc_attr( $settings['popup_radius'] ); ?>" />
						</label>
					</div>
				</div>

				<div class="dps-card">
					<h2><?php esc_html_e( 'Close Behavior', 'divi-popup-studio' ); ?></h2>
					<div class="dps-switches">
						<label><input type="checkbox" name="<?php echo esc_attr( DPS_SETTINGS_OPTION ); ?>[close_on_overlay]" value="on" <?php checked( $settings['close_on_overlay'], 'on' ); ?> /> <span><?php esc_html_e( 'Close when overlay is clicked', 'divi-popup-studio' ); ?></span></label>
						<label><input type="checkbox" name="<?php echo esc_attr( DPS_SETTINGS_OPTION ); ?>[close_on_escape]" value="on" <?php checked( $settings['close_on_escape'], 'on' ); ?> /> <span><?php esc_html_e( 'Close with Escape key', 'divi-popup-studio' ); ?></span></label>
						<label><input type="checkbox" name="<?php echo esc_attr( DPS_SETTINGS_OPTION ); ?>[show_close_button]" value="on" <?php checked( $settings['show_close_button'], 'on' ); ?> /> <span><?php esc_html_e( 'Show close button', 'divi-popup-studio' ); ?></span></label>
						<label><input type="checkbox" name="<?php echo esc_attr( DPS_SETTINGS_OPTION ); ?>[scroll_lock]" value="on" <?php checked( $settings['scroll_lock'], 'on' ); ?> /> <span><?php esc_html_e( 'Lock page scrolling while open', 'divi-popup-studio' ); ?></span></label>
						<label><input type="checkbox" name="<?php echo esc_attr( DPS_SETTINGS_OPTION ); ?>[one_at_a_time]" value="on" <?php checked( $settings['one_at_a_time'], 'on' ); ?> /> <span><?php esc_html_e( 'Only allow one popup open at a time', 'divi-popup-studio' ); ?></span></label>
					</div>
				</div>
				<?php submit_button(); ?>
			</form>

			<div class="dps-card">
				<h2><?php esc_html_e( 'Detected Popups', 'divi-popup-studio' ); ?></h2>
				<p><?php esc_html_e( 'Recent posts and pages that contain Divi sections or rows enabled as popups.', 'divi-popup-studio' ); ?></p>
				<table class="widefat striped">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Content', 'divi-popup-studio' ); ?></th>
							<th><?php esc_html_e( 'Type', 'divi-popup-studio' ); ?></th>
							<th><?php esc_html_e( 'Popup ID', 'divi-popup-studio' ); ?></th>
							<th><?php esc_html_e( 'Trigger', 'divi-popup-studio' ); ?></th>
							<th><?php esc_html_e( 'Edit', 'divi-popup-studio' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $popups ) ) : ?>
							<tr><td colspan="5"><?php esc_html_e( 'No popup-enabled Divi sections or rows found yet.', 'divi-popup-studio' ); ?></td></tr>
						<?php else : ?>
							<?php foreach ( $popups as $popup ) : ?>
								<tr>
									<td><?php echo esc_html( $popup['title'] ); ?></td>
									<td><?php echo esc_html( $popup['type'] ); ?></td>
									<td><?php echo esc_html( $popup['popup_id'] ); ?></td>
									<td><?php echo esc_html( $popup['trigger'] ); ?></td>
									<td><a href="<?php echo esc_url( self::get_visual_builder_url( $popup['post_id'] ) ); ?>"><?php esc_html_e( 'Open Visual Builder', 'divi-popup-studio' ); ?></a></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
		<?php
	}

	/**
	 * Find recent posts containing popup-enabled Divi sections or rows.
	 *
	 * @return array
	 */
	private static function get_detected_popups() {
		global $wpdb;

		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT ID, post_title, post_content
				FROM {$wpdb->posts}
				WHERE post_type NOT IN ('revision', 'nav_menu_item', 'attachment')
					AND post_status NOT IN ('auto-draft', 'trash')
					AND (post_content LIKE %s OR post_content LIKE %s OR post_content LIKE %s)
				ORDER BY post_modified_gmt DESC
				LIMIT 50",
				'%[et_pb_section%dps_popup_enabled="on"%',
				'%[et_pb_row%dps_popup_enabled="on"%',
				'%[et_pb_row_inner%dps_popup_enabled="on"%'
			)
		);

		$popups = array();

		foreach ( (array) $rows as $row ) {
			if ( ! preg_match_all( '/\[(et_pb_section|et_pb_row|et_pb_row_inner)[^\]]*dps_popup_enabled="on"[^\]]*\]/', $row->post_content, $matches, PREG_SET_ORDER ) ) {
				continue;
			}

			foreach ( $matches as $match ) {
				$shortcode      = $match[0];
				$shortcode_type = $match[1];
				$attribute_text = preg_replace( '/^\[' . preg_quote( $shortcode_type, '/' ) . '\s*|\]$/', '', $shortcode );
				$atts           = shortcode_parse_atts( $attribute_text );

				$popups[] = array(
					'post_id'  => (int) $row->ID,
					'title'    => $row->post_title ? $row->post_title : sprintf( __( 'Post #%d', 'divi-popup-studio' ), $row->ID ),
					'type'     => self::get_shortcode_type_label( $shortcode_type ),
					'popup_id' => isset( $atts['dps_popup_id'] ) && '' !== $atts['dps_popup_id'] ? $atts['dps_popup_id'] : __( 'Auto-generated', 'divi-popup-studio' ),
					'trigger'  => isset( $atts['dps_trigger'] ) && '' !== $atts['dps_trigger'] ? $atts['dps_trigger'] : 'page_load',
				);
			}
		}

		return $popups;
	}

	/**
	 * Build a Visual Builder URL for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	private static function get_visual_builder_url( $post_id ) {
		$permalink = get_permalink( $post_id );

		if ( ! $permalink ) {
			return get_edit_post_link( $post_id, '' );
		}

		return add_query_arg(
			array(
				'et_fb'     => '1',
				'PageSpeed' => 'off',
			),
			$permalink
		);
	}

	/**
	 * Get a readable Divi element type label.
	 *
	 * @param string $shortcode_type Divi shortcode tag.
	 * @return string
	 */
	private static function get_shortcode_type_label( $shortcode_type ) {
		if ( 'et_pb_row_inner' === $shortcode_type ) {
			return __( 'Inner row', 'divi-popup-studio' );
		}

		if ( 'et_pb_row' === $shortcode_type ) {
			return __( 'Row', 'divi-popup-studio' );
		}

		return __( 'Section', 'divi-popup-studio' );
	}
}
