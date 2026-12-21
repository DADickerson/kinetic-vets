<?php
/**
 * Section: Content
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section">
	<div class="uk-container">

			<div class="uk-width-3-4@s uk-align-center uk-text-center">

		        <?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-margin-remove"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		        <?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-margin-small-top"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
				<?php the_sub_field( 'text' ); ?>


			</div>

	</div></div>
