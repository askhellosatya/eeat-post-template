<?php
/**
 * Front-end output of the "Latest items" block.
 *
 * Available variables: $attributes (block.json attributes), $content, $block.
 *
 * @package HelloSatya\EEATPostTemplate
 */

use HelloSatya\EEATPostTemplate\Api;
use HelloSatya\EEATPostTemplate\PostTypes\Example;

defined( 'ABSPATH' ) || exit;

$eeat_pt_count = Example::per_page( isset( $attributes['count'] ) ? $attributes['count'] : 3 );

// Same template as the [eeat_pt_items] shortcode, without "Load more".
$eeat_pt_html = Api::render_template(
	'items-list.php',
	array(
		'query'     => Example::query( $eeat_pt_count ),
		'per_page'  => $eeat_pt_count,
		'layout'    => isset( $attributes['layout'] ) && 'list' === $attributes['layout'] ? 'list' : 'grid',
		'load_more' => false,
	)
);

// Escaped late, as printed: only the tags and attributes in Api::allowed_html().
echo wp_kses( '<div ' . get_block_wrapper_attributes() . '>' . $eeat_pt_html . '</div>', Api::allowed_html() );
