<?php
/**
 * [wos_artists year="2026"] — one year's artist grid, filters and bio pop-ups.
 * Used on pages with the "Artist Archive" template. Artists come from the "2026 Artists" (etc.) category.
 *
 * @package understrap
 */

defined( 'ABSPATH' ) || exit;

add_shortcode( 'wos_artists', 'wos27_artists_shortcode' );

function wos27_artists_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'year' => '' ), $atts, 'wos_artists' );
	$term = get_term_by( 'slug', absint( $atts['year'] ) . '-artists', 'category' );
	if ( ! $term ) {
		return current_user_can( 'edit_pages' )
			? '<p>No artist category found for the year "' . esc_html( $atts['year'] ) . '". Create a category named like "2027 Artists".</p>'
			: '';
	}

	$query = new WP_Query(
		array(
			'cat'            => $term->term_id,
			'posts_per_page' => -1,
			'meta_key'       => 'organization_title',
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
		)
	);

	// Only offer a filter button for artist types this year actually has.
	$types = '';
	foreach ( $query->posts as $artist ) {
		$types .= ' ' . get_field( 'artist_type', $artist->ID );
	}
	$buttons = '<button class="btn active" onclick="filterSelection(\'all\')"> Show all</button>';
	foreach ( array( 'Musician' => 'Musicians', 'Author' => 'Authors', 'Artist' => 'Artists' ) as $type => $label ) {
		if ( false !== strpos( $types, $type ) ) {
			$buttons .= ' <button class="btn" onclick="filterSelection(\'' . $type . '\')"> ' . $label . ' </button>';
		}
	}
	$title = get_the_title( get_queried_object_id() );

	ob_start();
	?>
	<div class="wrapper" id="page-wrapper-artists">
		<div class="container-fluid">
			<div class="row artfeeddesktop">
				<div class="col-lg-12 text-center">
					<h1 class="serif"><?php echo wp_kses_post( $title ); ?></h1>
				</div>
				<div class="col-lg-12 serif artistsort">
					<div id="myBtnContainer"><?php echo $buttons; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed strings. ?></div>
				</div>
				<?php
				while ( $query->have_posts() ) {
					$query->the_post();
					get_template_part( 'loop-templates/content-modals', get_post_format() );
				}
				?>
			</div>
			<div class="row artfeedmobile">
				<div class="col-lg-12 text-center">
					<h1 class="serif"><?php echo wp_kses_post( $title ); ?></h1>
				</div>
				<div class="col-lg-12 text-center">
					<div id="myBtnContainer serif artistsort"><?php echo $buttons; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed strings. ?></div>
				</div>
				<?php
				$query->rewind_posts();
				while ( $query->have_posts() ) {
					$query->the_post();
					get_template_part( 'loop-templates/content-modals-mobile', get_post_format() );
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
