<?php
/**
 * Plugin Name:       Shaban Skeleton Loader
 * Plugin URI:        https://wordpress.org/plugins/shaban-skeleton-loader/
 * Description:       Automatic skeleton loading screen that mirrors every text line, image, video and background of your page until it finishes loading.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            sitebyshaban
 * Author URI:        https://profiles.wordpress.org/sitebyshaban/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       shaban-skeleton-loader
 * Domain Path:       /languages
 *
 * @package Shaban_Skeleton_Loader
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SBSL_VERSION', '1.0.0' );
define( 'SBSL_FILE', __FILE__ );
define( 'SBSL_PATH', plugin_dir_path( __FILE__ ) );
define( 'SBSL_URL', plugin_dir_url( __FILE__ ) );

require_once SBSL_PATH . 'includes/class-sbsl-settings.php';
require_once SBSL_PATH . 'includes/class-sbsl-rating.php';
require_once SBSL_PATH . 'includes/class-sbsl-frontend.php';

register_activation_hook( __FILE__, array( 'Sbsl_Settings', 'activate' ) );

/**
 * Boot the plugin.
 */
function sbsl_boot() {
	Sbsl_Frontend::init();

	if ( is_admin() ) {
		require_once SBSL_PATH . 'includes/class-sbsl-admin.php';
		Sbsl_Admin::init();
	}
}
add_action( 'plugins_loaded', 'sbsl_boot' );
