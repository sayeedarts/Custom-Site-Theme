<?php
/**
 * Archive template (supports blog and all enabled SiteCore CPT archives).
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

get_header();

$sitetheme_archive_title = wp_strip_all_tags( get_the_archive_title() );
$sitetheme_archive_desc  = wp_strip_all_tags( get_the_archive_description() );
sitetheme_page_banner( $sitetheme_archive_title, $sitetheme_archive_desc );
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
