<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>

	<!-- Basic Page Needs
  	================================================== -->
	<meta charset="utf-8">
	<title><?php wp_title(''); ?><?php if(wp_title('', false)) { echo ' '; } ?> <?php bloginfo('name'); ?></title>

	<!-- Mobile Specific Metas
  	================================================== -->
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- Favicons
	================================================== -->
	<link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/images/favicon.png">
	<link rel="apple-touch-icon" href="<?php echo get_template_directory_uri(); ?>/images/apple-touch-icon.png">

	<!-- CSS & Scripts
  	================================================== -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/uikit.min.css" /> 
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/layout.css?v=2" />
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/site.css?v=3" />
	
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/jquery.js"></script>
    <script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit.min.js"></script>
    <script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit-icons.min.js"></script>
	

	<?php wp_head(); ?>
	
	<!-- Hotjar Tracking Code for Kinetic Vets -->
	<script>
	    (function(h,o,t,j,a,r){
	        h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};
	        h._hjSettings={hjid:3681596,hjsv:6};
	        a=o.getElementsByTagName('head')[0];
	        r=o.createElement('script');r.async=1;
	        r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv;
	        a.appendChild(r);
	    })(window,document,'https://static.hotjar.com/c/hotjar-','.js?sv=');
	</script>

</head>
<body <?php body_class(); ?>>
	

<?php
	// Menu links point at sections of the home page. On other pages they go back to the home page first.
	$kv_home = is_front_page() ? '' : home_url('/');
	$kv_scroll = is_front_page() ? ' uk-scroll' : '';
?>

<!-- Header
================================================== -->
<header class="uk-section uk-section-xsmall header">
	<div class="uk-container-alt">

		<div class="header-bar">
			<a href="<?php echo home_url('/'); ?>" class="header-logo">
				<img src="<?php echo get_template_directory_uri(); ?>/images/logo.png" class="logo" width="220" height="76" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" />
			</a>

			<nav class="header-nav uk-visible@m" aria-label="Main">
				<ul class="uk-subnav uk-flex-center">
					<li><a href="<?php echo $kv_home; ?>#services"<?php echo $kv_scroll; ?>>Services</a></li>
					<li><a href="<?php echo $kv_home; ?>#our-team"<?php echo $kv_scroll; ?>>Our Team</a></li>
					<li><a href="<?php echo $kv_home; ?>#contact"<?php echo $kv_scroll; ?>>Contact</a></li>
					<li><a href="<?php echo $kv_home; ?>#map"<?php echo $kv_scroll; ?>>Location</a></li>
				</ul>
			</nav>

			<div class="header-tools">
				<a href="<?php echo $kv_home; ?>#contact"<?php echo $kv_scroll; ?> class="uk-button uk-button-alt">Schedule<span class="uk-visible@s">&nbsp;a Consultation</span></a>
				<button type="button" class="menu-toggle uk-hidden@m" uk-toggle="target: #offcanvas-push" aria-label="Open menu"><span uk-icon="icon: menu; ratio: 1.2"></span></button>
			</div>
		</div>

	</div>
</header>
