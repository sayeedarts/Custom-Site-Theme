<?php
/**
 * Single template for the Services custom post type (`cpt-services`).
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

get_header();

sitetheme_page_banner( get_the_title() );
$sitetheme_icon = (string) get_post_meta( get_the_ID(), '_icon_image', true );
?>

<main id="primary" class="site-main content-section">
	<div class="site-container site-container--narrow">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'service-single' ); ?>>
				<?php if ( '' !== trim( $sitetheme_icon ) ) : ?>
					<img class="service-single__icon" src="<?php echo esc_url( $sitetheme_icon ); ?>" alt="" loading="lazy" decoding="async">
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
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
