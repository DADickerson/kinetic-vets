<?php get_header(); ?>

<!-- Page Title
================================================== -->
<div class="page-title uk-section uk-section-small uk-section-muted">
	<div class="uk-container">
		
		<h1 class="uk-text-center"><?php blog_title(); ?></h1>
		
	</div><!-- container -->
</div>


<!-- Content
================================================== -->
<div class="uk-section">
	<div class="uk-container">

		<div uk-grid>

			<div class="uk-width-3-4@s">

				<h1><?php _e( 'Tag Archive: ', 'html5blank' ); echo single_tag_title('', false); ?></h1>

				<?php get_template_part('loop'); ?>

				<?php get_template_part('pagination'); ?>

			</div>

			<div class="uk-width-1-4@s">	
					
				<?php get_sidebar(); ?>

			</div>
		</div>

	</div><!-- container -->
</div>

<?php get_footer(); ?>
