<?php
/**
 * Lightweight SEO layer. If Rank Math / Yoast is active they handle titles,
 * meta and sitemaps; this adds tool-specific structured data on top.
 *
 * @package ToolForge
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/* SoftwareApplication schema on every tool page — helps tools earn rich results. */
function toolforge_tool_schema() {
	if ( ! is_singular( 'tool' ) ) { return; }

	$id      = get_queried_object_id();
	$schema  = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'SoftwareApplication',
		'name'            => get_the_title( $id ),
		'applicationCategory' => 'UtilitiesApplication',
		'operatingSystem' => 'Any',
		'url'             => get_permalink( $id ),
		'description'     => wp_strip_all_tags( get_the_excerpt( $id ) ),
		'offers'          => array(
			'@type'         => 'Offer',
			'price'         => '0',
			'priceCurrency' => 'USD',
		),
	);
	echo "\n<script type=\"application/ld+json\">" . wp_json_encode( $schema ) . "</script>\n";
}
add_action( 'wp_head', 'toolforge_tool_schema' );

/* BreadcrumbList schema + visible breadcrumb helper. */
function toolforge_breadcrumb() {
	if ( is_front_page() ) { return; }

	$crumbs = array( array( 'name' => __( 'Home', 'toolforge' ), 'url' => home_url( '/' ) ) );

	if ( is_singular( 'tool' ) ) {
		$terms = get_the_terms( get_the_ID(), 'tool_category' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$term = array_shift( $terms );
			$crumbs[] = array( 'name' => $term->name, 'url' => get_term_link( $term ) );
		}
		$crumbs[] = array( 'name' => get_the_title(), 'url' => get_permalink() );
	} elseif ( is_tax( 'tool_category' ) ) {
		$crumbs[] = array( 'name' => single_term_title( '', false ), 'url' => '' );
	}

	// Visible trail.
	echo '<nav class="tf-breadcrumb" aria-label="Breadcrumb">';
	$last = count( $crumbs ) - 1;
	foreach ( $crumbs as $i => $c ) {
		if ( $i === $last || empty( $c['url'] ) ) {
			echo esc_html( $c['name'] );
		} else {
			echo '<a href="' . esc_url( $c['url'] ) . '">' . esc_html( $c['name'] ) . '</a> / ';
		}
	}
	echo '</nav>';

	// Schema.
	$items = array();
	foreach ( $crumbs as $i => $c ) {
		$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['name'], 'item' => $c['url'] ?: get_permalink() );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array(
		'@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items,
	) ) . '</script>';
}

/* Basic meta description fallback if no SEO plugin is present. */
function toolforge_meta_fallback() {
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) ) { return; }
	$desc = '';
	if ( is_singular() ) {
		$desc = get_the_excerpt();
	} elseif ( is_tax( 'tool_category' ) ) {
		$desc = term_description();
	}
	$desc = wp_strip_all_tags( $desc );
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( wp_trim_words( $desc, 30 ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'toolforge_meta_fallback', 1 );
