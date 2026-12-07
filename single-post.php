<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package xpiktech
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', get_post_type() );

			// the_post_navigation(
			// 	array(
			// 		'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'xpiktech' ) . '</span> <span class="nav-title">%title</span>',
			// 		'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'xpiktech' ) . '</span> <span class="nav-title">%title</span>',
			// 	)
			// );

			// echo do_shortcode('[mailpoet_form id="1"]');

			// // If comments are open or we have at least one comment, load up the comment template.
			// if ( comments_open() || get_comments_number() ) :
			// 	comments_template();
			// endif;

		endwhile; // End of the loop.
		?>

		<?php if ( ! post_password_required() ) : ?>
			<div class="bottom-sidebar">
				<?php dynamic_sidebar( 'bottom' ); ?>
			</div>
		<?php endif; ?>

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
