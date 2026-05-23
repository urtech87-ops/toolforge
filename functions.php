<?php
/**
 * ToolForge theme functions
 *
 * @package ToolForge
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'TOOLFORGE_VERSION', '1.0.0' );
define( 'TOOLFORGE_DIR', get_template_directory() );
define( 'TOOLFORGE_URI', get_template_directory_uri() );

/* -----------------------------------------------------------
 * Theme support
 * --------------------------------------------------------- */
function toolforge_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'toolforge' ),
		'footer'  => __( 'Footer Menu', 'toolforge' ),
	) );
}
add_action( 'after_setup_theme', 'toolforge_setup' );

/* -----------------------------------------------------------
 * Assets
 * --------------------------------------------------------- */
function toolforge_assets() {
	// Fonts (swap for self-hosted in production for best performance).
	wp_enqueue_style(
		'toolforge-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'toolforge-style', get_stylesheet_uri(), array(), TOOLFORGE_VERSION );

	// Global theme JS (theme toggle, nav, search).
	wp_enqueue_script( 'toolforge-main', TOOLFORGE_URI . '/assets/js/main.js', array(), TOOLFORGE_VERSION, true );

	// Load a tool's own script only on its page (keeps pages light).
	if ( is_singular( 'tool' ) ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$rel  = '/tools/' . $slug . '.js';
		if ( file_exists( TOOLFORGE_DIR . $rel ) ) {
			wp_enqueue_script( 'toolforge-tool-' . $slug, TOOLFORGE_URI . $rel, array(), TOOLFORGE_VERSION, true );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'toolforge_assets' );

/* -----------------------------------------------------------
 * Includes
 * --------------------------------------------------------- */
require_once TOOLFORGE_DIR . '/inc/post-types.php';
require_once TOOLFORGE_DIR . '/inc/acf-fields.php';
require_once TOOLFORGE_DIR . '/inc/blocks.php';
require_once TOOLFORGE_DIR . '/inc/seo.php';
require_once TOOLFORGE_DIR . '/inc/ads.php';
require_once TOOLFORGE_DIR . '/inc/demo-content.php';

/* -----------------------------------------------------------
 * Helper: render the tool widget for a given tool slug.
 * Looks for a PHP partial first, falls back to a generic shell.
 * --------------------------------------------------------- */
function toolforge_render_tool_widget( $slug ) {
	$partial = TOOLFORGE_DIR . '/tools/' . $slug . '.php';
	if ( file_exists( $partial ) ) {
		include $partial;
	} else {
		echo '<div class="tf-tool-widget"><p>' . esc_html__( 'This tool is being set up. Check back soon.', 'toolforge' ) . '</p></div>';
	}
}

/* -----------------------------------------------------------
 * Helper: safe ACF getter (works even if ACF is inactive).
 * --------------------------------------------------------- */
function toolforge_field( $name, $id = false, $default = '' ) {
	if ( function_exists( 'get_field' ) ) {
		$val = get_field( $name, $id );
		return ( null !== $val && '' !== $val ) ? $val : $default;
	}
	return $default;
}
