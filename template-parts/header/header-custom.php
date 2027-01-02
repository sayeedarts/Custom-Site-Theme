<?php
/**
 * Custom header template part (used when Header Source = Custom or Elementor fallback).
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

$topbar_text = (string) sitetheme_option( 'topbar_text', '' );
$phone       = (string) sitetheme_option( 'contact_phone', '' );
$email       = (string) sitetheme_option( 'contact_email', '' );
$cta_label   = (string) sitetheme_option( 'header_cta_label', '' );
$cta_url     = (string) sitetheme_option( 'header_cta_url', '' );
?>

<?php if ( '' !== trim( $topbar_text ) || '' !== trim( $phone ) || '' !== trim( $email ) ) : ?>
	<div class="site-topbar">
		<div class="site-container site-topbar__inner">
			<div class="site-topbar__text"><?php echo esc_html( $topbar_text ); ?></div>
			<div class="site-topbar__meta">
				<?php if ( '' !== trim( $phone ) ) : ?>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
				<?php endif; ?>
				<?php if ( '' !== trim( $email ) ) : ?>
					<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
<?php endif; ?>

<header class="site-header" data-site-header>
	<div class="site-container site-header__inner">
		<?php sitetheme_brand_logo( 'primary' ); ?>

		<nav id="site-navigation" class="site-nav" aria-label="<?php esc_attr_e( 'Primary menu', 'sitetheme' ); ?>" data-site-nav>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'site-nav__list',
					'container'      => false,
					'fallback_cb'    => 'wp_page_menu',
				)
			);
			?>
		</nav>

		<div class="site-header__actions">
			<?php if ( '' !== trim( $cta_label ) && '' !== trim( $cta_url ) ) : ?>
				<a class="site-button site-header__cta" href="<?php echo esc_url( $cta_url ); ?>">
					<?php echo esc_html( $cta_label ); ?>
				</a>
			<?php endif; ?>

			<button
				type="button"
				class="site-nav-toggle"
				aria-controls="site-navigation"
				aria-expanded="false"
				aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'sitetheme' ); ?>"
				data-nav-toggle
			>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<line x1="3" y1="6" x2="21" y2="6" />
					<line x1="3" y1="12" x2="21" y2="12" />
					<line x1="3" y1="18" x2="21" y2="18" />
				</svg>
			</button>
		</div>
	</div>
</header>
