<?php
/**
 * Related articles block template.
 *
 * @param array $block The block settings and attributes.
 */

$current_post_id = get_queried_object_id();

if ( ! $current_post_id ) {
	$current_post_id = get_the_ID();
}

if ( ! is_admin() && ( ! $current_post_id || ! is_singular( 'post' ) ) ) {
	return;
}

$category_ids = wp_get_post_terms( $current_post_id, 'category', array( 'fields' => 'ids' ) );
$tag_ids      = wp_get_post_terms( $current_post_id, 'post_tag', array( 'fields' => 'ids' ) );

if ( is_wp_error( $category_ids ) ) {
	$category_ids = array();
}

if ( is_wp_error( $tag_ids ) ) {
	$tag_ids = array();
}

$category_ids = array_diff( array_map( 'absint', $category_ids ), array( absint( get_option( 'default_category' ) ) ) );
$tax_query    = array( 'relation' => 'OR' );

if ( $category_ids ) {
	$tax_query[] = array(
		'taxonomy' => 'category',
		'field'    => 'term_id',
		'terms'    => $category_ids,
	);
}

if ( $tag_ids ) {
	$tax_query[] = array(
		'taxonomy' => 'post_tag',
		'field'    => 'term_id',
		'terms'    => array_map( 'absint', $tag_ids ),
	);
}

$query_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'post__not_in'        => $current_post_id ? array( absint( $current_post_id ) ) : array(),
	'ignore_sticky_posts' => true,
	'orderby'             => 'date',
	'order'               => 'DESC',
);

if ( count( $tax_query ) > 1 ) {
	$query_args['tax_query'] = $tax_query;
}

$related_articles = new WP_Query( $query_args );

if ( ! $related_articles->have_posts() ) {
	return;
}

$class_name = 'related-articles';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}

$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
	$anchor = ' id="' . esc_attr( $block['anchor'] ) . '"';
}

$heading_id = ! empty( $block['id'] )
	? 'related-articles-title-' . sanitize_html_class( $block['id'] )
	: 'related-articles-title-' . wp_unique_id();
?>

<section<?php echo $anchor; ?> class="<?php echo esc_attr( $class_name ); ?>" aria-labelledby="<?php echo esc_attr( $heading_id ); ?>">
	<div class="container">
		<div class="related-articles__header">
			<h2 class="related-articles__title" id="<?php echo esc_attr( $heading_id ); ?>">
				<?php esc_html_e( 'Related', 'xpiktech' ); ?>
				<span class="related-articles__title-highlight"><?php esc_html_e( 'Articles', 'xpiktech' ); ?></span>
			</h2>
			<a class="related-articles__view-all" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">
				<?php esc_html_e( 'View all articles', 'xpiktech' ); ?>
			</a>
		</div>

		<div class="related-articles__cards">
			<?php foreach ( $related_articles->posts as $related_post ) : ?>
				<?php
				$related_post_id = (int) $related_post->ID;
				$tags            = get_the_tags( $related_post_id );
				$excerpt         = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $related_post_id ) ), 22 );
				$remaining_tags   = $tags && ! is_wp_error( $tags ) ? max( 0, count( $tags ) - 3 ) : 0;
				$read_time       = shortcode_exists( 'read_meter' )
					? do_shortcode( sprintf( '[read_meter id="%d"]', $related_post_id ) )
					: '';
				?>
				<article <?php post_class( 'article-card related-articles__card', $related_post_id ); ?>>
					<div class="article-card__media related-articles__media">
						<a class="article-card__image-link" href="<?php echo esc_url( get_permalink( $related_post_id ) ); ?>" rel="bookmark" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail( $related_post_id ) ) : ?>
								<?php echo get_the_post_thumbnail( $related_post_id, 'large', array( 'class' => 'article-card__image' ) ); ?>
							<?php endif; ?>
						</a>

						<?php if ( $tags && ! is_wp_error( $tags ) ) : ?>
							<ul class="tags-list tags-list--article-card article-card__tags" aria-label="<?php esc_attr_e( 'Article topics', 'xpiktech' ); ?>">
								<?php foreach ( array_slice( $tags, 0, 3 ) as $tag ) : ?>
									<li class="tag tag--article-card">
										<?php
										$tag_icon_id = function_exists( 'get_field' )
											? absint( get_field( 'icon', 'post_tag_' . $tag->term_id ) )
											: 0;
										?>
										<?php if ( $tag_icon_id ) : ?>
											<span class="related-articles__tag-icon" aria-hidden="true">
												<?php if ( is_svg_by_attachment_id( $tag_icon_id ) ) : ?>
													<?php echo get_svg_inline_by_id( $tag_icon_id ); ?>
												<?php else : ?>
													<?php echo wp_get_attachment_image( $tag_icon_id, 'thumbnail' ); ?>
												<?php endif; ?>
											</span>
										<?php endif; ?>
										<?php echo esc_html( $tag->name ); ?>
									</li>
								<?php endforeach; ?>
								<?php if ( $remaining_tags ) : ?>
									<li class="article-card__more-tags related-articles__more-tags">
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
						<div class="related-articles__meta">
							<time datetime="<?php echo esc_attr( get_the_date( 'c', $related_post_id ) ); ?>">
								<?php echo esc_html( get_the_date( 'M j, Y', $related_post_id ) ); ?>
							</time>
							<?php if ( $read_time ) : ?>
								<span aria-hidden="true">&middot;</span>
								<span><?php echo $read_time; ?> <?php esc_html_e( 'read', 'xpiktech' ); ?></span>
							<?php endif; ?>
						</div>

						<h3 class="article-card__title grad-text">
							<a href="<?php echo esc_url( get_permalink( $related_post_id ) ); ?>" class="article-card__title-link">
								<?php echo esc_html( get_the_title( $related_post_id ) ); ?>
							</a>
						</h3>

						<?php if ( $excerpt ) : ?>
							<div class="article-card__excerpt"><?php echo esc_html( $excerpt ); ?></div>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
