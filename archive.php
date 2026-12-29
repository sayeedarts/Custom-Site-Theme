<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package SiteTheme
 */

get_header();
?>


	<section class="inner-page-header">
		<div class="container">
			<div class="inner-title w-100">
				<h2 class="inner-page-header-title">
					<?php echo str_replace('Category: ', '', get_the_archive_title()); ?>
				</h2>
				<ul class="site-breadcrumb list-unstyled">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li>/</li>
					<li><span><?php echo str_replace('Category: ', '', get_the_archive_title()); ?></span></li>
				</ul>
			</div>
		</div>
	</section>

	<main id="primary" class="site-main inner-page-section">
		<div class="container">
			<section class="blog-post-widget columns-3">					
				<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
					<div class="blog-card">
						<div class="thumb">
							<a href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium', ['class' => 'attachment-post-thumbnail size-post-thumbnail wp-post-image'] ); ?>
								<?php else : ?>
									<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/default-thumbnail.jpg' ); ?>" alt="<?php the_title(); ?>">
								<?php endif; ?>
							</a>
							<div class="categories-label">
								<?php 
									$categories = get_the_category();
									if ( ! empty( $categories ) ) {
										echo '<span>' . esc_html( $categories[0]->name ) . '</span>';
									}
								?>
							</div>
						</div>
						<div class="post-content">
							<h3 class="blog-card-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<div class="post-desc">
								<?php echo wp_trim_words( get_the_excerpt(), 20, '...' ); ?>
								<div class="post-read-more">
									<a class="more" href="<?php the_permalink(); ?>">
										<span>Read More</span>
									</a>
								</div>
							</div>
						</div>
					</div>
				<?php endwhile; else : ?>
					<p><?php esc_html_e( 'Sorry, no posts were found.', 'your-theme-textdomain' ); ?></p>
				<?php endif; ?>
					
			</section>

			<!-- Pagination -->
			<div class="site-pagination">
				<?php the_posts_pagination(); ?>
			</div>
		</div>
	</main>
	<!-- #main -->

<?php
//get_sidebar();
get_footer();
