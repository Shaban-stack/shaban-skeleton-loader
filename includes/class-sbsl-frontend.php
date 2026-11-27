<?php
/**
 * Front-end output: hides the page, loads the skeleton engine.
 *
 * @package Shaban_Skeleton_Loader
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Sbsl_Frontend
 */
class Sbsl_Frontend {

	/**
	 * Query args used by page-builder editors and previews. The skeleton never runs for them.
	 */
	const BLOCKED_PARAMS = array( 'elementor-preview', 'fl_builder', 'et_fb', 'ct_builder', 'brizy-edit', 'preview', 'customize_changeset_uuid', 'vc_editable' );

	/**
	 * Hook into WordPress.
	 */
	public static function init() {
		add_action( 'wp_head', array( __CLASS__, 'print_early' ), 1 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ), 1 );
	}

	/**
	 * Administrator "hold the skeleton on screen" preview (opened from the dashboard).
	 *
	 * @return bool
	 */
	public static function is_preview() {
		// Read-only display flag limited to administrators; nothing is saved, so no nonce is needed.
		return isset( $_GET['sbsl_preview'] ) && current_user_can( 'manage_options' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}

	/**
	 * Should the skeleton run on this request?
	 *
	 * @return bool
	 */
	public static function should_run() {
		static $cache = null;
		if ( null !== $cache ) {
			return $cache;
		}

		$cache = self::decide();
		return $cache;
	}

	/**
	 * Work out whether the skeleton should run.
	 *
	 * @return bool
	 */
	private static function decide() {
		if ( is_admin() || wp_doing_ajax() || is_feed() || is_embed() || is_customize_preview() || wp_is_json_request() ) {
			return false;
		}

		foreach ( self::BLOCKED_PARAMS as $param ) {
			if ( isset( $_GET[ $param ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only checks whether a builder/preview flag exists.
				return false;
			}
		}

		if ( self::is_preview() ) {
			return true;
		}

		$settings = Sbsl_Settings::get();

		if ( empty( $settings['enabled'] ) ) {
			return false;
		}
		if ( 'home' === $settings['apply_to'] && ! ( is_front_page() || is_home() ) ) {
			return false;
		}
		if ( ! empty( $settings['hide_admins'] ) && current_user_can( 'manage_options' ) ) {
			return false;
		}

		return (bool) apply_filters( 'sbsl_should_run', true );
	}

	/**
	 * First thing in <head>: mark the page as "loading" so the real content never flashes,
	 * and guarantee it is revealed even if the main script never runs.
	 */
	public static function print_early() {
		if ( ! self::should_run() ) {
			return;
		}

		$settings = Sbsl_Settings::get();
		$fail     = self::is_preview() ? 3600000 : max( 1000, (int) $settings['max_time'] ) + 2000;

		$js = '(function(d){var h=d.documentElement;h.classList.add("sbsl-on");setTimeout(function(){h.classList.remove("sbsl-on");var o=d.getElementById("sbsl-overlay");if(o&&o.parentNode){o.parentNode.removeChild(o)}},' . (int) $fail . ');})(document);';

		wp_print_inline_script_tag(
			$js,
			array(
				'id'               => 'sbsl-early',
				'data-cfasync'     => 'false',
				'data-no-optimize' => '1',
				'data-no-defer'    => '1',
				'data-no-minify'   => '1',
				'nowprocket'       => true,
			)
		);
	}

	/**
	 * Enqueue the stylesheet and the skeleton engine.
	 */
	public static function enqueue() {
		if ( ! self::should_run() ) {
			return;
		}

		$settings = Sbsl_Settings::get();

		wp_enqueue_style( 'sbsl', SBSL_URL . 'assets/css/frontend.css', array(), SBSL_VERSION );
		wp_add_inline_style(
			'sbsl',
			sprintf(
				'html.sbsl-on{background:%1$s}html.sbsl-on body{visibility:hidden!important}html.sbsl-on.sbsl-measure body{visibility:visible!important}:root{--sbsl-base:%2$s;--sbsl-shine:%3$s;--sbsl-bg:%1$s;--sbsl-speed:%4$ss}',
				Sbsl_Settings::color( $settings, 'bg_color' ),
				Sbsl_Settings::color( $settings, 'base_color' ),
				Sbsl_Settings::color( $settings, 'shine_color' ),
				number_format( (float) $settings['speed'], 1, '.', '' )
			)
		);

		// Loaded in <head> (not the footer) so it can arm its timers before the page renders.
		wp_register_script( 'sbsl', SBSL_URL . 'assets/js/frontend.js', array(), SBSL_VERSION, false );

		$data = array(
			'animation' => $settings['animation'],
			'radius'    => (int) $settings['radius'],
			'minTime'   => (int) $settings['min_time'],
			'maxTime'   => (int) $settings['max_time'],
			'skip'      => $settings['skip_selectors'],
			'autoBg'    => empty( $settings['auto_bg'] ) ? 0 : 1,
			'preview'   => self::is_preview() ? 1 : 0,
			// Elements that stay invisible until an entrance animation runs still get a skeleton shape.
			'forceShow' => apply_filters(
				'sbsl_force_show_selector',
				'.elementor-invisible,[data-aos],.wow,.et_animated,.fusion-animated,.wpb_animate_when_almost_visible,.fl-animation,[data-sal]'
			),
			'i18n'      => array(
				'preview' => __( 'Skeleton preview', 'shaban-skeleton-loader' ),
				'show'    => __( 'Show real page', 'shaban-skeleton-loader' ),
			),
		);

		wp_add_inline_script(
			'sbsl',
			'window.SBSL = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';',
			'before'
		);
		wp_enqueue_script( 'sbsl' );
	}
}
