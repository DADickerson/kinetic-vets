<?php
/**
 * Section: Intro
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default" id="intro">
	<div class="uk-container">
		
		<div class="uk-grid-divider uk-flex-middle uk-grid-large" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="uk-width-1-2@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center uk-text-primary text-shadow"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center uk-align-center"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>
			<?php endwhile; ?>
		</div>
	
	</div>
</div>
