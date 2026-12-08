<?php
/**
 * Articles directory block template.
 *
 * @param array $block The block settings and attributes.
 */

$title = function_exists('get_field') ? get_field('title') : '';
$title = trim(wp_strip_all_tags($title ? $title : __('Latest Articles', 'xpiktech')));
$title_parts = preg_split('/\s+/', $title);
$highlighted_title = array_pop($title_parts);

$articles_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 6,
		'paged'               => 1,
		'ignore_sticky_posts' => true,
		'orderby'             => array(
			'date' => 'DESC',
			'ID'   => 'DESC',
		),
	)
);

$article_tags = get_terms(
	array(
		'taxonomy'   => 'post_tag',
		'hide_empty' => true,
		'orderby'    => 'name',
		'order'      => 'ASC',
	)
);

if (is_wp_error($article_tags)) {
	$article_tags = array();
}

$excluded_category_ids = array(absint(get_option('default_category')));
foreach (array('uncategorized', 'uncategories') as $excluded_slug) {
	$excluded_category = get_category_by_slug($excluded_slug);
	if ($excluded_category instanceof WP_Term) {
		$excluded_category_ids[] = (int) $excluded_category->term_id;
	}
}

$categories = get_categories(
	array(
		'hide_empty' => true,
		'exclude'    => array_unique($excluded_category_ids),
	)
);

$series_categories = array();
foreach ($categories as $category) {
	$first_article = get_posts(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'cat'                 => (int) $category->term_id,
			'posts_per_page'      => 1,
			'fields'              => 'ids',
			'ignore_sticky_posts' => true,
			'orderby'             => array(
				'date' => 'ASC',
				'ID'   => 'ASC',
			),
		)
	);

	if (!$first_article) {
		continue;
	}

	$series_categories[] = array(
		'category' => $category,
		'date'     => (int) get_post_time('U', true, $first_article[0]),
	);
}

usort(
	$series_categories,
	static function ($first, $second) {
		return $first['date'] <=> $second['date'];
	}
);

$series_categories = array_slice($series_categories, 0, 3);
$series = array();
foreach ($series_categories as $item) {
	$category = $item['category'];
	$post_ids = get_posts(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'cat'                 => (int) $category->term_id,
			'posts_per_page'      => -1,
			'fields'              => 'ids',
			'ignore_sticky_posts' => true,
			'orderby'             => array(
				'date' => 'ASC',
				'ID'   => 'ASC',
			),
		)
	);
	$reading_time = 0;

	if (shortcode_exists('read_meter')) {
		foreach ($post_ids as $post_id) {
			$reading_time_output = do_shortcode(sprintf('[read_meter id="%d"]', (int) $post_id));
			if (preg_match('/reading_time="([^"]+)"/', $reading_time_output, $matches)) {
				$minutes = trim(wp_strip_all_tags($matches[1]));
				$reading_time += is_numeric($minutes) ? (int) $minutes : 1;
			}
		}
	}

	$series[] = array(
		'category'     => $category,
		'post_count'   => count($post_ids),
		'reading_time' => $reading_time,
		'image_id'     => function_exists('get_field')
			? absint(get_field('series_image', 'category_' . $category->term_id))
			: 0,
		'icon_id'      => function_exists('get_field')
			? absint(get_field('icon', 'category_' . $category->term_id))
			: 0,
	);
}

$class_name = '';
if (! empty($block['className'])) {
	$class_name = ' ' . $block['className'];
}

$anchor = ! empty($block['anchor']) ? $block['anchor'] : '';
$heading_id = ! empty($block['id'])
	? 'articles-directory-title-' . sanitize_html_class($block['id'])
	: 'articles-directory-title-' . wp_unique_id();
?>

<section<?php echo $anchor ? ' id="' . esc_attr($anchor) . '"' : ''; ?> class="article-cards-section article-cards-section--with-filter<?php echo esc_attr($class_name); ?>" aria-labelledby="<?php echo esc_attr($heading_id); ?>" data-articles-directory data-total="<?php echo esc_attr((int) $articles_query->found_posts); ?>" data-max-pages="<?php echo esc_attr(max(1, (int) $articles_query->max_num_pages)); ?>" data-per-page="6">
	<div class="container article-cards-section__container">
		<div class="article-cards-section__header">
			<h2 class="article-cards-section__title" id="<?php echo esc_attr($heading_id); ?>">
				<?php if ($title_parts) : ?>
					<?php echo esc_html(implode(' ', $title_parts)); ?>
				<?php endif; ?>
				<span class="green-highlighted"><?php echo esc_html($highlighted_title); ?></span>
			</h2>

			<div class="articles-directory__filters" role="group" aria-label="<?php esc_attr_e('Filter articles by topic', 'xpiktech'); ?>">
				<button class="tag tag--filter articles-directory__filter tag--active" type="button" data-tag-id="0" aria-pressed="true">
					<?php esc_html_e('All', 'xpiktech'); ?>
					<span class="articles-directory__filter-count"><?php echo esc_html(number_format_i18n($articles_query->found_posts)); ?></span>
				</button>
				<?php foreach ($article_tags as $tag) : ?>
					<button class="tag tag--filter articles-directory__filter" type="button" data-tag-id="<?php echo esc_attr((int) $tag->term_id); ?>" aria-pressed="false">
						<?php echo esc_html($tag->name); ?>
						<span class="articles-directory__filter-count"><?php echo esc_html(number_format_i18n($tag->count)); ?></span>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="article-cards-section__count articles-directory__count" aria-live="polite">
				<?php
				printf(
					/* translators: %s: Number of articles. */
					esc_html__('%s %s', 'xpiktech'),
					esc_html(number_format_i18n($articles_query->found_posts)),
					$articles_query->found_posts > 1 ? esc_html__('articles', 'xpiktech') : esc_html__('article', 'xpiktech')
				);
				?>
			</div>
		</div>

		<div class="article-cards-section__main">
			<div class="articles-directory__results" aria-busy="false">
				<div class="article-cards-section__cards">
					<?php xpiktech_render_articles_directory_posts($articles_query); ?>
				</div>
				<p class="articles-directory__status" role="status" aria-live="polite"></p>

				<button class="articles-directory__load-more btn-outline btn-outline--articles-directory" type="button"<?php echo $articles_query->max_num_pages > 1 ? '' : ' hidden'; ?>>
					<?php esc_html_e('Load more articles', 'xpiktech'); ?>
				</button>

				<nav class="articles-directory__pagination" aria-label="<?php esc_attr_e('Articles pagination', 'xpiktech'); ?>"<?php echo $articles_query->max_num_pages > 1 ? '' : ' hidden'; ?>>
					<div class="articles-directory__pagination-controls"></div>
					<div class="articles-directory__page-label"></div>
				</nav>
			</div>

			<aside class="other-series-cards article-cards-section__series-cards" aria-labelledby="<?php echo esc_attr($heading_id); ?>-series">
				<div class="other-series-cards__header">
					<h2 class="other-series-cards__title" id="<?php echo esc_attr($heading_id); ?>-series">
						<?php esc_html_e('Article Series', 'xpiktech'); ?>
					</h2>
					<div class="other-series-cards__description">
						<?php esc_html_e('Long reads, split into parts', 'xpiktech'); ?>
					</div>
				</div>

				<?php if ($series) : ?>
					<div class="other-series-cards__items">
						<?php foreach ($series as $item) : ?>
							<?php
							$category = $item['category'];
							$category_link = get_category_link($category->term_id);

							if (is_wp_error($category_link)) {
								continue;
							}
							?>
							<a class="series-card other-series-cards__item" href="<?php echo esc_url($category_link); ?>">
								<div class="series-card__img-wrapper" aria-hidden="true">
									<?php if ($item['image_id'] && is_svg_by_attachment_id($item['image_id'])) : ?>
										<?php echo get_svg_inline_by_id($item['image_id']); ?>
									<?php elseif ($item['image_id']) : ?>
										<?php echo wp_get_attachment_image($item['image_id'], 'full', false, array('class' => 'series-card__img')); ?>
									<?php endif; ?>
								</div>

								<div class="series-card__text-wrapper">
									<?php if ($item['icon_id']) : ?>
										<div class="series-card__icon-wrapper" aria-hidden="true">
											<?php if (is_svg_by_attachment_id($item['icon_id'])) : ?>
												<?php echo get_svg_inline_by_id($item['icon_id']); ?>
											<?php else : ?>
												<?php echo wp_get_attachment_image($item['icon_id'], 'full', false, array('class' => 'series-card__icon')); ?>
											<?php endif; ?>
										</div>
									<?php endif; ?>

									<div class="series-card__parts">
										<?php
										printf(
											/* translators: %s: Number of articles in the series. */
											esc_html__('%s %s', 'xpiktech'),
											esc_html(number_format_i18n($item['post_count'])),
											$item['post_count'] > 1 ? esc_html__('PARTS', 'xpiktech') : esc_html__('PART', 'xpiktech')
										);
										?>
									</div>

									<h3 class="series-card__name"><?php echo esc_html($category->name); ?></h3>

									<div class="series-card__stats">
										<?php if (shortcode_exists('read_meter')) : ?>
											<div class="stat-item stat-item--other-series-card stat-item--reading-time">
												<?php
												printf(
													/* translators: %s: Total reading time in minutes. */
													esc_html__('%s min', 'xpiktech'),
													esc_html(number_format_i18n($item['reading_time']))
												);
												?>
											</div>
										<?php endif; ?>
										<div class="stat-item stat-item--other-series-card stat-item--article-count">
											<?php
											printf(
												/* translators: %s: Number of articles in the category. */
												esc_html__('%s %s', 'xpiktech'),
												esc_html(number_format_i18n($item['post_count'])),
												$item['post_count'] > 1 ? esc_html__('articles', 'xpiktech') : esc_html__('article', 'xpiktech')
											);
											?>
										</div>
									</div>
								</div>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<a class="other-series-cards__btn btn-outline btn-outline--arrow-rect" href="<?php echo esc_url(home_url('/article-series/')); ?>">
					<?php esc_html_e('View all series', 'xpiktech'); ?>
				</a>
			</aside>
		</div>
	</div>
</section>
