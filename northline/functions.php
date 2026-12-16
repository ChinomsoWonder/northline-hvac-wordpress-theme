<?php
/**
 * Northline theme bootstrap.
 */

defined( 'ABSPATH' ) || exit;

defined( 'NL_VERSION' ) || define( 'NL_VERSION', '1.1.0' );
defined( 'NL_DIR' ) || define( 'NL_DIR', get_template_directory() );
defined( 'NL_URI' ) || define( 'NL_URI', get_template_directory_uri() );

foreach ( [ 'helpers', 'icons', 'defaults', 'fields', 'assets', 'leads', 'spam', 'tracking', 'schema', 'roles', 'demo', 'setup' ] as $nl_file ) {
	require_once NL_DIR . "/inc/$nl_file.php";
}

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'northline', NL_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );
	add_theme_support( 'responsive-embeds' );
	add_image_size( 'nl-hero', 2000, 0 );
	add_image_size( 'nl-card', 1200, 0 );
} );

// Pages with a fixed design are edited through ACF only.
add_filter( 'use_block_editor_for_post', function ( $use, $post ) {
	return nl_is_fixed_page( $post->ID ) ? false : $use;
}, 10, 2 );

add_action( 'add_meta_boxes_page', function ( $post ) {
	if ( nl_is_fixed_page( $post->ID ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
} );

// Make sure the custom template is used for the thank-you page wherever it lives.
add_filter( 'template_include', function ( $template ) {
	if ( is_page() && (int) get_queried_object_id() === nl_thanks_id() ) {
		return NL_DIR . '/page-thank-you.php';
	}
	return $template;
} );
