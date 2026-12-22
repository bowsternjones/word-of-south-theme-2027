<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

function understrap_remove_scripts() {
    wp_dequeue_style( 'understrap-styles' );
    wp_deregister_style( 'understrap-styles' );

    wp_dequeue_script( 'understrap-scripts' );
    wp_deregister_script( 'understrap-scripts' );

    // Removes the parent themes stylesheet and scripts from inc/enqueue.php
}
add_action( 'wp_enqueue_scripts', 'understrap_remove_scripts', 20 );

/*
 * Homepage 2027 (template: homepage-2027.php)
 * WOS_SHOW_TICKETS: set to false in the off-season to hide the Tickets button
 * at the right edge of the 2027 header.
 */
if ( ! defined( 'WOS_SHOW_TICKETS' ) ) {
	define( 'WOS_SHOW_TICKETS', true );
}

require get_stylesheet_directory() . '/inc/fields-2027.php';
require get_stylesheet_directory() . '/inc/artist-archive.php';

/**
 * Archive artist pages (2015-2026) share the 2027 header and footer; these are their templates.
 */
function wos27_is_artist_archive() {
	return is_page_template( array( 'page-artist-archive.php', 'page-artists15.php', 'page-artists16.php', 'page-artists17.php', 'page-artists18.php', 'page-artists19.php', 'page-artists20.php', 'page-artists21.php', 'page-artists22.php', 'page-artists23.php', 'page-artists24.php', 'page-artists25.php', 'page-artists26.php' ) );
}

function wos27_is_template() {
	return is_page_template( array( 'homepage-2027.php', 'page-visit-2027.php', 'page-member.php', 'page-members-names.php', 'page-contact-2027.php', 'page-tickets-2027.php', 'page-venue-2027.php', 'page-bookclub-2027.php' ) );
}

add_filter( 'body_class', function ( $classes ) {
	if ( wos27_is_template() || wos27_is_artist_archive() || is_page_template( array( 'page-sponsors.php', 'page-kids.php', 'page-signup-2027.php' ) ) ) {
		$classes[] = 'w27';
	}
	return $classes;
} );

/**
 * Archive artist pages (2015-2026): shared 2027 card and modal styling.
 */
function wos27_enqueue_artist_archive() {
	if ( ! wos27_is_artist_archive() && ! is_page_template( array( 'page-sponsors.php', 'page-kids.php', 'page-signup-2027.php' ) ) ) {
		return;
	}
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	wp_enqueue_style( 'wos27', $uri . '/css/home-2027.css', array(), filemtime( $dir . '/css/home-2027.css' ) );
	// The 2027 header has no jQuery; the bio popups need it and animatedModal in the head.
	wp_enqueue_script( 'jquery' );
	// WordPress core jQuery runs in no-conflict mode; the page scripts call $().
	wp_add_inline_script( 'jquery-core', 'window.$ = window.jQuery;', 'after' );
	wp_enqueue_script( 'wos27-archive-filter', $uri . '/js/archive-filter-2027.js', array(), filemtime( $dir . '/js/archive-filter-2027.js' ), true );
	wp_enqueue_script( 'wos27-animated-modal', $uri . '/js/animatedModal.js', array( 'jquery' ), filemtime( $dir . '/js/animatedModal.js' ), false );
	wp_enqueue_style( 'wos27-animate', $uri . '/css/animate.min.css', array(), filemtime( $dir . '/css/animate.min.css' ) );
	wp_enqueue_style( 'wos27-archive', $uri . '/css/artists-archive-2027.css', array( 'wos27' ), filemtime( $dir . '/css/artists-archive-2027.css' ) );
	if ( is_page_template( 'page-signup-2027.php' ) ) {
		wp_enqueue_style( 'wos27-signup', $uri . '/css/signup-2027.css', array( 'wos27' ), filemtime( $dir . '/css/signup-2027.css' ) );
	}
	if ( is_page_template( 'page-kids.php' ) ) {
		wp_enqueue_style( 'wos27-kids', $uri . '/css/kids-2027.css', array( 'wos27' ), filemtime( $dir . '/css/kids-2027.css' ) );
	}
	if ( is_page_template( 'page-sponsors.php' ) ) {
		wp_enqueue_style( 'wos27-sponsors', $uri . '/css/sponsors-2027.css', array( 'wos27' ), filemtime( $dir . '/css/sponsors-2027.css' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'wos27_enqueue_artist_archive', 20 );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! wos27_is_template() ) {
		return;
	}
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	// The 2027 homepage carries its own layout; Bootstrap from the parent build is not needed here.
	wp_dequeue_style( 'child-understrap-styles' );
	wp_dequeue_script( 'child-understrap-scripts' );
	wp_enqueue_style( 'wos27', $uri . '/css/home-2027.css', array(), filemtime( $dir . '/css/home-2027.css' ) );
	if ( is_page_template( array( 'page-member.php', 'page-members-names.php' ) ) ) {
		wp_enqueue_style( 'wos27-member', $uri . '/css/member-2027.css', array( 'wos27' ), filemtime( $dir . '/css/member-2027.css' ) );
	}
	if ( is_page_template( 'page-bookclub-2027.php' ) ) {
		wp_enqueue_style( 'wos27-bookclub', $uri . '/css/bookclub-2027.css', array( 'wos27' ), filemtime( $dir . '/css/bookclub-2027.css' ) );
	}
	if ( is_page_template( 'page-venue-2027.php' ) ) {
		wp_enqueue_style( 'wos27-venue', $uri . '/css/venue-2027.css', array( 'wos27' ), filemtime( $dir . '/css/venue-2027.css' ) );
	}
	if ( is_page_template( 'page-tickets-2027.php' ) ) {
		wp_enqueue_style( 'wos27-tickets', $uri . '/css/tickets-2027.css', array( 'wos27' ), filemtime( $dir . '/css/tickets-2027.css' ) );
	}
	if ( is_page_template( 'page-contact-2027.php' ) ) {
		wp_enqueue_style( 'wos27-contact', $uri . '/css/contact-2027.css', array( 'wos27' ), filemtime( $dir . '/css/contact-2027.css' ) );
	}
	if ( is_page_template( 'page-visit-2027.php' ) ) {
		wp_enqueue_style( 'wos27-visit', $uri . '/css/visit-2027.css', array( 'wos27' ), filemtime( $dir . '/css/visit-2027.css' ) );
	}
	wp_enqueue_script( 'wos27', $uri . '/js/home-2027.js', array(), filemtime( $dir . '/js/home-2027.js' ), true );
}, 30 );

add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles' );
function theme_enqueue_styles() {

	// Get the theme data
	$the_theme = wp_get_theme();
    wp_enqueue_style( 'child-understrap-styles', get_stylesheet_directory_uri() . '/css/child-theme.min.css', array(), $the_theme->get( 'Version' ) );
    wp_enqueue_script( 'jquery');
    wp_enqueue_script( 'child-understrap-scripts', get_stylesheet_directory_uri() . '/js/child-theme.min.js', array(), $the_theme->get( 'Version' ), true );
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}

function add_child_theme_textdomain() {
    load_child_theme_textdomain( 'understrap-child', get_stylesheet_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'add_child_theme_textdomain' );


 //Brian Ringo requested this be added jul 6 2022:
 add_filter('kses_allowed_protocols', function($protocols) {
    $protocols[] = 'ionic';
    return $protocols;
});


add_filter('kses_allowed_protocols', function($protocols) {
    $protocols[] = 'capacitor';
    return $protocols;
});


//[single_artist_desktop artist_id=5521]
function single_artist_desktop($atts = array()) {
    $atts = array_change_key_case( (array) $atts, CASE_LOWER );

    if(array_key_exists('artist_id',$atts)){
        global $post;
        $post = $atts['artist_id'];

        setup_postdata($post);
        get_template_part( 'loop-templates/content-modals', get_post_format() );

        wp_reset_postdata();
        wp_reset_query();
    }else{
        echo "<!-- debug: error, post id not set-->";
    }
}
add_shortcode('single_artist_desktop','single_artist_desktop');

//[single_artist_mobile artist_id=5521]
function single_artist_mobile($atts = array()) {
    $atts = array_change_key_case( (array) $atts, CASE_LOWER );

    if(array_key_exists('artist_id',$atts)){
        global $post;
        $post = $atts['artist_id'];

        setup_postdata($post);
        get_template_part( 'loop-templates/content-modals-mobile', get_post_format() );

        wp_reset_postdata();
        wp_reset_query();
    }else{
        echo "<!-- debug: error, post id not set-->";
    }
}
add_shortcode('single_artist_mobile','single_artist_mobile');
/*
 * Image srcset URLs saved with an absolute http:// host break on https pages (mixed content).
 * Make them relative so each image loads from the same origin as the page.
 */
add_filter( 'wp_calculate_image_srcset', function ( $sources ) {
	foreach ( (array) $sources as $w => $source ) {
		if ( ! empty( $source['url'] ) ) {
			$sources[ $w ]['url'] = preg_replace( '#^https?://[^/]+#i', '', $source['url'] );
		}
	}
	return $sources;
}, 20 );
