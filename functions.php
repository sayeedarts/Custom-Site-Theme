<?php
/**
 * SiteTheme bootstrapper.
 *
 * Keeps functions.php thin by delegating all theme logic to inc/*.php.
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

define( 'SITETHEME_VERSION', '2.0.0' );
define( 'SITETHEME_DIR', get_template_directory() );
define( 'SITETHEME_URI', get_template_directory_uri() );

$sitetheme_includes = array(
	'helpers',
	'setup',
	'enqueue',
	'header-footer',
	'template-tags',
	'template-functions',
);

foreach ( $sitetheme_includes as $sitetheme_file ) {
	$sitetheme_path = SITETHEME_DIR . '/inc/' . $sitetheme_file . '.php';
	if ( file_exists( $sitetheme_path ) ) {
		require_once $sitetheme_path;
	}
}
