<?php
/**
 * Asset enqueueing with filemtime cache-busting and conditional header/footer loading.
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue front-end styles and scripts.
 *
 * @return void
 */
function sitetheme_enqueue_assets() {
	$defer = array(
		'strategy'  => 'defer',
		'in_footer' => true,
	);

	// Core design tokens and base styling.
	wp_enqueue_style(
		'sitetheme-tokens',
		sitetheme_asset_url( 'css/tokens.css' ),
		array(),
		sitetheme_asset_ver( 'assets/css/tokens.css' )
	);

	wp_enqueue_style(
		'sitetheme-base',
		sitetheme_asset_url( 'css/base.css' ),
		array( 'sitetheme-tokens' ),
		sitetheme_asset_ver( 'assets/css/base.css' )
	);

	wp_enqueue_style(
		'sitetheme-templates',
		sitetheme_asset_url( 'css/templates.css' ),
		array( 'sitetheme-base' ),
		sitetheme_asset_ver( 'assets/css/templates.css' )
	);

	wp_enqueue_script(
		'sitetheme-main',
		sitetheme_asset_url( 'js/main.js' ),
		array(),
		sitetheme_asset_ver( 'assets/js/main.js' ),
		$defer
	);

	// Load custom header assets only when the custom header is active.
	if ( ! sitetheme_elementor_id( 'header' ) ) {
		wp_enqueue_style(
			'sitetheme-header',
			sitetheme_asset_url( 'css/header.css' ),
			array( 'sitetheme-base' ),
			sitetheme_asset_ver( 'assets/css/header.css' )
		);

		wp_enqueue_script(
			'sitetheme-header',
			sitetheme_asset_url( 'js/header.js' ),
			array(),
			sitetheme_asset_ver( 'assets/js/header.js' ),
			$defer
		);
	}

	// Load custom footer assets only when the custom footer is active.
	if ( ! sitetheme_elementor_id( 'footer' ) ) {
		wp_enqueue_style(
			'sitetheme-footer',
			sitetheme_asset_url( 'css/footer.css' ),
			array( 'sitetheme-base' ),
			sitetheme_asset_ver( 'assets/css/footer.css' )
		);

		wp_enqueue_script(
			'sitetheme-footer',
			sitetheme_asset_url( 'js/footer.js' ),
			array(),
			sitetheme_asset_ver( 'assets/js/footer.js' ),
			$defer
		);
	}

	// Comment reply script when needed.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'sitetheme_enqueue_assets' );
