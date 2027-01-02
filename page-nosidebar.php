<?php
/**
 * Template Name: No Sidebar
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ! is_front_page() ) {
	$sitetheme_desc = (string) get_post_meta( get_the_ID(), '_title_description', true );
	sitetheme_page_banner( get_the_title(), $sitetheme_desc );
}
?>

<main id="primary" class="site-main content-section">
	<div class="site-container">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content', 'page' );
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
