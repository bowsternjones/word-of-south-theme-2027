<?php
/**
 * The header for our theme.
 *
 * Displays all of the <head> section and everything up till <div id="content">
 *
 * @package understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<script src="https://cmp.osano.com/AzyVleUTB5kDl4Pjq/34ff9f83-3701-4842-96c1-e0d195181a00/osano.js"></script>

	<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-M93Z7BT');</script>
<!-- End Google Tag Manager -->

	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<?php wp_head(); ?>

	<link href="/wp-content/themes/wos202/css/hover.css" rel="stylesheet" media="all">

	<link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans:300,500|IBM+Plex+Serif:600,700&display=swap" rel="stylesheet">

	<link href="/wp-content/themes/wos202/style.css?v=1.2026d" rel="stylesheet">
 	<link href="https://fonts.googleapis.com/css?family=DM+Serif+Display|Work+Sans&display=swap" rel="stylesheet">

  	

   	<link rel="stylesheet" href="/wp-content/themes/wos202/css/normalize.min.css">
  	
  	<link rel="stylesheet" href="/wp-content/themes/wos202/css/animate.min.css">
  	
  	<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>





  	
  	<script src="/wp-content/themes/wos202/js/animatedModal.js"></script>

 	<!-- Web font loads after the page, so a slow font server cannot hold up the page. -->
<script>window.addEventListener("load",function(){var l=document.createElement("link");l.rel="stylesheet";l.href="https://cloud.typography.com/6082272/6796012/css/fonts.css";document.head.appendChild(l);});</script>


 	<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-53848216-21', 'auto');
  ga('send', 'pageview');

</script>

</head>

<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M93Z7BT"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->


<div id="menu">
<?php wp_nav_menu(
						
					); ?>
</div>
<main id="panel">


	<div class="wrapper mynav serif fixed-top">





    <div class="container-fluid">
      <div class="row">
      	<!--
      	<div class="col-lg-12 text-center">
      		<div class="covidann"><a href="/covid-19">Click here to see our COVID-19 precautions</a></div>
      	</div>
      	-->
        <div class="col-lg-8 text-right">
       
        <p id="signupdesktop">Sign up to win prizes and for exclusive updates about this year’s festival
        </p>

        <p id="signupmobile" class="text-center">April 9-11, 2027 </p>

	        <div class="btn purple mobilehideyhole" id="signupmobile"><a href="/sign-up-for-updates/">Sign up for updates</a>
	        </div>

      </div>

      <div class="col-lg-4 text-left">
      	<div class="btn purple" id="signupdesktop"><a href="/sign-up-for-updates/">Sign Up</a></div>
      </div>

      
      
    </div>
  </div>
  </div>
					
				
	<!-- ******************* The Navbar Area ******************* -->
	<div id="wrapper-navbar" itemscope itemtype="http://schema.org/WebSite">

		<a class="skip-link sr-only sr-only-focusable" href="#content"><?php esc_html_e( 'Skip to content', 'understrap' ); ?></a>

		<nav class="navbar navbar-expand-md">

		

				

			<div class="container-fluid">

				<div class="row">
					<!-- don't forget to update the mobile dates below -->
					<img height="150" width="203" class="fixedsvg" src="/wp-content/themes/wos202/_img/date-2027.svg" alt="Free Sat & Sun: April 9-11, 2027" />

					<div class="toggle-button"><img src="/wp-content/themes/wos202/_img/bars.png" alt="menu bars." /></div>
					

					


					<!-- Your site title as branding in the menu -->
					
					<div class="col-lg-12">
						<!-- The WordPress Menu goes here -->
						<?php wp_nav_menu(
							array(
								'theme_location'  => 'primary',
								'container_class' => 'collapse navbar-collapse',
								'container_id'    => 'navbarNavDropdown',
								'menu_class'      => 'navbar-nav',
								'fallback_cb'     => '',
								'menu_id'         => 'main-menu',
								'depth'           => 2,
								'walker'          => new Understrap_WP_Bootstrap_Navwalker(),
							)
						); ?>
					</div>
				</div>

			</div>
			<!-- .container -->
		
		</nav><!-- .site-navigation -->

		
	</div><!-- #wrapper-navbar end -->

	<div class="wrapper logowrap">
		<div class="container">
			<div class="row">
				<div class="col-lg-4 offset-lg-4 text-center">
					<?php the_custom_logo(); ?>
				</div>

			</div>	
		</div>
	</div>
