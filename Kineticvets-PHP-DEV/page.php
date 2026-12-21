<?php get_header(); ?>

<!-- Page Title
================================================== -->
<?php include(TEMPLATEPATH . '/parts/page-title.php'); ?>


<!-- Content
================================================== -->
<div class="uk-section">
	<div class="uk-container">
		

		<?php if (have_posts()): while (have_posts()) : the_post(); ?>

			<?php the_content(); ?>
			
			<?php edit_post_link(); ?>

		<?php endwhile; ?>

		<?php else: ?>

			<h2><?php _e( 'Sorry, nothing to display.', 'html5blank' ); ?></h2>

		<?php endif; ?>


	</div><!-- container -->
</div>


<?php get_footer(); ?>