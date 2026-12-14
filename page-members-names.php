<?php
/**
 * Template Name: Sustaining Members 2027
 *
 * Names come from the Sustaining Members page, so keep editing them there.
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

get_header( '2027' );
$source = get_page_by_path( 'sustaining-members' );
?>
<main id="w27-main" class="w27-main n-page">
	<section class="n-head"><h1 class="w27-display"><?php echo esc_html( get_the_title( $source ) ); ?></h1></section>
	<div class="n-names">
		<?php
		if ( post_password_required( $source ) ) {
			echo get_the_password_form( $source );
		} else {
			echo apply_filters( 'the_content', $source->post_content );
		}
		?>
	</div>
	<section class="n-join"><a class="w27-btn w27-btn--mag" href="/membership/">Become a member</a></section>
</main>
<?php
get_footer( '2027' );
