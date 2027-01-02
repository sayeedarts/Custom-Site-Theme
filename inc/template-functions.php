<?php
/**
 * Functions which enhance the theme by hooking into WordPress.
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add custom classes to the array of body classes.
 *
 * @param array<int, string> $classes Classes for the body element.
 * @return array<int, string>
 */
function sitetheme_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	if ( sitetheme_option( 'header_sticky', true ) && ! sitetheme_elementor_id( 'header' ) ) {
		$classes[] = 'has-sticky-header';
	}

	return $classes;
}
add_filter( 'body_class', 'sitetheme_body_classes' );

/**
 * Add a pingback URL auto-discovery header for single posts, pages, or attachments.
 *
 * @return void
 */
function sitetheme_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'sitetheme_pingback_header' );

/**
 * Refine excerpt length for archive cards.
 *
 * @param int $length Current excerpt word count.
 * @return int
 */
function sitetheme_excerpt_length( $length ) {
	if ( is_admin() ) {
		return $length;
	}
	return (int) apply_filters( 'sitetheme_excerpt_length', 24 );
}
add_filter( 'excerpt_length', 'sitetheme_excerpt_length', 20 );

/**
 * Clean excerpt ellipsis.
 *
 * @param string $more Default more string.
 * @return string
 */
function sitetheme_excerpt_more( $more ) {
	if ( is_admin() ) {
		return $more;
	}
	return '&hellip;';
}
add_filter( 'excerpt_more', 'sitetheme_excerpt_more' );

/**
 * Respect SiteCore's configured posts per page on front-end archives only.
 *
 * @param WP_Query $query Main query object.
 * @return void
 */
function sitetheme_archive_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$per_page = absint( sitetheme_option( 'posts_per_page', 0 ) );
	if ( $per_page > 0 && ( $query->is_home() || $query->is_archive() || $query->is_search() ) ) {
		$query->set( 'posts_per_page', min( $per_page, 100 ) );
	}
}
add_action( 'pre_get_posts', 'sitetheme_archive_posts_per_page' );
