<?php
/**
 * Text & Media patterns, generated from one template so every Figma
 * variant stays in sync. Markup matches what the block editor serializes.
 *
 * @package guten-claude
 */

defined( 'ABSPATH' ) || exit;

/**
 * Figma "Text & Media Contained" variants:
 * key => [ label, decoration block style, image shape style, placeholder image ].
 */
function guten_claude_text_media_variants() {
	return array(
		'halfl-behind'      => array( 'HalfL Behind', 'deco-halfl-behind', 'shape-lemon', 1 ),
		'quarter-front'     => array( 'Quarter Front', 'deco-quarter-front', 'shape-quote', 2 ),
		'quarter-behind'    => array( 'Quarter Behind', 'deco-quarter-behind', 'shape-d', 3 ),
		'dual-halfl-behind' => array( 'Dual HalfL Behind', 'deco-dual-halfl-behind', 'shape-teardrop', 4 ),
	);
}

/**
 * Block markup for one Text & Media section.
 *
 * @param string $key    Variant key.
 * @param bool   $rev    Media on the left ("… Rev").
 * @param string $colour Section style slug suffix (neutral, purple, blue-green, dark-blue, blue-blue).
 */
function guten_claude_text_media_markup( $key, $rev = false, $colour = 'neutral' ) {
	$variants = guten_claude_text_media_variants();
	list( $label, $deco, $shape, $img_n ) = $variants[ $key ];

	$name = 'Text \u0026 Media – ' . $label . ( $rev ? ' Rev' : '' );
	$img  = esc_url( get_theme_file_uri( "assets/images/placeholder-{$img_n}.svg" ) );

	$text = '<!-- wp:column {"verticalAlignment":"center","className":"tm-text"} -->
<div class="wp-block-column is-vertically-aligned-center tm-text"><!-- wp:paragraph {"className":"is-style-kicker"} -->
<p class="is-style-kicker">Kicker</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">See how we can support the work you do.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We understand that passionate, inspired, caring educators profoundly change the lives of their students and we want to support and celebrate the hard work you do every day.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Button</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button">Alt Button</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->';

	$media = '<!-- wp:column {"verticalAlignment":"center","className":"tm-media"} -->
<div class="wp-block-column is-vertically-aligned-center tm-media"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-' . $shape . '"} -->
<figure class="wp-block-image size-full is-style-' . $shape . '"><img src="' . $img . '" alt="" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->';

	$columns = $rev ? $media . "\n\n" . $text : $text . "\n\n" . $media;

	return '<!-- wp:group {"metadata":{"name":"' . $name . '"},"align":"full","className":"tm-section is-style-section-' . $colour . '","style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull tm-section is-style-section-' . $colour . '" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:columns {"verticalAlignment":"center","align":"full","className":"tm-columns is-style-' . $deco . '"} -->
<div class="wp-block-columns alignfull are-vertically-aligned-center tm-columns is-style-' . $deco . '">' . $columns . '</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->';
}

/**
 * Figma "Sample WP Page": the four sections in order, one per colour variation.
 */
function guten_claude_sample_page_markup( $neutral = false ) {
	$sections = array(
		array( 'halfl-behind', false, 'purple' ),
		array( 'quarter-front', true, 'blue-green' ),
		array( 'quarter-behind', false, 'dark-blue' ),
		array( 'dual-halfl-behind', true, 'blue-blue' ),
	);
	$out = array();
	foreach ( $sections as $s ) {
		$out[] = guten_claude_text_media_markup( $s[0], $s[1], $neutral ? 'neutral' : $s[2] );
	}
	return implode( "\n\n", $out );
}

function guten_claude_register_patterns() {
	register_block_pattern_category(
		'guten-claude-text-media',
		array( 'label' => __( 'Text & Media (Figma)', 'guten-claude' ) )
	);

	foreach ( guten_claude_text_media_variants() as $key => $v ) {
		foreach ( array( false, true ) as $rev ) {
			$slug = 'text-media-' . $key . ( $rev ? '-rev' : '' );
			register_block_pattern(
				'guten-claude/' . $slug,
				array(
					'title'       => 'Text & Media – ' . $v[0] . ( $rev ? ' Rev' : '' ),
					'description' => 'Figma "Text & Media Contained" variant.',
					'categories'  => array( 'guten-claude-text-media' ),
					'keywords'    => array( 'text', 'media', 'figma', 'section' ),
					'content'     => guten_claude_text_media_markup( $key, $rev ),
				)
			);
		}
	}

	register_block_pattern(
		'guten-claude/sample-page',
		array(
			'title'      => 'Sample WP Page (Figma)',
			'categories' => array( 'guten-claude-text-media' ),
			'blockTypes' => array( 'core/post-content' ),
			'postTypes'  => array( 'page' ),
			'content'    => guten_claude_sample_page_markup(),
		)
	);
}
add_action( 'init', 'guten_claude_register_patterns' );
