<?php
/**
 * Template Name: Sponsors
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



<div class="wrapper">

	<div class="container">

		<div class="row">
			<div class="col-lg-12">
				<h1 class="serif">Sponsors</h1>
			</div>
		</div>

		<div class="row">

			<div class="col-lg-4 offset-lg-4 text-center">
				<h4 class="serif sp-presenting">Presenting Sponsor</h4>
				<a href="https://www.tsc.fl.edu/" target="_blank"><img style="width: 100%" src="/wp-content/themes/wos202/_img/tsc-logo.png" /></a>
			</div>
		</div>



		<div class="row sponsy text-center">



									<?php 

						// query
						$the_query = new WP_Query(array(
							'cat' 				=> '5',
							'posts_per_page'	=> -1,
							'meta_key'			=> 'order',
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

												


												get_template_part( 'loop-templates/content-sponsorslg', get_post_format() );


												?>

							<?php endwhile; ?>
							
						<?php endif; ?>

						<?php wp_reset_query();	 // Restore global post data stomped by the_post(). ?>

					</div>

					<div class="row sponsy">

						<?php 

						// query
						$the_query = new WP_Query(array(
							'cat' 				=> '6',
							'posts_per_page'	=> -1,
							'meta_key'			=> 'order',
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

												


												get_template_part( 'loop-templates/content-sponsorsmd', get_post_format() );


												?>

							<?php endwhile; ?>
							
						<?php endif; ?>

						<?php wp_reset_query();	 // Restore global post data stomped by the_post(). ?>
		</div>

				<div class="row sponsy">

						<?php 

						// query
						$the_query = new WP_Query(array(
							'cat' 				=> '7',
							'posts_per_page'	=> -1,
							'meta_key'			=> 'order',
							'orderby'			=> 'meta_value',
							'order'				=> 'ASC'
						));

						?>

								<?php //echo "<!-- debug: " .print_r($the_query,true). " -->"; ?>
											<?php if( $the_query->have_posts() ): ?>
							
							<?php while( $the_query->have_posts() ) : $the_query->the_post(); 
								
								
								?>
								<?php
												

												/*
												 * Include the Post-Format-specific template for the content.
												 * If you want to override this in a child theme, then include a file
												 * called content-___.php (where ___ is the Post Format name) and that will be used instead.
												 */

												


												get_template_part( 'loop-templates/content-sponsorssm', get_post_format() );


												?>

							<?php endwhile; ?>
							
						<?php endif; ?>

						<?php wp_reset_query();	 // Restore global post data stomped by the_post(). ?>
		</div>


	</div>
</div>











<?php get_footer( '2027' ); ?>
