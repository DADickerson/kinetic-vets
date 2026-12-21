<?php
/**
 * Section: Page Title 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="page-title uk-section uk-section-small uk-section-primary">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-margin-remove"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
	</div>
</div>
