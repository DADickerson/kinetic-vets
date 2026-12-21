<?php get_header(); ?>

<!-- Page Title
================================================== -->
<div class="page-title uk-section uk-section-small uk-section-primary">
	<div class="uk-container-alt">
		
		<?php if ( function_exists('yoast_breadcrumb') ) { yoast_breadcrumb('<p id="breadcrumbs">','</p>'); } ?>
		
		<h1 class="uk-margin-remove">Search Results</h1>

	</div><!-- container -->
</div>


<!-- Content
================================================== -->
<div class="uk-section">
	<div class="uk-container">

		<div uk-grid>

			<div class="uk-width-3-4@s">

				<h1><?php echo sprintf( __( '%s Search Results for ', 'html5blank' ), $wp_query->found_posts ); echo get_search_query(); ?></h1>

				<?php get_template_part('loop'); ?>

				<?php get_template_part('pagination'); ?>

			</div>

			<div class="uk-width-1-4@s">	
					
				<?php get_sidebar('blog'); ?>

			</div>
		</div>

	</div><!-- container -->
</div>

<?php get_footer(); ?>
