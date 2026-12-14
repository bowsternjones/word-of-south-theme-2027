<?php
/**
 * Template Name: Tickets 2027
 *
 * Text is edited in the page's fields (inc/fields-2027.php).
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

get_header( '2027' );
?>
<main id="w27-main" class="w27-main t-page">
	<section class="t-intro">
		<h1 class="w27-display"><?php wos27_t( 'title' ); ?></h1>
		<div class="t-intro__text"><?php wos27_h( 'lead' ); ?></div>
	</section>

	<section class="t-buy" aria-labelledby="t-buy-title">
		<h2 id="t-buy-title" class="w27-display"><?php wos27_t( 'buy_title' ); ?></h2>
		<a class="w27-btn w27-btn--mag" href="<?php wos27_url( 'buy_url' ); ?>" target="_blank" rel="noopener"><?php wos27_t( 'buy_label' ); ?></a>
	</section>

	<section class="t-info" aria-labelledby="t-info-title">
		<h2 id="t-info-title" class="w27-display"><?php wos27_t( 'info_title' ); ?></h2>
		<div class="t-info__text"><?php wos27_h( 'info_text' ); ?></div>
	</section>
</main>
<?php
get_footer( '2027' );
