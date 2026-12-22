<?php
/**
 * Template Name: Artist Archive
 *
 * Put [wos_artists year="2026"] in the page. A page without it (2020) shows its text as a notice.
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

get_header( '2027' );

// Printed outside the main loop, as the old year templates did, so artist bios filter the same way.
$page    = get_queried_object();
$content = post_password_required( $page ) ? get_the_password_form( $page ) : $page->post_content;

if ( has_shortcode( $content, 'wos_artists' ) ) :
	echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput
else :
	?>
	<div class="wrapper cancelartistswrap">
		<div class="container-fluid">
			<div class="row artfeeddesktop cancelartists">
				<div class="col-lg-12 text-center"><?php echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
		</div>
	</div>
<?php endif; ?>

<script>
window.addEventListener('load', function () {
	var hash = window.location.hash.substr(1);
	if (!hash) return;

	if (/iPhone|iPad|iPod|Android/i.test(navigator.userAgent)) {
		var target = document.getElementById(hash + '-mobile');
		if (!target) return;
		jQuery('html,body').animate({ scrollTop: jQuery(target).offset().top - 50 }, 'slow', 'swing');
		document.getElementById(hash + '-mobile-accordion-button').classList.add('active');
		document.getElementById(hash + '-mobile-accordion-panel').style.display = 'block';
		return;
	}

	// The pop-up only opens on a click, so click the link that matches this address.
	var links = document.getElementsByTagName('a');
	var ids = {};
	for (var i = 0; i < links.length; i++) {
		var href = links[i].href;
		var id = links[i].id;
		// Keep the id-bearing link when a URL appears more than once (desktop and mobile copies).
		if (href && (id || !(href in ids))) ids[href] = id || '';
	}
	var opener = document.getElementById(ids[window.location.href]);
	if (opener) opener.click();
});
</script>

<?php
get_footer( '2027' );
