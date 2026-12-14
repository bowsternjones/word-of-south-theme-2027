<?php
/**
 * Header for the 2027 homepage (homepage-2027.php).
 * Keeps the site's consent, analytics and tag manager scripts from header.php.
 *
 * @package understrap
 */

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
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#23013A">
<link rel="preload" href="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/fonts/2027/barlow-condensed-800-latin.woff2" as="font" type="font/woff2" crossorigin>
<!-- Web font loads after the page, so a slow font server cannot hold up the page. -->
<script>window.addEventListener("load",function(){var l=document.createElement("link");l.rel="stylesheet";l.href="https://cloud.typography.com/6082272/6796012/css/fonts.css";document.head.appendChild(l);});</script>
<?php wp_head(); ?>
<script>
(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
})(window,document,'script','//www.google-analytics.com/analytics.js','ga');
ga('create', 'UA-53848216-21', 'auto');
ga('send', 'pageview');
</script>
</head>

<body <?php body_class(); ?>>
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M93Z7BT" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

<a class="w27-skip" href="#w27-main">Skip to content</a>

<?php
$wos27_promo      = wp_kses_post( wos27_site( 'site_promo' ) );
$wos27_promo_link = esc_html( wos27_site( 'site_promo_link' ) );
if ( '' !== $wos27_promo || '' !== $wos27_promo_link ) :
	?>
<div class="w27-promo">
	<p><?php echo $wos27_promo; // phpcs:ignore WordPress.Security.EscapeOutput ?><?php if ( '' !== $wos27_promo_link ) : ?> <a href="<?php echo wos27_site_url( 'site_promo_url' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>"><?php echo $wos27_promo_link; // phpcs:ignore WordPress.Security.EscapeOutput ?></a><?php endif; ?></p>
</div>
<?php endif; ?>

<header class="w27-header" data-w27-header>
	<a class="w27-badge" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Word of South home. Free Saturday and Sunday, April 9 to 11, 2027">
		<span class="w27-badge__kick">Free Sat &amp; Sun</span>
		<span class="w27-badge__date">April 9&ndash;11</span>
		<span class="w27-badge__year">2027</span>
	</a>

	<a class="w27-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<img src="<?php echo esc_url( wp_make_link_relative( get_stylesheet_directory_uri() ) ); ?>/_img/logo-white.png" width="400" height="185" alt="Word of South: a festival of literature and music">
	</a>

	<nav class="w27-nav" aria-label="Main">
		<button class="w27-menu-toggle" type="button" aria-expanded="false" aria-controls="w27-menu">
			<span class="w27-menu-toggle__bars" aria-hidden="true"><i></i><i></i><i></i></span>
			<span class="w27-menu-toggle__label">Menu</span>
		</button>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_id'        => 'w27-menu',
				'menu_class'     => 'w27-menu',
				'depth'          => 2,
				'fallback_cb'    => false,
			)
		);
		?>
	</nav>

	<?php if ( WOS_SHOW_TICKETS && '' !== wos27_site( 'site_tickets' ) ) : ?>
		<a class="w27-tix" href="<?php echo wos27_site_url( 'site_tickets_url' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>"><?php echo esc_html( wos27_site( 'site_tickets' ) ); ?></a>
	<?php endif; ?>
</header>
<div class="w27-tabs" aria-hidden="true"><i></i><i></i><i></i></div>
