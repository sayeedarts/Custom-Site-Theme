<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package SiteTheme
 */

get_header();
?>

	<main id="primary" class="site-main">

		<section class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'sitetheme' ); ?></h1>
			</header><!-- .page-header -->

			<div class="page-content">
				<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'sitetheme' ); ?></p>

					<!-- error-page -->
					<section class="error-page__area p-relative heading-bg error-page__space fix">
                    <div class="error-page__shape error-page__bg-shape">
					<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/shapes/404-bg-shape.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" loading="lazy">
					
                    </div>
                    <div class="error-page__shape error-page__shape_1">
					<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/shapes/404-shape_01.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" loading="lazy">
					
                    </div>
                    <div class="error-page__shape error-page__shape_2">
					<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/shapes/404-shape_02.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" loading="lazy">
					
                    </div>
                    <div class="error-page__shape error-page__shape_3">
					<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/shapes/404-shape_03.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" loading="lazy">
					
                    </div>
                    <div class="container">
                        <div class="error-page__content text_center p-relative">
                            <div class="error-page__thumb">
							<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/shapes/404.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" loading="lazy"></div>
                            <div class="error-page__info">
                                <h3 class="error-page__title">Oops, you’ve lost in space</h3>
                                <p class="error-page__dec">The page you are looking for doesn't exist. It may have been
                                    moved or removed altogether. Please try searching for some
                                    other page, or return to the website's homepage to find what you're looking for.</p>
                                <div class="error-page__btn">
                                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="rr-btn hover-anim">Back to Home <i
                                            class="fa-light fa-angle-right"></i><span class="hover-bg"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                </section>

				

			</div><!-- .page-content -->
		</section><!-- .error-404 -->

	</main><!-- #main -->

<?php
get_footer();
