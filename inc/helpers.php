<?php
/**
 * Theme helper functions and safe SiteCore option accessors.
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Retrieve a setting stored by the SiteCore plugin, with a safe fallback
 * when SiteCore is inactive or the key is empty.
 *
 * @param string $key     Setting key in `sitecore_settings`.
 * @param mixed  $default Default fallback value.
 * @return mixed
 */
function sitetheme_option( $key, $default = '' ) {
	$all = get_option( 'sitecore_settings', array() );
	if ( is_array( $all ) && array_key_exists( $key, $all ) ) {
		$value = $all[ $key ];
		if ( is_bool( $value ) || is_int( $value ) || is_array( $value ) ) {
			return $value;
		}
		if ( '' !== $value && null !== $value ) {
			return $value;
		}
	}

	/**
	 * Filter a SiteTheme option value.
	 *
	 * @param mixed  $default Fallback value.
	 * @param string $key     Option key.
	 */
	return apply_filters( 'sitetheme_option', $default, $key );
}

/**
 * Return a cache-busted asset version based on file modification time.
 *
 * @param string $relative_path Path relative to the theme root.
 * @return string|int
 */
function sitetheme_asset_ver( $relative_path ) {
	$clean_path = ltrim( $relative_path, '/' );
	$child_file = trailingslashit( get_stylesheet_directory() ) . $clean_path;
	if ( file_exists( $child_file ) ) {
		return filemtime( $child_file );
	}
	$parent_file = trailingslashit( SITETHEME_DIR ) . $clean_path;
	if ( file_exists( $parent_file ) ) {
		return filemtime( $parent_file );
	}
	return SITETHEME_VERSION;
}

/**
 * Return an asset URL (child-theme override friendly).
 *
 * @param string $relative_path Path relative to the theme's `assets/` folder.
 * @return string
 */
function sitetheme_asset_url( $relative_path ) {
	$clean = 'assets/' . ltrim( $relative_path, '/' );
	if ( file_exists( trailingslashit( get_stylesheet_directory() ) . $clean ) ) {
		return trailingslashit( get_stylesheet_directory_uri() ) . $clean;
	}
	return trailingslashit( SITETHEME_URI ) . $clean;
}

/**
 * Output the site logo for a given context ('primary', 'dark', 'footer'),
 * falling back cleanly to the site title link when no logo is set.
 *
 * @param string $variant Logo variant.
 * @return void
 */
function sitetheme_brand_logo( $variant = 'primary' ) {
	$attachment_id = 0;

	if ( 'dark' === $variant ) {
		$attachment_id = absint( sitetheme_option( 'dark_logo', 0 ) );
	} elseif ( 'footer' === $variant ) {
		$attachment_id = absint( sitetheme_option( 'footer_logo', 0 ) );
	}

	if ( ! $attachment_id ) {
		$attachment_id = absint( get_theme_mod( 'custom_logo', 0 ) );
	}

	$site_name = get_bloginfo( 'name', 'display' );
	$home_url  = home_url( '/' );

	if ( $attachment_id ) {
		$img = wp_get_attachment_image(
			$attachment_id,
			'full',
			false,
			array(
				'class'    => 'site-brand__img site-brand__img--' . sanitize_html_class( $variant ),
				'alt'      => $site_name,
				'decoding' => 'async',
			)
		);
		if ( $img ) {
			printf(
				'<a class="site-brand" href="%1$s" rel="home">%2$s</a>',
				esc_url( $home_url ),
				$img // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by wp_get_attachment_image().
			);
			return;
		}
	}

	printf(
		'<a class="site-brand site-brand--text" href="%1$s" rel="home">%2$s</a>',
		esc_url( $home_url ),
		esc_html( $site_name )
	);
}

/**
 * Render formatted copyright text supporting `{year}` and `{site}` tokens.
 *
 * @return string
 */
function sitetheme_copyright_text() {
	$default  = sprintf( '&copy; {year} {site}. %s', esc_html__( 'All rights reserved.', 'sitetheme' ) );
	$template = (string) sitetheme_option( 'copyright_text', $default );

	$replaced = str_replace(
		array( '{year}', '{site}' ),
		array( wp_date( 'Y' ), get_bloginfo( 'name', 'display' ) ),
		$template
	);

	return wp_kses_post( $replaced );
}

/**
 * Return configured social links as normalized array of ['network', 'label', 'url'].
 *
 * @return array<int, array<string, string>>
 */
function sitetheme_social_links() {
	$items = sitetheme_option( 'social_links', array() );
	if ( ! is_array( $items ) ) {
		return array();
	}

	$out = array();
	foreach ( $items as $item ) {
		if ( ! is_array( $item ) || empty( $item['url'] ) ) {
			continue;
		}
		$network = isset( $item['network'] ) ? sanitize_key( $item['network'] ) : 'link';
		$label   = ! empty( $item['label'] ) ? (string) $item['label'] : ucfirst( $network );
		$out[]   = array(
			'network' => $network,
			'label'   => $label,
			'url'     => esc_url_raw( (string) $item['url'] ),
		);
	}

	return $out;
}
