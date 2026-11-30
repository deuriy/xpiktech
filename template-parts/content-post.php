<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package xpiktech
 */

$tags = get_the_tags();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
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
              <li class="tag">
                <?php echo $tag->name ?>
              </li>
            <?php endforeach ?>
          </ul>
        <?php endif ?>

        <h1 class="article-header__title">
          <?php the_post_thumbnail_caption(); ?>
        </h1>

        <div class="article-header__company-info">
          <?php echo do_shortcode('[read_meter]') ?>
        </div>
      </div>
    </div>
  </header>

	<div class="entry-content article__main-wrapper">
    <div class="container">
      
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

      wp_link_pages(
        array(
          'before' => '<div class="page-links">' . esc_html__('Pages:', 'xpiktech'),
          'after'  => '</div>',
        )
      );
      ?>
    </div>
	</div><!-- .entry-content -->

	<footer class="entry-footer">
		<?php //xpiktech_article_footer(); ?>
	</footer><!-- .entry-footer -->
</article><!-- #post-<?php the_ID(); ?> -->