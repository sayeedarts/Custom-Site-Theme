<?php
/**
 * Green Wardrobe landing page loader.
 * Save as: sitetheme/inc/gw-landing.php  (required from functions.php)
 *
 * Expected theme structure:
 *   your-theme/
 *   ├── functions.php
 *   ├── page-green-wardrobe.php        (page template)
 *   └── assets/
 *       ├── css/   style.css, noscript.css
 *       ├── js/    boot.js, utils.js, smooth-scroll.js, preloader.js, menu.js, hero.js,
 *       │          hero-blocks.js, begins.js, technologies.js, experience.js, scanner.js,
 *       │          imagine.js, machines.js, final-results.js, footer.js, main.js
 *       ├── img/   logo.png, hero.jpg, scanner-booth.png, ...
 *       └── video/ hero.mp4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Base URL of the assets folder (child-theme safe). */
function gw_asset_url( $path = '' ) {
	return trailingslashit( get_stylesheet_directory_uri() ) . 'assets/' . ltrim( $path, '/' );
}

/** Echo an escaped asset URL – used inside the template. */
function gw_e( $path = '' ) {
	echo esc_url( gw_asset_url( $path ) );
}

/** Absolute file path (used for cache-busting via filemtime). */
function gw_asset_path( $path = '' ) {
	return trailingslashit( get_stylesheet_directory() ) . 'assets/' . ltrim( $path, '/' );
}

/** Version = file modified time, so browsers fetch new files after edits. */
function gw_ver( $path ) {
	$file = gw_asset_path( $path );
	return file_exists( $file ) ? filemtime( $file ) : null;
}

/** Is the Green Wardrobe template being used? */
function gw_is_gw_page() {
	return is_page_template( 'page-green-wardrobe.php' );
}

/**
 * Enqueue everything – only on the Green Wardrobe template.
 */
function gw_enqueue_assets() {
	if ( ! gw_is_gw_page() ) {
		return;
	}

	/* ---------- CSS ---------- */
	wp_enqueue_style(
		'gw-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@1,400;1,500;1,600&family=Raleway:wght@200;300;400;500;600&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'gw-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css', array(), '6.5.2' );
	wp_enqueue_style( 'gw-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), '5.3.3' );
	wp_enqueue_style( 'gw-style', gw_asset_url( 'css/style.css' ), array( 'gw-bootstrap', 'gw-fontawesome', 'gw-google-fonts' ), gw_ver( 'css/style.css' ) );

	/* ---------- JS: early boot (head) ---------- */
	wp_register_script( 'gw-boot', gw_asset_url( 'js/boot.js' ), array(), gw_ver( 'js/boot.js' ), false );
	wp_enqueue_script( 'gw-boot' );

	// Global config so any JS file can build asset paths dynamically.
	$config = array(
		'themeUri'  => trailingslashit( get_stylesheet_directory_uri() ),
		'assetsUri' => trailingslashit( gw_asset_url() ),
		'imgUri'    => trailingslashit( gw_asset_url( 'img' ) ),
		'videoUri'  => trailingslashit( gw_asset_url( 'video' ) ),
		'homeUrl'   => home_url( '/' ),
		'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
	);
	wp_add_inline_script( 'gw-boot', 'window.GW_CONFIG = ' . wp_json_encode( $config ) . ';', 'before' );

	/* ---------- JS: third-party libraries (footer, deferred) ---------- */
	$defer = array( 'strategy' => 'defer', 'in_footer' => true ); // needs WP 6.3+

	wp_enqueue_script( 'gw-gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', $defer );
	wp_enqueue_script( 'gw-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array( 'gw-gsap' ), '3.12.5', $defer );
	wp_enqueue_script( 'gw-lenis', 'https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js', array(), '1.1.18', $defer );

	/* ---------- JS: core scripts – loaded in this exact order ---------- */
	$scripts = array(
		'utils', 'smooth-scroll', 'preloader', 'menu', 'hero', 'hero-blocks', 'begins',
		'technologies', 'experience', 'scanner', 'imagine', 'machines', 'final-results',
		'footer', 'main',
	);

	$prev = array( 'gw-gsap', 'gw-scrolltrigger', 'gw-lenis' );
	foreach ( $scripts as $name ) {
		$handle = 'gw-' . $name;
		wp_enqueue_script( $handle, gw_asset_url( "js/{$name}.js" ), $prev, gw_ver( "js/{$name}.js" ), $defer );
		$prev = array( $handle ); // chain => guarantees execution order
	}
}
add_action( 'wp_enqueue_scripts', 'gw_enqueue_assets', 20 );

/**
 * Remove theme / plugin styles that could clash with the standalone design (optional).
 * Uncomment if the active theme's CSS interferes.
 */
/*
function gw_dequeue_theme_styles() {
	if ( ! gw_is_gw_page() ) { return; }
	wp_dequeue_style( 'twentytwentyfour-style' ); // replace with your theme handle
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'gw_dequeue_theme_styles', 100 );
*/

/** Preconnect hints for Google Fonts. */
function gw_resource_hints( $urls, $relation_type ) {
	if ( gw_is_gw_page() && 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'gw_resource_hints', 10, 2 );

/** <noscript> CSS fallback. */
function gw_noscript_css() {
	if ( ! gw_is_gw_page() ) { return; }
	echo '<noscript><link rel="stylesheet" href="' . esc_url( gw_asset_url( 'css/noscript.css' ) ) . '" /></noscript>' . "\n";
}
add_action( 'wp_head', 'gw_noscript_css', 30 );

/** Meta description + Open Graph tags. */
function gw_meta_tags() {
	if ( ! gw_is_gw_page() ) { return; }
	$title = 'Green Wardrobe — Designed Around You. Not the Rack.';
	$desc  = 'Green Wardrobe — Designed Around You. Not the Rack. Luxury bespoke fashion combining 3D body scanning, AI styling, robotics tailoring and wardrobe renewal.';
	echo '<meta name="description" content="' . esc_attr( $desc ) . '" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '" />' . "\n";
	echo '<meta property="og:type" content="website" />' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
}
add_action( 'wp_head', 'gw_meta_tags', 1 );

/** Browser tab title. */
add_filter( 'pre_get_document_title', function ( $title ) {
	return gw_is_gw_page() ? 'Green Wardrobe — Designed Around You. Not the Rack.' : $title;
} );

/** Hide the WP admin bar on this page (it overlaps the fixed header). Remove if you want it. */
add_filter( 'show_admin_bar', function ( $show ) {
	return gw_is_gw_page() ? false : $show;
} );

/**
 * Stop the theme's default custom-background CSS (white body) from overriding the GW design.
 */
add_action( 'wp', function () {
	if ( gw_is_gw_page() ) {
		remove_action( 'wp_head', '_custom_background_cb', 11 );
	}
} );

/**
 * Stop the theme's global assets (bootstrap, gsap, main.js, etc.) from loading on the GW page.
 * Called from mytheme_enqueue_assets() / sitetheme_scripts() via gw_is_gw_page().
 */