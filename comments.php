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
		<?php if ( is_user_logged_in() ) : ?>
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
		<?php else : ?>
			<div id="comments-guest" class="comments-guest">
				<span class="comments-guest__icon" aria-hidden="true">
					<!-- <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M27 15.3a11 11 0 0 1-11 11c-2.1 0-4-.6-5.7-1.6L5 26l1.5-5.2A11 11 0 1 1 27 15.3Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg> -->

					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"><path fill="#005e59" d="M12.002 2.25a9.75 9.75 0 0 0-8.608 14.333L2.33 19.775a1.5 1.5 0 0 0 1.897 1.897l3.193-1.064A9.75 9.75 0 1 0 12.002 2.25m0 18a8.24 8.24 0 0 1-4.13-1.107.75.75 0 0 0-.614-.063l-3.506 1.17 1.17-3.506a.75.75 0 0 0-.063-.613 8.25 8.25 0 1 1 7.143 4.119"/></svg>
				</span>
				<div class="comments-guest__content">
					<h3 class="comments-guest__title"><?php esc_html_e( 'Join the discussion', 'xpiktech' ); ?></h3>
					<p class="comments-guest__text"><?php esc_html_e( 'Log in or create a free account to leave a comment or reply.', 'xpiktech' ); ?></p>
				</div>
				<div class="comments-guest__actions">
					<a class="comments-guest__button comments-guest__button--signup" href="<?php echo esc_url( wp_registration_url() ); ?>">
						<?php esc_html_e( 'Sign up', 'xpiktech' ); ?>
					</a>
					<a class="comments-guest__button comments-guest__button--login" href="<?php echo esc_url( wp_login_url( get_permalink( $post_id ) ) ); ?>">
						<?php esc_html_e( 'Log in', 'xpiktech' ); ?>
					</a>
				</div>
			</div>
		<?php endif; ?>
	<?php endif; ?>

	<div class="comments-feedback" role="status" aria-live="polite" hidden></div>

	<div
		id="comment-list"
		class="comment-list"
		data-post-id="<?php echo esc_attr( $post_id ); ?>"
		data-offset="<?php echo esc_attr( count( $comments ) ); ?>"
		data-total="<?php echo esc_attr( $comment_count ); ?>"
	>
		<?php xpiktech_render_comment_cards( $comments ); ?>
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
