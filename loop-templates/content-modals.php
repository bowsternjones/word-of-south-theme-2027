<?php
/**
 * Post rendering content according to caller of get_template_part.
 *
 * @package understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>



<?php

$jetpack_url = get_the_post_thumbnail_url(get_the_ID(),'large');
//$jetpack_url = str_ireplace("https://","",$jetpack_url);
//$jetpack_url = "https://i".rand(0,3).".wp.com/" . $jetpack_url . "?w=700&ssl=1";

?>

<div class="col-md-3 <?php the_field('artist_type'); ?> column artists_thumb text-center serif" style="background-position: center; background-image: url('<?php echo $jetpack_url; ?>'); background-size: cover;">

	<div class="blacklayer">


		<div class="articon">
			<?php

				$artisttype = get_field('artist_type'); 

					if ($artisttype == 'Musician') {
                        echo '<img src="/wp-content/themes/wos202/_img/musicnote.svg" alt="musical note" />';
                    }

                    elseif ($artisttype == 'Author') {
                        echo '<img src="/wp-content/themes/wos202/_img/book.svg" alt="book" />';
                    }

                    elseif ($artisttype == 'Musician Author') {
                        echo '<img src="/wp-content/themes/wos202/_img/both.svg" alt="musical note and book" />';
                    }

                    elseif ($artisttype == 'Artist') {
                        echo '<img src="/wp-content/themes/wos202/_img/paintbrush.png" alt="artist" />';
                    }

				

					else {
						echo '<!-- oops -->';
					}
				?>

		</div>

		<div class="artistspink">
			&nbsp;
		</div>

		<a id="<?php the_field('organization_title');?>" name="<?php the_field('modal_name'); ?>" href="#<?php the_field('modal_name'); ?>" class="desktop-links">
			<?php
			$w27_type  = strtolower( trim( (string) get_field( 'artist_type' ) ) );
			$w27_tags  = array(
				'musician'        => array( 'Musician', 'music' ),
				'author'          => array( 'Author', 'words' ),
				'musician author' => array( 'Author &amp; Musician', 'both' ),
				'artist'          => array( 'Art', 'art' ),
			);
			if ( isset( $w27_tags[ $w27_type ] ) ) :
			?>
			<span class="w27-tag w27-tag--<?php echo esc_attr( $w27_tags[ $w27_type ][1] ); ?>"><?php echo wp_kses_post( $w27_tags[ $w27_type ][0] ); ?></span>
			<?php endif; ?>
			<h2><?php the_title(); ?></h2></a>

			


<?php /*

<!-- Wrap all page content in a page container (optional, but recommended for screen readers and iOS*) -->
  

  <!-- Include jQuery -->

*/ ?>
	</div>
	<?php /* <!-- <?php the_content(); ?> --> */ ?>
</div>

<div class="modalpoppy" id="<?php the_field('modal_name'); ?>">
        <?php /* <!--THIS IS IMPORTANT! to close the modal, the class name has to match the name given on the ID  class="close-animatedModal" --> */ ?>
       
            
        <div class="modal-content">

        	

        	 <div id="closebtn" class="close-<?php the_field('modal_name'); ?>"> 
            	<a class="sans" href="#<?php the_field('modal_name'); ?>">X</a>
       		 </div>

       		 <div class="modal-scroll">
       		 <div class="articonmodal">	<?php

				$artisttype = get_field('artist_type'); 
					if ($artisttype == 'Musician') {
						echo '<img src="/wp-content/themes/wos202/_img/musicnote.svg" alt="musical note" />';
					}

					elseif ($artisttype == 'Author') {
						echo '<img src="/wp-content/themes/wos202/_img/book.svg" alt="book" />';
					}

					elseif ($artisttype == 'Musician Author') {
						echo '<img src="/wp-content/themes/wos202/_img/both.svg" alt="musical note and book" />';
					}
                     elseif ($artisttype == 'Artist') {
                        echo '<img src="/wp-content/themes/wos202/_img/paintbrush.png" alt="artist" />';
                    }
				

					else {
						echo '<!-- oops -->';
					}
				?>
			</div>

        		 <div class="artist_left"> 

        		 		<img src="<?php echo get_the_post_thumbnail_url(get_the_ID(),'large'); ?>" alt="artist image" />
        		 </div>
                 <div class="serif artist_right"> 
                 	<?php
                 	$w27_type  = strtolower( trim( (string) get_field( 'artist_type' ) ) );
                 	$w27_tags  = array(
                 		'musician'        => array( 'Musician', 'music' ),
                 		'author'          => array( 'Author', 'words' ),
                 		'musician author' => array( 'Author &amp; Musician', 'both' ),
                 		'artist'          => array( 'Art', 'art' ),
                 	);
                 	if ( isset( $w27_tags[ $w27_type ] ) ) :
                 	?>
                 	<span class="w27-tag w27-tag--<?php echo esc_attr( $w27_tags[ $w27_type ][1] ); ?>"><?php echo wp_kses_post( $w27_tags[ $w27_type ][0] ); ?></span>
                 	<?php endif; ?>
                 	<h2 class="pink"><?php the_title(); ?></h2>
                 	<?php the_content() ?>

                 </div>

                 <div class="artistsocial text-center">

                 	<?php if( get_field('website') ): ?>
                 		<div class="artsocialbtn sans">
                 			<a href="<?php the_field('website');?>" target="_blank"><img src="/wp-content/themes/wos202/_img/website.png" alt="website icon" />Website</a>
                 		</div>
                 	<?php endif; ?>

                 	<?php if( get_field('facebook') ): ?>
                 		<div class="artsocialbtn sans">
                 			<a href="<?php the_field('facebook');?>" target="_blank"><img src="/wp-content/themes/wos202/_img/fb.png" alt="facebook icon" />Facebook</a>
                 		</div>
                 	<?php endif; ?>

                 	<?php if( get_field('instagram') ): ?>
                 		<div class="artsocialbtn sans">
                 			<a href="<?php the_field('instagram');?>" target="_blank"><img src="/wp-content/themes/wos202/_img/insta.png" alt="instagram icon" />Instagram</a>
                 		</div>
                 	<?php endif; ?>

                 	<?php if( get_field('youtube') ): ?>
                 		<div class="artsocialbtn sans">
                 			<a href="<?php the_field('youtube');?>" target="_blank"><img src="/wp-content/themes/wos202/_img/yt.png" alt="youtube icon" />Youtube</a>
                 		</div>
                 	<?php endif; ?>

                 	<?php if( get_field('spotify') ): ?>
                 		<div class="artsocialbtn sans">
                 			<a href="<?php the_field('spotify');?>" target="_blank"><img src="/wp-content/themes/wos202/_img/spotify.png" alt="spotify icon" />Spotify</a>
                 		</div>
                 	<?php endif; ?>

                 	<?php if( get_field('twitter') ): ?>
                 		<div class="artsocialbtn sans">
                 			<a href="<?php the_field('twitter');?>" target="_blank"><img src="/wp-content/themes/wos202/_img/tw.png" alt="twitter icon" />Twitter</a>
                 		</div>
                 	<?php endif; ?>
                 		
                 </div>
        </div>
        <div class="modalfoot" aria-hidden="true"></div>
        </div>
    </div>





 <script>
  $("#<?php the_field('organization_title');?>").animatedModal();

  

 
</script>
