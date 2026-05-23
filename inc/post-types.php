<?php
/**
 * Custom post type "tool" + "tool_category" taxonomy.
 * This is the data backbone — every tool is one post, grouped by category.
 *
 * @package ToolForge
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

function toolforge_register_tool_cpt() {
	$labels = array(
		'name'               => __( 'Tools', 'toolforge' ),
		'singular_name'      => __( 'Tool', 'toolforge' ),
		'add_new'            => __( 'Add New Tool', 'toolforge' ),
		'add_new_item'       => __( 'Add New Tool', 'toolforge' ),
		'edit_item'          => __( 'Edit Tool', 'toolforge' ),
		'new_item'           => __( 'New Tool', 'toolforge' ),
		'view_item'          => __( 'View Tool', 'toolforge' ),
		'search_items'       => __( 'Search Tools', 'toolforge' ),
		'not_found'          => __( 'No tools found', 'toolforge' ),
		'menu_name'          => __( 'Tools', 'toolforge' ),
	);

	register_post_type( 'tool', array(
		'labels'             => $labels,
		'public'             => true,
		'has_archive'        => false, // homepage acts as the archive
		'menu_icon'          => 'dashicons-admin-tools',
		'menu_position'      => 5,
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
		'rewrite'            => array( 'slug' => '', 'with_front' => false ), // /tool-name/ at root, like the reference site
		'show_in_rest'       => true,
	) );
}
add_action( 'init', 'toolforge_register_tool_cpt' );

function toolforge_register_tool_taxonomy() {
	$labels = array(
		'name'              => __( 'Tool Categories', 'toolforge' ),
		'singular_name'     => __( 'Tool Category', 'toolforge' ),
		'search_items'      => __( 'Search Categories', 'toolforge' ),
		'all_items'         => __( 'All Categories', 'toolforge' ),
		'edit_item'         => __( 'Edit Category', 'toolforge' ),
		'add_new_item'      => __( 'Add New Category', 'toolforge' ),
		'menu_name'         => __( 'Categories', 'toolforge' ),
	);

	register_taxonomy( 'tool_category', array( 'tool' ), array(
		'labels'            => $labels,
		'hierarchical'      => true,
		'public'            => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'category', 'with_front' => false ),
	) );
}
add_action( 'init', 'toolforge_register_tool_taxonomy' );

/* Flush rewrite rules on theme activation so pretty URLs work immediately. */
function toolforge_rewrite_flush() {
	toolforge_register_tool_cpt();
	toolforge_register_tool_taxonomy();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'toolforge_rewrite_flush' );
