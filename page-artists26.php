<?php
/**
 * Template Name: Artists 2026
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


///////////////////////////////////////////////
////Set the category ID for the current year:
	$year_id = '19';
///////////////////////////////////////////////

$container = get_theme_mod( 'understrap_container_type' );


?>

<div class="wrapper" id="page-wrapper-artists">

	<div class="container-fluid">

		<div class="row artfeeddesktop">

	<div class="col-lg-12 text-center">
				<h1 class="serif"><?php the_title(); ?></h1>
			</div>

			<div class="col-lg-12 serif artistsort">
					<div id="myBtnContainer">
				  <button class="btn active" onclick="filterSelection('all')"> Show all</button>
				  <button class="btn" onclick="filterSelection('Musician')"> Musicians </button>
				  <button class="btn" onclick="filterSelection('Author')"> Authors </button>
				  <!-- <button class="btn" onclick="filterSelection('Artist')"> Artists </button> -->
				  

				</div>

			</div>	


			<?php 

// query
$the_query = new WP_Query(array(
	'cat' 				=> $year_id,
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

</div>

<div class="row artfeedmobile">

	<div class="col-lg-12 text-center">
				<h1 class="serif"><?php the_title(); ?></h1>
			</div>

			<div class="col-lg-12 text-center">
					<div id="myBtnContainer serif artistsort">
				  <button class="btn active" onclick="filterSelection('all')"> Show all</button>
				  <button class="btn" onclick="filterSelection('Musician')"> Musicians </button>
				  <button class="btn" onclick="filterSelection('Author')"> Authors </button>
				  <button class="btn" onclick="filterSelection('Artist')"> Artists </button>
				  

				</div>

			</div>
			<?php 

// query
$the_query = new WP_Query(array(
	'cat' 				=> $year_id,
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

						


						get_template_part( 'loop-templates/content-modals-mobile', get_post_format() );


						?>

	<?php endwhile; ?>
	
<?php endif; ?>

<?php wp_reset_query();	 // Restore global post data stomped by the_post(). ?>

</div>











		

	</div><!-- #content -->

</div><!-- #page-wrapper -->


<script>
window.addEventListener("load", (event) => {






	const isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
	if (isMobile) {
		//const elements = document.getElementsByClassName("desktop-links");
		//while(elements.length > 0){
		//	elements[0].parentNode.removeChild(elements[0]);
		//}
		if(window.location.hash.substr(1).length>0){
			console.log('mobile link -- ' + window.location.hash.substr(1) + "-mobile");

			var element_to_scroll_to = document.getElementById( window.location.hash.substr(1) + "-mobile");

			//document.getElementById( window.location.hash.substr(1) + "-mobile" ).scrollIntoView();

		//	console.log(element_to_scroll_to);

			//element_to_scroll_to.scrollIntoView();

			//$(window).scrollTop($("#" + window.location.hash.substr(1) + "-mobile" ).position().top);

			$('html,body').animate({ scrollTop: $( "#" + window.location.hash.substr(1) + "-mobile" ).offset().top -50}, 'slow', 'swing');
			
			document.getElementById(window.location.hash.substr(1) + "-mobile-accordion-button").classList.add("active");
			document.getElementById(window.location.hash.substr(1) + "-mobile-accordion-panel").style.display = 'block';

		}else{
			console.log('mobile no link');
		}
		
	}else{

		//if there's a hashtag link int he url, we'll exectue the code below
		if(window.location.hash.substr(1).length>0){
			
			//the modal will only open on a click event, so we're gonna find all the links in the page, and the id of the tag that has the link
			//then we can click the id and make the modal open

			// get all the link elements on the page
			const links = document.getElementsByTagName('a');

			// create an empty object to hold the key-value pairs
			const result = {};

			// iterate over the link elements and add them to the object
			for (let i = 0; i < links.length; i++) {
				const href = links[i].href;
				const id = links[i].id;
				if (href && (id || !(href in result))) {
					// keep the id-bearing link when a URL appears more than once (desktop and mobile copies)
					result[href] = id || '';
				}
			}

			//console.log ( window.location.href );
			//console.log ( result );
			//console.log ( result[window.location.href] );
		
			document.getElementById( result[window.location.href] ).click();
		}
		console.log('desktop');
	}




});
</script>




<?php get_footer( '2027' ); ?>
