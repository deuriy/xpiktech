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
			$series_posts = array();
			$total_reading_time = 0;
			$other_series = array();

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
						'exclude'    => array( (int) $category->term_id ),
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
						'icon_id'      => function_exists( 'get_field' )
							? absint( get_field( 'icon', 'category_' . $other_category->term_id ) )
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
								<nav class="breadcrumbs breadcrumbs--article-header category-header__breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'xpiktech' ); ?>">
									<ul class="breadcrumbs__list">
										<li class="breadcrumbs__item">
											<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="breadcrumbs__link"><?php esc_html_e( 'Home', 'xpiktech' ); ?></a>
										</li>
										<li class="breadcrumbs__item">
											<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="breadcrumbs__link"><?php esc_html_e( 'Blog', 'xpiktech' ); ?></a>
										</li>
										<li class="breadcrumbs__item">
											<span class="breadcrumbs__text category-header__series-label"><?php esc_html_e( 'Article Series', 'xpiktech' ); ?></span>
										</li>
										<li class="breadcrumbs__item">
											<span class="breadcrumbs__text"><?php echo esc_html( $category->name ); ?></span>
										</li>
									</ul>
								</nav>

								<div class="category-header__heading">
									<div class="category-header__icon" aria-hidden="true">
										<!-- <svg viewBox="0 0 40 40" fill="none">
											<path d="m14 13-7 7 7 7m12-14 7 7-7 7m-4-16-4 18" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
										</svg> -->
									</div>
									<div>
										<div class="category-header__series-count">
											<?php
											printf(
												/* translators: %s: Number of articles in the category. */
												esc_html__( 'Article Series · %s Parts', 'xpiktech' ),
												esc_html( number_format_i18n( count( $series_posts ) ) )
											);
											?>
										</div>
										<h1 class="category-header__title" id="category-header-title"><?php echo esc_html( $category->name ); ?></h1>
									</div>
								</div>

								<?php
								$category_description = get_the_archive_description();

								// if ( ! $category_description && 'ai-assisted-development' === $category->slug ) {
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
										<div class="category-header__stat">
											<svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
												<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/>
												<path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
											</svg>
											<span><?php printf( esc_html__( '%s min total', 'xpiktech' ), esc_html( number_format_i18n( $total_reading_time ) ) ); ?></span>
										</div>
									<?php endif; ?>
									<div class="category-header__stat">
										<svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
											<path d="M6 3.75h8l4 4v12.5H6z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
											<path d="M14 4v4h4m-8 4h4m-4 3h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
										</svg>
										<span><?php printf( esc_html__( '%s articles', 'xpiktech' ), esc_html( number_format_i18n( count( $series_posts ) ) ) ); ?></span>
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
			<?php else : ?>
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
					<h2 class="article-cards-section__title"><?php echo __('All Parts of <span class="green-highlighted">This Series</span>') ?></h2>
					<div class="article-cards-section__count">
						<?php
						printf(
							/* translators: %s: Number of posts in the category. */
							esc_html__( '%s articles', 'xpiktech' ),
							esc_html( number_format_i18n( count( $series_posts ) ) )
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
						<h2 class="other-series-cards__title" id="other-series-title">
							<?php esc_html_e( 'Other Series', 'xpiktech' ); ?>
						</h2>

						<div class="other-series-cards__description">
							<?php esc_html_e( 'Long reads, split into parts', 'xpiktech' ); ?>
						</div>

						<?php if ( $other_series ) : ?>
							<div class="other-series-cards__grid">
								<?php foreach ( $other_series as $series ) : ?>
									<?php
									$other_category = $series['category'];
									$category_link  = get_category_link( $other_category->term_id );

									if ( is_wp_error( $category_link ) ) {
										continue;
									}
									?>
									<a class="other-series-card" href="<?php echo esc_url( $category_link ); ?>">
										<div class="other-series-card__header">
											<?php if ( $series['icon_id'] ) : ?>
												<span class="other-series__icon" aria-hidden="true">
													<?php echo wp_get_attachment_image( $series['icon_id'], 'thumbnail' ); ?>
												</span>
											<?php endif; ?>
											<span class="other-series-card__arrow" aria-hidden="true">
												<svg viewBox="0 0 24 24" fill="none">
													<path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
												</svg>
											</span>
										</div>
										<span class="other-series-card__parts">
											<?php
											printf(
												/* translators: %s: Number of articles in the series. */
												esc_html__( '%s PARTS', 'xpiktech' ),
												esc_html( number_format_i18n( $series['post_count'] ) )
											);
											?>
										</span>
										<h3 class="other-series-card__name"><?php echo esc_html( $other_category->name ); ?></h3>
										<div class="other-series-card__details">
											<?php if ( shortcode_exists( 'read_meter' ) ) : ?>
												<span>
													<?php
													printf(
														/* translators: %s: Total reading time in minutes. */
														esc_html__( '%s min', 'xpiktech' ),
														esc_html( number_format_i18n( $series['reading_time'] ) )
													);
													?>
												</span>
											<?php endif; ?>
											<span>
												<?php
												printf(
													/* translators: %s: Number of articles in the category. */
													esc_html__( '%s articles', 'xpiktech' ),
													esc_html( number_format_i18n( $series['post_count'] ) )
												);
												?>
											</span>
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
