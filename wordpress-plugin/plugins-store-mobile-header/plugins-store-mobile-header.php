<?php
/**
 * Plugin Name: Plugins Store Mobile Header
 * Description: Adds a shadow beneath the Plugins Store header on mobile screens.
 * Version: 1.0.0
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', static function () {
	if ( ! wp_style_is( 'psv3-layout', 'enqueued' ) ) {
		return;
	}

	wp_add_inline_style(
		'psv3-layout',
		'@media (max-width: 767px) {
			.scene-host > .scene > .site-header,
			.mobile-fallback-header {
				box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
			}
		}'
	);
}, 20 );
