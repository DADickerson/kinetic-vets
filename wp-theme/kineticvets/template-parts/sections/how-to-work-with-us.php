<?php
/**
 * Section: How To Work With Us
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default" id="how">
	<div class="uk-container">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-text-center text-shadow"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<ul class="steps">
						<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
						<?php endwhile; ?>
					</ul>

	</div>
</div>
