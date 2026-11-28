<?php
/**
 * Front end: shows the E-E-A-T parts on single posts.
 *
 * The parts are templates in templates/parts/ (byline, answer, disclosure,
 * faq, sources, author), which a theme can override by copying them to
 * <theme>/eeat-post-template/parts/. Where they go depends on the Placement
 * setting (Data::placement()):
 *
 * - auto:     added to the post content: byline, quick answer and disclosure
 *             before it, FAQ, sources and author box after it. Any theme.
 * - template: classic themes get templates/single-post.php; block themes get
 *             the block template from Blocks\Blocks.
 * - manual:   only where the E-E-A-T section block is placed.
 *
 * @package HelloSatya\EEATPostTemplate
 */

namespace HelloSatya\EEATPostTemplate\Frontend;

use HelloSatya\EEATPostTemplate\Api;
use HelloSatya\EEATPostTemplate\Data;

defined( 'ABSPATH' ) || exit;

/**
 * Front-end layout.
 */
class Frontend extends Api {

	/**
	 * Style handle.
	 */
	const HANDLE = 'eeat-pt-frontend';

	/**
	 * Every part, in page order.
	 */
	const PARTS = array( 'byline', 'answer', 'disclosure', 'faq', 'sources', 'author' );

	/**
	 * Parts shown before and after the post content.
	 */
	const GROUPS = array(
		'top'    => array( 'byline', 'answer', 'disclosure' ),
		'bottom' => array( 'faq', 'sources', 'author' ),
	);

	/**
	 * Register front-end hooks.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_assets' ), 5 ); // Before blocks register, as block.json uses the handle.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_filter( 'the_content', array( $this, 'add_to_content' ), 20 ); // After blocks, wpautop and shortcodes.
		add_filter( 'template_include', array( $this, 'classic_template' ) );
	}

	/**
	 * Register the stylesheet. The E-E-A-T section block uses it too.
	 *
	 * @return void
	 */
	public function register_assets() {
		wp_register_style( self::HANDLE, self::asset_url( 'assets/css/frontend.css' ), array(), self::asset_version( 'assets/css/frontend.css' ) );

		$accent = sanitize_hex_color( (string) self::get_setting( 'accent_color' ) );
		if ( $accent ) {
			wp_add_inline_style( self::HANDLE, ':root{--eeat-pt-accent:' . $accent . ';}' );
		}
	}

	/**
	 * Load the stylesheet on posts that use the layout.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		if ( is_singular() && Data::is_enabled( get_queried_object_id() ) ) {
			wp_enqueue_style( self::HANDLE );
		}
	}

	/**
	 * Placement "auto": wrap the main post's content with the parts.
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	public function add_to_content( $content ) {
		if ( 'auto' !== Data::placement() || ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}

		$post_id = get_the_ID();
		if ( ! $post_id || get_queried_object_id() !== $post_id || ! Data::is_enabled( $post_id ) ) {
			return $content;
		}

		// A part (or a filter it runs) may apply the_content again: add the parts once.
		static $running = false;
		if ( $running ) {
			return $content;
		}
		$running = true;
		$html    = self::render_group( 'top', $post_id ) . $content . self::render_group( 'bottom', $post_id );
		$running = false;

		return $html;
	}

	/**
	 * Placement "template" on a classic theme: use templates/single-post.php.
	 *
	 * @param string $template Template WordPress picked.
	 * @return string
	 */
	public function classic_template( $template ) {
		if ( 'template' !== Data::placement() || wp_is_block_theme() || ! is_singular() ) {
			return $template;
		}
		if ( ! Data::is_enabled( get_queried_object_id() ) ) {
			return $template;
		}
		$file = self::locate_template( 'single-post.php' );
		return '' !== $file ? $file : $template;
	}

	/**
	 * HTML of a group of parts ("top" or "bottom"), or of every part ("all").
	 *
	 * @param string $group   Group name.
	 * @param int    $post_id Post ID.
	 * @return string
	 */
	public static function render_group( $group, $post_id ) {
		$parts = 'all' === $group ? self::PARTS : ( isset( self::GROUPS[ $group ] ) ? self::GROUPS[ $group ] : array() );
		$html  = '';
		foreach ( $parts as $part ) {
			$html .= self::render_part( $part, $post_id );
		}
		return $html;
	}

	/**
	 * HTML of one part, or an empty string when it has nothing to show.
	 *
	 * @param string $part    Part name (see PARTS).
	 * @param int    $post_id Post ID.
	 * @return string
	 */
	public static function render_part( $part, $post_id ) {
		if ( ! in_array( $part, self::PARTS, true ) ) {
			return '';
		}

		$data = Data::for_post( $post_id );
		if ( ! $data || ! self::has_content( $part, $data ) ) {
			return '';
		}

		wp_enqueue_style( self::HANDLE );

		return self::render_template( 'parts/' . $part . '.php', array( 'data' => $data ) );
	}

	/**
	 * Whether a part has anything to show, and is switched on in the settings.
	 *
	 * @param string               $part Part name.
	 * @param array<string, mixed> $data Data::for_post().
	 * @return bool
	 */
	public static function has_content( $part, array $data ) {
		switch ( $part ) {
			case 'byline':
				return (bool) self::get_setting( 'show_byline', 1 ) && ! empty( $data['author'] );
			case 'author':
				return (bool) self::get_setting( 'show_author_box', 1 ) && ! empty( $data['author'] );
			case 'answer':
				return '' !== $data['answer'];
			case 'disclosure':
				return '' !== $data['disclosure'];
			case 'faq':
				return ! empty( $data['faq'] );
			case 'sources':
				return ! empty( $data['sources'] );
		}
		return false;
	}
}
