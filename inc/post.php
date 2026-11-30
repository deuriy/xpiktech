<?php
/**
 * Helper functions related to post objects.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function get_table_contents() {
    $table_content_items = '';

    $htmlDom = new DOMDocument;

    $htmlStr = mb_convert_encoding(get_the_content(), 'HTML-ENTITIES', "UTF-8");

    @$htmlDom->loadHTML($htmlStr);

    $headings = $htmlDom->getElementsByTagName('h2');

    foreach($headings as $key => $heading) {
        $table_content_items .= '<li class="table-contents__item"><a href="#heading-' . $key . '" class="table-contents__link">' . $heading->textContent . '</a></li>';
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

add_filter( 'the_content', 'add_id_to_headings' );
function add_id_to_headings( $content ) {
    if ( is_singular( 'post' ) ) {
        $i = 0;
        $content = preg_replace_callback(
            '/<h2\b[^>]*>/i',
            static function ( $matches ) use ( &$i ) {
                $id = 'heading-' . $i++;
                $tag = $matches[0];

                if ( preg_match( '/\sid\s*=/i', $tag ) ) {
                    return preg_replace(
                        '/\sid\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]*)/i',
                        ' id="' . $id . '"',
                        $tag,
                        1
                    );
                }

                return substr( $tag, 0, -1 ) . ' id="' . $id . '">';
            },
            $content
        );
    }

    return $content;
}

add_filter( 'the_content', 'add_table_contents_to_article' );
function add_table_contents_to_article( $content ) {
    if ( is_singular('post')) {
        $table_contents = get_table_contents();
        $post_body_classes = !$table_contents ? ' article__body--full-width' : '';
        $content = '<div class="article__body' . $post_body_classes . '">' . $table_contents . '<div class="article__content">' . $content . '</div></div>';
    }

    return $content;
}

// add_filter( 'the_content', 'add_thumbnail_to_post' );
// function add_thumbnail_to_post( $content ) {
//     if ( is_singular('post')) {
//         $post_thumbnail = get_the_post_thumbnail(get_the_ID(), 'full-post');
//         $content = '<div class="article__thumbnail">' . $post_thumbnail . '</div>' . $content;
//     }

//     return $content;
// }


