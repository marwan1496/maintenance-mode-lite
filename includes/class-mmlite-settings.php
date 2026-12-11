<?php
/**
 * Settings storage and sanitization.
 *
 * @package Maintenance_Mode_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads, writes and sanitizes plugin settings.
 */
class MMLITE_Settings {

	const OPTION = 'mmlite_settings';

	/**
	 * Default values.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'enabled'     => 0,
			'mode'        => 'maintenance',
			'title'       => __( 'We’ll be back soon', 'maintenance-mode-lite' ),
			'message'     => __( 'We are performing scheduled maintenance. Please check back shortly.', 'maintenance-mode-lite' ),
			'bg_color'    => '#f0f0f1',
			'text_color'  => '#1d2327',
			'accent'      => '#2271b1',
			'retry_after' => 1,
			'bypass'      => 'admins',
		);
	}

	/**
	 * All settings merged with defaults.
	 *
	 * @return array
	 */
	public static function all() {
		$saved = get_option( self::OPTION, array() );
		return wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
	}

	/**
	 * Single setting.
	 *
	 * @param string $key Setting key.
	 * @return mixed
	 */
	public static function get( $key ) {
		$all = self::all();
		return isset( $all[ $key ] ) ? $all[ $key ] : null;
	}

	/**
	 * Whether maintenance mode is on.
	 *
	 * @return bool
	 */
	public static function is_enabled() {
		return (bool) self::get( 'enabled' );
	}

	/**
	 * Turn the mode on or off.
	 *
	 * @param bool $enabled New state.
	 * @return void
	 */
	public static function set_enabled( $enabled ) {
		$all            = self::all();
		$all['enabled'] = $enabled ? 1 : 0;
		update_option( self::OPTION, $all );
	}

	/**
	 * Capability required to bypass the page for the chosen policy.
	 *
	 * @return string
	 */
	public static function bypass_capability() {
		$map = array(
			'admins'    => 'manage_options',
			'editors'   => 'edit_others_posts',
			'logged_in' => 'read',
		);
		$key = (string) self::get( 'bypass' );
		return isset( $map[ $key ] ) ? $map[ $key ] : 'manage_options';
	}

	/**
	 * Sanitize callback for register_setting().
	 *
	 * @param mixed $input Raw (unslashed) input.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$input    = is_array( $input ) ? $input : array();
		$defaults = self::defaults();
		$out      = array();

		$out['enabled'] = empty( $input['enabled'] ) ? 0 : 1;

		$mode        = isset( $input['mode'] ) ? sanitize_key( $input['mode'] ) : '';
		$out['mode'] = in_array( $mode, array( 'maintenance', 'coming_soon' ), true ) ? $mode : $defaults['mode'];

		$title        = isset( $input['title'] ) ? sanitize_text_field( $input['title'] ) : '';
		$out['title'] = '' !== $title ? $title : $defaults['title'];

		$out['message'] = isset( $input['message'] ) ? wp_kses_post( $input['message'] ) : $defaults['message'];

		foreach ( array( 'bg_color', 'text_color', 'accent' ) as $key ) {
			$color       = isset( $input[ $key ] ) ? sanitize_hex_color( $input[ $key ] ) : '';
			$out[ $key ] = $color ? $color : $defaults[ $key ];
		}

		$hours              = isset( $input['retry_after'] ) ? absint( $input['retry_after'] ) : 1;
		$out['retry_after'] = min( max( $hours, 1 ), 720 );

		$bypass        = isset( $input['bypass'] ) ? sanitize_key( $input['bypass'] ) : '';
		$out['bypass'] = in_array( $bypass, array( 'admins', 'editors', 'logged_in' ), true ) ? $bypass : $defaults['bypass'];

		return $out;
	}
}
