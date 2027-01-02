<?php
/**
 * Template Name: Full Width
 *
 * Edge-to-edge content area with site header and footer.
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>

<?php
get_footer();
