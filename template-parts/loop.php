<?php
/**
 * Template part for displaying a post in archive loops.
 *
 * @package xpiktech
 */

$tags = get_the_tags();
$remaining_tags = $tags ? max( 0, count( $tags ) - 3 ) : 0;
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
				<?php foreach ( array_slice( $tags, 0, 3 ) as $tag ) : ?>
					<li class="tag tag--article-card">
						<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tag__link">
							<?php
								$tag_icon_id = get_field('icon', 'post_tag_' . $tag->term_id);

								if (is_svg_by_attachment_id($tag_icon_id)) {
									echo get_svg_inline_by_id($tag_icon_id);
								} else {
									echo wp_get_attachment_image($tag_icon_id, 'full', false, ['class' => 'tag__icon']);
								}
							?>
							
							<?php echo esc_html( $tag->name ); ?>
						</a>
					</li>
				<?php endforeach; ?>
				<?php if ( $remaining_tags ) : ?>
					<li class="article-card__more-tags">
						<button class="tag tag--article-card article-card__more-tags-trigger" type="button" aria-label="<?php echo esc_attr( sprintf( __( 'Show %d more tags', 'xpiktech' ), $remaining_tags ) ); ?>">
							<?php echo esc_html( '+' . $remaining_tags ); ?>
						</button>
						<div class="article-card__more-tags-popover">
							<p class="article-card__more-tags-title"><?php esc_html_e( 'Also tagged', 'xpiktech' ); ?></p>
							<ul class="article-card__more-tags-list">
								<?php foreach ( array_slice( $tags, 3 ) as $tag ) : ?>
									<li class="tag tag--article-card tag--remaining-tag">
										<a class="tag__link" href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>">
											<?php echo esc_html( $tag->name ); ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</li>
				<?php endif; ?>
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
