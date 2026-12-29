<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package SiteTheme
 */

get_header();
?>

<?php if ( is_home() ) : ?>

	<div class="container">
        <section class="inner-page-header">
            <div class="inner-title">
				<h2 class="inner-page-header-title">What We Think</h2>
                <ul class="site-breadcrumb list-unstyled">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                    <li>/</li>
                    <li><span>What We Think</span></li>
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


    
	<?php elseif ( !is_front_page() ) : ?>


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



	<main id="primary" class="site-main">

		<?php
		if ( have_posts() ) :

			if ( is_home() && ! is_front_page() ) :
				?>
				<header>
					<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
				</header>
				<?php
			endif;

			/* Start the Loop */
			while ( have_posts() ) :
				the_post();

				/*
				 * Include the Post-Type-specific template for the content.
				 * If you want to override this in a child theme, then include a file
				 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
				 */
				get_template_part( 'template-parts/content', get_post_type() );

			endwhile;

			the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->

<?php
//get_sidebar();
get_footer();
