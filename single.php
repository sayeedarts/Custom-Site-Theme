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

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', get_post_type() );

			// the_post_navigation(
			// 	array(
			// 		'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'sitetheme' ) . '</span> <span class="nav-title">%title</span>',
			// 		'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'sitetheme' ) . '</span> <span class="nav-title">%title</span>',
			// 	)
			// );

			// If comments are open or we have at least one comment, load up the comment template.
			// if ( comments_open() || get_comments_number() ) :
			// 	comments_template();
			// endif;

		endwhile; // End of the loop.
		?>

	</main><!-- #main -->

<?php
//get_sidebar();
get_footer();
