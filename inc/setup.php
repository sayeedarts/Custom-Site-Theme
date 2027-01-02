<?php
/**
 * Theme setup: supports, navigation menus, widget areas, and i18n.
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Set up theme defaults and register WordPress feature support.
 *
 * @return void
 */
function sitetheme_setup() {
	load_theme_textdomain( 'sitetheme', SITETHEME_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/tokens.css', 'assets/css/base.css' ) );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'sitetheme' ),
			'footer'  => esc_html__( 'Footer Menu', 'sitetheme' ),
		)
	);
}
add_action( 'after_setup_theme', 'sitetheme_setup' );

/**
 * Set the content width in pixels.
 *
 * @return void
 */
function sitetheme_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'sitetheme_content_width', 1200 );
}
add_action( 'after_setup_theme', 'sitetheme_content_width', 0 );

/**
 * Register widget areas.
 *
 * @return void
 */
function sitetheme_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'sitetheme' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here to appear in your sidebar.', 'sitetheme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'sitetheme_widgets_init' );
