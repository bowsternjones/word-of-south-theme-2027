<?php
/**
 * Template Name: Artists Modal
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * @package understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header( '2027' );

$container = get_theme_mod( 'understrap_container_type' );

?>

<div class="wrapper" id="page-wrapper">

	<div class="container-fluid">

		<div class="row">

			<?php 

// query
$the_query = new WP_Query(array(
	'cat' 				=> '4',
	'posts_per_page'	=> -1,
	'meta_key'			=> 'organization_title',
	'orderby'			=> 'meta_value',
	'order'				=> 'ASC'
));

?>

			
					<?php if( $the_query->have_posts() ): ?>
	
	<?php while( $the_query->have_posts() ) : $the_query->the_post(); 
		
		
		?>
		<?php
						

						/*
						 * Include the Post-Format-specific template for the content.
						 * If you want to override this in a child theme, then include a file
						 * called content-___.php (where ___ is the Post Format name) and that will be used instead.
						 */

						


						get_template_part( 'loop-templates/content-modals', get_post_format() );


						?>

	<?php endwhile; ?>
	
<?php endif; ?>

<?php wp_reset_query();	 // Restore global post data stomped by the_post(). ?>





		</div><!-- .row -->

	</div><!-- #content -->

</div><!-- #page-wrapper -->







<?php get_footer( '2027' ); ?>
