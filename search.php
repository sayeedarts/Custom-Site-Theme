<?php
/**
 * Search results template.
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

get_header();

/* translators: %s: search query. */
sitetheme_page_banner( sprintf( __( 'Search results for: %s', 'sitetheme' ), get_search_query() ) );
?>

<main id="primary" class="site-main content-section">
	<div class="site-container">
		<?php if ( have_posts() ) : ?>
			<div class="archive-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/archive-card' );
				endwhile;
				?>
			</div>

			<div class="site-pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
