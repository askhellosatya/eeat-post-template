<?php
/**
 * Tests for the parsing helpers in src/Data.php.
 *
 * @package HelloSatya\EEATPostTemplate
 */

namespace HelloSatya\EEATPostTemplate\Tests\Unit;

use Brain\Monkey\Functions;
use HelloSatya\EEATPostTemplate\Data;
use HelloSatya\EEATPostTemplate\Tests\TestCase;

/**
 * Data tests.
 */
class DataTest extends TestCase {

	public function test_split_list_trims_and_drops_empty_items() {
		$this->assertSame( array( 'WordPress', 'SEO', 'Hosting' ), Data::split_list( ' WordPress, SEO ,, Hosting , ' ) );
		$this->assertSame( array(), Data::split_list( '' ) );
	}

	public function test_reading_time_is_at_least_one_minute() {
		Functions\when( 'strip_shortcodes' )->returnArg();
		Functions\when( 'wp_strip_all_tags' )->alias( 'strip_tags' );

		$this->assertSame( 1, Data::reading_time( '' ) );
		$this->assertSame( 1, Data::reading_time( '<p>A short post.</p>' ) );
		$this->assertSame( 3, Data::reading_time( str_repeat( 'word ', 401 ) ) ); // 401 words at 200 a minute.
	}

	public function test_faq_skips_rows_without_a_question_or_an_answer() {
		Functions\when( 'get_post_meta' )->justReturn(
			array(
				array(
					'q' => ' Is it free? ',
					'a' => 'Yes.',
				),
				array(
					'q' => 'No answer',
					'a' => ' ',
				),
				array( 'a' => 'No question' ),
				'not a row',
			)
		);

		$this->assertSame(
			array(
				array(
					'q' => 'Is it free?',
					'a' => 'Yes.',
				),
			),
			Data::faq( 1 )
		);
	}

	public function test_social_service_is_found_from_the_link() {
		Functions\when( 'wp_parse_url' )->alias( 'parse_url' );

		$this->assertSame( 'github', Data::social_service( 'https://github.com/asha' ) );
		$this->assertSame( 'x', Data::social_service( 'https://twitter.com/asha' ) );
		$this->assertSame( 'linkedin', Data::social_service( 'https://www.linkedin.com/in/asha' ) );
		$this->assertSame( 'wordpress', Data::social_service( 'https://profiles.wordpress.org/asha/' ) ); // phpcs:ignore WordPress.WP.CapitalPDangit -- A service name.
		$this->assertSame( 'chain', Data::social_service( 'https://asha.example/' ) );
	}

	public function test_heading_ids_are_unique_and_keep_existing_ones() {
		Functions\when( 'wp_strip_all_tags' )->alias( 'strip_tags' );
		Functions\when( 'sanitize_title' )->alias(
			static function ( $text ) {
				return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $text ) ), '-' );
			}
		);
		$used = array();

		$this->assertSame( 'why-it-matters', Data::heading_id( '', 'Why it <em>matters</em>', $used ) );
		$this->assertSame( 'why-it-matters-2', Data::heading_id( '', 'Why it matters', $used ) );
		$this->assertSame( 'custom', Data::heading_id( ' id="custom" class="x"', 'Anything', $used ) );
		$this->assertSame( 'h-2026-plans', Data::heading_id( '', '2026 plans', $used ) );
		$this->assertSame( '', Data::heading_id( '', '<img src="x">', $used ) );
	}

	public function test_faq_is_empty_when_nothing_is_saved() {
		Functions\when( 'get_post_meta' )->justReturn( '' );

		$this->assertSame( array(), Data::faq( 1 ) );
	}
}
