<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'asag-fonts', 'https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;600;700;900&family=Outfit:wght@300;400;500;600&display=swap', array(), null );
	$css = get_theme_file_path( 'assets/css/site.css' );
	$js  = get_theme_file_path( 'assets/js/site.js' );
	wp_enqueue_style( 'asag-site', get_theme_file_uri( 'assets/css/site.css' ), array(), filemtime( $css ) );
	wp_enqueue_script( 'asag-site', get_theme_file_uri( 'assets/js/site.js' ), array(), filemtime( $js ), true );
	// The site brings its own styling; skip block-editor front-end CSS.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'global-styles' );
}, 20 );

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

// Not needed for this theme.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
