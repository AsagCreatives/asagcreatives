<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'asag-fonts', 'https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;600;700;900&family=Outfit:wght@300;400;500;600&display=swap', array(), null );
	$css = get_theme_file_path( 'assets/css/site.css' );
	wp_enqueue_style( 'asag-site', get_theme_file_uri( 'assets/css/site.css' ), array(), filemtime( $css ) );
	// Scripts load in this exact order, each as its own file so one failure cannot stop the rest.
	$prev = array();
	foreach ( array( 'parts/01-misc.js', 'parts/02-misc.js', 'parts/03-misc.js', 'parts/04-misc.js', 'parts/05-misc.js', 'parts/06-core.js', 'parts/07-interactions.js', 'parts/08-services.js', 'parts/09-footer-progress.js', 'parts/10-hero-and-intro.js', 'parts/11-nav-adapt.js', 'parts/12-touch.js', 'parts/13-intro-failsafe.js' ) as $i => $rel ) {
		$handle = 'asag-js-' . $i;
		wp_enqueue_script( $handle, get_theme_file_uri( 'assets/js/' . $rel ), $prev, filemtime( get_theme_file_path( 'assets/js/' . $rel ) ), true );
		$prev = array( $handle );
	}
	// The site brings its own styling; skip block-editor front-end CSS.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'global-styles' );
}, 20 );

// Keep optimisation plugins from delaying, merging or moving the site scripts.
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( 0 === strpos( $handle, 'asag-js-' ) ) {
		$tag = str_replace( '<script ', '<script data-cfasync="false" data-no-optimize="1" data-no-defer="1" data-no-minify="1" data-pagespeed-no-defer ', $tag );
	}
	return $tag;
}, 10, 2 );

// The stylesheet targets its own body classes; drop WordPress's.
add_filter( 'body_class', function () {
	return array( 'asag-site' );
} );

add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
	}
	return $urls;
}, 10, 2 );

// Default description, unless an SEO plugin provides one.
add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) { return; }
	echo '<meta name="description" content="ASAG Creatives is a London studio for brand identity, web development, SEO and paid marketing.">' . "\n";
}, 1 );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
