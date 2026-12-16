<?php

/**
 * xpiktech functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package xpiktech
 */

if (! defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function xpiktech_setup()
{
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on xpiktech, use a find and replace
		* to change 'xpiktech' to the name of your theme in all the template files.
		*/
	load_theme_textdomain('xpiktech', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support('title-tag');

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__('Primary', 'xpiktech'),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'xpiktech_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'xpiktech_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function xpiktech_content_width()
{
	$GLOBALS['content_width'] = apply_filters('xpiktech_content_width', 640);
}
add_action('after_setup_theme', 'xpiktech_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function xpiktech_widgets_init()
{
	register_sidebar(
		array(
			'name'          => esc_html__('Sidebar', 'xpiktech'),
			'id'            => 'sidebar-1',
			'description'   => esc_html__('Add widgets here.', 'xpiktech'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__('Bottom', 'xpiktech'),
			'id'            => 'bottom',
			'description'   => esc_html__('Add widgets here.', 'xpiktech'),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action('widgets_init', 'xpiktech_widgets_init');

function xpiktech_asset_version($relative_path)
{
	$file = get_template_directory() . $relative_path;

	return file_exists($file) ? (string) filemtime($file) : _S_VERSION;
}

function xpiktech_enqueue_deferred_script($handle, $relative_path)
{
	wp_enqueue_script(
		$handle,
		get_template_directory_uri() . $relative_path,
		array(),
		xpiktech_asset_version($relative_path),
		array('strategy' => 'defer', 'in_footer' => false)
	);
}

/**
 * Enqueue scripts and styles.
 */
function xpiktech_scripts()
{
	wp_enqueue_style('xpiktech-style', get_stylesheet_uri(), array(), xpiktech_asset_version('/style.css'));
	wp_style_add_data('xpiktech-style', 'rtl', 'replace');

	wp_enqueue_script('xpiktech-navigation', get_template_directory_uri() . '/js/navigation.js', array(), xpiktech_asset_version('/js/navigation.js'), true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}

	if (is_singular() && (comments_open() || get_comments_number())) {
		xpiktech_enqueue_deferred_script('xpiktech-comments', '/js/comments.js');
		wp_localize_script(
			'xpiktech-comments',
			'xpiktechComments',
			array(
				'ajaxUrl'       => admin_url('admin-ajax.php'),
				'nonce'         => wp_create_nonce('xpiktech_comments'),
				'commentsLabel' => __('Comments', 'xpiktech'),
				'loadingLabel'  => __('Loading comments…', 'xpiktech'),
			)
		);
	}

	xpiktech_enqueue_deferred_script('app', '/js/app.js');

	if (is_front_page()) {
		xpiktech_enqueue_deferred_script('homepage-2', '/js/homepage-2.js');
	} elseif (is_page('ai-email-automation-order-entry-from-email')) {
		xpiktech_enqueue_deferred_script('page', '/js/about.js');
	} elseif (is_page('why-xpiktech')) {
		xpiktech_enqueue_deferred_script('why-xpiktech', '/js/why-xpiktech.js');
	} elseif (is_page('ai-business-process-automation')) {
		xpiktech_enqueue_deferred_script('index', '/js/index.js');
	} elseif (is_page('private-ai-solutions')) {
		xpiktech_enqueue_deferred_script('zdr', '/js/zdr.js');
	} elseif (is_page('services')) {
		xpiktech_enqueue_deferred_script('services-page', '/js/services-page.js');
	} elseif (is_page('ai-assisted-software-development')) {
		xpiktech_enqueue_deferred_script('ai-software-development', '/js/ai-software-development.js');
	} elseif (is_single()) {
		wp_enqueue_script('article', get_template_directory_uri() . '/js/article.js');
	}

	if (is_singular() && has_block('acf/articles-directory')) {
		xpiktech_enqueue_deferred_script('articles-directory', '/js/articles-directory.js');
		if (shortcode_exists('read_meter') && wp_style_is('bsfrt_frontend', 'registered')) {
			wp_enqueue_style('bsfrt_frontend');
		}

		wp_localize_script(
			'articles-directory',
			'xpiktechArticlesDirectory',
			array(
				'ajaxUrl' => admin_url('admin-ajax.php'),
				'nonce'   => wp_create_nonce('xpiktech_articles_directory'),
			)
		);
	}
}
add_action('wp_enqueue_scripts', 'xpiktech_scripts');

add_action('init', function () {
	remove_action('wp_head', 'print_emoji_detection_script', 7);
	remove_action('wp_print_styles', 'print_emoji_styles');
	remove_action('admin_print_scripts', 'print_emoji_detection_script');
	remove_action('admin_print_styles', 'print_emoji_styles');
	remove_filter('the_content_feed', 'wp_staticize_emoji');
	remove_filter('comment_text_rss', 'wp_staticize_emoji');
	remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
	add_filter('emoji_svg_url', '__return_false');
});

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Helper functions related to post objects.
 */
require get_template_directory() . '/inc/post.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

// Allow SVG files uploading
add_filter('upload_mimes', function ($mimes) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
});

function is_svg_by_attachment_id($attachment_id)
{
	$mime = get_post_mime_type($attachment_id);
	return $mime === 'image/svg+xml';
}

function get_svg_inline_by_id($attachment_id)
{
	$path = get_attached_file($attachment_id);
	if (!file_exists($path)) return '';

	$svg = file_get_contents($path);
	if (preg_match('/<svg(?=\s|\/?>)[^>]*>/i', $svg, $svg_tag, PREG_OFFSET_CAPTURE)) {
		$tag = $svg_tag[0][0];
		if (
			!preg_match('/(?:^|\s)viewBox\s*=/i', $tag)
			&& preg_match('/(?:^|\s)width\s*=\s*(["\'])(.*?)\1/i', $tag, $width)
			&& preg_match('/(?:^|\s)height\s*=\s*(["\'])(.*?)\1/i', $tag, $height)
		) {
			$insert_at = strlen($tag) - (substr($tag, -2) === '/>' ? 2 : 1);
			$tag = substr_replace($tag, ' viewBox="0 0 ' . $width[2] . ' ' . $height[2] . '"', $insert_at, 0);
			$svg = substr_replace($svg, $tag, $svg_tag[0][1], strlen($svg_tag[0][0]));
		}
	}

	return $svg;
}

function xpiktech_register_blocks()
{
	register_block_type(get_template_directory() . '/blocks/hero-section');
	register_block_type(get_template_directory() . '/blocks/activity-section');
	register_block_type(get_template_directory() . '/blocks/banner-section');
	register_block_type(get_template_directory() . '/blocks/info-slider-section');
	register_block_type(get_template_directory() . '/blocks/testimonials-section');
	register_block_type(get_template_directory() . '/blocks/statistics-section');
	register_block_type(get_template_directory() . '/blocks/advantages-section');
	register_block_type(get_template_directory() . '/blocks/contacts-section');
	register_block_type(get_template_directory() . '/blocks/hero-about-section');
	register_block_type(get_template_directory() . '/blocks/intro-section');
	register_block_type(get_template_directory() . '/blocks/steps-section');
	register_block_type(get_template_directory() . '/blocks/automation-solution-section');
	register_block_type(get_template_directory() . '/blocks/proven-result-section');
	register_block_type(get_template_directory() . '/blocks/text-blocks-section');
	register_block_type(get_template_directory() . '/blocks/timeline-section');
	register_block_type(get_template_directory() . '/blocks/tariff-section');
	register_block_type(get_template_directory() . '/blocks/hero-banner');
	register_block_type(get_template_directory() . '/blocks/statistics-running-line');
	register_block_type(get_template_directory() . '/blocks/geographic-coverage');
	register_block_type(get_template_directory() . '/blocks/expertise-section');
	register_block_type(get_template_directory() . '/blocks/what-we-build');
	register_block_type(get_template_directory() . '/blocks/stats-tile-section');
	register_block_type(get_template_directory() . '/blocks/quality-section');
	register_block_type(get_template_directory() . '/blocks/budget-section');
	register_block_type(get_template_directory() . '/blocks/how-we-work');
	register_block_type(get_template_directory() . '/blocks/faq-section');
	register_block_type(get_template_directory() . '/blocks/what-we-build-v2');
	register_block_type(get_template_directory() . '/blocks/team-statistics-section');
	register_block_type(get_template_directory() . '/blocks/technologies-section');
	register_block_type(get_template_directory() . '/blocks/industries-we-know-section');
	register_block_type(get_template_directory() . '/blocks/why-clients-stay-section');
	register_block_type(get_template_directory() . '/blocks/running-systems-section');
	register_block_type(get_template_directory() . '/blocks/cooperation-options-section');
	register_block_type(get_template_directory() . '/blocks/contact-form-section');
	register_block_type(get_template_directory() . '/blocks/service-blocks-section');
	register_block_type(get_template_directory() . '/blocks/our-api-section');
	register_block_type(get_template_directory() . '/blocks/migration-section');
	register_block_type(get_template_directory() . '/blocks/models-section');
	register_block_type(get_template_directory() . '/blocks/deployment-section');
	register_block_type(get_template_directory() . '/blocks/working-formats-section');
	register_block_type(get_template_directory() . '/blocks/ai-solutions-section');
	register_block_type(get_template_directory() . '/blocks/software-development-methods');
	register_block_type(get_template_directory() . '/blocks/software-development-changes');
	register_block_type(get_template_directory() . '/blocks/best-technologies-for-ai');
	register_block_type(get_template_directory() . '/blocks/how-pilot-works');
	register_block_type(get_template_directory() . '/blocks/ai-getting-started');
	register_block_type(get_template_directory() . '/blocks/vibe-coding-safety');
	register_block_type(get_template_directory() . '/blocks/our-strengths-in-ai');
	register_block_type(get_template_directory() . '/blocks/ai-software-development');
	register_block_type(get_template_directory() . '/blocks/benefits-section');
	register_block_type(get_template_directory() . '/blocks/adaptation-for-customer');
	register_block_type(get_template_directory() . '/blocks/how-ai-catalog-work');
	register_block_type(get_template_directory() . '/blocks/catalog-personalization');
	register_block_type(get_template_directory() . '/blocks/more-sales-section');
	register_block_type(get_template_directory() . '/blocks/related-articles');
	register_block_type(get_template_directory() . '/blocks/series-cards');
	register_block_type(get_template_directory() . '/blocks/articles-directory');
}
add_action('init', 'xpiktech_register_blocks');

add_action('acf/init', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'                   => 'group_xpiktech_articles_directory',
			'title'                 => __('Articles Directory', 'xpiktech'),
			'fields'                => array(
				array(
					'key'           => 'field_xpiktech_articles_directory_title',
					'label'         => __('Title', 'xpiktech'),
					'name'          => 'title',
					'type'          => 'text',
					'default_value' => 'Latest Articles',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'block',
						'operator' => '==',
						'value'    => 'acf/articles-directory',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);
});

function xpiktech_get_post_comments($post_id, $number = 10, $offset = 0, $exclude = array())
{
	return get_comments(
		array(
			'post_id'                  => absint($post_id),
			'status'                   => 'approve',
			'type'                     => 'comment',
			'number'                   => absint($number),
			'offset'                   => absint($offset),
			'orderby'                  => 'comment_ID',
			'order'                     => 'ASC',
			'hierarchical'              => false,
			'comment__not_in'           => array_map('absint', $exclude),
			'update_comment_meta_cache' => false,
		)
	);
}

function xpiktech_get_comment_depth($comment)
{
	$depth     = 1;
	$parent_id = absint($comment->comment_parent);
	$visited   = array();

	while ($parent_id && ! in_array($parent_id, $visited, true)) {
		$visited[] = $parent_id;
		$parent    = get_comment($parent_id);

		if (! $parent || (int) $parent->comment_post_ID !== (int) $comment->comment_post_ID) {
			break;
		}

		++$depth;
		$parent_id = absint($parent->comment_parent);
	}

	return $depth;
}

function xpiktech_render_comment_cards($comments)
{
	$comments_by_id = array();
	$children       = array();
	$roots          = array();

	foreach ($comments as $comment) {
		$comments_by_id[(int) $comment->comment_ID] = $comment;
	}

	foreach ($comments as $comment) {
		$parent_id = (int) $comment->comment_parent;

		if ($parent_id && isset($comments_by_id[$parent_id])) {
			$children[$parent_id][] = $comment;
		} else {
			$roots[] = $comment;
		}
	}

	foreach ($roots as $comment) {
		xpiktech_render_comment_card($comment, $children);
	}
}

function xpiktech_render_comment_card($comment, $children = array())
{
	$author       = get_comment_author($comment);
	$author_parts = preg_split('/\s+/u', trim($author), -1, PREG_SPLIT_NO_EMPTY);
	$initials     = '';

	if ($author_parts) {
		$initials = wp_html_excerpt($author_parts[0], 1);
		if (isset($author_parts[1])) {
			$initials .= wp_html_excerpt($author_parts[1], 1);
		}
	}

	$depth           = xpiktech_get_comment_depth($comment);
	$post_author     = (int) get_post_field('post_author', $comment->comment_post_ID);
	$is_author       = $post_author && $post_author === (int) $comment->user_id;
	$previous_comment = $GLOBALS['comment'] ?? null;
	$GLOBALS['comment'] = $comment;
	?>
	<article
		id="comment-<?php echo esc_attr($comment->comment_ID); ?>"
		class="comment-card"
		data-comment-id="<?php echo esc_attr($comment->comment_ID); ?>"
		data-parent-id="<?php echo esc_attr((int) $comment->comment_parent); ?>"
		data-depth="<?php echo esc_attr($depth); ?>"
	>
		<div class="comment-card__avatar" aria-hidden="true"><?php echo esc_html($initials); ?></div>
		<div id="div-comment-<?php echo esc_attr($comment->comment_ID); ?>" class="comment-card__body">
			<header class="comment-card__header">
				<cite class="comment-card__author"><?php echo esc_html($author); ?></cite>
				<?php if ($is_author) : ?>
					<span class="comment-card__badge"><?php esc_html_e('Author', 'xpiktech'); ?></span>
				<?php endif; ?>
				<time class="comment-card__date" datetime="<?php echo esc_attr(get_comment_time('c', true, false, $comment)); ?>">
					<?php echo esc_html(get_comment_date('M j, Y', $comment)); ?>
				</time>
			</header>
			<div class="comment-card__content"><?php comment_text($comment); ?></div>
			<?php if (comments_open($comment->comment_post_ID) && get_option('thread_comments')) : ?>
				<?php
				if (is_user_logged_in()) {
					$reply_link = get_comment_reply_link(
						array(
							'add_below'  => 'div-comment',
							'respond_id' => 'respond',
							'reply_text' => esc_html__('Reply', 'xpiktech'),
							'depth'      => $depth,
							'max_depth'  => max(1, (int) get_option('thread_comments_depth')),
							'before'     => '<div class="comment-card__actions"><svg aria-hidden="true" viewBox="0 0 16 16" focusable="false"><path d="M6.5 4 2.5 8l4 4M3 8h6a4 4 0 0 1 4 4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/></svg>',
							'after'      => '</div>',
						),
						$comment,
						get_post($comment->comment_post_ID)
					);
				} else {
					$reply_link = '<div class="comment-card__actions"><svg aria-hidden="true" viewBox="0 0 16 16" focusable="false"><path d="M6.5 4 2.5 8l4 4M3 8h6a4 4 0 0 1 4 4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/></svg><a href="#comments-guest">' . esc_html__('Reply', 'xpiktech') . '</a></div>';
				}

				if ($reply_link) {
					echo $reply_link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			<?php endif; ?>
		</div>
		<?php if (! empty($children[(int) $comment->comment_ID])) : ?>
			<div class="comment-card__children">
				<?php
				foreach ($children[(int) $comment->comment_ID] as $child) {
					xpiktech_render_comment_card($child, $children);
				}
				?>
			</div>
		<?php endif; ?>
	</article>
	<?php
	$GLOBALS['comment'] = $previous_comment;
}

function xpiktech_ajax_load_comments()
{
	if (! check_ajax_referer('xpiktech_comments', 'nonce', false)) {
		wp_send_json_error(array('message' => __('Your session has expired. Please refresh the page.', 'xpiktech')), 403);
	}

	$post_id = isset($_POST['post_id']) ? absint(wp_unslash($_POST['post_id'])) : 0;
	$offset  = isset($_POST['offset']) ? absint(wp_unslash($_POST['offset'])) : 0;
	$post    = get_post($post_id);

	if (
		! $post ||
		! is_post_publicly_viewable($post) && ! current_user_can('read_post', $post_id) ||
		post_password_required($post)
	) {
		wp_send_json_error(array('message' => __('Comments could not be loaded.', 'xpiktech')), 404);
	}

	$exclude = array();
	if (isset($_POST['exclude']) && is_string($_POST['exclude'])) {
		$exclude = array_filter(array_map('absint', explode(',', sanitize_text_field(wp_unslash($_POST['exclude'])))));
	}

	$total = (int) get_comments(
		array(
			'post_id'         => $post_id,
			'status'          => 'approve',
			'type'            => 'comment',
			'count'           => true,
			'comment__not_in' => $exclude,
		)
	);
	$comments = xpiktech_get_post_comments($post_id, 10, $offset, $exclude);

	ob_start();
	xpiktech_render_comment_cards($comments);
	$html = ob_get_clean();

	wp_send_json_success(
		array(
			'html'    => $html,
			'offset'  => $offset + count($comments),
			'hasMore' => $offset + count($comments) < $total,
		)
	);
}
add_action('wp_ajax_xpiktech_load_comments', 'xpiktech_ajax_load_comments');
add_action('wp_ajax_nopriv_xpiktech_load_comments', 'xpiktech_ajax_load_comments');

function xpiktech_ajax_post_comment()
{
	if (! check_ajax_referer('xpiktech_comments', 'nonce', false)) {
		wp_send_json_error(array('message' => __('Your session has expired. Please refresh the page.', 'xpiktech')), 403);
	}

	$comment = wp_handle_comment_submission(wp_unslash($_POST));

	if (is_wp_error($comment)) {
		$error_data   = $comment->get_error_data();
		$status_code  = is_numeric($error_data) ? (int) $error_data : 400;
		$status_code  = $status_code >= 400 && $status_code <= 599 ? $status_code : 400;

		wp_send_json_error(
			array('message' => wp_strip_all_tags($comment->get_error_message())),
			$status_code
		);
	}

	$approved = '1' === (string) $comment->comment_approved;
	ob_start();
	if ($approved) {
		xpiktech_render_comment_cards(array($comment));
	}
	$html = ob_get_clean();

	$comment_count = (int) get_comments(
		array(
			'post_id' => (int) $comment->comment_post_ID,
			'status'  => 'approve',
			'type'    => 'comment',
			'count'   => true,
		)
	);

	wp_send_json_success(
		array(
			'html'      => $html,
			'commentId' => (int) $comment->comment_ID,
			'approved'  => $approved,
			'message'   => $approved
				? __('Your comment has been posted.', 'xpiktech')
				: __('Your comment is awaiting moderation.', 'xpiktech'),
			'count'      => $comment_count,
			'countLabel' => number_format_i18n($comment_count),
		)
	);
}
add_action('wp_ajax_xpiktech_post_comment', 'xpiktech_ajax_post_comment');
add_action('wp_ajax_nopriv_xpiktech_post_comment', 'xpiktech_ajax_post_comment');

function xpiktech_render_articles_directory_posts($query)
{
	while ($query->have_posts()) {
		$query->the_post();
		get_template_part('template-parts/loop', get_post_type());
	}

	wp_reset_postdata();
}

function xpiktech_articles_directory_ajax()
{
	check_ajax_referer('xpiktech_articles_directory', 'nonce');

	$tag_id   = isset($_POST['tag_id']) ? absint(wp_unslash($_POST['tag_id'])) : 0;
	$page     = isset($_POST['page']) ? max(1, absint(wp_unslash($_POST['page']))) : 1;
	$per_page = isset($_POST['per_page']) ? absint(wp_unslash($_POST['per_page'])) : 0;

	if (! in_array($per_page, array(4, 6), true)) {
		wp_send_json_error(array('message' => __('Invalid page size.', 'xpiktech')), 400);
	}

	if ($tag_id) {
		$tag = get_term($tag_id, 'post_tag');
		if (! ($tag instanceof WP_Term)) {
			wp_send_json_error(array('message' => __('Invalid article topic.', 'xpiktech')), 400);
		}
	}

	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $per_page,
		'paged'               => $page,
		'ignore_sticky_posts' => true,
		'orderby'             => array(
			'date' => 'DESC',
			'ID'   => 'DESC',
		),
	);

	if ($tag_id) {
		$query_args['tag_id'] = $tag_id;
	}

	$articles_query = new WP_Query($query_args);
	ob_start();
	xpiktech_render_articles_directory_posts($articles_query);
	$articles_html = ob_get_clean();

	wp_send_json_success(
		array(
			'html'       => $articles_html,
			'total'      => (int) $articles_query->found_posts,
			'page'       => $page,
			'maxPages'   => max(1, (int) $articles_query->max_num_pages),
			'perPage'    => $per_page,
		)
	);
}
add_action('wp_ajax_xpiktech_articles_directory', 'xpiktech_articles_directory_ajax');
add_action('wp_ajax_nopriv_xpiktech_articles_directory', 'xpiktech_articles_directory_ajax');

add_filter('wpcf7_autop_or_not', '__return_false');

add_filter('walker_nav_menu_start_el', function ($item_output, $item) {

    if (in_array('js-fancybox', $item->classes, true)) {
        $item_output = preg_replace(
            '/<a\b/',
            '<a data-fancybox',
            $item_output,
            1
        );
    }

    return $item_output;

}, 10, 2);

add_action('wp_head', function() {
	$json_ld_scripts = get_field('json_ld');

	if ($json_ld_scripts) {
		foreach ($json_ld_scripts as $script) {
			echo '<script type="application/ld+json">';
			echo $script['script'];
			echo '</script>';
		}
	}
});

// add_action( 'init', 'add_tags_to_pages' );
// function add_tags_to_pages() {
// 	// Привязываем стандартные метки (post_tag) к страницам (page)
// 	// register_taxonomy_for_object_type( 'post_tag', 'page' );
	
// 	// Если нужно привязать стандартные рубрики (category) к страницам:
// 	register_taxonomy_for_object_type( 'category', 'page' );
// }

//заставляем RankMath SEO читать ACF внутри Gutenberg
add_action('admin_enqueue_scripts', function () {
    global $post;

    $screen = function_exists('get_current_screen') ? get_current_screen() : null;

    if (! $screen || ! $screen->is_block_editor()) {
        return;
    }

    if (
        ! $post instanceof WP_Post ||
        ! current_user_can('edit_post', $post->ID) ||
        ! wp_script_is('rank-math-analyzer', 'registered')
    ) {
        return;
    }

    $relative_path = '/js/rank-math-acf.js';
    $file_path = get_stylesheet_directory() . $relative_path;

    if (! file_exists($file_path)) {
        return;
    }

    // Рендерим сохранённое содержимое, включая ACF-блоки.
    $html = do_blocks($post->post_content);

    wp_enqueue_script(
        'xpiktech-rank-math-acf',
        get_stylesheet_directory_uri() . $relative_path,
        ['wp-hooks', 'rank-math-analyzer', 'wp-dom-ready'],
        filemtime($file_path),
        true
    );

    wp_add_inline_script(
        'xpiktech-rank-math-acf',
        'window.xpiktechRankMathContent = ' . wp_json_encode(
            ['html' => $html],
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        ) . ';',
        'before'
    );
}, 20);

add_filter('rank_math/links/content', function ($content, $post_id) {
    if (! has_blocks($content)) {
        return $content;
    }

    $GLOBALS['post'] = get_post($post_id);
    setup_postdata($GLOBALS['post']);
    $html = do_blocks($content);
    wp_reset_postdata();

    return $html;
}, 10, 2);

add_action('wp_head', function () {
	$fonts_uri = get_template_directory_uri() . '/fonts/';

	foreach (array('subset-Lufga-Regular', 'subset-Lufga-Medium', 'subset-Lufga-SemiBold') as $font) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url($fonts_uri . $font . '.woff2')
		);
	}
}, 1);

add_action('wp_enqueue_scripts', function () {
	$scripts = wp_scripts();

	if (! wp_script_is('cloudflare-turnstile', 'enqueued') || empty($scripts->registered['cloudflare-turnstile'])) {
		return;
	}

	$src = $scripts->registered['cloudflare-turnstile']->src;
	wp_dequeue_script('cloudflare-turnstile');

	wp_register_script('xpiktech-turnstile-lazy', false, array(), null, true);
	wp_enqueue_script('xpiktech-turnstile-lazy');
	wp_add_inline_script('xpiktech-turnstile-lazy', sprintf(<<<'JS'
(function () {
	var src = %s, loading = false;
	var FIELD = '[name="_wpcf7_turnstile_response"]';

	function load() {
		if (loading) return;
		loading = true;
		var s = document.createElement('script');
		s.src = src;
		s.async = true;
		document.head.appendChild(s);
	}

	['focusin', 'pointerdown', 'touchstart'].forEach(function (type) {
		document.addEventListener(type, function (e) {
			var t = e.target;
			if (t && t.closest && t.closest('.wpcf7, [data-fancybox]')) load();
		}, { capture: true, passive: true });
	});

	function observe() {
		var forms = document.querySelectorAll('.wpcf7');
		if (!forms.length) return;
		if (!('IntersectionObserver' in window)) { load(); return; }
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) { load(); io.disconnect(); }
			});
		}, { rootMargin: '300px 0px' });
		forms.forEach(function (f) { io.observe(f); });
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', observe);
	} else {
		observe();
	}

	document.addEventListener('submit', function (e) {
		var form = e.target;
		if (!form || !form.closest || !form.closest('.wpcf7') || !form.querySelector('.cf-turnstile')) return;
		if (form.dataset.xpkTsRetry) { delete form.dataset.xpkTsRetry; return; }
		var field = form.querySelector(FIELD);
		if (field && field.value) return;
		e.preventDefault();
		e.stopImmediatePropagation();
		load();
		var tries = 0, timer = setInterval(function () {
			var f = form.querySelector(FIELD);
			if ((f && f.value) || ++tries > 60) {
				clearInterval(timer);
				form.dataset.xpkTsRetry = '1';
				if (form.requestSubmit) { form.requestSubmit(); } else { form.submit(); }
			}
		}, 250);
	}, true);

	document.addEventListener('wpcf7submit', function () {
		if (window.turnstile) window.turnstile.reset();
	});
})();
JS, wp_json_encode($src)));
}, 20);

function xpiktech_delay_third_party_scripts($html)
{
	if (! is_string($html) || false === stripos($html, '</html>')) {
		return $html;
	}

	return preg_replace_callback('#<script\b([^>]*)>(.*?)</script>#is', function ($m) {
		$attrs = $m[1];
		$body  = $m[2];

		if (preg_match('#\bsrc=["\'](https://www\.googletagmanager\.com/gtag/js[^"\']*)["\']#i', $attrs, $src)) {
			return '<script type="xpk/delay" data-xpk-src="' . esc_attr(html_entity_decode($src[1])) . '"></script>';
		}
		if (false === stripos($attrs, 'src=') && false !== strpos($body, 'mc.yandex.ru/metrika/tag.js')) {
			$attrs = preg_replace('#\btype=["\'][^"\']*["\']#i', '', $attrs);
			return '<script type="xpk/delay"' . $attrs . '>' . $body . '</script>';
		}

		return $m[0];
	}, $html);
}

add_action('template_redirect', function () {
	if (is_admin() || is_feed() || is_customize_preview() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) {
		return;
	}
	ob_start('xpiktech_delay_third_party_scripts');
}, 1);

add_action('wp_head', function () {
	?>
<script>
(function () {
	var events = ['pointerdown', 'keydown', 'touchstart', 'scroll', 'mousemove', 'wheel'], started = false;
	function start() {
		if (started) return;
		started = true;
		events.forEach(function (e) { removeEventListener(e, start, { passive: true }); });
		var run = function () {
			document.querySelectorAll('script[type="xpk/delay"]').forEach(function (old) {
				var s = document.createElement('script');
				if (old.dataset.xpkSrc) { s.src = old.dataset.xpkSrc; s.async = true; } else { s.text = old.text; }
				old.parentNode.replaceChild(s, old);
			});
		};
		if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', run); } else { run(); }
	}
	events.forEach(function (e) { addEventListener(e, start, { passive: true }); });
})();
</script>
	<?php
}, 1);

function xpiktech_icon_label($attrs, $inner)
{
	$class = preg_match('#\bclass=["\']([^"\']*)["\']#i', $attrs, $m) ? ' ' . $m[1] . ' ' : '';
	$href  = preg_match('#\bhref=["\']([^"\']*)["\']#i', $attrs, $m) ? $m[1] : '';
	$all   = $class . ' ' . $inner;

	$rules = array(
		'menu-toggle'                       => 'Open menu',
		'offcanvas__close-btn'              => 'Close menu',
		'voice-control__header-close-btn'   => 'Close voice assistant',
		'voice-control__close-btn'          => 'Close voice assistant',
		'voice-control__micro-btn'          => 'Start voice input',
		'voice-control__actions-list-btn'   => 'Show voice commands',
		'play-btn'                          => 'Play video',
		'successful-message__show-form-btn' => 'Send another message',
		'ico--linkedin'                     => 'XPikTech on LinkedIn',
		'ico--telegram'                     => 'XPikTech on Telegram',
		'ico--email'                        => 'Email XPikTech',
	);
	foreach ($rules as $needle => $label) {
		if (false !== strpos($all, $needle)) {
			return $label;
		}
	}
	if (preg_match('#[\s_-]prev(-btn)?[\s_]|--prev\b|__prev\b#', $class)) {
		return 'Previous slide';
	}
	if (preg_match('#[\s_-]next(-btn)?[\s_]|--next\b|__next\b#', $class)) {
		return 'Next slide';
	}
	if ('#contact-form-popup' === $href || '#' === $href) {
		return 'Contact us';
	}

	return '';
}

function xpiktech_add_icon_labels($html)
{
	if (! is_string($html) || false === stripos($html, '</html>')) {
		return $html;
	}

	return preg_replace_callback(
		'#<(a|button)\b([^>]*)>((?:\s*<span\s+class="ico\b[^"]*"\s*>\s*</span>)*\s*)</\1>#i',
		function ($m) {
			if (false !== stripos($m[2], 'aria-label')) {
				return $m[0];
			}
			$label = xpiktech_icon_label($m[2], $m[3]);
			if ('' === $label) {
				return $m[0];
			}
			$inner = preg_replace('#<span\s+class="(ico\b[^"]*)"#i', '<span aria-hidden="true" class="$1"', $m[3]);

			return '<' . $m[1] . $m[2] . ' aria-label="' . esc_attr($label) . '">' . $inner . '</' . $m[1] . '>';
		},
		$html
	);
}

add_action('template_redirect', function () {
	if (is_admin() || is_feed() || is_customize_preview() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) {
		return;
	}
	ob_start('xpiktech_add_icon_labels');
}, 2);

function xpiktech_eager_first_images($html)
{
	if (! is_string($html) || false === stripos($html, '</html>')) {
		return $html;
	}

	$body = stripos($html, '<body');
	if (false === $body) {
		return $html;
	}

	$count = 0;
	$tail  = preg_replace_callback('#<img\b[^>]*>#i', function ($m) use (&$count) {
		if ($count >= 12) {
			return $m[0];
		}
		if (preg_match('#class=["\'][^"\']*popup#i', $m[0])) {
			return $m[0];
		}
		$count++;

		return preg_replace('#\sloading=(["\'])lazy\1#i', '', $m[0]);
	}, substr($html, $body));

	return substr($html, 0, $body) . $tail;
}

add_action('template_redirect', function () {
	if (is_admin() || is_feed() || is_customize_preview() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) {
		return;
	}
	ob_start('xpiktech_eager_first_images');
}, 3);

define('XPK_NOFX_CSS', '.wrapper{background-image:radial-gradient(ellipse 60% 40% at 85% 0%,rgba(45,193,167,.18),transparent 70%)!important}.hero-block{background-image:linear-gradient(135deg,#10b2ae,#d7ff00,#f0fcab)!important}.hero-block:after{background-image:linear-gradient(135deg,#abe5e2,#95ccc7,#2dc1a7,#abe5b8)!important}.hero-block--style-2{background-image:linear-gradient(135deg,#d7ff00,#2dc1a7,#abe5b8)!important}.hero-block--style-2:after{background-image:linear-gradient(135deg,#95ccc7,#2dc1a7,#abe5b8)!important}.hero-block--services-page,.hero-block--services-page:after{background-image:linear-gradient(135deg,#95ccc7,#2dc1a7,#abe5b8)!important}.hero-block--ai-software-development{background-image:linear-gradient(135deg,#95ccc7,#2dc1a7,#abe5b8)!important}.hero-block--smart-ai-catalog:after{background-image:linear-gradient(135deg,#005e59,#2dc1a7,#95ccc7,#abe5b8)!important}.service-block--extended .service-block__back{background-image:linear-gradient(#f0fcab,#f0fcab)!important}.footer__container{background-image:linear-gradient(#005e59,#005e59)!important}.checkmarks-list--lightgreen-bg-style .checkmarks-list__item{background-image:linear-gradient(#79cc3d,#79cc3d)!important}.tariff-block{background-image:linear-gradient(135deg,#2dc1a7,#005e59)!important}.tariff-block--style-2{background-image:linear-gradient(#3dc6ac,#3dc6ac)!important}.tariff-block--style-3{background-image:linear-gradient(135deg,#20ffa5,#f2f215)!important}.tariff-block--smart-catalog .tariff-block__title{background-image:linear-gradient(135deg,#005e59,#2dc1a7,#abe5b8)!important}.statistics-running-line-section__container{background-image:linear-gradient(135deg,#95ccc7,#2dc1a7,#abe5b8)!important}.what-we-build-section--solutions-page-style .what-we-build-section__text-wrapper{background-image:linear-gradient(135deg,#95ccc7,#2dc1a7,#abe5b8)!important}.stats-tile{background-image:linear-gradient(135deg,#95ccc7,#2dc1a7,#abe5b8)!important}.budget-block--lightgreen-style{background-image:linear-gradient(135deg,#95ccc7,#2dc1a7,#abe5b8)!important}.why-clients-stay-block--lightgreen-style{background-image:linear-gradient(135deg,#005e59,#2dc1a7,#abe5b8)!important}.swiper-btn:before{background-image:linear-gradient(135deg,#95ccc7,#2dc1a7,#abe5b8)!important}.cooperation-options-block--ways-to-run-style .cooperation-options-block__title{background-image:linear-gradient(135deg,#005e59,#2dc1a7,#abe5b8)!important}.cooperation-compare-block{background-image:linear-gradient(135deg,#2dc1a7,#abe5b8)!important}.cooperation-compare-tabs__header{background-image:linear-gradient(135deg,#005e59,#2dc1a7,#abe5b8)!important}.deployment-section__text-wrapper{background-image:linear-gradient(135deg,#95ccc7,#2dc1a7,#abe5b8)!important}.deployment-section--services-page-style .deployment-section__text-wrapper{background-image:linear-gradient(135deg,#95ccc7,#2dc1a7,#abe5b8)!important}.deployment-section--smart-ai-catalog-style .deployment-section__text-wrapper{background-image:linear-gradient(135deg,#95ccc7,#2dc1a7,#abe5b8)!important}.engineer-block{background-image:linear-gradient(#0d9e80,#0d9e80)!important}.ai-getting-started-section__container{background-image:linear-gradient(135deg,#95ccc7,#2dc1a7,#abe5b8)!important}@media(max-width:767px){.hero-block:after{background-image:linear-gradient(135deg,#abe5e2,#95ccc7,#2dc1a7,#abe5b8)!important}.hero-block--style-2:after{background-image:linear-gradient(135deg,#005e59,#2dc1a7,#95ccc7,#abe5b8)!important}.hero-block--smart-ai-catalog:after{background-image:linear-gradient(135deg,#005e59,#2dc1a7,#95ccc7,#abe5b8)!important}.deployment-section--smart-ai-catalog-style .deployment-section__text-wrapper{background-image:linear-gradient(135deg,#005e59,#2dc1a7,#95ccc7,#abe5b8)!important}}@media(min-width:768px){.ai-solutions-section__block-img-wrapper:before,.ai-solutions-section__block-title-wrapper:before{background-image:linear-gradient(#33bf8c,#33bf8c)!important}}');

add_action('wp_head', function () {
	if (empty($_GET['nofx'])) {
		return;
	}
	echo '<style id="xpk-nofx">' . XPK_NOFX_CSS . '</style>' . "\n";
	?>
<script>
document.addEventListener('click', function (e) {
	var a = e.target.closest && e.target.closest('a[href]');
	if (!a || a.getAttribute('href').charAt(0) === '#') return;
	var u = new URL(a.href, location.href);
	if (u.origin !== location.origin || u.searchParams.has('nofx')) return;
	u.searchParams.set('nofx', '1');
	a.href = u.href;
}, true);
</script>
	<?php
}, 100);

add_filter( 'post_link_category', function ( $cat, $cats, $post ) {
    $default_id = (int) get_option( 'default_category' );

    // У поста только рубрика по умолчанию — подменяем slug на "blog"
    if ( count( $cats ) === 1 && (int) $cat->term_id === $default_id ) {
        $cat = clone $cat;
        $cat->slug = 'blog';
    }
    return $cat;
}, 10, 3 );

// add_filter('mailpoet_subscription_limit_enabled', '__return_false');
