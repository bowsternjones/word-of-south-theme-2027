<?php
/**
 * Template Name: Visit Us 2027
 *
 * Text is edited in the page's fields (inc/fields-2027.php).
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/visit-2027-parts.php';
get_header( '2027' );
?>
<main id="w27-main" class="w27-main">
	<?php if ( post_password_required() ) { echo get_the_password_form(); } // The editor content is the old layout, kept but not shown. ?>
	<section class="v-intro">
		<h1 class="w27-display"><?php wos27_t( 'title' ); ?></h1>
		<p><?php wos27_h( 'intro' ); ?></p>
	</section>
	<section class="v-days" aria-label="The weekend, day by day">
		<div class="v-day v-day--fri">
			<h2 class="w27-display"><?php wos27_t( 'fri_title' ); ?></h2>
			<p><?php wos27_h( 'fri_text' ); ?></p>
			<a class="v-go" href="<?php wos27_url( 'fri_link_url' ); ?>"><?php wos27_t( 'fri_link' ); ?></a>
			<img src="<?php echo wos27_path( '/uploads/2026/02/4_The-Shaelyn-Band.jpg' ); ?>" width="727" height="535" alt="The Shaelyn Band">
		</div>
		<div class="v-day v-day--sat">
			<h2 class="w27-display"><?php wos27_t( 'sat_title' ); ?></h2>
			<p><?php wos27_h( 'sat_text' ); ?></p>
			<a class="v-go" href="<?php wos27_url( 'sat_link_url' ); ?>"><?php wos27_t( 'sat_link' ); ?></a>
			<img src="<?php echo wos27_path( '/uploads/2025/02/visit-wos.jpg' ); ?>" width="727" height="535" alt="Two musicians playing together on a festival stage">
		</div>
		<div class="v-day v-day--sun">
			<h2 class="w27-display"><?php wos27_t( 'sun_title' ); ?></h2>
			<p><?php wos27_h( 'sun_text' ); ?></p>
			<a class="v-go" href="<?php wos27_url( 'sun_link_url' ); ?>"><?php wos27_t( 'sun_link' ); ?></a>
			<img src="<?php echo wos27_path( '/uploads/2026/02/82_Rhett-DeVane-author-photo.jpg' ); ?>" width="727" height="535" alt="Rhett DeVane">
		</div>
	</section>
	<?php wos27_welcome(); ?>
	<section class="v-two">
		<?php wos27_map(); ?>
		<div>
			<h2 class="w27-display"><?php wos27_t( 'parking_title' ); ?></h2>
			<p><?php wos27_h( 'parking_text' ); ?></p>
			<?php wos27_parking(); ?>
			<h2 class="w27-display"><?php wos27_t( 'stages_title' ); ?></h2>
			<?php wos27_stages(); ?>
			<h2 class="w27-display"><?php wos27_t( 'food_title' ); ?></h2>
			<?php wos27_food(); ?>
		</div>
	</section>
	<?php wos27_kids(); wos27_stay(); ?>
</main>
<?php
get_footer( '2027' );
