<?php
/**
 * Sections for the Visit Us page (page-visit-2027.php).
 * Stage, food and parking details come from the 2026 park map.
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

function wos27_path( $file ) {
	return esc_url( wp_make_link_relative( content_url( $file ) ) );
}

function wos27_welcome() {
	?>
	<section class="v-welcome">
		<div>
			<p class="v-lede"><?php wos27_h( 'lede' ); ?></p>
			<p><?php wos27_h( 'welcome' ); ?></p>
		</div>
		<img src="<?php echo wos27_path( '/uploads/2019/11/bg.jpg' ); ?>" width="1200" height="628" alt="A festival crowd with hands raised" loading="lazy">
	</section>
	<?php
}

function wos27_map() {
	?>
	<figure class="v-map">
		<a href="<?php echo wos27_path( '/uploads/2026/04/WOS-mapsign26-web.png' ); ?>" target="_blank" rel="noopener">
			<img src="<?php echo wos27_path( '/themes/wos202/_img/visit-map-2026.jpg' ); ?>" width="1600" height="1369" alt="2026 festival map of Cascades Park showing stages, parking, bathrooms and first aid">
		</a>
		<figcaption><?php wos27_h( 'map_caption' ); ?></figcaption>
	</figure>
	<?php
}

function wos27_parking() {
	echo '<dl class="v-rows">';
	foreach ( wos27_pairs( 'parking' ) as list( $name, $where ) ) {
		echo '<div><dt class="w27-display">' . wp_kses_post( $name ) . '</dt><dd>' . wp_kses_post( $where ) . '</dd></div>';
	}
	echo '</dl>';
}

function wos27_stages() {
	echo '<ol class="v-stages">';
	foreach ( wos27_lines( 'stages' ) as $i => $name ) {
		echo '<li><b class="w27-display">' . ( $i + 1 ) . '</b>' . wp_kses_post( $name ) . '</li>';
	}
	echo '</ol><p class="v-note">' . wos27_text( 'stage_note' ) . '</p>';
}

function wos27_food() {
	?>
	<p><?php wos27_h( 'food' ); ?></p>
	<?php
}

function wos27_kids() {
	?>
	<section class="v-kids" id="kids">
		<img src="<?php echo wos27_path( '/uploads/2025/02/visit-wos-kids.jpg' ); ?>" width="727" height="535" alt="Children building with spaghetti and marshmallows at a festival activity table" loading="lazy">
		<div>
			<h2 class="w27-display"><?php wos27_t( 'kids_title' ); ?></h2>
			<p><?php wos27_h( 'kids_text' ); ?></p>
			<a class="w27-btn w27-btn--plum" href="<?php wos27_url( 'kids_btn_url' ); ?>"><?php wos27_t( 'kids_btn' ); ?></a>
		</div>
	</section>
	<?php
}

function wos27_stay() {
	?>
	<section class="v-closing">
		<p><?php wos27_h( 'closing' ); ?></p>
	</section>
	<section class="v-stay" id="stay">
		<h2 class="w27-display"><?php wos27_t( 'stay_title' ); ?></h2>
		<p><?php wos27_t( 'stay_text' ); ?></p>
		<div class="w27-actions">
			<?php foreach ( wos27_pairs( 'hotels' ) as list( $name, $url ) ) : ?>
				<a class="w27-btn w27-btn--ghost" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $name ); ?></a>
			<?php endforeach; ?>
			<a class="w27-btn w27-btn--mag" href="<?php wos27_url( 'tourism_btn_url' ); ?>" target="_blank" rel="noopener"><?php wos27_t( 'tourism_btn' ); ?></a>
		</div>
	</section>
	<section class="w27-signup" aria-labelledby="v-signup">
		<h2 id="v-signup" class="w27-display"><?php wos27_t( 'signup_title' ); ?></h2>
		<div class="w27-signup__side">
			<p><?php wos27_h( 'signup_text' ); ?></p>
			<a class="w27-btn w27-btn--gold" href="<?php wos27_url( 'signup_btn_url' ); ?>"><?php wos27_t( 'signup_btn' ); ?></a>
		</div>
	</section>
	<?php
}
