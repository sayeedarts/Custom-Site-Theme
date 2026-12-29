<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package SiteTheme
 * Template Name: No Sidebar
 */

get_header();
?>


<?php if ( !is_front_page() && !is_home() ) : ?>
	<div class="container">
<section class="inner-page-header">
    <div class="inner-title">
        <?php the_title( '<h2 class="inner-page-header-title">', '</h2>' ); ?>
        <ul class="site-breadcrumb list-unstyled">
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
            <li>/</li>
            <li><span><?php the_title();?></span></li>
        </ul>
    </div>

    <div class="inner-title-description">
        <?php
				// Get the title description
				$title_description = get_post_meta(get_the_ID(), '_title_description', true);

				// Check if the title description is set and display it
				if (!empty($title_description)) {
					echo '<div class="title-description">';
					echo esc_html($title_description);
					echo '</div>';
				}
			?>
    </div>

</section>
</div>
<?php endif; ?>


	<main id="primary" class="site-main service-details section-space">

        <?php
            while ( have_posts() ) :
                the_post();

                get_template_part( 'template-parts/content', 'page' );

                // If comments are open or we have at least one comment, load up the comment template.
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;

            endwhile; // End of the loop.
        ?>

		

	</main><!-- #main -->

<?php
//get_sidebar();
get_footer();
