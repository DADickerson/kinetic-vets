<?php
/**
 * Section: Our Team
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-muted" id="our-team">
	<div class="uk-container">
		
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-text-center text-shadow"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<div class="team-grid uk-flex-center uk-text-center" uk-grid>
						<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
								<div class="team-photo">
					<?php while ( have_rows( 'sub_images' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="<?php dd_attr( 'css_class' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>					<?php endwhile; ?>
				</div>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-secondary text-shadow"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
			</div>
						<?php endwhile; ?>
					</div>
		
		<div class="uk-text-center uk-align-center uk-width-3-4@m">
			<?php the_sub_field( 'text' ); ?>		</div>

	</div>
</div>
