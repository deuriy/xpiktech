<?php
/**
 * Template part for displaying a post in archive loops.
 *
 * @package xpiktech
 */

$tags = get_the_tags();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'article-card' ); ?>>
	<div class="article-card__media">
		<a class="article-card__image-link" href="<?php echo esc_url( get_permalink() ); ?>" rel="bookmark">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large', array( 'class' => 'article-card__image' ) );
			}
			?>
		</a>

		<?php if ( $tags ) : ?>
			<ul class="tags-list tags-list--article-card article-card__tags">
				<?php foreach ( $tags as $tag ) : ?>
					<li class="tag tag--article-card">
						<?php echo esc_html( $tag->name ); ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>

	<div class="article-card__content">
		<div class="article-card__reading-time">
			<?php echo do_shortcode( '[read_meter]' ); ?>
			<?php esc_html_e( 'read', 'xpiktech' ); ?>
		</div>

		<h2 class="article-card__title grad-text">
			<a href="<?php echo esc_url( get_permalink() ); ?>" class="article-card__title-link" rel="bookmark">
				<?php the_title(); ?>
			</a>
		</h2>

		<div class="article-card__excerpt">
			<?php the_excerpt(); ?>
		</div>
	</div>
</article>
