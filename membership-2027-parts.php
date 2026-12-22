<?php
/**
 * Content for the Membership page (page-member.php).
 * Wording, prices and payment buttons are copied from the live Membership page.
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

/*
 * One payment button. The processor's script binds to the first <button> in its
 * parent element, so keep each button and script alone together and in this order.
 */
function wos27_pay( $key, $style ) {
	$buttons = array(
		'300' => array( 'Donate $300', 'https://www.convergepay.com/hosted-payments/buy_button_script/7745376d7a344e6453435351534a466e474e713547674141415a703937397153' ),
		'300f' => array( 'Cover Processing: $308.50', 'https://www.convergepay.com/hosted-payments/buy_button_script/7870396e4a662b7651704b6c6d534934416b523536514141415a703938646c4c' ),
		'100' => array( 'Donate $100', 'https://www.convergepay.com/hosted-payments/buy_button_script/4c47495a72745949544932736c2f58563351574542774141415a7035672b7257' ),
		'100f' => array( 'Cover Processing: $103.00', 'https://www.convergepay.com/hosted-payments/buy_button_script/3954322f4a445a7051634735707065786c53627259774141415a7035716a3957' ),
		'500' => array( 'Donate $500', 'https://www.convergepay.com/hosted-payments/buy_button_script/4e6d6744707a4878526b754f796d7050595a415032414141415a703938326951' ),
		'500f' => array( 'Cover Processing: $514.00', 'https://www.convergepay.com/hosted-payments/buy_button_script/4579656948475571545361544e517643506d75344f774141415a7039394a6173' ),
		'1000' => array( 'Donate $1,000', 'https://www.convergepay.com/hosted-payments/buy_button_script/2f78713135715579547171763469556f702f6b4b75414141415a703939624e7a' ),
		'1000f' => array( 'Cover Processing: $1,028.00', 'https://www.convergepay.com/hosted-payments/buy_button_script/724175705066724154374364746a49387952657042514141415a703939745078' ),
	);
	list( $label, $src ) = $buttons[ $key ];
	echo '<div class="m-pay"><button type="button" disabled class="w27-btn ' . esc_attr( $style ) . '">' . esc_html( $label ) . '</button><script src="' . esc_url( $src ) . '" data-noptimize="1"></script></div>';
}

$wos27_levels = array(
	'300'  => '$300',
	'500'  => '$500',
	'1000' => '$1,000',
);

function wos27_list( $items ) {
	echo '<ul class="m-list">';
	foreach ( $items as $item ) {
		echo '<li>' . wp_kses_post( $item ) . '</li>';
	}
	echo '</ul>';
}

function wos27_perks() {
	?>
	<section class="m-perks" aria-labelledby="m-perks-title">
		<h2 id="m-perks-title" class="w27-display"><?php wos27_t( 'perks_title' ); ?></h2>
		<ul>
			<?php foreach ( wos27_lines( 'perks' ) as $perk ) : ?>
				<li class="w27-display"><?php echo wp_kses_post( $perk ); ?></li>
			<?php endforeach; ?>
		</ul>
		<script>(function(){var l=document.querySelectorAll('.m-perks li');if(!('IntersectionObserver' in window)||!l.length)return;l.forEach(function(e,i){e.classList.add('perk-js');e.style.setProperty('--i',i);});var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('is-in');io.unobserve(e.target);}});},{rootMargin:'0px 0px -30% 0px'});l.forEach(function(e){io.observe(e);});})();</script>
	</section>
	<?php
}

function wos27_fee_note() {
	$up = wp_make_link_relative( content_url( '/uploads' ) );
	?>
	<div class="m-fee">
		<p><?php wos27_h( 'fee' ); ?></p>
		<p><strong><?php wos27_h( 'corporate' ); ?></strong></p>
		<img src="<?php echo esc_url( $up ); ?>/2025/11/credit.png" alt="Accepted payment cards" width="209" height="49">
	</div>
	<?php
}

function wos27_closers() {
	?>
	<section class="m-gift" style="background-image: linear-gradient(rgba(18, 0, 31, .82), rgba(18, 0, 31, .82)), url('<?php echo esc_url( get_theme_file_uri( '_img/swirlysat.jpg' ) ); ?>');">
		<h2 class="w27-display m-gift__lead"><?php wos27_h( 'gift_text' ); ?></h2>
		<p class="m-gift__title"><?php wos27_t( 'gift_title' ); ?></p>
	</section>
	<section class="m-check">
		<div>
			<h3 class="w27-display"><?php wos27_t( 'check_title' ); ?></h3>
			<address><?php echo nl2br( wp_kses_post( implode( "\n", wos27_lines( 'address' ) ) ), false ); ?></address>
		</div>
		<div>
			<p><?php wos27_h( 'email_note' ); ?></p>
			<p class="m-privacy"><?php wos27_h( 'privacy' ); ?></p>
		</div>
	</section>
	<?php
}
