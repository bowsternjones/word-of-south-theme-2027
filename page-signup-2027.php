<?php
/**
 * Template Name: Sign Up 2027
 *
 * Sign-up for updates page in the 2027 look. The Ninja Form is the page content.
 *
 * @package understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header( '2027' );
?>

<main id="w27-main" class="w27-main signup-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<div class="signup-wrap">
			<h1 class="signup-title w27-display"><?php the_title(); ?></h1>
			<div class="signup-body">
				<?php the_content(); ?>
			</div>
		</div>
	<?php endwhile; ?>
</main>

<?php get_footer( '2027' ); ?>
