<?php
/**
 * Header and Footer area switcher: Custom theme parts or Elementor library templates.
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the published Elementor template ID for an area ('header' or 'footer'),
 * or 0 if custom mode is selected, Elementor is inactive, or the template is unavailable.
 *
 * @param string $area Area slug ('header' or 'footer').
 * @return int
 */
function sitetheme_elementor_id( $area ) {
	if ( ! in_array( $area, array( 'header', 'footer' ), true ) ) {
		return 0;
	}

	if ( 'elementor' !== sitetheme_option( "{$area}_source", 'custom' ) ) {
		return 0;
	}

	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return 0;
	}

	$id = absint( sitetheme_option( "{$area}_template", 0 ) );
	if ( ! $id || 'publish' !== get_post_status( $id ) ) {
		return 0;
	}

	if ( 'elementor_library' !== get_post_type( $id ) ) {
		return 0;
	}

	return $id;
}

/**
 * Render the header or footer area using either the selected Elementor template
 * or the theme's custom template part fallback.
 *
 * @param string $area Area slug ('header' or 'footer').
 * @return void
 */
function sitetheme_area( $area ) {
	if ( ! in_array( $area, array( 'header', 'footer' ), true ) ) {
		return;
	}

	/**
	 * Allow child themes or plugins to short-circuit rendering an area.
	 *
	 * @param bool $handled Whether the area was already rendered.
	 */
	if ( apply_filters( "sitetheme_override_{$area}", false ) ) {
		return;
	}

	$template_id = sitetheme_elementor_id( $area );
	if ( $template_id ) {
		$tag   = 'header' === $area ? 'header' : 'footer';
		$class = 'site-' . $area . ' site-' . $area . '--elementor';
		printf( '<%1$s class="%2$s">', tag_escape( $tag ), esc_attr( $class ) );
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor frontend renderer returns sanitized HTML/CSS.
		echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_id, false );
		printf( '</%s>', tag_escape( $tag ) );
		return;
	}

	get_template_part( "template-parts/{$area}/{$area}", 'custom' );
}

/**
 * Enqueue Elementor CSS in <head> so custom header/footer templates never flash unstyled.
 *
 * @return void
 */
function sitetheme_enqueue_elementor_area_css() {
	foreach ( array( 'header', 'footer' ) as $area ) {
		$template_id = sitetheme_elementor_id( $area );
		if ( $template_id && class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
			\Elementor\Core\Files\CSS\Post::create( $template_id )->enqueue();
		}
	}
}
add_action( 'wp_enqueue_scripts', 'sitetheme_enqueue_elementor_area_css', 20 );
