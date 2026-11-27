<?php
/**
 * Dashboard view.
 *
 * @package Shaban_Skeleton_Loader
 *
 * @var array  $s           Current settings.
 * @var string $opt         Option name.
 * @var array  $defaults    Default settings.
 * @var string $icon_url    Plugin icon URL.
 * @var string $preview_url Front-end preview URL.
 * @var string $review_url  Review form URL.
 * @var string $support_url Support forum URL.
 * @var string $profile_url Author profile URL.
 * @var string $version     Plugin version.
 * @var bool   $rated       Whether the user already reviewed.
 * @var bool   $saved       Whether settings were just saved.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sbsl_tabs = array(
	'general'     => __( 'General', 'shaban-skeleton-loader' ),
	'appearance'  => __( 'Appearance', 'shaban-skeleton-loader' ),
	'performance' => __( 'Performance', 'shaban-skeleton-loader' ),
	'advanced'    => __( 'Advanced', 'shaban-skeleton-loader' ),
);

$sbsl_presets = array(
	'light' => array(
		'label' => __( 'Light', 'shaban-skeleton-loader' ),
		'bg'    => '#ffffff',
		'base'  => '#e2e5e7',
		'shine' => '#f3f4f6',
	),
	'cool'  => array(
		'label' => __( 'Cool blue', 'shaban-skeleton-loader' ),
		'bg'    => '#f8fafc',
		'base'  => '#dbe4f0',
		'shine' => '#eef3fa',
	),
	'warm'  => array(
		'label' => __( 'Warm', 'shaban-skeleton-loader' ),
		'bg'    => '#fffaf3',
		'base'  => '#efe4d2',
		'shine' => '#faf3e6',
	),
	'dark'  => array(
		'label' => __( 'Dark', 'shaban-skeleton-loader' ),
		'bg'    => '#0f172a',
		'base'  => '#1e293b',
		'shine' => '#334155',
	),
);

$sbsl_animations = array(
	'shimmer' => __( 'Shimmer', 'shaban-skeleton-loader' ),
	'pulse'   => __( 'Pulse', 'shaban-skeleton-loader' ),
	'none'    => __( 'Static', 'shaban-skeleton-loader' ),
);
?>
<div class="wrap sbsl-wrap">
	<h1 class="screen-reader-text"><?php esc_html_e( 'Shaban Skeleton Loader', 'shaban-skeleton-loader' ); ?></h1>

	<div class="sbsl-app" id="sbsl-app" data-saved="<?php echo esc_attr( $saved ? '1' : '0' ); ?>" data-defaults="<?php echo esc_attr( wp_json_encode( $defaults ) ); ?>">

		<header class="sbsl-hero">
			<div class="sbsl-hero__brand">
				<img class="sbsl-hero__icon" src="<?php echo esc_url( $icon_url ); ?>" width="64" height="64" alt="" />
				<div>
					<h2 class="sbsl-hero__title">
						<?php esc_html_e( 'Shaban Skeleton Loader', 'shaban-skeleton-loader' ); ?>
						<span class="sbsl-pill">v<?php echo esc_html( $version ); ?></span>
					</h2>
					<p class="sbsl-hero__sub"><?php esc_html_e( 'Skeleton loading screens that match your page exactly. No templates, no setup.', 'shaban-skeleton-loader' ); ?></p>
				</div>
			</div>
			<div class="sbsl-hero__actions">
				<a class="sbsl-btn sbsl-btn--ghost" href="<?php echo esc_url( $preview_url ); ?>" target="_blank" rel="noopener">
					<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M12 5C6.5 5 2.7 9 1.5 12c1.2 3 5 7 10.5 7s9.3-4 10.5-7C21.3 9 17.5 5 12 5zm0 11.5A4.5 4.5 0 1 1 12 7.5a4.5 4.5 0 0 1 0 9zm0-7a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z"/></svg>
					<?php esc_html_e( 'Preview on my site', 'shaban-skeleton-loader' ); ?>
				</a>
			</div>
		</header>

		<form method="post" action="options.php" id="sbsl-form">
			<?php settings_fields( Sbsl_Settings::GROUP ); ?>

			<div class="sbsl-layout">
				<main class="sbsl-main">

					<section class="sbsl-card sbsl-status">
						<div class="sbsl-status__text">
							<h3><?php esc_html_e( 'Skeleton loading', 'shaban-skeleton-loader' ); ?></h3>
							<p id="sbsl-status-text"><?php echo ! empty( $s['enabled'] ) ? esc_html__( 'Active - visitors see a skeleton while pages load.', 'shaban-skeleton-loader' ) : esc_html__( 'Paused - your pages load normally.', 'shaban-skeleton-loader' ); ?></p>
						</div>
						<label class="sbsl-switch sbsl-switch--lg">
							<input type="checkbox" name="<?php echo esc_attr( $opt . '[enabled]' ); ?>" value="1" <?php checked( ! empty( $s['enabled'] ) ); ?> />
							<span class="sbsl-switch__track"></span>
							<span class="screen-reader-text"><?php esc_html_e( 'Enable skeleton loading', 'shaban-skeleton-loader' ); ?></span>
						</label>
					</section>

					<nav class="sbsl-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Settings sections', 'shaban-skeleton-loader' ); ?>">
						<?php foreach ( $sbsl_tabs as $sbsl_slug => $sbsl_label ) : ?>
							<button type="button" role="tab" class="sbsl-tab" id="sbsl-tab-<?php echo esc_attr( $sbsl_slug ); ?>" data-tab="<?php echo esc_attr( $sbsl_slug ); ?>" aria-controls="sbsl-panel-<?php echo esc_attr( $sbsl_slug ); ?>" aria-selected="false"><?php echo esc_html( $sbsl_label ); ?></button>
						<?php endforeach; ?>
					</nav>

					<!-- GENERAL -->
					<section class="sbsl-card sbsl-panel" id="sbsl-panel-general" role="tabpanel" aria-labelledby="sbsl-tab-general" data-panel="general">
						<h3 class="sbsl-card__title"><?php esc_html_e( 'Where should it appear?', 'shaban-skeleton-loader' ); ?></h3>
						<div class="sbsl-choice">
							<label class="sbsl-choice__item">
								<input type="radio" name="<?php echo esc_attr( $opt . '[apply_to]' ); ?>" value="all" <?php checked( $s['apply_to'], 'all' ); ?> />
								<span class="sbsl-choice__box">
									<svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm6.9 9h-3a15.5 15.5 0 0 0-1.3-5A8 8 0 0 1 18.9 11zM12 4c.8 1 1.6 3 1.9 7h-3.8C10.4 7 11.2 5 12 4zM4.3 13h3a15.5 15.5 0 0 0 1.3 5A8 8 0 0 1 4.3 13zm3-2h-3a8 8 0 0 1 4.3-5 15.5 15.5 0 0 0-1.3 5zM12 20c-.8-1-1.6-3-1.9-7h3.8c-.3 4-1.1 6-1.9 7zm2.6-2a15.5 15.5 0 0 0 1.3-5h3a8 8 0 0 1-4.3 5z"/></svg>
									<strong><?php esc_html_e( 'Whole website', 'shaban-skeleton-loader' ); ?></strong>
									<em><?php esc_html_e( 'Every page, post and product.', 'shaban-skeleton-loader' ); ?></em>
								</span>
							</label>
							<label class="sbsl-choice__item">
								<input type="radio" name="<?php echo esc_attr( $opt . '[apply_to]' ); ?>" value="home" <?php checked( $s['apply_to'], 'home' ); ?> />
								<span class="sbsl-choice__box">
									<svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="currentColor" d="M12 3 2 12h3v8h5v-6h4v6h5v-8h3L12 3z"/></svg>
									<strong><?php esc_html_e( 'Home page only', 'shaban-skeleton-loader' ); ?></strong>
									<em><?php esc_html_e( 'Your front page and blog index.', 'shaban-skeleton-loader' ); ?></em>
								</span>
							</label>
						</div>

						<h3 class="sbsl-card__title"><?php esc_html_e( 'Visitors', 'shaban-skeleton-loader' ); ?></h3>
						<div class="sbsl-row">
							<div class="sbsl-row__text">
								<strong><?php esc_html_e( 'Hide for administrators', 'shaban-skeleton-loader' ); ?></strong>
								<span><?php esc_html_e( 'Admins see the normal page without the skeleton. Handy while you are editing.', 'shaban-skeleton-loader' ); ?></span>
							</div>
							<label class="sbsl-switch">
								<input type="checkbox" name="<?php echo esc_attr( $opt . '[hide_admins]' ); ?>" value="1" <?php checked( ! empty( $s['hide_admins'] ) ); ?> />
								<span class="sbsl-switch__track"></span>
								<span class="screen-reader-text"><?php esc_html_e( 'Hide for administrators', 'shaban-skeleton-loader' ); ?></span>
							</label>
						</div>

						<h3 class="sbsl-card__title"><?php esc_html_e( 'How it works', 'shaban-skeleton-loader' ); ?></h3>
						<ol class="sbsl-steps">
							<li><span>1</span><div><strong><?php esc_html_e( 'Hides the page instantly', 'shaban-skeleton-loader' ); ?></strong><em><?php esc_html_e( 'No flash of half-loaded content.', 'shaban-skeleton-loader' ); ?></em></div></li>
							<li><span>2</span><div><strong><?php esc_html_e( 'Measures every element', 'shaban-skeleton-loader' ); ?></strong><em><?php esc_html_e( 'Each text line, image, video, button and background image.', 'shaban-skeleton-loader' ); ?></em></div></li>
							<li><span>3</span><div><strong><?php esc_html_e( 'Draws matching shapes', 'shaban-skeleton-loader' ); ?></strong><em><?php esc_html_e( 'Same size, same position, then fades out when loaded.', 'shaban-skeleton-loader' ); ?></em></div></li>
						</ol>
					</section>

					<!-- APPEARANCE -->
					<section class="sbsl-card sbsl-panel" id="sbsl-panel-appearance" role="tabpanel" aria-labelledby="sbsl-tab-appearance" data-panel="appearance" hidden>
						<h3 class="sbsl-card__title"><?php esc_html_e( 'Color presets', 'shaban-skeleton-loader' ); ?></h3>
						<div class="sbsl-presets">
							<?php foreach ( $sbsl_presets as $sbsl_slug => $sbsl_preset ) : ?>
								<button type="button" class="sbsl-preset sbsl-preset--<?php echo esc_attr( $sbsl_slug ); ?>" data-bg="<?php echo esc_attr( $sbsl_preset['bg'] ); ?>" data-base="<?php echo esc_attr( $sbsl_preset['base'] ); ?>" data-shine="<?php echo esc_attr( $sbsl_preset['shine'] ); ?>">
									<span class="sbsl-preset__sw"><i></i><i></i></span>
									<span><?php echo esc_html( $sbsl_preset['label'] ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>

						<div class="sbsl-row">
							<div class="sbsl-row__text">
								<strong><?php esc_html_e( 'Auto-detect page colors', 'shaban-skeleton-loader' ); ?></strong>
								<span><?php esc_html_e( 'Use your site background and switch to light shapes on dark sites automatically.', 'shaban-skeleton-loader' ); ?></span>
							</div>
							<label class="sbsl-switch">
								<input type="checkbox" name="<?php echo esc_attr( $opt . '[auto_bg]' ); ?>" value="1" <?php checked( ! empty( $s['auto_bg'] ) ); ?> />
								<span class="sbsl-switch__track"></span>
								<span class="screen-reader-text"><?php esc_html_e( 'Auto-detect page colors', 'shaban-skeleton-loader' ); ?></span>
							</label>
						</div>

						<div class="sbsl-colors">
							<label class="sbsl-color">
								<input type="color" name="<?php echo esc_attr( $opt . '[bg_color]' ); ?>" value="<?php echo esc_attr( Sbsl_Settings::color( $s, 'bg_color' ) ); ?>" />
								<span><strong><?php esc_html_e( 'Page background', 'shaban-skeleton-loader' ); ?></strong><em><?php esc_html_e( 'Before render, or when auto-detect is off', 'shaban-skeleton-loader' ); ?></em></span>
							</label>
							<label class="sbsl-color">
								<input type="color" name="<?php echo esc_attr( $opt . '[base_color]' ); ?>" value="<?php echo esc_attr( Sbsl_Settings::color( $s, 'base_color' ) ); ?>" />
								<span><strong><?php esc_html_e( 'Skeleton color', 'shaban-skeleton-loader' ); ?></strong><em><?php esc_html_e( 'The placeholder shapes', 'shaban-skeleton-loader' ); ?></em></span>
							</label>
							<label class="sbsl-color">
								<input type="color" name="<?php echo esc_attr( $opt . '[shine_color]' ); ?>" value="<?php echo esc_attr( Sbsl_Settings::color( $s, 'shine_color' ) ); ?>" />
								<span><strong><?php esc_html_e( 'Shine color', 'shaban-skeleton-loader' ); ?></strong><em><?php esc_html_e( 'The moving highlight', 'shaban-skeleton-loader' ); ?></em></span>
							</label>
						</div>

						<h3 class="sbsl-card__title"><?php esc_html_e( 'Animation', 'shaban-skeleton-loader' ); ?></h3>
						<div class="sbsl-segment" role="radiogroup" aria-label="<?php esc_attr_e( 'Animation style', 'shaban-skeleton-loader' ); ?>">
							<?php foreach ( $sbsl_animations as $sbsl_slug => $sbsl_label ) : ?>
								<label>
									<input type="radio" name="<?php echo esc_attr( $opt . '[animation]' ); ?>" value="<?php echo esc_attr( $sbsl_slug ); ?>" <?php checked( $s['animation'], $sbsl_slug ); ?> />
									<span><?php echo esc_html( $sbsl_label ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>

						<div class="sbsl-range">
							<div class="sbsl-range__head">
								<strong><?php esc_html_e( 'Animation speed', 'shaban-skeleton-loader' ); ?></strong>
								<output data-unit="s"></output>
							</div>
							<input type="range" min="0.4" max="5" step="0.1" name="<?php echo esc_attr( $opt . '[speed]' ); ?>" value="<?php echo esc_attr( $s['speed'] ); ?>" />
							<span class="sbsl-range__hint"><?php esc_html_e( 'Seconds per sweep. Lower is faster.', 'shaban-skeleton-loader' ); ?></span>
						</div>

						<div class="sbsl-range">
							<div class="sbsl-range__head">
								<strong><?php esc_html_e( 'Text bar roundness', 'shaban-skeleton-loader' ); ?></strong>
								<output data-unit="px"></output>
							</div>
							<input type="range" min="0" max="40" step="1" name="<?php echo esc_attr( $opt . '[radius]' ); ?>" value="<?php echo esc_attr( $s['radius'] ); ?>" />
							<span class="sbsl-range__hint"><?php esc_html_e( 'Corner radius of the text lines. Images keep their own radius.', 'shaban-skeleton-loader' ); ?></span>
						</div>
					</section>

					<!-- PERFORMANCE -->
					<section class="sbsl-card sbsl-panel" id="sbsl-panel-performance" role="tabpanel" aria-labelledby="sbsl-tab-performance" data-panel="performance" hidden>
						<div class="sbsl-range">
							<div class="sbsl-range__head">
								<strong><?php esc_html_e( 'Minimum display time', 'shaban-skeleton-loader' ); ?></strong>
								<output data-unit="ms"></output>
							</div>
							<input type="range" min="0" max="3000" step="50" name="<?php echo esc_attr( $opt . '[min_time]' ); ?>" value="<?php echo esc_attr( $s['min_time'] ); ?>" />
							<span class="sbsl-range__hint"><?php esc_html_e( 'Prevents a quick flash on very fast page loads.', 'shaban-skeleton-loader' ); ?></span>
						</div>

						<div class="sbsl-range">
							<div class="sbsl-range__head">
								<strong><?php esc_html_e( 'Maximum display time', 'shaban-skeleton-loader' ); ?></strong>
								<output data-unit="ms"></output>
							</div>
							<input type="range" min="1000" max="15000" step="500" name="<?php echo esc_attr( $opt . '[max_time]' ); ?>" value="<?php echo esc_attr( $s['max_time'] ); ?>" />
							<span class="sbsl-range__hint"><?php esc_html_e( 'Safety limit. The real page is shown after this even if something is still loading.', 'shaban-skeleton-loader' ); ?></span>
						</div>

						<div class="sbsl-tip">
							<strong><?php esc_html_e( 'Using a caching or optimization plugin?', 'shaban-skeleton-loader' ); ?></strong>
							<p><?php esc_html_e( 'Exclude frontend.js of this plugin from "delay JS", "defer JS" and "combine JS". If it is delayed, the skeleton will not appear (the page still loads normally).', 'shaban-skeleton-loader' ); ?></p>
						</div>
						<div class="sbsl-tip">
							<strong><?php esc_html_e( 'Keeping speed scores high', 'shaban-skeleton-loader' ); ?></strong>
							<p><?php esc_html_e( 'The real page is hidden while the skeleton shows. A maximum between 3000 and 6000 ms keeps Core Web Vitals healthy.', 'shaban-skeleton-loader' ); ?></p>
						</div>
					</section>

					<!-- ADVANCED -->
					<section class="sbsl-card sbsl-panel" id="sbsl-panel-advanced" role="tabpanel" aria-labelledby="sbsl-tab-advanced" data-panel="advanced" hidden>
						<div class="sbsl-field">
							<label for="sbsl-skip"><strong><?php esc_html_e( 'Skip these elements', 'shaban-skeleton-loader' ); ?></strong></label>
							<input type="text" id="sbsl-skip" class="sbsl-input" name="<?php echo esc_attr( $opt . '[skip_selectors]' ); ?>" value="<?php echo esc_attr( $s['skip_selectors'] ); ?>" placeholder=".cookie-bar, #chat-widget" />
							<span class="sbsl-range__hint"><?php esc_html_e( 'CSS selectors separated by commas. Matching elements get no skeleton shapes.', 'shaban-skeleton-loader' ); ?></span>
						</div>

						<div class="sbsl-tip">
							<strong><?php esc_html_e( 'Skip a single element', 'shaban-skeleton-loader' ); ?></strong>
							<p>
								<?php
								echo wp_kses(
									sprintf(
										/* translators: %s: CSS class name wrapped in a code tag. */
										__( 'Add the class %s to any element in your theme or page builder.', 'shaban-skeleton-loader' ),
										'<code>sbsl-ignore</code>'
									),
									array( 'code' => array() )
								);
								?>
							</p>
						</div>
						<div class="sbsl-tip">
							<strong><?php esc_html_e( 'For developers', 'shaban-skeleton-loader' ); ?></strong>
							<p>
								<?php
								echo wp_kses(
									sprintf(
										/* translators: 1: filter name, 2: filter name. */
										__( 'Filters: %1$s (return false to disable on specific pages) and %2$s (selectors for elements hidden until an entrance animation runs).', 'shaban-skeleton-loader' ),
										'<code>sbsl_should_run</code>',
										'<code>sbsl_force_show_selector</code>'
									),
									array( 'code' => array() )
								);
								?>
							</p>
						</div>

						<button type="button" class="sbsl-btn sbsl-btn--ghost sbsl-btn--danger" id="sbsl-reset"><?php esc_html_e( 'Reset all settings to defaults', 'shaban-skeleton-loader' ); ?></button>
					</section>
				</main>

				<aside class="sbsl-side">
					<section class="sbsl-card sbsl-previewcard">
						<h3 class="sbsl-card__title"><?php esc_html_e( 'Live preview', 'shaban-skeleton-loader' ); ?></h3>
						<div class="sbsl-preview" id="sbsl-preview" data-anim="shimmer">
							<div class="sbsl-preview__page">
								<div class="sbsl-pv-row">
									<span class="sbsl-pv sbsl-pv--circle"></span>
									<div class="sbsl-pv-col">
										<span class="sbsl-pv sbsl-pv--line sbsl-w60"></span>
										<span class="sbsl-pv sbsl-pv--line sbsl-w40"></span>
									</div>
								</div>
								<span class="sbsl-pv sbsl-pv--img"></span>
								<span class="sbsl-pv sbsl-pv--line sbsl-w100"></span>
								<span class="sbsl-pv sbsl-pv--line sbsl-w90"></span>
								<span class="sbsl-pv sbsl-pv--line sbsl-w70"></span>
								<span class="sbsl-pv sbsl-pv--btn"></span>
							</div>
						</div>
						<p class="sbsl-muted"><?php esc_html_e( 'Updates instantly as you change colors and animation.', 'shaban-skeleton-loader' ); ?></p>
					</section>

					<section class="sbsl-card sbsl-rate" id="sbsl-rate">
						<h3 class="sbsl-card__title"><?php esc_html_e( 'Enjoying the plugin?', 'shaban-skeleton-loader' ); ?></h3>
						<div class="sbsl-rate__body">
							<?php if ( $rated ) : ?>
								<p class="sbsl-rate__thanks"><?php esc_html_e( 'Thank you! Your review means a lot.', 'shaban-skeleton-loader' ); ?></p>
							<?php else : ?>
								<p class="sbsl-muted"><?php esc_html_e( 'Tap a star to leave a quick review on WordPress.org. It helps other site owners find it.', 'shaban-skeleton-loader' ); ?></p>
								<div class="sbsl-stars" role="group" aria-label="<?php esc_attr_e( 'Rate this plugin', 'shaban-skeleton-loader' ); ?>">
									<?php for ( $sbsl_i = 1; $sbsl_i <= 5; $sbsl_i++ ) : ?>
										<button type="button" class="sbsl-stars__btn" data-stars="<?php echo esc_attr( $sbsl_i ); ?>" aria-label="<?php /* translators: %d: star rating from 1 to 5. */ echo esc_attr( sprintf( __( 'Rate %d out of 5 stars', 'shaban-skeleton-loader' ), $sbsl_i ) ); ?>">
											<svg viewBox="0 0 24 24" width="30" height="30" aria-hidden="true"><path d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3 6.1 20.6l1.3-6.6L2.5 9.4l6.6-.8L12 2.5z"/></svg>
										</button>
									<?php endfor; ?>
								</div>
							<?php endif; ?>
						</div>
					</section>

					<section class="sbsl-card sbsl-help">
						<h3 class="sbsl-card__title"><?php esc_html_e( 'Help and support', 'shaban-skeleton-loader' ); ?></h3>
						<ul>
							<li><a href="<?php echo esc_url( $support_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Support forum', 'shaban-skeleton-loader' ); ?></a></li>
							<li><a href="<?php echo esc_url( $review_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Write a review', 'shaban-skeleton-loader' ); ?></a></li>
							<li><a href="<?php echo esc_url( $preview_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Preview on my site', 'shaban-skeleton-loader' ); ?></a></li>
						</ul>
						<p class="sbsl-muted sbsl-author">
							<?php
							echo wp_kses(
								sprintf(
									/* translators: %s: link to the author profile. */
									__( 'Made by %s', 'shaban-skeleton-loader' ),
									'<a href="' . esc_url( $profile_url ) . '" target="_blank" rel="noopener noreferrer">sitebyshaban</a>'
								),
								array(
									'a' => array(
										'href'   => array(),
										'target' => array(),
										'rel'    => array(),
									),
								)
							);
							?>
						</p>
					</section>
				</aside>
			</div>

			<div class="sbsl-savebar">
				<span class="sbsl-savebar__msg" id="sbsl-savemsg"><?php esc_html_e( 'All changes saved', 'shaban-skeleton-loader' ); ?></span>
				<button type="submit" class="sbsl-btn sbsl-btn--primary"><?php esc_html_e( 'Save changes', 'shaban-skeleton-loader' ); ?></button>
			</div>
		</form>

		<div class="sbsl-toast" id="sbsl-toast" role="status" aria-live="polite" hidden></div>
	</div>
</div>
