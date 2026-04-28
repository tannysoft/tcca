<?php
/**
 * TCCA — Full-Site Editing theme bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'TCCA_THEME_VERSION', '1.5.1' );
define( 'TCCA_THEME_DIR',     get_stylesheet_directory() );
define( 'TCCA_THEME_URI',     get_stylesheet_directory_uri() );

add_action( 'after_setup_theme', static function () {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', [ 'caption', 'comment-form', 'comment-list', 'gallery', 'search-form', 'script', 'style', 'navigation-widgets' ] );
	add_theme_support( 'align-wide' );

	// The shared design stylesheet is also loaded inside the block editor so
	// patterns look identical when authoring.
	add_editor_style( 'assets/css/theme.css' );
} );

// Favicon — match the Next.js reference (multi-size ICO + SVG).
add_action( 'wp_head', static function () {
	$ico = TCCA_THEME_URI . '/assets/img/favicon.ico?v=' . TCCA_THEME_VERSION;
	$svg = TCCA_THEME_URI . '/assets/img/logo-no-text.svg?v=' . TCCA_THEME_VERSION;
	echo '<link rel="icon" href="' . esc_url( $ico ) . '" sizes="any" type="image/x-icon">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $svg ) . '" type="image/svg+xml">' . "\n";
}, 5 );

add_action( 'wp_enqueue_scripts', static function () {
	wp_enqueue_style(
		'tcca-google-fonts',
		'https://fonts.googleapis.com/css2?family=Google+Sans+Text:wght@400;500;700&family=Google+Sans:wght@400;500;700&display=swap',
		[],
		null
	);
	wp_enqueue_style(
		'tcca-theme',
		TCCA_THEME_URI . '/assets/css/theme.css',
		[],
		TCCA_THEME_VERSION
	);
	wp_enqueue_script(
		'tcca-header',
		TCCA_THEME_URI . '/assets/js/header.js',
		[],
		TCCA_THEME_VERSION,
		true
	);
} );

require_once TCCA_THEME_DIR . '/inc/patterns.php';
require_once TCCA_THEME_DIR . '/inc/seed.php';
require_once TCCA_THEME_DIR . '/inc/article.php';
require_once TCCA_THEME_DIR . '/inc/blocks.php';
