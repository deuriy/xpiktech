<?php
/**
 * Helper functions related to post objects.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'xpiktech_get_post_series_position' ) ) :
	/**
	 * Gets the current post's position and total post count in its category series.
	 *
	 * @param int $post_id     Optional. Post ID. Defaults to the current post.
	 * @param int $category_id Optional. Series category ID. Defaults to the post's first category.
	 * @return array|false Series position and total count, or false if unavailable.
	 */
	function xpiktech_get_post_series_position( $post_id = 0, $category_id = 0 ) {
		$post_id = absint( $post_id ? $post_id : get_the_ID() );

		if ( ! $post_id ) {
			return false;
		}

		if ( ! $category_id ) {
			$categories = get_the_category( $post_id );

			if ( empty( $categories ) ) {
				return false;
			}

			$category_id = (int) $categories[0]->term_id;
		}

		$post_ids = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'cat'            => absint( $category_id ),
				'posts_per_page' => -1,
				'orderby'        => array(
					'date' => 'ASC',
					'ID'   => 'ASC',
				),
				'fields'         => 'ids',
			)
		);

		$position = array_search( $post_id, array_map( 'absint', $post_ids ), true );

		if ( false === $position ) {
			return false;
		}

		return array(
			'position' => $position + 1,
			'total'    => count( $post_ids ),
		);
	}
endif;

function has_real_gravatar( $email_or_id ) {
    if ( is_numeric( $email_or_id ) ) {
        $user  = get_userdata( (int) $email_or_id );
        $email = $user ? $user->user_email : '';
    } else {
        $email = $email_or_id;
    }

    if ( ! is_email( $email ) ) {
        return false;
    }

    $hash      = md5( strtolower( trim( $email ) ) );
    $cache_key = 'has_gravatar_' . $hash;

    $cached = get_transient( $cache_key );
    if ( $cached !== false ) {
        return $cached === 'yes';
    }

    $response = wp_remote_head( 'https://www.gravatar.com/avatar/' . $hash . '?d=404', [ 'timeout' => 3 ] );
    $has      = ! is_wp_error( $response ) && wp_remote_retrieve_response_code( $response ) === 200;

    set_transient( $cache_key, $has ? 'yes' : 'no', DAY_IN_SECONDS );

    return $has;
}

function get_table_contents() {
    $table_content_items = '';

    $htmlDom = new DOMDocument;

    $htmlStr = mb_convert_encoding(get_the_content(), 'HTML-ENTITIES', "UTF-8");

    @$htmlDom->loadHTML($htmlStr);

    $headings = $htmlDom->getElementsByTagName('h2');

    foreach($headings as $heading) {
        $heading_title = get_heading_title_slug( $heading->textContent );
        $table_content_items .= '<li class="table-contents__item"><a href="#' . $heading_title . '" class="table-contents__link">' . $heading->textContent . '</a></li>';
    }

    if (!$table_content_items) return '';

    return '<div class="table-contents article__table-contents">
        <div class="table-contents__header">
            <h3 class="table-contents__title">In this article</h3>
        </div>
        <ul class="table-contents__list">'
            . $table_content_items . '
        </ul>
    </div>';
}

function get_heading_title_slug( $heading_title ) {
    return sanitize_title( $heading_title );
}

add_filter( 'the_content', 'add_id_to_headings' );
function add_id_to_headings( $content ) {
    if ( is_singular( 'post' ) ) {
        $content = preg_replace_callback(
            '/(<h2\b[^>]*>)(.*?)(<\/h2>)/is',
            static function ( $matches ) {
                $heading_title = html_entity_decode( wp_strip_all_tags( $matches[2] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
                $id = get_heading_title_slug( $heading_title );
                $tag = $matches[1];

                if ( preg_match( '/\sid\s*=/i', $tag ) ) {
                    $tag = preg_replace(
                        '/\sid\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]*)/i',
                        ' id="' . $id . '"',
                        $tag,
                        1
                    );
                } else {
                    $tag = substr( $tag, 0, -1 ) . ' id="' . $id . '">';
                }

                return $tag . $matches[2] . $matches[3];
            },
            $content
        );
    }

    return $content;
}

function share_buttons_block() {
    $url   = rawurlencode( get_permalink() );
    $title = rawurlencode( get_the_title() );

    $links = [
        'linkedin2' => "https://www.linkedin.com/sharing/share-offsite/?url={$url}",
        'x'         => "https://twitter.com/intent/tweet?url={$url}&text={$title}",
        'fb'        => "https://www.facebook.com/sharer/sharer.php?u={$url}",
    ];

    ob_start(); ?>
    <div class="share-block">
        <h3 class="share-block__title"><?php echo __('Share this article') ?></h3>
        <div class="share-block__buttons">
            <?php foreach ( $links as $name => $href ) : ?>
                <a class="share-btn share-btn--<?php echo esc_attr( $name ); ?>"
                   href="<?php echo esc_url( $href ); ?>"
                   target="_blank" rel="noopener noreferrer"
                   aria-label="Share on <?php echo esc_attr( ucfirst( $name ) ); ?>">
                    <span class="ico ico--<?php echo $name ?>"></span>
                </a>
            <?php endforeach; ?>
            <button type="button" class="share-btn share-btn--copy"
                    data-url="<?php echo esc_attr( get_permalink() ); ?>"
                    aria-label="Copy link">
                <span class="ico ico--staple"></span>
            </button>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'share_buttons', 'share_buttons_block' );

// add_filter('do_shortcode_tag', function ($output, $tag) {

//     if ($tag !== 'mailpoet_form') {
//         return $output;
//     }

//     // Remove inline styles from HTML elements.
//     $output = preg_replace(
//         '/\sstyle=(["\']).*?\1/is',
//         '',
//         $output
//     );

//     return $output;

// }, 10, 2);
