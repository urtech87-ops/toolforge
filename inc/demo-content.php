<?php
/**
 * One-time demo seeding so the site is alive immediately after activation.
 * Creates tool categories and the three working sample tools.
 *
 * @package ToolForge
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_switch_theme', 'toolforge_seed_demo_content' );
function toolforge_seed_demo_content() {

	if ( get_option( 'toolforge_demo_seeded' ) ) { return; }

	// Make sure CPT + taxonomy exist this request.
	toolforge_register_tool_cpt();
	toolforge_register_tool_taxonomy();

	// 1) Categories.
	$categories = array(
		'text-tools'  => array( 'Text Tools', 'A complete set of text utilities — count words, change case, reverse and transform text instantly.' ),
		'image-tools' => array( 'Image Tools', 'Compress, convert and resize images right in your browser.' ),
		'seo-tools'   => array( 'SEO Tools', 'Practical tools for everyday on-page SEO checks.' ),
	);
	$cat_ids = array();
	foreach ( $categories as $slug => $data ) {
		$term = term_exists( $slug, 'tool_category' );
		if ( ! $term ) {
			$term = wp_insert_term( $data[0], 'tool_category', array( 'slug' => $slug, 'description' => $data[1] ) );
		}
		if ( ! is_wp_error( $term ) ) {
			$cat_ids[ $slug ] = is_array( $term ) ? $term['term_id'] : $term;
		}
	}

	// 2) Sample tools (slug must match files in /tools/).
	$tools = array(
		array(
			'slug' => 'word-counter', 'title' => 'Word Counter', 'cat' => 'text-tools', 'icon' => '🔢',
			'tagline' => 'Count words, characters, sentences and reading time as you type.',
			'excerpt' => 'Free online word counter. Instantly count words, characters, sentences, paragraphs and estimated reading time. No sign-up required.',
		),
		array(
			'slug' => 'case-converter', 'title' => 'Case Converter', 'cat' => 'text-tools', 'icon' => '🔠',
			'tagline' => 'Convert text to UPPERCASE, lowercase, Title Case and more.',
			'excerpt' => 'Free case converter tool. Change text between uppercase, lowercase, title case, sentence case and alternating case with one click.',
		),
		array(
			'slug' => 'text-reverser', 'title' => 'Text Reverser', 'cat' => 'text-tools', 'icon' => '🔄',
			'tagline' => 'Reverse characters, word order or lines of any text.',
			'excerpt' => 'Free text reverser. Flip characters, reverse the order of words, or reverse lines of text instantly in your browser.',
		),
	);

	foreach ( $tools as $t ) {
		if ( get_page_by_path( $t['slug'], OBJECT, 'tool' ) ) { continue; }

		$post_id = wp_insert_post( array(
			'post_type'    => 'tool',
			'post_status'  => 'publish',
			'post_title'   => $t['title'],
			'post_name'    => $t['slug'],
			'post_excerpt' => $t['excerpt'],
			'post_content' => '',
		) );

		if ( $post_id && ! is_wp_error( $post_id ) ) {
			if ( isset( $cat_ids[ $t['cat'] ] ) ) {
				wp_set_object_terms( $post_id, (int) $cat_ids[ $t['cat'] ], 'tool_category' );
			}
			if ( function_exists( 'update_field' ) ) {
				update_field( 'tool_icon', $t['icon'], $post_id );
				update_field( 'tool_tagline', $t['tagline'], $post_id );
				update_field( 'tool_handle', $t['slug'], $post_id );
			} else {
				update_post_meta( $post_id, 'tool_icon', $t['icon'] );
				update_post_meta( $post_id, 'tool_tagline', $t['tagline'] );
				update_post_meta( $post_id, 'tool_handle', $t['slug'] );
			}
		}
	}

	flush_rewrite_rules();
	update_option( 'toolforge_demo_seeded', 1 );
}
