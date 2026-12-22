<?php
/**
 * Template Name: Book Club 2027
 *
 * Header image is the page's featured image. Text is edited in the page's fields (inc/fields-2027.php).
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

get_header( '2027' );
?>
<main id="w27-main" class="w27-main bc-page">
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="bc-banner">
			<?php
			$src = wp_get_attachment_url( get_post_thumbnail_id() );
			$alt = get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true );
			?>
			<img src="<?php echo esc_url( wp_make_link_relative( $src ) ); ?>" alt="<?php echo esc_attr( $alt ); ?>" width="1200" height="628">
		</div>
	<?php endif; ?>

	<section class="bc-intro">
		<h1 class="w27-display"><?php the_title(); ?></h1>
	</section>

	<section class="bc-key">
		<div class="bc-card bc-card--meet">
			<h2 class="w27-display"><?php wos27_t( 'meet_title' ); ?></h2>
			<ul class="bc-times">
				<?php foreach ( wos27_lines( 'meet_text' ) as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul>
			<p><?php wos27_h( 'meet_note' ); ?></p>
		</div>
		<div class="bc-card bc-card--book">
			<p class="bc-label"><?php wos27_t( 'book_label' ); ?></p>
			<h2 class="w27-display"><?php wos27_t( 'book_title' ); ?></h2>
			<p class="bc-author">by <?php wos27_t( 'book_author' ); ?></p>
			<p><?php wos27_h( 'book_text' ); ?></p>
		</div>
	</section>

	<section class="bc-about">
		<?php echo wp_kses_post( wpautop( wos27_val( 'intro' ) ) ); ?>
	</section>

	<section class="bc-places" aria-labelledby="bc-places-title">
		<h2 id="bc-places-title" class="w27-display"><?php wos27_t( 'places_title' ); ?></h2>
		<ul>
			<?php foreach ( wos27_pairs( 'places' ) as $place ) : ?>
				<li>
					<strong><?php echo esc_html( $place[0] ); ?></strong>
					<span><?php echo esc_html( $place[1] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
</main>
<?php
get_footer( '2027' );
