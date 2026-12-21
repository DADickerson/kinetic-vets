<?php
/**
 * Section: Services
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default" id="services">
	<div class="uk-container">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center uk-text-primary text-shadow"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<div class="uk-width-3-4@m uk-align-center">
			<div class="uk-child-width-1-2@s uk-flex-middle uk-flex-center services-grid" uk-grid>
				
								<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
					<div class="uk-flex-middle uk-grid-small" uk-grid>
						<div class="uk-width-1-3 uk-text-right service-icon">
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="icon" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>						</div>
						<div class="uk-width-expand">
							<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-secondary text-shadow"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
						</div>
					</div>
				</div>
								<?php endwhile; ?>
								
			</div>
		</div>

	</div>
</div>
