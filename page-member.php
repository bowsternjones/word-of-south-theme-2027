<?php
/**
 * Template Name: Membership 2027
 *
 * Text is edited in the page's fields (inc/fields-2027.php). Payment buttons are in membership-2027-parts.php.
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/membership-2027-parts.php';
get_header( '2027' );
?>
<main id="w27-main" class="w27-main">
	<?php if ( post_password_required() ) { echo get_the_password_form(); } ?>
	<section class="m-intro">
		<h1 class="w27-display"><?php wos27_t( 'title' ); ?></h1>
		<div><p class="m-lede"><?php wos27_h( 'case' ); ?></p>
		<div class="w27-actions"><a class="w27-btn w27-btn--mag" href="#levels"><?php wos27_t( 'choose_btn' ); ?></a><a class="w27-btn w27-btn--outline" href="<?php wos27_url( 'meet_btn_url' ); ?>"><?php wos27_t( 'meet_btn' ); ?></a></div></div>
	</section>
	<?php wos27_perks(); ?>
	<section id="levels" aria-labelledby="m-levels">
		<div class="m-levelhead"><h2 id="m-levels" class="w27-display"><?php wos27_t( 'levels_title' ); ?></h2></div>
		<?php foreach ( $wos27_levels as $key => $price ) : ?>
			<article class="m-band m-band--<?php echo esc_attr( $key ); ?>">
				<div><p class="m-price w27-display"><?php echo esc_html( $price ); ?></p><h3 class="w27-display"><?php wos27_t( 'name_' . $key ); ?></h3></div>
				<div><?php wos27_list( wos27_lines( 'list_' . $key ) ); ?></div>
				<div class="m-buy">
					<?php
					wos27_pay( $key, '300' === (string) $key ? 'w27-btn--gold' : 'w27-btn--plum' );
					wos27_pay( $key . 'f', '300' === (string) $key ? 'w27-btn--ghost' : 'w27-btn--outline' );
					if ( '300' === (string) $key ) :
						?>
						<p class="m-under"><?php wos27_h( 'young' ); ?></p>
						<?php
						wos27_pay( '100', 'w27-btn--gold' );
						wos27_pay( '100f', 'w27-btn--ghost' );
					endif;
					?>
				</div>
			</article>
		<?php endforeach; ?>
		<?php wos27_fee_note(); ?>
	</section>
	<?php wos27_closers(); ?>
</main>
<?php
get_footer( '2027' );
