<?php
/**
 * Front-end output of the "Items with live filter" block.
 *
 * The HTML is complete without JavaScript (every item is listed); view.js
 * then makes the search box filter it, using the data-wp-* directives below.
 *
 * Available variables: $attributes (block.json attributes), $content, $block.
 *
 * @package HelloSatya\EEATPostTemplate
 */

use HelloSatya\EEATPostTemplate\Api;
use HelloSatya\EEATPostTemplate\PostTypes\Example;

defined( 'ABSPATH' ) || exit;

$eeat_pt_posts  = Example::query( isset( $attributes['count'] ) ? (int) $attributes['count'] : 8 )->posts;
$eeat_pt_titles = array();

// Initial values of the derived state, so the HTML is right before view.js
// runs (and without JavaScript): with an empty search every item is visible.
wp_interactivity_state(
	'eeat-post-template/interactive',
	array(
		'isVisible' => true,
		'isEmpty'   => false,
	)
);

foreach ( $eeat_pt_posts as $eeat_pt_post ) {
	$eeat_pt_titles[ $eeat_pt_post->ID ] = function_exists( 'mb_strtolower' ) ? mb_strtolower( get_the_title( $eeat_pt_post ) ) : strtolower( get_the_title( $eeat_pt_post ) );
}

// The wrapper carries the store name and the block's context. Core escapes
// these attributes; the whole block is escaped late again at the end with
// wp_kses() and Api::allowed_html() (which keeps the data-wp-* directives).
$eeat_pt_wrapper = get_block_wrapper_attributes(
	array(
		'data-wp-interactive' => 'eeat-post-template/interactive',
		'data-wp-context'     => wp_json_encode(
			array(
				'search' => '',
				'titles' => array_values( $eeat_pt_titles ),
			)
		),
	)
);

ob_start();
?>
	<?php if ( ! $eeat_pt_posts ) : ?>
		<p><?php esc_html_e( 'No items yet.', 'eeat-post-template' ); ?></p>
	<?php else : ?>
		<label class="eeat-pt-filter__label">
			<?php esc_html_e( 'Filter items', 'eeat-post-template' ); ?>
			<input type="search" class="eeat-pt-filter__input" data-wp-on--input="actions.updateSearch" placeholder="<?php esc_attr_e( 'Type to filter…', 'eeat-post-template' ); ?>">
		</label>

		<ul class="eeat-pt-filter__list">
			<?php foreach ( $eeat_pt_posts as $eeat_pt_post ) : ?>
				<li
					data-wp-context="<?php echo esc_attr( (string) wp_json_encode( array( 'title' => $eeat_pt_titles[ $eeat_pt_post->ID ] ) ) ); ?>"
					data-wp-bind--hidden="!state.isVisible"
				>
					<a href="<?php echo esc_url( get_permalink( $eeat_pt_post ) ); ?>"><?php echo esc_html( get_the_title( $eeat_pt_post ) ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>

		<p class="eeat-pt-filter__empty" data-wp-bind--hidden="!state.isEmpty">
			<?php esc_html_e( 'No items match.', 'eeat-post-template' ); ?>
		</p>
	<?php endif; ?>
<?php
echo wp_kses( '<div ' . $eeat_pt_wrapper . '>' . ob_get_clean() . '</div>', Api::allowed_html() );
