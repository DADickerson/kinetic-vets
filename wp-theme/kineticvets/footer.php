<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<footer class="uk-section uk-section-primary uk-section-small footer">
    <div class="uk-container">

        <div class="uk-grid-medium uk-child-width-1-3@m uk-text-center uk-text-left@m" uk-grid>
            <div>
                <a href="<?php dd_url( 'link_url' ); ?>"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="200" height="69" class="logo" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
            </div>
            <div>
                <?php if ( get_sub_field( 'heading' ) ) : ?><h4 class="footer-title"><?php dd_text( 'heading' ); ?></h4><?php endif; ?>
                <ul class="uk-list footer-links">
                    <?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
                    <?php endwhile; ?>
                </ul>
            </div>
            <div>
                <?php if ( get_sub_field( 'heading_2' ) ) : ?><h4 class="footer-title"><?php dd_text( 'heading_2' ); ?></h4><?php endif; ?>
                <?php if ( get_sub_field( 'text' ) ) : ?><p class="footer-contact">
                    <?php dd_text( 'text' ); ?>
                </p><?php endif; ?>
            </div>
        </div>

        <ul uk-accordion class="uk-margin-medium-top uk-text-small">
            <?php while ( have_rows( 'items_2' ) ) : the_row(); ?><li>
                <a class="uk-accordion-title uk-text-bold" href="<?php dd_url( 'link_url' ); ?>">
                    <?php dd_text( 'text' ); ?>
                    <span class="uk-align-right" uk-accordion-icon></span>
                </a>
                <div class="uk-accordion-content">
                    <?php the_sub_field( 'text_2' ); ?>
                    <ul class="uk-list uk-list-bullet">
                        <?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
                        <?php endwhile; ?>
                    </ul>

                    <?php the_sub_field( 'text_3' ); ?>
                </div>
            </li><?php endwhile; ?>
        </ul>

        <?php if ( get_sub_field( 'text_2' ) ) : ?><p class="footer-copy"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>

    </div>
</footer>

<div id="offcanvas-push" uk-offcanvas="mode: push; overlay: true">
    <div class="uk-offcanvas-bar uk-background-primary">

        <button class="uk-offcanvas-close" type="button" uk-close></button>

        <?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" width="200" class="uk-margin-large-bottom" alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?>

        <ul class="uk-nav uk-nav-primary">
            <?php while ( have_rows( 'items_3' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
            <?php endwhile; ?>
        </ul>
        <?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-contrast uk-margin-medium-top"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
        <p class="uk-margin-medium-top"><a href="<?php dd_url( 'link_url_2' ); ?>" class="uk-link-reset"><span uk-icon="receiver"></span> <?php dd_text( 'text_3' ); ?></a></p>

    </div>
</div>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>
