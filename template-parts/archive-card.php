<?php
/**
 * Reusable archive/search card template part.
 *
 * @package SiteTheme
 */

defined( 'ABSPATH' ) || exit;

$sitetheme_cats = 'post' === get_post_type() ? get_the_category() : array();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
	<a class="post-card__media" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium_large', array( 'decoding' => 'async' ) ); ?>
		<?php else : ?>
			<img src="<?php echo esc_url( sitetheme_asset_url( 'img/placeholder.svg' ) ); ?>" alt="" width="640" height="400" loading="lazy">
		<?php endif; ?>
	</a>

	<div class="post-card__body">
		<div class="post-card__meta">
			<?php if ( ! empty( $sitetheme_cats ) ) : ?>
				<span><?php echo esc_html( $sitetheme_cats[0]->name ); ?></span> &middot;
			<?php endif; ?>
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		</div>

		<h2 class="post-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '...' ) ); ?></p>

		<a class="post-card__more" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Read more', 'sitetheme' ); ?>
		</a>
	</div>
</article>
