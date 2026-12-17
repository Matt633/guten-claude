<?php
/**
 * Guten Claude – block theme prototype generated from the Figma file
 * "Guten Claude Options".
 *
 * @package guten-claude
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/patterns.php';

function guten_claude_setup() {
	add_theme_support( 'wp-block-styles' );
}
add_action( 'after_setup_theme', 'guten_claude_setup' );

/**
 * Fonts + block styles, loaded on the front end and inside the editor canvas.
 * - Base Font: Inclusive Sans (Google Fonts, variable 300–700).
 * - Secondary Font: Switzer (Fontshare API – ITF's licence asks for the API
 *   rather than self-hosted files).
 */
function guten_claude_block_assets() {
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_style(
		'guten-claude-fonts',
		'https://fonts.googleapis.com/css2?family=Inclusive+Sans:wght@300..700&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'guten-claude-switzer',
		'https://api.fontshare.com/v2/css?f[]=switzer@400,500,700&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'guten-claude-blocks',
		get_theme_file_uri( 'assets/css/blocks.css' ),
		array(),
		$ver
	);
}
add_action( 'enqueue_block_assets', 'guten_claude_block_assets' );

/**
 * Block styles.
 * - core/image   → Figma "Shape Component" (D, Lemon, Quote, Teardrop).
 * - core/columns → Figma "Text & Media Contained" decoration variants.
 * Colour sections and the Kicker style are theme.json partials in /styles.
 */
function guten_claude_block_styles() {
	$shapes = array(
		'shape-d'        => __( 'Shape: D', 'guten-claude' ),
		'shape-lemon'    => __( 'Shape: Lemon', 'guten-claude' ),
		'shape-quote'    => __( 'Shape: Quote', 'guten-claude' ),
		'shape-teardrop' => __( 'Shape: Teardrop', 'guten-claude' ),
	);
	foreach ( $shapes as $name => $label ) {
		register_block_style( 'core/image', array( 'name' => $name, 'label' => $label ) );
	}

	$decos = array(
		'deco-halfl-behind'      => __( 'Deco: HalfL Behind', 'guten-claude' ),
		'deco-quarter-front'     => __( 'Deco: Quarter Front', 'guten-claude' ),
		'deco-quarter-behind'    => __( 'Deco: Quarter Behind', 'guten-claude' ),
		'deco-dual-halfl-behind' => __( 'Deco: Dual HalfL Behind', 'guten-claude' ),
	);
	foreach ( $decos as $name => $label ) {
		register_block_style( 'core/columns', array( 'name' => $name, 'label' => $label ) );
	}
}
add_action( 'init', 'guten_claude_block_styles' );
