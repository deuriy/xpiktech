<?php
/**
 * Series listing block template.
 *
 * @param array $block The block settings and attributes.
 */

$title = function_exists( 'get_field' ) ? get_field( 'title' ) : '';
$title = $title ? $title : __( 'All Series', 'xpiktech' );

$excluded_category_ids = array( absint( get_option( 'default_category' ) ) );

foreach ( array( 'uncategorized', 'uncategories' ) as $excluded_slug ) {
	$excluded_category = get_category_by_slug( $excluded_slug );

	if ( $excluded_category instanceof WP_Term ) {
		$excluded_category_ids[] = (int) $excluded_category->term_id;
	}
}

$series_categories = get_categories(
	array(
		'hide_empty' => true,
		'exclude'    => array_unique( $excluded_category_ids ),
		'orderby'    => 'name',
		'order'      => 'ASC',
	)
);

$series      = array();
$total_posts = 0;

foreach ( $series_categories as $category ) {
	$category_posts = get_posts(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'cat'                 => (int) $category->term_id,
			'posts_per_page'      => -1,
			'ignore_sticky_posts' => true,
			'orderby'             => array(
				'date' => 'ASC',
				'ID'   => 'ASC',
			),
		)
	);

	$post_count = count( $category_posts );
	if ( ! $post_count ) {
		continue;
	}

	$reading_time = 0;
	if ( shortcode_exists( 'read_meter' ) ) {
		foreach ( $category_posts as $category_post ) {
			$reading_time_output = do_shortcode(
				sprintf( '[read_meter id="%d"]', (int) $category_post->ID )
			);

			if ( preg_match( '/reading_time="([^"]+)"/', $reading_time_output, $matches ) ) {
				$minutes       = trim( wp_strip_all_tags( $matches[1] ) );
				$reading_time += is_numeric( $minutes ) ? (int) $minutes : 1;
			}
		}
	}

	$series[] = array(
		'category'     => $category,
		'posts'        => array_slice( $category_posts, 0, 3 ),
		'post_count'   => $post_count,
		'reading_time' => $reading_time,
		'image_id'     => function_exists( 'get_field' )
			? absint( get_field( 'series_image', 'category_' . $category->term_id ) )
			: 0,
		'icon_id'      => function_exists( 'get_field' )
			? absint( get_field( 'icon', 'category_' . $category->term_id ) )
			: 0,
	);

	$total_posts += $post_count;
}

$class_name = 'series-cards';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}

$anchor = ! empty( $block['anchor'] ) ? $block['anchor'] : '';
$heading_id = ! empty( $block['id'] )
	? 'series-cards-title-' . sanitize_html_class( $block['id'] )
	: 'series-cards-title-' . wp_unique_id();
?>

<section<?php echo $anchor ? ' id="' . esc_attr( $anchor ) . '"' : ''; ?> class="<?php echo esc_attr( $class_name ); ?>" aria-labelledby="<?php echo esc_attr( $heading_id ); ?>">
	<div class="container">
		<header class="series-cards__header">
			<h2 class="series-cards__title" id="<?php echo esc_attr( $heading_id ); ?>">
				<?php echo wp_kses_post( $title ); ?>
			</h2>
			<div class="series-cards__count">
				<?php
				printf(
					/* translators: 1: Number of series, 2: Number of articles. */
					esc_html__( '%1$s %3$s · %2$s %4$s', 'xpiktech' ),
					esc_html( number_format_i18n( count( $series ) ) ),
					esc_html( number_format_i18n( $total_posts ) ),
					count( $series ) > 1 ? esc_html__( 'series', 'xpiktech' ) : esc_html__( 'series', 'xpiktech' ),
					$total_posts > 1 ? esc_html__( 'articles', 'xpiktech' ) : esc_html__( 'article', 'xpiktech' )
				);
				?>
			</div>
		</header>

		<?php if ( $series ) : ?>
			<div class="series-cards__cards">
				<?php foreach ( $series as $item ) : ?>
					<?php
					$category      = $item['category'];
					$category_link = get_category_link( $category->term_id );

					if ( is_wp_error( $category_link ) ) {
						continue;
					}

					$remaining_posts = max( 0, $item['post_count'] - count( $item['posts'] ) );
					?>
					<a class="series-card series-card--extended series-cards__card" href="<?php echo esc_url( $category_link ); ?>">
						<div class="series-card__img-wrapper" aria-hidden="true">
							<?php if ( $item['image_id'] && is_svg_by_attachment_id( $item['image_id'] ) ) : ?>
								<?php echo get_svg_inline_by_id( $item['image_id'] ); ?>
							<?php elseif ( $item['image_id'] ) : ?>
								<?php echo wp_get_attachment_image( $item['image_id'], 'full', false, array( 'class' => 'series-card__img' ) ); ?>
							<?php endif; ?>
						</div>

						<div class="series-card__text-wrapper">
							<div class="series-card__header<?php echo $item['icon_id'] ? '' : ' series-card__header--no-icon'; ?>">
								<?php if ( $item['icon_id'] ) : ?>
									<div class="series-card__icon-wrapper" aria-hidden="true">
										<?php if ( is_svg_by_attachment_id( $item['icon_id'] ) ) : ?>
											<?php echo get_svg_inline_by_id( $item['icon_id'] ); ?>
										<?php else : ?>
											<?php echo wp_get_attachment_image( $item['icon_id'], 'full', false, array( 'class' => 'series-card__icon' ) ); ?>
										<?php endif; ?>
									</div>
								<?php endif; ?>

								<div class="series-card__parts">
									<?php
									printf(
										/* translators: %s: Number of articles in the series. */
										esc_html__( 'Article Series · %s %s', 'xpiktech' ),
										esc_html( number_format_i18n( $item['post_count'] ) ),
										$item['post_count'] > 1 ? esc_html__( 'Parts', 'xpiktech' ) : esc_html__( 'Part', 'xpiktech' )
									);
									?>
								</div>
								<h3 class="series-card__name"><?php echo esc_html( $category->name ); ?></h3>
							</div>

							<?php if ( $category->description ) : ?>
								<div class="series-card__description"><?php echo wp_kses_post( $category->description ); ?></div>
							<?php endif; ?>

							<div class="series-card__stats">
								<?php if ( shortcode_exists( 'read_meter' ) ) : ?>
									<div class="stat-item stat-item--reading-time">
										<?php
										printf(
											/* translators: %s: Total reading time in minutes. */
											esc_html__( '%s min', 'xpiktech' ),
											esc_html( number_format_i18n( $item['reading_time'] ) )
										);
										?>
									</div>
								<?php endif; ?>
								<div class="stat-item stat-item--article-count">
									<?php
									printf(
										/* translators: %s: Number of articles in the category. */
										esc_html__( '%s %s', 'xpiktech' ),
										esc_html( number_format_i18n( $item['post_count'] ) ),
										$item['post_count'] > 1 ? esc_html__( 'articles', 'xpiktech' ) : esc_html__( 'article', 'xpiktech' )
									);
									?>
								</div>
							</div>

							<?php if ( $item['posts'] ) : ?>
								<ol class="series-card__articles-list">
									<?php foreach ( $item['posts'] as $post ) : ?>
										<li class="series-card__articles-item">
											<span class="series-card__articles-item-text">
												<?php echo esc_html( get_the_title( $post ) ); ?>
											</span>
										</li>
									<?php endforeach; ?>
								</ol>
							<?php endif; ?>

							<?php if ( $remaining_posts ) : ?>
								<div class="series-card__more-parts">
									<?php
									printf(
										/* translators: %s: Number of additional articles in the series. */
										esc_html__( '+%s more %s in this series', 'xpiktech' ),
										esc_html( number_format_i18n( $remaining_posts ) ),
										$remaining_posts > 1 ? esc_html__( 'parts', 'xpiktech' ) : esc_html__( 'part', 'xpiktech' )
									);
									?>
								</div>
							<?php endif; ?>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
