<?php
/**
 * Shortcodes.
 *
 *   [eeat_pt_items]              latest items, per-page and layout from the settings
 *   [eeat_pt_items per_page="3"] override the number of items
 *
 * To add a shortcode, add it to the constructor and write its render method.
 *
 * @package HelloSatya\EEATPostTemplate
 */

namespace HelloSatya\EEATPostTemplate\Frontend;

use HelloSatya\EEATPostTemplate\Api;
use HelloSatya\EEATPostTemplate\PostTypes\Example;

defined( 'ABSPATH' ) || exit;

/**
 * Shortcode handlers.
 */
class Shortcodes extends Api {

	/**
	 * Register shortcodes.
	 */
	public function __construct() {
		add_shortcode( 'eeat_pt_items', array( $this, 'render_items' ) );
	}

	/**
	 * [eeat_pt_items]
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return string
	 */
	public function render_items( $atts ) {
		$atts = shortcode_atts(
			array(
				'per_page' => self::get_setting( 'items_per_page' ),
				'layout'   => self::get_setting( 'layout' ),
			),
			$atts,
			'eeat_pt_items'
		);

		Frontend::enqueue_assets();

		$per_page = Example::per_page( $atts['per_page'] );

		return self::render_template(
			'items-list.php',
			array(
				'query'     => Example::query( $per_page ),
				'per_page'  => $per_page,
				'layout'    => in_array( $atts['layout'], array( 'grid', 'list' ), true ) ? $atts['layout'] : 'grid',
				'load_more' => (bool) self::get_setting( 'show_load_more' ),
			)
		);
	}
}
