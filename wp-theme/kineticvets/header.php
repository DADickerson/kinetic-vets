<?php
/**
 * Page head and site header. Edit the header under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
if ( ! dd_hide( 'header' ) ) :
	ob_start();
	while ( have_rows( 'header', 'option' ) ) :
		the_row();
		?>
<header class="uk-section uk-section-xsmall header">
	<div class="uk-container-alt">

		<div class="header-bar">
			<a href="<?php dd_url( 'link_url' ); ?>" class="header-logo">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="logo" width="220" height="76" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
			</a>

			<nav class="header-nav uk-visible@m" aria-label="Main">
				<ul class="uk-subnav uk-flex-center">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
				</ul>
			</nav>

			<div class="header-tools">
				<a href="<?php dd_url( 'link_url_2' ); ?>" uk-scroll class="uk-button uk-button-alt"><?php dd_text( 'text' ); ?></a>
				<button type="button" class="menu-toggle uk-hidden@m" uk-toggle="target: #offcanvas-push" aria-label="Open menu"><span uk-icon="icon: menu; ratio: 1.2"></span></button>
			</div>
		</div>

	</div>
</header>


		<?php
	endwhile;
	echo dd_mark_current( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
endif;
?>
