<?php
/**
 * Section: Address Map
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default" id="map">
	<div class="uk-container">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-text-center"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center"><?php dd_text( 'text' ); ?></p><?php endif; ?>

		<div class="map-embed">
<iframe src="<?php dd_url( 'embed_url' ); ?>" width="600" height="450" style="border:0;" allowfullscreen loading="lazy" title="Map"></iframe>		</div>
		

	</div>
</div>
