<?php
/**
 * Footer for the 2027 homepage (homepage-2027.php).
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

$wos27_social = array(
	'Facebook'  => array( wos27_site_url( 'site_facebook' ), 'M14 8h3V4h-3c-2.8 0-5 2.2-5 5v2H6v4h3v9h4v-9h3l1-4h-4V9c0-.6.4-1 1-1z' ),
	'Instagram' => array( wos27_site_url( 'site_instagram' ), 'M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4zm5 5a4 4 0 1 0 0 8 4 4 0 0 0 0-8zm5.5-2a1 1 0 1 0 0 2 1 1 0 0 0 0-2z' ),
	'X'         => array( wos27_site_url( 'site_x' ), 'M4 4l7.2 9.6L4.3 20H6l6-5.5L16.4 20H20l-7.6-10.2L18.9 4h-1.7l-5.5 5L8 4z' ),
	'Spotify'   => array( wos27_site_url( 'site_spotify' ), 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zm4.1 13a.7.7 0 0 1-1 .2c-2.6-1.6-5.9-2-9.8-1.1a.7.7 0 1 1-.3-1.4c4.2-1 7.9-.5 10.8 1.3.3.2.4.7.3 1zm1.1-2.6a.9.9 0 0 1-1.2.3c-3-1.8-7.5-2.4-11-1.3a.9.9 0 1 1-.5-1.7c4-1.2 9-.6 12.4 1.5.4.2.5.8.3 1.2zm.1-2.7C13.7 8.6 7.9 8.4 4.6 9.4a1 1 0 1 1-.6-2c3.8-1.1 10.2-.9 14.3 1.5a1 1 0 0 1-1 1.8z' ),
);
?>
<footer class="w27-footer">
	<div class="w27-footer__inner">
		<img class="w27-footer__logo" src="<?php echo esc_url( wp_make_link_relative( get_stylesheet_directory_uri() ) ); ?>/_img/logo-white.png" width="400" height="185" alt="Word of South: a festival of literature and music">
		<p class="w27-footer__where">Cascades Park &middot; Tallahassee, FL<br>April 9&ndash;11, 2027</p>
		<ul class="w27-social">
			<?php foreach ( $wos27_social as $wos27_name => $wos27_item ) : ?>
				<li><a href="<?php echo $wos27_item[0]; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in wos27_site_url(). ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo esc_attr( $wos27_item[1] ); ?>"/></svg><span class="w27-sr"><?php echo esc_html( $wos27_name ); ?></span></a></li>
			<?php endforeach; ?>
		</ul>
		<p class="w27-footer__links">
			<?php
			foreach ( array_filter( array_map( 'trim', explode( "\n", wos27_site( 'site_footer' ) ) ) ) as $wos27_line ) :
				list( $wos27_label, $wos27_href ) = array_map( 'trim', array_pad( explode( '|', $wos27_line, 2 ), 2, '' ) );
				?>
				<a href="<?php echo esc_url( $wos27_href ); ?>"><?php echo esc_html( $wos27_label ); ?></a>
			<?php endforeach; ?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
