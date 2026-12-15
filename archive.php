<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package xpiktech
 */

get_header();
?>

	<main id="primary" class="site-main archive-page">

		<?php if ( have_posts() ) : ?>

			<?php
			$category = is_category() ? get_queried_object() : null;
			$tag = is_tag() ? get_queried_object() : null;
			$archive_term = $category instanceof WP_Term ? $category : ( $tag instanceof WP_Term ? $tag : null );
			$series_posts = array();
			$total_reading_time = 0;
			$other_series = array();
			$article_series = array();

			if ( $category instanceof WP_Term ) {
				$series_posts = get_posts(
					array(
						'post_type'      => 'post',
						'post_status'    => 'publish',
						'cat'            => (int) $category->term_id,
						'posts_per_page' => -1,
						'orderby'        => array(
							'date' => 'ASC',
							'ID'   => 'ASC',
						),
					)
				);

				if ( shortcode_exists( 'read_meter' ) ) {
					foreach ( $series_posts as $series_post ) {
						$reading_time_output = do_shortcode(
							sprintf( '[read_meter id="%d"]', (int) $series_post->ID )
						);

						if ( preg_match( '/reading_time="([^"]+)"/', $reading_time_output, $matches ) ) {
							$minutes = trim( wp_strip_all_tags( $matches[1] ) );
							$total_reading_time += is_numeric( $minutes ) ? (int) $minutes : 1;
						}
					}
				}

				$other_categories = get_categories(
					array(
						'hide_empty' => true,
						'exclude'    => array( (int) $category->term_id, (int) get_option( 'default_category' ) ),
						'orderby'    => 'name',
						'order'      => 'ASC',
					)
				);

				foreach ( $other_categories as $other_category ) {
					$other_post_ids = get_posts(
						array(
							'post_type'      => 'post',
							'post_status'    => 'publish',
							'cat'            => (int) $other_category->term_id,
							'posts_per_page' => -1,
							'fields'         => 'ids',
						)
					);
					$other_reading_time = 0;

					if ( shortcode_exists( 'read_meter' ) ) {
						foreach ( $other_post_ids as $other_post_id ) {
							$reading_time_output = do_shortcode(
								sprintf( '[read_meter id="%d"]', (int) $other_post_id )
							);

							if ( preg_match( '/reading_time="([^"]+)"/', $reading_time_output, $matches ) ) {
								$minutes = trim( wp_strip_all_tags( $matches[1] ) );
								$other_reading_time += is_numeric( $minutes ) ? (int) $minutes : 1;
							}
						}
					}

					$other_series[] = array(
						'category'     => $other_category,
						'post_count'   => count( $other_post_ids ),
						'reading_time' => $other_reading_time,
						'image_id'      => function_exists( 'get_field' )
							? absint( get_field( 'series_image', 'category_' . $other_category->term_id ) )
							: 0,
						'icon_id'      => function_exists( 'get_field' )
							? absint( get_field( 'icon', 'category_' . $other_category->term_id ) )
							: 0,
					);
				}
			}

			if ( $tag instanceof WP_Term ) {
				$series_posts = get_posts(
					array(
						'post_type'      => 'post',
						'post_status'    => 'publish',
						'tag__in'        => array( (int) $tag->term_id ),
						'posts_per_page' => -1,
						'orderby'        => array(
							'date' => 'ASC',
							'ID'   => 'ASC',
						),
					)
				);

				if ( shortcode_exists( 'read_meter' ) ) {
					foreach ( $series_posts as $series_post ) {
						$reading_time_output = do_shortcode(
							sprintf( '[read_meter id="%d"]', (int) $series_post->ID )
						);

						if ( preg_match( '/reading_time="([^"]+)"/', $reading_time_output, $matches ) ) {
							$minutes = trim( wp_strip_all_tags( $matches[1] ) );
							$total_reading_time += is_numeric( $minutes ) ? (int) $minutes : 1;
						}
					}
				}

				$excluded_category_ids = array( absint( get_option( 'default_category' ) ) );
				foreach ( array( 'uncategorized', 'uncategories' ) as $excluded_slug ) {
					$excluded_category = get_category_by_slug( $excluded_slug );
					if ( $excluded_category instanceof WP_Term ) {
						$excluded_category_ids[] = (int) $excluded_category->term_id;
					}
				}

				$categories = get_categories(
					array(
						'hide_empty' => true,
						'exclude'    => array_unique( $excluded_category_ids ),
					)
				);

				$series_categories = array();
				foreach ( $categories as $series_category ) {
					$first_article = get_posts(
						array(
							'post_type'           => 'post',
							'post_status'         => 'publish',
							'cat'                 => (int) $series_category->term_id,
							'posts_per_page'      => 1,
							'fields'              => 'ids',
							'ignore_sticky_posts' => true,
							'orderby'             => array(
								'date' => 'ASC',
								'ID'   => 'ASC',
							),
						)
					);

					if ( ! $first_article ) {
						continue;
					}

					$series_categories[] = array(
						'category' => $series_category,
						'date'     => (int) get_post_time( 'U', true, $first_article[0] ),
					);
				}

				usort(
					$series_categories,
					static function ( $first, $second ) {
						return $first['date'] <=> $second['date'];
					}
				);

				foreach ( array_slice( $series_categories, 0, 3 ) as $item ) {
					$series_category = $item['category'];
					$post_ids = get_posts(
						array(
							'post_type'           => 'post',
							'post_status'         => 'publish',
							'cat'                 => (int) $series_category->term_id,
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

					if ( shortcode_exists( 'read_meter' ) ) {
						foreach ( $post_ids as $post_id ) {
							$reading_time_output = do_shortcode( sprintf( '[read_meter id="%d"]', (int) $post_id ) );
							if ( preg_match( '/reading_time="([^"]+)"/', $reading_time_output, $matches ) ) {
								$minutes = trim( wp_strip_all_tags( $matches[1] ) );
								$reading_time += is_numeric( $minutes ) ? (int) $minutes : 1;
							}
						}
					}

					$article_series[] = array(
						'category'     => $series_category,
						'post_count'   => count( $post_ids ),
						'reading_time' => $reading_time,
						'image_id'     => function_exists( 'get_field' )
							? absint( get_field( 'series_image', 'category_' . $series_category->term_id ) )
							: 0,
						'icon_id'      => function_exists( 'get_field' )
							? absint( get_field( 'icon', 'category_' . $series_category->term_id ) )
							: 0,
					);
				}
			}
			?>

			<?php if ( $category instanceof WP_Term ) : ?>
				<section class="category-header-section" aria-labelledby="category-header-title">
					<div class="container">
						<div class="category-header">
							<div class="category-header__content">
								<nav class="breadcrumbs breadcrumbs--category-header category-header__breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'xpiktech' ); ?>">
									<ul class="breadcrumbs__list">
										<li class="breadcrumbs__item">
											<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="breadcrumbs__link"><?php esc_html_e( 'Home', 'xpiktech' ); ?></a>
										</li>
										<li class="breadcrumbs__item">
											<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="breadcrumbs__link"><?php esc_html_e( 'Blog', 'xpiktech' ); ?></a>
										</li>
										<li class="breadcrumbs__item">
											<span class="breadcrumbs__text"><?php echo esc_html( $archive_term->name ); ?></span>
										</li>
									</ul>
								</nav>

								<div class="category-header__heading">
									<?php
										$category_icon_id = function_exists( 'get_field' )
											? absint( get_field( 'icon', ( $category instanceof WP_Term ? 'category_' : 'post_tag_' ) . $archive_term->term_id ) )
											: 0;
									?>

									<?php if ( $category_icon_id ) : ?>
										<div class="category-header__icon-wrapper" aria-hidden="true">
											<!-- <span class="other-series__icon" aria-hidden="true"> -->
												<?php //echo wp_get_attachment_image( $category_icon_id, 'thumbnail' ); ?>
												<?php if (is_svg_by_attachment_id($category_icon_id)): ?>
													<?php echo get_svg_inline_by_id($category_icon_id) ?>
												<?php else: ?>
													<?php echo wp_get_attachment_image($category_icon_id, 'full', '', array('class' => 'category-header__icon')); ?>
												<?php endif; ?>
											<!-- </span> -->
											<!-- <svg viewBox="0 0 40 40" fill="none">
												<path d="m14 13-7 7 7 7m12-14 7 7-7 7m-4-16-4 18" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
											</svg> -->
										</div>
									<?php endif; ?>
									<div class="category-header__heading-text">
										<div class="category-header__series-count">
											<?php
											printf(
												/* translators: %s: Number of articles in the category. */
												esc_html__( 'Article Series · %s %s', 'xpiktech' ),
												esc_html( number_format_i18n( count( $series_posts ) ) ),
												count( $series_posts ) > 1 ? esc_html__( 'Parts', 'xpiktech' ) : esc_html__( 'Part', 'xpiktech' )
											);
											?>
										</div>
										<h1 class="category-header__title" id="category-header-title"><?php echo esc_html( $archive_term->name ); ?></h1>
									</div>
								</div>

								<?php
								$category_description = get_the_archive_description();

								// if ( ! $category_description && 'ai-assisted-development' === $archive_term->slug ) {
								// 	$category_description = '<p>' . esc_html__( 'How senior engineers and AI agents ship faster without losing quality. Read it from part 1, or jump to the part you need.', 'xpiktech' ) . '</p>';
								// }
								?>
								<?php if ( $category_description ) : ?>
									<div class="category-header__description">
										<?php echo wp_kses_post( $category_description ); ?>
									</div>
								<?php endif; ?>

								<div class="category-header__stats">
									<?php if ( shortcode_exists( 'read_meter' ) ) : ?>
										<div class="stat-item stat-item--reading-time">
											<?php printf( esc_html__( '%s min total', 'xpiktech' ), esc_html( number_format_i18n( $total_reading_time ) ) ); ?>
										</div>
									<?php endif; ?>

									<div class="stat-item stat-item--article-count">
										<?php
										printf(
											esc_html__( '%s %s', 'xpiktech' ),
											esc_html( number_format_i18n( count( $series_posts ) ) ),
											count( $series_posts ) > 1 ? esc_html__( 'articles', 'xpiktech' ) : esc_html__( 'article', 'xpiktech' )
										);
										?>
									</div>
								</div>
							</div>

							<?php if ( $series_posts ) : ?>
								<aside class="category-header__series" aria-label="<?php esc_attr_e( 'Articles in this series', 'xpiktech' ); ?>">
									<h2 class="category-header__series-title"><?php esc_html_e( 'In this series', 'xpiktech' ); ?></h2>
									<ol class="category-header__list">
										<?php foreach ( array_slice( $series_posts, 0, 5 ) as $index => $series_post ) : ?>
											<li class="category-header__item">
												<span class="category-header__number"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
												<a class="category-header__link" href="<?php echo esc_url( get_permalink( $series_post ) ); ?>">
													<?php echo esc_html( get_the_title( $series_post ) ); ?>
												</a>
											</li>
										<?php endforeach; ?>
									</ol>
								</aside>
							<?php endif; ?>
						</div>
					</div>
				</section>
			<?php elseif ( ! ( $tag instanceof WP_Term ) ) : ?>
				<header class="page-header">
				<?php
				the_archive_title( '<h1 class="page-title">', '</h1>' );
				the_archive_description( '<div class="archive-description">', '</div>' );
				?>
				</header><!-- .page-header -->
			<?php endif; ?>

		<section class="article-cards-section">
			<div class="container">
				<div class="article-cards-section__header">
					<h2 class="article-cards-section__title">
						<?php if ( $tag instanceof WP_Term ) : ?>
							<?php
							printf(
								/* translators: %s: Tag name. */
								esc_html__( 'All Posts with %s', 'xpiktech' ),
								'<span class="green-highlighted">' . esc_html( $tag->name ) . '</span> tag'
							);
							?>
						<?php else : ?>
							<?php echo __('All Parts of <span class="green-highlighted">This Series</span>') ?>
						<?php endif; ?>
					</h2>
					<div class="article-cards-section__count">
						<?php
						printf(
							/* translators: %s: Number of posts in the category. */
							esc_html__( '%s %s', 'xpiktech' ),
							esc_html( number_format_i18n( count( $series_posts ) ) ),
							count( $series_posts ) > 1 ? esc_html__( 'articles', 'xpiktech' ) : esc_html__( 'article', 'xpiktech' )
						);
						?>
					</div>
				</div>

				<div class="article-cards-section__main">
				<div class="article-cards-section__cards">
					<?php
					/* Start the Loop */
					while ( have_posts() ) :
						the_post();

						get_template_part( 'template-parts/loop', get_post_type() );

					endwhile;

					the_posts_navigation();
					?>
				</div>
				
				<?php
				if ( $category instanceof WP_Term ) :
					?>
					<div class="other-series-cards article-cards-section__series-cards" aria-labelledby="other-series-title">
						<div class="other-series-cards__header">
							<h2 class="other-series-cards__title" id="other-series-title">
								<?php esc_html_e( 'Other Series', 'xpiktech' ); ?>
							</h2>

							<div class="other-series-cards__description">
								<?php esc_html_e( 'Long reads, split into parts', 'xpiktech' ); ?>
							</div>
						</div>

						<?php if ( $other_series ) : ?>
							<div class="other-series-cards__items">
								<?php foreach ( $other_series as $series ) : ?>
									<?php
									$other_category = $series['category'];
									$category_link  = get_category_link( $other_category->term_id );

									if ( is_wp_error( $category_link ) ) {
										continue;
									}
									?>
									<a class="series-card other-series-cards__item" href="<?php echo esc_url( $category_link ); ?>">
										<div class="series-card__img-wrapper">
											<?php if (is_svg_by_attachment_id($series['image_id'])): ?>
												<?php echo get_svg_inline_by_id($series['image_id']) ?>
											<?php else: ?>
												<?php echo wp_get_attachment_image($series['image_id'], 'full', '', array('class' => 'series-card__img')); ?>
											<?php endif; ?>
										</div>

										<div class="series-card__text-wrapper">
											<?php if ( $series['icon_id'] ) : ?>
												<div class="series-card__icon-wrapper" aria-hidden="true">
													<?php if (is_svg_by_attachment_id($series['icon_id'])): ?>
														<?php echo get_svg_inline_by_id($series['icon_id']) ?>
													<?php else: ?>
														<?php echo wp_get_attachment_image($series['icon_id'], 'full', '', array('class' => 'series-card__icon')); ?>
													<?php endif; ?>
												</div>
											<?php endif; ?>
											
											<div class="series-card__parts">
												<?php
												printf(
													/* translators: %s: Number of articles in the series. */
													esc_html__( '%s %s', 'xpiktech' ),
													esc_html( number_format_i18n( $series['post_count'] ) ),
													$series['post_count'] > 1 ? esc_html__( 'PARTS', 'xpiktech' ) : esc_html__( 'PART', 'xpiktech' )
												);
												?>
											</div>

											<h3 class="series-card__name"><?php echo esc_html( $other_category->name ); ?></h3>

											<div class="series-card__stats">
												<?php if ( shortcode_exists( 'read_meter' ) ) : ?>
													<div class="stat-item stat-item--other-series-card stat-item--reading-time">
														<?php
														printf(
															/* translators: %s: Total reading time in minutes. */
															esc_html__( '%s min', 'xpiktech' ),
															esc_html( number_format_i18n( $series['reading_time'] ) )
														);
														?>
													</div>
												<?php endif; ?>
												<div class="stat-item stat-item--other-series-card stat-item--article-count">
													<?php
													printf(
														/* translators: %s: Number of articles in the category. */
														esc_html__( '%s %s', 'xpiktech' ),
														esc_html( number_format_i18n( $series['post_count'] ) ),
														$series['post_count'] > 1 ? esc_html__( 'articles', 'xpiktech' ) : esc_html__( 'article', 'xpiktech' )
													);
													?>
												</div>
											</div>
										</div>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
						<a class="other-series-cards__btn btn-outline btn-outline--arrow-rect" href="<?php echo esc_url( home_url( '/article-series/' ) ); ?>">
							<?php esc_html_e( 'View all series', 'xpiktech' ); ?>
						</a>
					</div>
					<?php
				elseif ( $tag instanceof WP_Term ) :
					?>
					<aside class="other-series-cards article-cards-section__series-cards" aria-labelledby="tag-article-series-title">
						<div class="other-series-cards__header">
							<h2 class="other-series-cards__title" id="tag-article-series-title">
								<?php esc_html_e( 'Article Series', 'xpiktech' ); ?>
							</h2>
							<div class="other-series-cards__description">
								<?php esc_html_e( 'Long reads, split into parts', 'xpiktech' ); ?>
							</div>
						</div>

						<?php if ( $article_series ) : ?>
							<div class="other-series-cards__items">
								<?php foreach ( $article_series as $item ) : ?>
									<?php
									$series_category = $item['category'];
									$category_link   = get_category_link( $series_category->term_id );

									if ( is_wp_error( $category_link ) ) {
										continue;
									}
									?>
									<a class="series-card other-series-cards__item" href="<?php echo esc_url( $category_link ); ?>">
										<div class="series-card__img-wrapper" aria-hidden="true">
											<?php if ( $item['image_id'] && is_svg_by_attachment_id( $item['image_id'] ) ) : ?>
												<?php echo get_svg_inline_by_id( $item['image_id'] ); ?>
											<?php elseif ( $item['image_id'] ) : ?>
												<?php echo wp_get_attachment_image( $item['image_id'], 'full', false, array( 'class' => 'series-card__img' ) ); ?>
											<?php endif; ?>
										</div>

										<div class="series-card__text-wrapper">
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
													esc_html__( '%s %s', 'xpiktech' ),
													esc_html( number_format_i18n( $item['post_count'] ) ),
													$item['post_count'] > 1 ? esc_html__( 'PARTS', 'xpiktech' ) : esc_html__( 'PART', 'xpiktech' )
												);
												?>
											</div>

											<h3 class="series-card__name"><?php echo esc_html( $series_category->name ); ?></h3>

											<div class="series-card__stats">
												<?php if ( shortcode_exists( 'read_meter' ) ) : ?>
													<div class="stat-item stat-item--other-series-card stat-item--reading-time">
														<?php
														printf(
															/* translators: %s: Total reading time in minutes. */
															esc_html__( '%s min', 'xpiktech' ),
															esc_html( number_format_i18n( $item['reading_time'] ) )
														);
														?>
													</div>
												<?php endif; ?>
												<div class="stat-item stat-item--other-series-card stat-item--article-count">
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
										</div>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<a class="other-series-cards__btn btn-outline btn-outline--arrow-rect" href="<?php echo esc_url( home_url( '/article-series/' ) ); ?>">
							<?php esc_html_e( 'View all series', 'xpiktech' ); ?>
						</a>
					</aside>
					<?php
				endif;

			else :

				get_template_part( 'template-parts/content', 'none' );

			endif;
			?>
			</div>
		</div>
	</section>
	
	<div class="bottom-sidebar">
		<?php dynamic_sidebar( 'bottom' ); ?>
	</div>

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
