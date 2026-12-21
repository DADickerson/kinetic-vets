<?php
/**
 * Section: Hero
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero" uk-slideshow="min-height: 520; max-height: 860">
    <ul class="uk-slideshow-items">
        <?php while ( have_rows( 'items' ) ) : the_row(); ?><li>
            <?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
            <div class="uk-position-cover hero-overlay"></div>
            <div class="white-overlay uk-hidden@m"></div>

            <div class="uk-position-center uk-text-center uk-text-contrast hero-text">
            	<div class="uk-container">

	            	<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="text-shadow uk-text-uppercase"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
	            	
	            	<div class="uk-width-2-3@m uk-align-center">
	            		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large text-shadow"><?php dd_text( 'text' ); ?> </p><?php endif; ?>	            		
						<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-large text-shadow"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
	            		<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
	            	</div>

	            </div>
            </div>
        </li><?php endwhile; ?>
    </ul>
</div>
