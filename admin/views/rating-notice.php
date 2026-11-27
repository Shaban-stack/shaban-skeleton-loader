<?php
/**
 * Review request shown (rarely, dismissibly) on the Plugins and Dashboard screens.
 *
 * @package Shaban_Skeleton_Loader
 *
 * @var string $review_url Review form URL.
 * @var string $icon_url   Plugin icon URL.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="notice notice-info is-dismissible sbsl-notice">
	<img class="sbsl-notice__icon" src="<?php echo esc_url( $icon_url ); ?>" width="56" height="56" alt="" />
	<div class="sbsl-notice__body">
		<p><strong><?php esc_html_e( 'Enjoying Shaban Skeleton Loader?', 'shaban-skeleton-loader' ); ?></strong></p>
		<p><?php esc_html_e( 'A quick 5-star review takes under a minute and helps other WordPress users find the plugin. Thank you!', 'shaban-skeleton-loader' ); ?></p>
		<p class="sbsl-notice__actions">
			<a class="button button-primary" href="<?php echo esc_url( $review_url ); ?>" target="_blank" rel="noopener noreferrer" data-sbsl-do="done"><?php esc_html_e( 'Rate it now', 'shaban-skeleton-loader' ); ?></a>
			<button type="button" class="button" data-sbsl-do="later"><?php esc_html_e( 'Maybe later', 'shaban-skeleton-loader' ); ?></button>
			<button type="button" class="button-link" data-sbsl-do="never"><?php esc_html_e( 'Already did / no thanks', 'shaban-skeleton-loader' ); ?></button>
		</p>
	</div>
</div>
