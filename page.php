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
 */

get_header();
?>
<?php if ( !is_front_page() && !is_home() ) : ?>
	
    <section class="breadcrumb-section__area heading-bg">
                    <div class="breadcrumb-section__wrapper">
                        <div class="container">
                            <div class="breadcrumb-section__content text_center breadcrumb-section__space">
                                <?php the_title( ' <h3 class="breadcrumb-section__title">', '</h3>' ); ?>
                                
                                <ul class="breadcrumb-section__page">
                                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                                    <li>/ <?php the_title();?></li>
                                </ul>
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

                            </div>
                        </div>
                        <div class="breadcrumb-section__border"></div>
                    </div>
       
    </section>

<?php endif; ?>



<main id="primary" class="site-main section-space inner-page-section">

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