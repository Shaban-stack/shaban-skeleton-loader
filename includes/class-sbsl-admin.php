<?php
/**
 * Admin dashboard: menu, assets, links.
 *
 * @package Shaban_Skeleton_Loader
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Sbsl_Admin
 */
class Sbsl_Admin {

	const PAGE = 'shaban-skeleton-loader';

	/**
	 * Hook suffix of the dashboard page.
	 *
	 * @var string
	 */
	private static $hook = '';

	/**
	 * Hook into WordPress.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( 'Sbsl_Settings', 'register' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_notices', array( 'Sbsl_Rating', 'notice' ) );
		add_action( 'wp_ajax_sbsl_rating_action', array( 'Sbsl_Rating', 'ajax' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( SBSL_FILE ), array( __CLASS__, 'action_links' ) );
		add_filter( 'plugin_row_meta', array( __CLASS__, 'row_meta' ), 10, 2 );
	}

	/**
	 * Add the dashboard to the admin menu.
	 */
	public static function menu() {
		// Pre-encoded SVG (three skeleton bars and an image block) so WordPress can recolour it.
		$icon = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyMCAyMCI+PGNpcmNsZSBjeD0iNS41IiBjeT0iNS41IiByPSIzIiBmaWxsPSJibGFjayIvPjxyZWN0IHg9IjEwLjUiIHk9IjMiIHdpZHRoPSI3LjUiIGhlaWdodD0iMi4yIiByeD0iMS4xIiBmaWxsPSJibGFjayIvPjxyZWN0IHg9IjEwLjUiIHk9IjYuMyIgd2lkdGg9IjQuNSIgaGVpZ2h0PSIyLjIiIHJ4PSIxLjEiIGZpbGw9ImJsYWNrIi8+PHJlY3QgeD0iMiIgeT0iMTEiIHdpZHRoPSIxNiIgaGVpZ2h0PSI3IiByeD0iMiIgZmlsbD0iYmxhY2siLz48L3N2Zz4=';

		self::$hook = add_menu_page(
			__( 'Shaban Skeleton Loader', 'shaban-skeleton-loader' ),
			__( 'Skeleton Loader', 'shaban-skeleton-loader' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'render' ),
			$icon,
			80
		);
	}

	/**
	 * Load CSS/JS on our page, and on the Plugins/Dashboard screens only while the review notice is showing.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public static function assets( $hook ) {
		$on_page   = ( self::$hook === $hook );
		$on_notice = in_array( $hook, array( 'plugins.php', 'index.php' ), true ) && Sbsl_Rating::should_show();

		if ( ! $on_page && ! $on_notice ) {
			return;
		}

		wp_enqueue_style( 'sbsl-admin', SBSL_URL . 'admin/css/admin.css', array(), SBSL_VERSION );
		wp_enqueue_script( 'sbsl-admin', SBSL_URL . 'admin/js/admin.js', array(), SBSL_VERSION, true );

		$data = array(
			'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			'nonce'     => wp_create_nonce( 'sbsl_rating' ),
			'reviewUrl' => Sbsl_Rating::REVIEWS_URL,
			'i18n'      => array(
				'thanks'      => __( 'Thank you! Your review means a lot.', 'shaban-skeleton-loader' ),
				'reset'       => __( 'Reset every setting to its default value? You still need to press Save.', 'shaban-skeleton-loader' ),
				'saved'       => __( 'All changes saved', 'shaban-skeleton-loader' ),
				'unsaved'     => __( 'You have unsaved changes', 'shaban-skeleton-loader' ),
				'savedToast'  => __( 'Settings saved', 'shaban-skeleton-loader' ),
				'statusOn'    => __( 'Active - visitors see a skeleton while pages load.', 'shaban-skeleton-loader' ),
				'statusOff'   => __( 'Paused - your pages load normally.', 'shaban-skeleton-loader' ),
				/* translators: %d: star rating from 1 to 5. */
				'starsLabel'  => __( 'Rate %d out of 5 stars', 'shaban-skeleton-loader' ),
			),
		);

		wp_add_inline_script(
			'sbsl-admin',
			'window.SBSL_ADMIN = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';',
			'before'
		);
	}

	/**
	 * Render the dashboard page.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$s           = Sbsl_Settings::get();
		$opt         = Sbsl_Settings::OPTION;
		$defaults    = Sbsl_Settings::defaults();
		$icon_url    = SBSL_URL . 'assets/images/icon-128x128.png';
		$preview_url = add_query_arg( 'sbsl_preview', '1', home_url( '/' ) );
		$review_url  = Sbsl_Rating::review_url( 5 );
		$support_url = Sbsl_Rating::SUPPORT_URL;
		$profile_url = Sbsl_Rating::PROFILE_URL;
		$version     = SBSL_VERSION;
		$rating      = Sbsl_Rating::state();
		$rated       = ( 'rated' === $rating['status'] );
		$saved       = isset( $_GET['settings-updated'] ) && 'true' === sanitize_text_field( wp_unslash( $_GET['settings-updated'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only toggles a "saved" toast.

		include SBSL_PATH . 'admin/views/dashboard.php';
	}

	/**
	 * "Dashboard" link on the Plugins screen.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public static function action_links( $links ) {
		$url = admin_url( 'admin.php?page=' . self::PAGE );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Dashboard', 'shaban-skeleton-loader' ) . '</a>' );
		return $links;
	}

	/**
	 * Review and support links in the plugin row.
	 *
	 * @param array  $links Existing links.
	 * @param string $file  Plugin file.
	 * @return array
	 */
	public static function row_meta( $links, $file ) {
		if ( plugin_basename( SBSL_FILE ) !== $file ) {
			return $links;
		}

		$links[] = '<a href="' . esc_url( Sbsl_Rating::review_url( 5 ) ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Rate this plugin', 'shaban-skeleton-loader' ) . ' &#9733;&#9733;&#9733;&#9733;&#9733;</a>';
		$links[] = '<a href="' . esc_url( Sbsl_Rating::SUPPORT_URL ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Support', 'shaban-skeleton-loader' ) . '</a>';
		return $links;
	}
}
