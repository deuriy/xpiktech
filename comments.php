<?php
/**
 * The template for displaying comments
 *
 * @package xpiktech
 */

if ( post_password_required() ) {
	return;
}

$post_id = get_the_ID();
$per_page = 10;
$comment_count = (int) get_comments(
	array(
		'post_id' => $post_id,
		'status'  => 'approve',
		'type'    => 'comment',
		'count'   => true,
	)
);
$comments = xpiktech_get_post_comments( $post_id, $per_page );
?>

<section id="comments" class="comments-area">
	<h2 class="comments-title">
		<?php
		printf(
			/* translators: %s: Number of comments. */
			esc_html__( 'Comments (%s)', 'xpiktech' ),
			esc_html( number_format_i18n( $comment_count ) )
		);
		?>
	</h2>

	<?php if ( comments_open( $post_id ) ) : ?>
		<?php
		comment_form(
			array(
				'comment_field' => '<p class="comment-form-comment"><textarea id="comment" name="comment" class="comment-form__textarea" placeholder="' . esc_attr_x( 'Share your thoughts or ask the author a question…', 'comment form placeholder', 'xpiktech' ) . '" cols="45" rows="8" aria-required="true" required></textarea></p>',
				'title_reply'   => '',
				'logged_in_as'  => '',
				'label_submit'  => __( 'Post comment', 'xpiktech' ),
				'submit_button' => '<input name="%1$s" type="submit" id="%2$s" class="%3$s btn-darkgreen btn-darkgreen--comment-form" value="%4$s" />',
				'submit_field'  => '<div class="comment-form__submit-wrapper"><p class="comment-form__note">' . esc_html__( 'Comments are reviewed before they appear.', 'xpiktech' ) . '</p><p class="form-submit">%1$s %2$s</p></div>',
			)
		);
		?>
	<?php endif; ?>

	<div class="comments-feedback" role="status" aria-live="polite" hidden></div>

	<div
		id="comment-list"
		class="comment-list"
		data-post-id="<?php echo esc_attr( $post_id ); ?>"
		data-offset="<?php echo esc_attr( count( $comments ) ); ?>"
		data-total="<?php echo esc_attr( $comment_count ); ?>"
	>
		<?php
		foreach ( $comments as $comment ) {
			xpiktech_render_comment_card( $comment );
		}
		?>
	</div>

	<?php if ( $comment_count > count( $comments ) ) : ?>
		<button class="comments-load-more" type="button" data-comments-load-more>
			<?php esc_html_e( 'Load more comments', 'xpiktech' ); ?>
		</button>
	<?php endif; ?>

	<?php if ( ! comments_open( $post_id ) && $comment_count ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'xpiktech' ); ?></p>
	<?php endif; ?>
</section>
