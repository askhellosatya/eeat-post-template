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

	public function test_faq_is_empty_when_nothing_is_saved() {
		Functions\when( 'get_post_meta' )->justReturn( '' );

		$this->assertSame( array(), Data::faq( 1 ) );
	}
}
