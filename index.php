<?php
/**
 * The main template file.
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

get_header();

$sitetheme_blog_title = is_home() && ! is_front_page() ? single_post_title( '', false ) : __( 'Latest Posts', 'sitetheme' );
$sitetheme_blog_desc  = is_home() && ! is_front_page() ? (string) get_post_meta( (int) get_option( 'page_for_posts' ), '_title_description', true ) : '';

if ( ! is_front_page() ) {
	sitetheme_page_banner( $sitetheme_blog_title, $sitetheme_blog_desc );
}
?>

<main id="primary" class="site-main content-section">
	<div class="site-container">
		<?php if ( is_front_page() && is_home() ) : ?>
			<h1 class="page-banner__title" style="margin-bottom:1.5rem;"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
		<?php endif; ?>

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
