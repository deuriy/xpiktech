<?php
/**
 * The template for displaying comments
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package xpiktech
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php
	// You can start editing here -- including this comment!
	if ( have_comments() ) :
		?>
		<h2 class="comments-title">
			<?php
			// $xpiktech_comment_count = get_comments_number();
			// if ( '1' === $xpiktech_comment_count ) {
			// 	printf(
			// 		/* translators: 1: title. */
			// 		esc_html__( 'One thought on &ldquo;%1$s&rdquo;', 'xpiktech' ),
			// 		'<span>' . wp_kses_post( get_the_title() ) . '</span>'
			// 	);
			// } else {
			// 	printf( 
			// 		/* translators: 1: comment count number, 2: title. */
			// 		esc_html( _nx( '%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $xpiktech_comment_count, 'comments title', 'xpiktech' ) ),
			// 		number_format_i18n( $xpiktech_comment_count ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			// 		'<span>' . wp_kses_post( get_the_title() ) . '</span>'
			// 	);
			// }
			?>
		</h2><!-- .comments-title -->

		<?php
			$xpiktech_comment_count = get_comments_number();

			comment_form(array(
				'comment_field' => '<p class="comment-form-comment"> <textarea id="comment" name="comment" class="comment-form__textarea" placeholder="' . _x( 'Share your thoughts or ask the author a question…', 'noun' ) . '" cols="45" rows="8" aria-required="true" required></textarea></p>',
				// 'title_reply' => __( 'Comments' ) . $xpiktech_comment_count > 0 ? ' (' . $xpiktech_comment_count . ')' : '',
				'title_reply' => '',
				'logged_in_as' => '',
				'submit_button' => '<input name="%1$s" type="submit" id="%2$s" class="%3$s btn-darkgreen btn-darkgreen--comment-form" value="%4$s" />',
				'submit_field' => '<div class="comment-form__submit-wrapper"><p class="comment-form__note">Comments are reviewed before they appear.</p><p class="form-submit">%1$s %2$s</p></div>',
			));

			the_comments_navigation();
		?>

		<ul class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ul',
					'short_ping' => true,
				)
			);
			?>
		</ul><!-- .comment-list -->

		<?php
		the_comments_navigation();

		// If comments are closed and there are comments, let's leave a little note, shall we?
		if ( ! comments_open() ) :
			?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'xpiktech' ); ?></p>
			<?php
		endif;

	endif; // Check for have_comments().
	?>

</div><!-- #comments -->
