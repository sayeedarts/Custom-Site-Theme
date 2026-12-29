<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package SiteTheme
 */

get_header();
?>



<?php if ( !is_front_page() && !is_home() ) : ?>
	
<section class="inner-page-header">
<div class="container">
    <div class="inner-title w-100">
        <?php the_title( '<h2 class="inner-page-header-title">', '</h2>' ); ?>
        <ul class="site-breadcrumb list-unstyled">
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
            <li>/</li>
            <li><span><?php the_title();?></span></li>
        </ul>
    </div>
	</div>
</section>

<?php endif; ?>


<main id="primary" class="site-main section-space inner-page-section">

	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <div class="thumb">
            <?php //sitetheme_post_thumbnail(); ?>
        </div>

        <div class="entry-content">
            <?php
            the_content(
                sprintf(
                    wp_kses(
                        /* translators: %s: Name of current post. Only visible to screen readers */
                        __('Continue reading<span class="screen-reader-text"> "%s"</span>', 'sitetheme'),
                        array(
                            'span' => array(
                                'class' => array(),
                            ),
                        )
                    ),
                    wp_kses_post(get_the_title())
                )
            );

            wp_link_pages(
                array(
                    'before' => '<div class="page-links">' . esc_html__('Pages:', 'sitetheme'),
                    'after'  => '</div>',
                )
            );
            ?>
        </div><!-- .entry-content -->


        
    </article>
    <!-- #post-<?php the_ID(); ?> -->

	</main><!-- #main -->

<?php
//get_sidebar();
get_footer();
