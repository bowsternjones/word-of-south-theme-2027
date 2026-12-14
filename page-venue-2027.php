<?php
/**
 * Template Name: Venue 2027
 *
 * Text is edited in the page's fields (inc/fields-2027.php).
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

get_header( '2027' );
?>
<main id="w27-main" class="w27-main v-page">
	<section class="v-top">
		<h1 class="w27-display"><?php wos27_t( 'title' ); ?></h1>
		<div class="v-top__text"><?php wos27_h( 'lead' ); ?></div>
	</section>

	<section class="v-faq" aria-labelledby="v-faq-title">
		<h2 id="v-faq-title" class="w27-display"><?php wos27_t( 'faq_title' ); ?></h2>
		<dl class="v-qa">
			<?php for ( $n = 1; $n <= 13; $n++ ) :
				$q = (string) wos27_val( "q{$n}" );
				if ( '' === trim( $q ) ) {
					continue;
				}
				?>
				<div class="v-qa__item">
					<dt><?php echo esc_html( $q ); ?></dt>
					<dd><?php echo wp_kses_post( wos27_val( "a{$n}" ) ); ?></dd>
				</div>
			<?php endfor; ?>
		</dl>
	</section>
</main>
<?php
get_footer( '2027' );
