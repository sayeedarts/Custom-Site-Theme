<?php
/**
 * Custom template tags for SiteTheme.
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'sitetheme_posted_on' ) ) :
	/**
	 * Print HTML with meta information for the current post date/time.
	 */
	function sitetheme_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated screen-reader-text" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		$posted_on = sprintf(
			/* translators: %s: post date. */
			esc_html_x( 'Posted on %s', 'post date', 'sitetheme' ),
			'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
		);

		echo '<span class="posted-on">' . $posted_on . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
endif;

if ( ! function_exists( 'sitetheme_posted_by' ) ) :
	/**
	 * Print HTML with meta information for the current author.
	 */
	function sitetheme_posted_by() {
		$byline = sprintf(
			/* translators: %s: post author. */
			esc_html_x( 'by %s', 'post author', 'sitetheme' ),
			'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
		);

		echo '<span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
endif;

if ( ! function_exists( 'sitetheme_entry_footer' ) ) :
	/**
	 * Print HTML with meta information for categories, tags, and comments.
	 */
	function sitetheme_entry_footer() {
		if ( 'post' === get_post_type() ) {
			$categories_list = get_the_category_list( esc_html__( ', ', 'sitetheme' ) );
			if ( $categories_list ) {
				/* translators: 1: list of categories. */
				printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'sitetheme' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'sitetheme' ) );
			if ( $tags_list ) {
				/* translators: 1: list of tags. */
				printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'sitetheme' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

		edit_post_link(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers. */
					__( 'Edit <span class="screen-reader-text">%s</span>', 'sitetheme' ),
					array( 'span' => array( 'class' => array() ) )
				),
				wp_kses_post( get_the_title() )
			),
			'<span class="edit-link">',
			'</span>'
		);
	}
endif;

if ( ! function_exists( 'sitetheme_post_thumbnail' ) ) :
	/**
	 * Display an optional post thumbnail.
	 */
	function sitetheme_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() ) :
			?>
			<div class="post-thumbnail">
				<?php the_post_thumbnail( 'large', array( 'decoding' => 'async' ) ); ?>
			</div>
		<?php else : ?>
			<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php
				the_post_thumbnail(
					'medium_large',
					array(
						'alt'      => the_title_attribute( array( 'echo' => false ) ),
						'decoding' => 'async',
					)
				);
				?>
			</a>
			<?php
		endif;
	}
endif;

if ( ! function_exists( 'sitetheme_breadcrumbs' ) ) :
	/**
	 * Render accessible breadcrumbs, deferring to Yoast SEO or Rank Math when active.
	 *
	 * @return void
	 */
	function sitetheme_breadcrumbs() {
		if ( is_front_page() ) {
			return;
		}

		if ( function_exists( 'yoast_breadcrumb' ) ) {
			yoast_breadcrumb( '<nav class="site-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'sitetheme' ) . '">', '</nav>' );
			return;
		}

		if ( function_exists( 'rank_math_the_breadcrumbs' ) ) {
			echo '<nav class="site-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'sitetheme' ) . '">';
			rank_math_the_breadcrumbs();
			echo '</nav>';
			return;
		}

		$items   = array();
		$items[] = array(
			'label' => __( 'Home', 'sitetheme' ),
			'url'   => home_url( '/' ),
		);

		if ( is_home() ) {
			$items[] = array( 'label' => single_post_title( '', false ), 'url' => '' );
		} elseif ( is_singular() ) {
			$post_type = get_post_type();
			if ( $post_type && ! in_array( $post_type, array( 'post', 'page' ), true ) ) {
				$obj = get_post_type_object( $post_type );
				if ( $obj && $obj->has_archive ) {
					$items[] = array(
						'label' => $obj->labels->name,
						'url'   => get_post_type_archive_link( $post_type ),
					);
				}
			} elseif ( 'page' === $post_type ) {
				$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
				foreach ( $ancestors as $ancestor_id ) {
					$items[] = array(
						'label' => get_the_title( $ancestor_id ),
						'url'   => get_permalink( $ancestor_id ),
					);
				}
			}
			$items[] = array( 'label' => get_the_title(), 'url' => '' );
		} elseif ( is_archive() ) {
			$items[] = array( 'label' => wp_strip_all_tags( get_the_archive_title() ), 'url' => '' );
		} elseif ( is_search() ) {
			/* translators: %s: search query. */
			$items[] = array( 'label' => sprintf( __( 'Search: %s', 'sitetheme' ), get_search_query() ), 'url' => '' );
		} elseif ( is_404() ) {
			$items[] = array( 'label' => __( 'Page not found', 'sitetheme' ), 'url' => '' );
		}

		echo '<nav class="site-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'sitetheme' ) . '"><ol>';
		$last = count( $items ) - 1;
		foreach ( $items as $index => $item ) {
			echo '<li>';
			if ( $index < $last && ! empty( $item['url'] ) ) {
				printf( '<a href="%1$s">%2$s</a>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
			} else {
				printf( '<span aria-current="page">%s</span>', esc_html( $item['label'] ) );
			}
			echo '</li>';
		}
		echo '</ol></nav>';
	}
endif;

if ( ! function_exists( 'sitetheme_page_banner' ) ) :
	/**
	 * Render a clean, single-H1 inner page banner with breadcrumbs and optional description.
	 *
	 * @param string $title       Banner heading text.
	 * @param string $description Optional sub-text.
	 * @return void
	 */
	function sitetheme_page_banner( $title, $description = '' ) {
		?>
		<section class="page-banner">
			<div class="site-container page-banner__inner">
				<?php sitetheme_breadcrumbs(); ?>
				<h1 class="page-banner__title"><?php echo esc_html( $title ); ?></h1>
				<?php if ( '' !== trim( $description ) ) : ?>
					<p class="page-banner__desc"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
endif;
