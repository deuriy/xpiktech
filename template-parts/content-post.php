<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package xpiktech
 */

$tags = get_the_tags();
$table_contents = get_table_contents();
$post_body_classes = !$table_contents ? ' article__body--full-width' : '';
$password_required = post_password_required();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('article'); ?>>
  <?php if (false): ?>
    <header class="entry-header">
      <?php
      if (is_singular()) :
        the_title('<h1 class="entry-title">', '</h1>');
      else :
        the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
      endif;

      if ('post' === get_post_type()) :
      ?>
        <div class="entry-meta">
          <?php
          xpiktech_posted_on();
          // xpiktech_posted_by();
          ?>
        </div><!-- .entry-meta -->
      <?php endif; ?>
    </header><!-- .entry-header -->
  <?php endif; ?>

  <?php if ( ! $password_required ) : ?>
  <header class="article-header">
    <div class="container article-header__container">
      <div class="article-header__img-wrapper">
        <?php
          // xpiktech_post_thumbnail();

          echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, array(
            'class' => 'article-header__img'
          ));
        ?>
      </div>

      <div class="article-header__text-wrapper">
        <nav class="breadcrumbs breadcrumbs--article-header article-header__breadcrumbs" aria-label="breadcrumb">
          <ul class="breadcrumbs__list">
            <li class="breadcrumbs__item">
              <a href="/" class="breadcrumbs__link">Home</a>
            </li>
            <li class="breadcrumbs__item">
              <a href="/blog" class="breadcrumbs__link">Blog</a>
            </li>
            <li class="breadcrumbs__item">
              <span class="breadcrumbs__text">
                <?php the_title() ?>
              </span>
            </li>
          </ul>
        </nav>
        
        <?php if ($tags): ?>
          <ul class="tags-list article-header__tags-list">
            <?php foreach ($tags as $tag): ?>
              <li class="tag tag--article-header">
                <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tag__link">
                  <?php
                    $tag_icon_id = get_field('icon', 'post_tag_' . $tag->term_id);

                    if (is_svg_by_attachment_id($tag_icon_id)) {
                      echo get_svg_inline_by_id($tag_icon_id);
                    } else {
                      echo wp_get_attachment_image($tag_icon_id, 'full', false, ['class' => 'tag__icon']);
                    }
                  ?>

                  <?php echo $tag->name; ?>
                </a>
              </li>
            <?php endforeach ?>
          </ul>
        <?php endif ?>

        <?php
          $thumb_id    = get_post_thumbnail_id();          
          // $description = get_post_field( 'post_content', $thumb_id );
          // echo $description;
        ?>

        <?php if ($thumb_id): ?>
          <h1 class="article-header__title">
            <?php echo get_post_field( 'post_content', $thumb_id ) ?>
          </h1>
        <?php endif ?>

        <?php
          $categories = get_the_category();
          $series_position = xpiktech_get_post_series_position();
        ?>

        <div class="article-series-block article-header__series">
          <div class="article-series-block__title"><?php echo __('Article Series', 'xpiktech') ?></div>

          <?php if ( ! empty( $categories ) ): ?>
            <h3 class="article-series-block__category-name">
              <?php echo esc_html( $categories[0]->name ); ?>
            </h3>
          <?php endif ?>

          <?php if ( $series_position ) : ?>
            <span class="article-series-block__number"><?php echo esc_html( $series_position['position'] . ' / ' . $series_position['total'] ); ?></span>
          <?php endif; ?>
          
          <div class="progress-lines article-series-block__progress-lines">
            <?php for ($i = 1; $i <= $series_position['total']; $i++): ?>
              <div class="progress-lines__item<?php echo ($i === $series_position['position'] ? ' progress-lines__item--current' : '') . ($i < $series_position['position'] ? ' progress-lines__item--prev' : '') ?>"></div>
            <?php endfor; ?>
          </div>
        </div>

        <div class="author-info article-header__author-info">
          <div class="author-info__avatars">
            <div class="author-info__avatar">
              <?php if ( has_real_gravatar( get_the_author_meta('user_email') ) ): ?>
                <?php echo get_avatar( get_the_author_meta('user_email'), 52 ); ?>
              <?php else: ?>
                <span class="author-info__initials">
                  <?php echo esc_html( xpiktech_get_initials( get_the_author_meta( 'display_name' ) ) ); ?>
                </span>
              <?php endif; ?>
            </div>

            <?php $additional_author_id = get_field('additional_author'); ?>

            <?php if ($additional_author_id): ?>
              <div class="author-info__avatar">
                <?php if ( has_real_gravatar( $additional_author_id ) ): ?>
                  <?php echo get_avatar( $additional_author_id, 52 ); ?>
                <?php else: ?>
                  <span class="author-info__initials">
                    <?php
                      $additional_author = get_userdata( $additional_author_id );
                      echo esc_html( xpiktech_get_initials( $additional_author ? $additional_author->display_name : '' ) );
                    ?>
                  </span>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="author-info__name">
            <?php the_author_meta('display_name') ?>

            <?php if ($additional_author_id): ?>
              <?php
                $additional_author = get_userdata( $additional_author_id );
                if ($additional_author) {
                  echo ' & ' . esc_html( $additional_author->display_name );
                }
              ?>
            <?php endif; ?>
          </div>

          <div class="date-and-meter author-info__date-and-meter">
            <?php the_date( 'M d, Y', '<span class="date-and-meter__date">', '</span>' ); ?>

            <span class="date-and-meter__read-meter">
              <?php
                echo do_shortcode('[read_meter]');
                echo __(' read', 'xpiktech');
              ?>
            </span>
          </div>
        </div>
      </div>
    </div>
  </header>
  <?php endif; ?>

	<div class="entry-content article__main-wrapper">
    <div class="container">
      <div class="article__body<?php echo esc_attr($post_body_classes); ?>">
        <?php if ( ! $password_required ) : ?>
          <?php echo $table_contents; ?>
        <?php endif; ?>
        <div class="article__content-wrapper">
      
        <div class="article__content">
        <?php
        the_content(
          sprintf(
            wp_kses(
              /* translators: %s: Name of current post. Only visible to screen readers */
              __('Continue reading<span class="screen-reader-text"> "%s"</span>', 'xpiktech'),
              array(
                'span' => array(
                  'class' => array(),
                ),
              )
            ),
            wp_kses_post(get_the_title())
          )
        );
        ?>
        </div>

      <?php if ( ! $password_required ) : ?>
      <?php if ($tags): ?>
        <ul class="tags-list article__tags-list">
          <?php foreach ($tags as $tag): ?>
            <li class="tag">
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
          <?php endforeach ?>
        </ul>
      <?php endif ?>
      
      <?php echo do_shortcode('[share_buttons]'); ?>

      <div class="author-info-block article__author-info-block<?php echo $additional_author_id ? ' author-info-block--two-authors' : '' ?>">
        <?php if ($additional_author_id): ?>
          <div class="author-info-block__label">
            <?php echo __('Written by', 'xpiktech') ?>
          </div>
        <?php endif ?>

        <div class="author-info author-info--extended author-info-block__author-info<?php echo $additional_author_id ? ' author-info--extended-two-authors' : '' ?>">
          <div class="author-info__avatar">
            <?php if ( has_real_gravatar( get_the_author_meta('user_email') ) ): ?>
              <?php echo get_avatar( get_the_author_meta('user_email'), 64 ); ?>
            <?php else: ?>
              <span class="author-info__initials">
                <?php echo esc_html( xpiktech_get_initials( get_the_author_meta( 'display_name' ) ) ); ?>
              </span>
            <?php endif; ?>
          </div>
          
          <?php if (!$additional_author_id): ?>
            <div class="author-info__label">
              <?php echo __('Written by') ?>
            </div>
          <?php endif ?>

          <div class="author-info__name">
            <?php the_author_meta('display_name') ?>
          </div>

          <?php if ($additional_author_id): ?>
            <div class="author-info__role">
              <?php echo get_the_author_meta('roles')[0] ?>
            </div>
          <?php endif ?>

          <div class="author-info__description">
            <?php the_author_meta('user_description') ?>
          </div>
        </div>

        <?php if ($additional_author_id): ?>
          <div class="author-info author-info--extended author-info-block__author-info<?php echo $additional_author_id ? ' author-info--extended-two-authors' : '' ?>">
            <div class="author-info__avatar">
              <?php if ( has_real_gravatar( get_the_author_meta('user_email') ) ): ?>
                <?php echo get_avatar( get_the_author_meta('user_email'), 64 ); ?>
              <?php else: ?>
                <span class="author-info__initials">
                  <?php echo esc_html( xpiktech_get_initials( get_the_author_meta( 'display_name', $additional_author_id ) ) ); ?>
                </span>
              <?php endif; ?>
            </div>

            <div class="author-info__name">
              <?php the_author_meta('display_name', $additional_author_id) ?>
            </div>

            <?php if ($additional_author_id): ?>
              <div class="author-info__role">
                <?php echo get_the_author_meta('roles', $additional_author_id)[0] ?>
              </div>
            <?php endif ?>

            <div class="author-info__description">
              <?php the_author_meta('user_description', $additional_author_id) ?>
            </div>
          </div>
        <?php endif ?>
      </div>

      <?php
        $next_post = get_next_post();
        $prev_post = get_previous_post();
      ?>
      
      <div class="post-navigation-blocks article__post-navigation-blocks<?php echo empty( $prev_post ) ? ' post-navigation-blocks--no-prev' : '' ?>">
        <?php if( ! empty( $prev_post ) ): ?>
          <a href="<?php echo get_permalink( $prev_post ); ?>" class="post-navigation-block post-navigation-block--prev post-navigation-blocks__item">
            <?php if (has_post_thumbnail($prev_post)): ?>
              <div class="post-navigation-block__img-wrapper">
                <?php echo get_the_post_thumbnail( $prev_post, [92, 92], ['class' => 'post-navigation-block__img'] ); ?>
              </div>
            <?php endif ?>

            <div class="post-navigation-block__label">
              <?php echo __('PREVIOUS ARTICLE', 'xpiktech') ?>
            </div>

            <h3 class="post-navigation-block__title">
              <?php echo esc_html( $prev_post->post_title ); ?>
            </h3>
          </a>
        <?php endif; ?>

        <?php if( ! empty( $next_post ) ): ?>
          <a href="<?php echo get_permalink( $next_post ); ?>" class="post-navigation-block post-navigation-block--next post-navigation-blocks__item">
            <div class="post-navigation-block__label">
              <?php echo __('NEXT ARTICLE', 'xpiktech') ?>
            </div>
            <h3 class="post-navigation-block__title">
              <?php echo esc_html( $next_post->post_title ); ?>
            </h3>
            <?php if (has_post_thumbnail($next_post)): ?>
              <div class="post-navigation-block__img-wrapper">
                <?php echo get_the_post_thumbnail( $next_post, [92, 92], ['class' => 'post-navigation-block__img'] ); ?>
              </div>
            <?php endif ?>
          </a>
        <?php endif; ?>
      </div>
      
      <div class="article__subscribe-form">
        <?php
        echo do_shortcode('[mailpoet_form id="1"]');
        ?>
      </div>
      <?php endif; ?>

      <?php
			// If comments are open or we have at least one comment, load up the comment template.
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;

      if ( ! $password_required ) {
        wp_link_pages(
          array(
            'before' => '<div class="page-links">' . esc_html__('Pages:', 'xpiktech'),
            'after'  => '</div>',
          )
        );
      }
      ?>
        </div>
      </div>
    </div>
	</div><!-- .entry-content -->

  <?php if (false): ?>
    <footer class="entry-footer">
      <?php //xpiktech_article_footer(); ?>
    </footer><!-- .entry-footer -->
  <?php endif; ?>
</article><!-- #post-<?php the_ID(); ?> -->