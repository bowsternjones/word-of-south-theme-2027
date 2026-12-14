<?php
/**
 * Template Name: Contact 2027
 *
 * Text is edited in the page's fields (inc/fields-2027.php).
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

get_header( '2027' );
?>
<main id="w27-main" class="w27-main c-page">
	<section class="c-intro">
		<h1 class="w27-display"><?php wos27_t( 'title' ); ?></h1>
	</section>

	<section class="c-ask" aria-labelledby="c-ask-title">
		<h2 id="c-ask-title" class="w27-display"><?php wos27_t( 'ask_title' ); ?></h2>
		<div class="c-ask__text"><?php wos27_h( 'ask_text' ); ?></div>
	</section>

	<section class="c-list" aria-labelledby="c-list-title">
		<h2 id="c-list-title" class="w27-display c-list__title"><?php wos27_t( 'list_title' ); ?></h2>
		<dl class="c-rows">
			<?php for ( $n = 1; $n <= 5; $n++ ) :
				$email = sanitize_email( (string) wos27_val( "r{$n}_email" ) );
				?>
				<div class="c-row">
					<dt><?php echo esc_html( wos27_val( "r{$n}_label" ) ); ?></dt>
					<dd>
						<?php $note = (string) wos27_val( "r{$n}_note" ); if ( '' !== $note ) : ?><span class="c-row__note"><?php echo esc_html( $note ); ?></span><?php endif; ?>
						<span class="c-row__who"><?php echo esc_html( wos27_val( "r{$n}_who" ) ); ?></span>
						<?php if ( $email ) : ?>
							<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
						<?php endif; ?>
					</dd>
				</div>
			<?php endfor; ?>
		</dl>
	</section>

	<section class="c-venue">
		<p><?php echo esc_html( wos27_val( 'venue_lead' ) ); ?> <a href="<?php wos27_url( 'venue_url' ); ?>"><?php echo esc_html( wos27_val( 'venue_link' ) ); ?></a></p>
	</section>
</main>
<?php
get_footer( '2027' );
