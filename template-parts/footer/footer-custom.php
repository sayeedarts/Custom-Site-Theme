<?php
/**
 * Custom footer template part (used when Footer Source = Custom or Elementor fallback).
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

$about_text   = (string) sitetheme_option( 'footer_about_text', get_bloginfo( 'description' ) );
$phone        = (string) sitetheme_option( 'contact_phone', '' );
$email        = (string) sitetheme_option( 'contact_email', '' );
$address      = (string) sitetheme_option( 'contact_address', '' );
$map_link     = (string) sitetheme_option( 'contact_map_link', '' );
$social_links = sitetheme_social_links();
$back_to_top  = (bool) sitetheme_option( 'back_to_top', true );
?>

<footer class="site-footer">
	<div class="site-container">
		<div class="site-footer__grid">
			<div>
				<?php sitetheme_brand_logo( 'footer' ); ?>
				<?php if ( '' !== trim( $about_text ) ) : ?>
					<p class="site-footer__about"><?php echo esc_html( $about_text ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $social_links ) ) : ?>
					<div class="site-footer__social" aria-label="<?php esc_attr_e( 'Social links', 'sitetheme' ); ?>">
						<?php foreach ( $social_links as $social ) : ?>
							<a href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html( $social['label'] ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div>
				<h2 class="site-footer__heading"><?php esc_html_e( 'Links', 'sitetheme' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu_class'     => 'site-footer__menu',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => '__return_false',
					)
				);
				?>
			</div>

			<div>
				<h2 class="site-footer__heading"><?php esc_html_e( 'Contact', 'sitetheme' ); ?></h2>
				<ul class="site-footer__contact">
					<?php if ( '' !== trim( $address ) ) : ?>
						<li>
							<?php if ( '' !== trim( $map_link ) ) : ?>
								<a href="<?php echo esc_url( $map_link ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $address ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $address ); ?>
							<?php endif; ?>
						</li>
					<?php endif; ?>
					<?php if ( '' !== trim( $phone ) ) : ?>
						<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( '' !== trim( $email ) ) : ?>
						<li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>

		<div class="site-footer__bottom">
			<p><?php echo sitetheme_copyright_text(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitized in sitetheme_copyright_text(). ?></p>
		</div>
	</div>
</footer>

<?php if ( $back_to_top ) : ?>
	<button type="button" class="site-back-to-top" data-back-to-top aria-label="<?php esc_attr_e( 'Back to top', 'sitetheme' ); ?>">
		<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
			<polyline points="18 15 12 9 6 15" />
		</svg>
	</button>
<?php endif; ?>
