<?php
/**
 * Front page template (respects WordPress Reading settings).
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<?php
	if ( 'page' === get_option( 'show_on_front' ) ) :
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content', 'page' );
		endwhile;
	else :
		?>
		<section class="content-section">
			<div class="site-container">
				<h1 class="page-banner__title" style="margin-bottom:1.5rem;"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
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
		</section>
		<?php
	endif;
	?>
</main>

<?php
get_footer();
