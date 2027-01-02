<?php
/**
 * 404 Not Found template.
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main content-section">
	<div class="site-container">
		<section class="error-404 not-found error-404-box">
			<p class="error-404-box__code" aria-hidden="true">404</p>
			<h1><?php esc_html_e( 'Page not found', 'sitetheme' ); ?></h1>
			<p><?php esc_html_e( 'The page you are looking for may have been moved, renamed, or removed.', 'sitetheme' ); ?></p>

			<div class="error-404-box__actions">
				<a class="site-button" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to Home', 'sitetheme' ); ?>
				</a>
			</div>

			<div style="margin-top:2rem;">
				<?php get_search_form(); ?>
			</div>
		</section>
	</div>
</main>

<?php
get_footer();
