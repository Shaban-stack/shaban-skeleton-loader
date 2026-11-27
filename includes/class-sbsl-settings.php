<?php
/**
 * Settings storage, defaults and sanitising.
 *
 * @package Shaban_Skeleton_Loader
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Sbsl_Settings
 */
class Sbsl_Settings {

	const OPTION = 'sbsl_settings';
	const GROUP  = 'sbsl_group';

	/**
	 * Default values.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'enabled'        => 1,
			'apply_to'       => 'all', // all | home.
			'hide_admins'    => 0,
			'auto_bg'        => 1,
			'bg_color'       => '#ffffff',
			'base_color'     => '#e2e5e7',
			'shine_color'    => '#f3f4f6',
			'animation'      => 'shimmer', // shimmer | pulse | none.
			'speed'          => 1.4,
			'radius'         => 4,
			'min_time'       => 300,
			'max_time'       => 6000,
			'skip_selectors' => '',
		);
	}

	/**
	 * Saved settings merged over defaults.
	 *
	 * @return array
	 */
	public static function get() {
		$saved = get_option( self::OPTION, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return wp_parse_args( $saved, self::defaults() );
	}

	/**
	 * A validated hex colour from a settings array.
	 *
	 * @param array  $settings Settings.
	 * @param string $key      Colour key.
	 * @return string
	 */
	public static function color( $settings, $key ) {
		$defaults = self::defaults();
		$value    = isset( $settings[ $key ] ) ? sanitize_hex_color( $settings[ $key ] ) : '';
		return $value ? $value : $defaults[ $key ];
	}

	/**
	 * Register the setting with the Settings API.
	 */
	public static function register() {
		register_setting(
			self::GROUP,
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => self::defaults(),
				'show_in_rest'      => false,
			)
		);
	}

	/**
	 * Sanitise submitted settings.
	 *
	 * @param mixed $input Raw input.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$defaults = self::defaults();
		$input    = is_array( $input ) ? $input : array();
		$out      = array();

		$out['enabled']     = empty( $input['enabled'] ) ? 0 : 1;
		$out['hide_admins'] = empty( $input['hide_admins'] ) ? 0 : 1;
		$out['auto_bg']     = empty( $input['auto_bg'] ) ? 0 : 1;
		$out['apply_to']    = ( isset( $input['apply_to'] ) && 'home' === $input['apply_to'] ) ? 'home' : 'all';

		foreach ( array( 'bg_color', 'base_color', 'shine_color' ) as $key ) {
			$color       = isset( $input[ $key ] ) ? sanitize_hex_color( $input[ $key ] ) : '';
			$out[ $key ] = $color ? $color : $defaults[ $key ];
		}

		$animation        = isset( $input['animation'] ) ? $input['animation'] : 'shimmer';
		$out['animation'] = in_array( $animation, array( 'shimmer', 'pulse', 'none' ), true ) ? $animation : 'shimmer';

		$out['speed']    = min( 5, max( 0.4, (float) ( isset( $input['speed'] ) ? $input['speed'] : $defaults['speed'] ) ) );
		$out['radius']   = min( 40, max( 0, (int) ( isset( $input['radius'] ) ? $input['radius'] : $defaults['radius'] ) ) );
		$out['min_time'] = min( 5000, max( 0, (int) ( isset( $input['min_time'] ) ? $input['min_time'] : $defaults['min_time'] ) ) );
		$out['max_time'] = min( 20000, max( 1000, (int) ( isset( $input['max_time'] ) ? $input['max_time'] : $defaults['max_time'] ) ) );

		$out['skip_selectors'] = sanitize_text_field( isset( $input['skip_selectors'] ) ? $input['skip_selectors'] : '' );

		return $out;
	}

	/**
	 * Plugin activation: store defaults and the install time.
	 */
	public static function activate() {
		add_option( self::OPTION, self::defaults() );

		$rating = Sbsl_Rating::state();
		if ( empty( $rating['installed'] ) ) {
			$rating['installed'] = time();
			Sbsl_Rating::save( $rating );
		}
	}
}
