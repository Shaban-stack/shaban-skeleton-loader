<?php
/**
 * Rating / review prompts. Always dismissible, shown rarely, never blocks the admin.
 *
 * @package Shaban_Skeleton_Loader
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Sbsl_Rating
 */
class Sbsl_Rating {

	const OPTION      = 'sbsl_rating';
	const REVIEWS_URL = 'https://wordpress.org/support/plugin/shaban-skeleton-loader/reviews/';
	const SUPPORT_URL = 'https://wordpress.org/support/plugin/shaban-skeleton-loader/';
	const PROFILE_URL = 'https://profiles.wordpress.org/sitebyshaban/';

	/**
	 * Stored state: installed (timestamp), status ('' | rated | dismissed), snooze (timestamp).
	 *
	 * @return array
	 */
	public static function state() {
		$saved = get_option( self::OPTION, array() );
		return wp_parse_args(
			is_array( $saved ) ? $saved : array(),
			array(
				'installed' => 0,
				'status'    => '',
				'snooze'    => 0,
			)
		);
	}

	/**
	 * Persist state.
	 *
	 * @param array $state State.
	 */
	public static function save( $state ) {
		update_option( self::OPTION, $state, false );
	}

	/**
	 * Link to the WordPress.org review form with a pre-selected star rating.
	 *
	 * @param int $stars 1-5.
	 * @return string
	 */
	public static function review_url( $stars = 5 ) {
		return add_query_arg( 'rate', max( 1, min( 5, (int) $stars ) ), self::REVIEWS_URL ) . '#new-post';
	}

	/**
	 * Is it time to ask for a review?
	 *
	 * @return bool
	 */
	public static function should_show() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return false;
		}

		$state = self::state();
		if ( '' !== $state['status'] ) {
			return false;
		}

		if ( empty( $state['installed'] ) ) {
			$state['installed'] = time();
			self::save( $state );
			return false;
		}

		$due = max( (int) $state['installed'] + 7 * DAY_IN_SECONDS, (int) $state['snooze'] );
		return time() >= $due;
	}

	/**
	 * Print the review notice on the Plugins and Dashboard screens.
	 */
	public static function notice() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || ! in_array( $screen->id, array( 'plugins', 'dashboard' ), true ) ) {
			return;
		}
		if ( ! self::should_show() ) {
			return;
		}

		$review_url = self::review_url( 5 );
		$icon_url   = SBSL_URL . 'assets/images/icon-128x128.png';
		include SBSL_PATH . 'admin/views/rating-notice.php';
	}

	/**
	 * AJAX: remember what the admin chose (later / rated / never).
	 */
	public static function ajax() {
		check_ajax_referer( 'sbsl_rating', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}

		$choice = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : '';
		$state  = self::state();

		if ( 'later' === $choice ) {
			$state['snooze'] = time() + 14 * DAY_IN_SECONDS;
		} elseif ( 'done' === $choice ) {
			$state['status'] = 'rated';
		} elseif ( 'never' === $choice ) {
			$state['status'] = 'dismissed';
		} else {
			wp_send_json_error( null, 400 );
		}

		self::save( $state );
		wp_send_json_success();
	}
}
