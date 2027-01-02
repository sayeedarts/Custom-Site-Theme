<?php
/**
 * Single post and generic custom post type template.
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ! is_front_page() ) {
	sitetheme_page_banner( get_the_title() );
}
?>

<main id="primary" class="site-main content-section">
	<div class="site-container site-container--narrow">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<?php if ( 'post' === get_post_type() ) : ?>
					<div class="entry-meta">
						<?php sitetheme_posted_on(); ?>
						<?php sitetheme_posted_by(); ?>
					</div>
				<?php endif; ?>

				<?php sitetheme_post_thumbnail(); ?>

				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'sitetheme' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<footer class="entry-footer">
					<?php sitetheme_entry_footer(); ?>
				</footer>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
