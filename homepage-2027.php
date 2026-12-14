<?php
/**
 * Template Name: Homepage 2027
 *
 * Festival homepage for the 2027 season. Uses its own header and footer
 * (header-2027.php, footer-2027.php) and styles (css/home-2027.css).
 *
 * Text and featured artists are edited in the page's fields (inc/fields-2027.php).
 * Dates are in header-2027.php / footer-2027.php.
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

get_header( '2027' );

// Featured artists. Title, photo, link and type come from each post.
$wos27_artists = array_filter( array_map( 'intval', (array) wos27_val( 'artists' ) ) );

// ACF artist_type: stored keys (music, author, both, artist) or their labels.
$wos27_types = array(
	'music'           => array( 'Musician', 'music' ),
	'musician'        => array( 'Musician', 'music' ),
	'author'          => array( 'Author', 'words' ),
	'both'            => array( 'Author &amp; Musician', 'both' ),
	'musician author' => array( 'Author &amp; Musician', 'both' ),
	'artist'          => array( 'Art', 'art' ),
);

// Site-relative image paths, so photos load at any address (local, Live Link, staging, live).
$wos27_up  = wp_make_link_relative( content_url( '/uploads' ) );
$wos27_img = wp_make_link_relative( get_stylesheet_directory_uri() . '/_img' );
$wos27_rel = static function ( $html ) {
	return str_replace( array( set_url_scheme( home_url(), 'http' ), set_url_scheme( home_url(), 'https' ) ), '', $html );
};
?>

<main id="w27-main" class="w27-main">

	<?php the_content(); // Keeps WordPress password protection working on this page. ?>

	<section class="w27-hero" aria-labelledby="w27-hero-title">
		<div class="w27-hero__slider">
			<?php echo do_shortcode( '[slide-anything id="12401"]' ); ?>
		</div>
	</section>

	<section class="w27-blocks" aria-label="Plan your festival">
		<a class="w27-block w27-block--mag" href="<?php wos27_url( 'b1_link_url' ); ?>">
			<h2 class="w27-display"><?php wos27_t( 'b1_title' ); ?></h2>
			<p><?php wos27_h( 'b1_text' ); ?></p>
			<span class="w27-block__go"><?php wos27_t( 'b1_link' ); ?></span>
		</a>
		<a class="w27-block w27-block--gold" href="<?php wos27_url( 'b2_link_url' ); ?>">
			<h2 class="w27-display"><?php wos27_t( 'b2_title' ); ?></h2>
			<p><?php wos27_h( 'b2_text' ); ?></p>
			<span class="w27-block__go"><?php wos27_t( 'b2_link' ); ?></span>
		</a>
		<a class="w27-block w27-block--teal" href="<?php wos27_url( 'b3_link_url' ); ?>">
			<h2 class="w27-display"><?php wos27_t( 'b3_title' ); ?></h2>
			<p><?php wos27_h( 'b3_text' ); ?></p>
			<span class="w27-block__go"><?php wos27_t( 'b3_link' ); ?></span>
		</a>
	</section>

	<section class="w27-statement" aria-label="About the festival">
		<p class="w27-display"><span class="w27-c-gold"><?php wos27_t( 'st1' ); ?></span> <span class="w27-c-and"><?php wos27_t( 'st_and' ); ?></span> <span class="w27-c-blue"><?php wos27_t( 'st2' ); ?></span> <em class="w27-serif"><?php echo preg_replace( '/([\[\]])/', '<span class="w27-bracket">$1</span>', wos27_text( 'st_accent' ) ); ?></em></p>
		<?php if ( trim( (string) wos27_val( 'about' ) ) ) : ?>
			<div class="w27-about"><?php echo wp_kses_post( wpautop( wos27_val( 'about' ) ) ); ?></div>
		<?php endif; ?>
		<div class="w27-presented">
			<span><?php wos27_t( 'presented' ); ?></span>
			<img src="<?php echo esc_url( $wos27_img ); ?>/tsc-logo.png" alt="Tallahassee State College" width="400" height="251" loading="lazy">
		</div>
	</section>

	<section class="w27-artists" aria-labelledby="w27-artists-title">
		<div class="w27-band w27-band--head">
			<h2 id="w27-artists-title" class="w27-display"><?php wos27_t( 'artists_title' ); ?></h2>
		</div>
		<ul class="w27-artist-grid">
			<?php
			foreach ( $wos27_artists as $wos27_id ) :
				$wos27_post = get_post( $wos27_id );
				if ( ! $wos27_post || 'publish' !== $wos27_post->post_status ) {
					continue;
				}
				$wos27_type  = function_exists( 'get_field' ) ? get_field( 'artist_type', $wos27_id ) : '';
				$wos27_type  = is_array( $wos27_type ) ? reset( $wos27_type ) : $wos27_type;
				$wos27_type  = strtolower( trim( (string) $wos27_type ) );
				$wos27_label = isset( $wos27_types[ $wos27_type ] ) ? $wos27_types[ $wos27_type ] : null;
				$wos27_modal = function_exists( 'get_field' ) ? get_field( 'modal_name', $wos27_id ) : '';
				$wos27_link  = '/2026-artists/' . ( $wos27_modal ? '#' . rawurlencode( $wos27_modal ) : '' );
				?>
				<li class="w27-artist">
					<a href="<?php echo esc_url( $wos27_link ); ?>">
						<?php
						echo $wos27_rel( get_the_post_thumbnail(
							$wos27_id,
							'large',
							array(
								'class'   => 'w27-artist__img',
								'alt'     => '',
								'loading' => 'lazy',
								'sizes'   => '(min-width: 900px) 25vw, 50vw',
							)
						) );
						?>
						<span class="w27-artist__text">
							<?php if ( $wos27_label ) : ?>
								<span class="w27-tag w27-tag--<?php echo esc_attr( $wos27_label[1] ); ?>"><?php echo wp_kses_post( $wos27_label[0] ); ?></span>
							<?php endif; ?>
							<span class="w27-artist__name w27-display"><?php echo esc_html( get_the_title( $wos27_id ) ); ?></span>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<a class="w27-band w27-band--foot" href="<?php wos27_url( 'artists_all_url' ); ?>">
			<span class="w27-display"><?php wos27_t( 'artists_all' ); ?> <span aria-hidden="true">&rsaquo;</span></span>
		</a>
	</section>

	<section class="w27-zoom" data-w27-zoom aria-label="Since 2015">
		<div class="w27-zoom__stick">
			<img class="w27-zoom__bg" src="<?php echo esc_url( $wos27_img ); ?>/stage.jpg" width="1200" height="628" alt="" loading="lazy">
			<div class="w27-zoom__frame">
				<img src="<?php echo esc_url( $wos27_up ); ?>/2019/11/band.jpg" width="1200" height="628" alt="A horn section performing at Word of South" loading="lazy">
			</div>
			<p class="w27-zoom__text w27-display"><?php echo preg_replace( '/&amp;(?![^<>]*>)/', '<span class="w27-serif">&amp;</span>', wos27_text( 'zoom' ) ); ?></p>
		</div>
	</section>

	<section class="w27-signup" aria-labelledby="w27-signup-title">
		<h2 id="w27-signup-title" class="w27-display"><?php wos27_t( 'signup_title' ); ?></h2>
		<div class="w27-signup__side">
			<p class="w27-signup__copy"><?php wos27_h( 'signup_text' ); ?></p>
			<a class="w27-btn w27-btn--mag" href="<?php wos27_url( 'signup_btn_url' ); ?>"><?php wos27_t( 'signup_btn' ); ?></a>
		</div>
	</section>

	<section class="w27-sponsors" aria-labelledby="w27-sponsors-title">
		<h2 id="w27-sponsors-title" class="w27-display"><?php wos27_t( 'sponsors_title' ); ?></h2>
		<div class="w27-sponsor-carousel">
			<?php echo do_shortcode( '[slide-anything id="15"]' ); ?>
		</div>
		<div class="w27-actions w27-actions--center">
			<a class="w27-btn w27-btn--plum" href="<?php wos27_url( 'sponsors_btn1_url' ); ?>"><?php wos27_t( 'sponsors_btn1' ); ?></a>
			<a class="w27-btn w27-btn--outline" href="<?php wos27_url( 'sponsors_btn2_url' ); ?>"><?php wos27_t( 'sponsors_btn2' ); ?></a>
		</div>
		<p class="w27-sponsors__note"><?php wos27_h( 'sponsors_note' ); ?></p>
	</section>

</main>

<?php
get_footer( '2027' );
