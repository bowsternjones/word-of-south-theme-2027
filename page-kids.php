<?php
/**
 * Template Name: Kids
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

	<div class="container">

		<div class="row">

			<!-- Do the left sidebar check -->
			<?php get_template_part( 'global-templates/left-sidebar-check' ); ?>

			<main class="site-main" id="main">

				<?php while ( have_posts() ) : the_post(); ?>

					<?php get_template_part( 'loop-templates/content', 'page' ); ?>

					<?php
					// If comments are open or we have at least one comment, load up the comment template.
					if ( comments_open() || get_comments_number() ) :
						comments_template();
					endif;
					?>

				<?php endwhile; // end of the loop. ?>

			</main><!-- #main -->

			<!-- Do the right sidebar check -->
			

		</div><!-- .row -->

	</div><!-- #content -->

</div><!-- #page-wrapper -->

<?php /*

 <div class="wrapper kidsgreywrap">
	<div class="container">

		<div class="row">
			<div class="col-sm-12">
				<p>Every child who attends Literacy Lane on Saturday, April 27, from 12 - 4 PM will receive a free book, thanks to our festival partners.</p>
			</div>
			<!-- <div class="col-sm-4">
				<img style="width: 100%;" src="https://wordofsouthfestival.com/wp-content/uploads/2023/03/leon-county-schools-logo.png" alt="Leon County Schools" />
			</div> -->

		</div>



	</div>

</div>

 <div class="wrapper">
	<div class="container">

		<div class="row">
			
			<div class="col-sm-4 offset-md-1">
				<img style="width: 100%;" src="https://wordofsouthfestival.com/wp-content/uploads/2021/03/YAT-Logo-1-003.jpg" alt="Young Actors Theatre" />
			</div>

			<div class="col-sm-6">
				<p>Young Actors Theatre has been celebrating words and music through their youth theatre program since 1975. In 2022, YAT will take the stage at Word of South with scenes from shows in the current season, which includes an adaptation of the classic Little Women and the heartwarming story of Frozen Jr.</p>
			</div>

			<div class="col-lg-12">
				<hr>
			</div>

		</div>



	</div>

</div> 

*/ ?>



<div class="wrapper kidssponsors">
	<div class="container">

		<div class="row">
			<div class="col-lg-12 text-center">
				<h2 class="serif">Literacy Lane Sponsors:</h2>
				<!-- <img style="width: 400px;" src="https://wordofsouthfestival.com/wp-content/uploads/2020/01/walmart.png" alt="walmart"> -->
			</div>

			
<div class="col-sm col-md-2 offset-md-2 offset-lg-3 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2025/03/ll-fhc.png" alt="" /></div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2026/04/ll-jacarlene.png" alt="" /></div>

<p style="font-size: 80%; text-align: center;"><em>Funding for this program was provided through a grant from Florida Humanities with funds from the Jacarlene Foundation. Any views, findings, conclusions or recommendations expressed in this program do not necessarily represent those of Florida Humanities or the Jacarlene Foundation.</em></p>			
			
			<div class="col-lg-12 text-center">
				<h2 class="serif">Community Partner Organizations:</h2>
				<!-- <img style="width: 400px;" src="https://wordofsouthfestival.com/wp-content/uploads/2020/01/walmart.png" alt="walmart"> -->
			</div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2025/03/ll-finacious.png" alt="" /></div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2025/03/ll-fcrr.png" alt="" /></div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2025/03/ll-tcc.png" alt="" /></div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2026/04/ll-lcs-el.png" alt="" /></div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2026/04/ll-fnd.png" alt="" /></div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2025/03/ll-wfsu.png" alt="" /></div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2025/03/ll-lcta.png" alt="" /></div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2025/03/ll-lcs.png" alt="" /></div>

<?php /*

<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2025/03/ll-csg.png" alt="" /></div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2025/03/ll-demp.png" alt="" /></div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2025/03/ll-popin.png" alt="" /></div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2025/03/ll-chs.png" alt="" /></div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2025/03/ll-fsu.png" alt="" /></div>
<div class="col-sm col-md-2 col-lg-3">
				<img src="https://wordofsouthfestival.com/wp-content/uploads/2025/03/ll-fyc.png" alt="" /></div>
*/ ?>
			
			
		</div>
	</div>
</div>

</div>



<?php get_footer( '2027' ); ?>
