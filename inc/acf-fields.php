<?php
/**
 * ACF field groups registered in PHP so the dynamic block system
 * travels with the theme. Requires ACF Pro (Flexible Content).
 *
 * Every page (homepage, category, tool) is built from an ordered list
 * of blocks the editor chooses — this is what makes every section dynamic.
 *
 * @package ToolForge
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'acf/init', 'toolforge_register_acf_fields' );
function toolforge_register_acf_fields() {

	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return; // ACF not active.
	}

	/* =========================================================
	 * 1) PER-TOOL META  (shows on every "tool" post)
	 * ======================================================= */
	acf_add_local_field_group( array(
		'key'      => 'group_tool_meta',
		'title'    => 'Tool Settings',
		'fields'   => array(
			array(
				'key'   => 'field_tool_icon',
				'label' => 'Icon (emoji or short text)',
				'name'  => 'tool_icon',
				'type'  => 'text',
				'instructions' => 'A single emoji or 1–2 letters shown in the card and tool header.',
			),
			array(
				'key'   => 'field_tool_tagline',
				'label' => 'Short tagline',
				'name'  => 'tool_tagline',
				'type'  => 'text',
				'instructions' => 'One line shown under the tool title and on cards.',
			),
			array(
				'key'   => 'field_tool_slug_handle',
				'label' => 'Tool engine handle',
				'name'  => 'tool_handle',
				'type'  => 'text',
				'instructions' => 'Matches the file in /tools/{handle}.php and /tools/{handle}.js. Defaults to the post slug if empty.',
			),
		),
		'location' => array(
			array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'tool' ) ),
		),
		'menu_order' => 0,
	) );

	/* =========================================================
	 * 2) FLEXIBLE CONTENT  (the dynamic block builder)
	 *    Available on pages AND tools so any layout is composable.
	 * ======================================================= */
	acf_add_local_field_group( array(
		'key'    => 'group_page_blocks',
		'title'  => 'Page Blocks (dynamic sections)',
		'fields' => array(
			array(
				'key'        => 'field_blocks',
				'label'      => 'Content Blocks',
				'name'       => 'page_blocks',
				'type'       => 'flexible_content',
				'button_label' => 'Add Block',
				'layouts'    => array(

					/* --- Hero --- */
					'layout_hero' => array(
						'key' => 'layout_hero', 'name' => 'hero', 'label' => 'Hero', 'display' => 'block',
						'sub_fields' => array(
							array( 'key' => 'f_hero_eyebrow', 'label' => 'Eyebrow', 'name' => 'eyebrow', 'type' => 'text' ),
							array( 'key' => 'f_hero_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text' ),
							array( 'key' => 'f_hero_sub', 'label' => 'Subheading', 'name' => 'subheading', 'type' => 'textarea', 'rows' => 2 ),
							array( 'key' => 'f_hero_search', 'label' => 'Show search box', 'name' => 'show_search', 'type' => 'true_false', 'default_value' => 1, 'ui' => 1 ),
							array( 'key' => 'f_hero_stats', 'label' => 'Stats', 'name' => 'stats', 'type' => 'repeater', 'button_label' => 'Add stat',
								'sub_fields' => array(
									array( 'key' => 'f_hero_stat_num', 'label' => 'Number', 'name' => 'number', 'type' => 'text' ),
									array( 'key' => 'f_hero_stat_lbl', 'label' => 'Label', 'name' => 'label', 'type' => 'text' ),
								),
							),
						),
					),

					/* --- All categories (auto-loops every category + its tools) --- */
					'layout_all_categories' => array(
						'key' => 'layout_all_categories', 'name' => 'all_categories', 'label' => 'All Categories + Tools (auto)', 'display' => 'block',
						'sub_fields' => array(
							array( 'key' => 'f_allcat_note', 'label' => '', 'name' => '', 'type' => 'message',
								'message' => 'Automatically renders every tool category and the tools inside it. No configuration needed.' ),
						),
					),

					/* --- Tool grid (manual selection) --- */
					'layout_tool_grid' => array(
						'key' => 'layout_tool_grid', 'name' => 'tool_grid', 'label' => 'Tool Grid (pick tools)', 'display' => 'block',
						'sub_fields' => array(
							array( 'key' => 'f_grid_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text' ),
							array( 'key' => 'f_grid_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 2 ),
							array( 'key' => 'f_grid_tools', 'label' => 'Tools', 'name' => 'tools', 'type' => 'relationship',
								'post_type' => array( 'tool' ), 'filters' => array( 'search' ), 'return_format' => 'id' ),
						),
					),

					/* --- The actual tool widget (used on tool pages) --- */
					'layout_tool_widget' => array(
						'key' => 'layout_tool_widget', 'name' => 'tool_widget', 'label' => 'Tool Widget', 'display' => 'block',
						'sub_fields' => array(
							array( 'key' => 'f_widget_note', 'label' => '', 'name' => '', 'type' => 'message',
								'message' => 'Renders the interactive tool based on this tool\'s engine handle.' ),
						),
					),

					/* --- Rich SEO content --- */
					'layout_content' => array(
						'key' => 'layout_content', 'name' => 'content', 'label' => 'Rich Content (SEO)', 'display' => 'block',
						'sub_fields' => array(
							array( 'key' => 'f_content_wysiwyg', 'label' => 'Content', 'name' => 'body', 'type' => 'wysiwyg', 'media_upload' => 1 ),
						),
					),

					/* --- FAQ accordion (also outputs FAQ schema) --- */
					'layout_faq' => array(
						'key' => 'layout_faq', 'name' => 'faq', 'label' => 'FAQ', 'display' => 'block',
						'sub_fields' => array(
							array( 'key' => 'f_faq_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text', 'default_value' => 'Frequently asked questions' ),
							array( 'key' => 'f_faq_items', 'label' => 'Questions', 'name' => 'items', 'type' => 'repeater', 'button_label' => 'Add question',
								'sub_fields' => array(
									array( 'key' => 'f_faq_q', 'label' => 'Question', 'name' => 'question', 'type' => 'text' ),
									array( 'key' => 'f_faq_a', 'label' => 'Answer', 'name' => 'answer', 'type' => 'textarea', 'rows' => 3 ),
								),
							),
						),
					),

					/* --- Ad slot --- */
					'layout_ad_slot' => array(
						'key' => 'layout_ad_slot', 'name' => 'ad_slot', 'label' => 'Ad Slot', 'display' => 'block',
						'sub_fields' => array(
							array( 'key' => 'f_ad_position', 'label' => 'Ad position', 'name' => 'position', 'type' => 'select',
								'choices' => array(
									'header'     => 'Leaderboard',
									'in_content' => 'In content',
									'below_tool' => 'Below tool',
									'sidebar'    => 'Sidebar',
									'footer'     => 'Footer',
								), 'default_value' => 'in_content' ),
						),
					),

					/* --- Call to action --- */
					'layout_cta' => array(
						'key' => 'layout_cta', 'name' => 'cta', 'label' => 'Call To Action', 'display' => 'block',
						'sub_fields' => array(
							array( 'key' => 'f_cta_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text' ),
							array( 'key' => 'f_cta_text', 'label' => 'Text', 'name' => 'text', 'type' => 'textarea', 'rows' => 2 ),
							array( 'key' => 'f_cta_btn_label', 'label' => 'Button label', 'name' => 'btn_label', 'type' => 'text' ),
							array( 'key' => 'f_cta_btn_url', 'label' => 'Button URL', 'name' => 'btn_url', 'type' => 'url' ),
						),
					),
				),
			),
		),
		'location' => array(
			array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ),
			array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'tool' ) ),
		),
		'menu_order' => 1,
	) );
}
