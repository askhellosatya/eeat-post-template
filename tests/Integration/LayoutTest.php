<?php
/**
 * The layout on a real post: what is added to the content, and the schema.
 *
 * @package HelloSatya\EEATPostTemplate
 */

namespace HelloSatya\EEATPostTemplate\Tests\Integration;

use HelloSatya\EEATPostTemplate\Data;
use HelloSatya\EEATPostTemplate\Frontend\Schema;

/**
 * Layout and schema.
 */
class LayoutTest extends \WP_UnitTestCase {

	/**
	 * A published post with every E-E-A-T detail filled in.
	 *
	 * @var int
	 */
	private $post_id;

	/**
	 * Create the author and the post.
	 */
	public function set_up() {
		parent::set_up();

		$author = self::factory()->user->create(
			array(
				'role'         => 'author',
				'display_name' => 'Asha Rao',
				'description'  => 'Writes about WordPress.',
			)
		);
		update_user_meta( $author, Data::USER_JOB_TITLE, 'WordPress developer' );
		update_user_meta( $author, Data::USER_EXPERTISE, 'WordPress, Hosting' );
		update_user_meta( $author, Data::USER_PROFILES, "https://github.com/asha\nnot a link" );

		$this->post_id = self::factory()->post->create(
			array(
				'post_author'  => $author,
				'post_content' => '<p>The body.</p>',
			)
		);
		update_post_meta( $this->post_id, Data::META_ANSWER, 'Short answer.' );
		update_post_meta( $this->post_id, Data::META_SOURCES, "Docs | https://developer.wordpress.org/\nhttps://www.example.org/page\njavascript:alert(1)" );
		update_post_meta(
			$this->post_id,
			Data::META_FAQ,
			array(
				array(
					'q' => 'Is it free?',
					'a' => 'Yes, it is.',
				),
			)
		);
	}

	/**
	 * The filtered content of the post, as on its own page.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	private function content_on_its_page( $post_id ) {
		$this->go_to( get_permalink( $post_id ) );
		$html = '';
		while ( have_posts() ) {
			the_post();
			$html = apply_filters( 'the_content', get_the_content() );
		}
		wp_reset_postdata();
		return $html;
	}

	public function test_parts_are_added_around_the_content() {
		$html = $this->content_on_its_page( $this->post_id );

		$this->assertStringContainsString( 'The body.', $html );
		$this->assertStringContainsString( 'Asha Rao', $html );
		$this->assertStringContainsString( 'Short answer.', $html );
		$this->assertStringContainsString( 'Is it free?', $html );
		$this->assertStringContainsString( 'https://developer.wordpress.org/', $html );
		$this->assertStringNotContainsString( 'javascript:', $html );
		$this->assertLessThan( strpos( $html, 'The body.' ), strpos( $html, 'eeat-pt-answer' ), 'Quick answer comes first.' );
		$this->assertGreaterThan( strpos( $html, 'The body.' ), strpos( $html, 'eeat-pt-faq' ), 'FAQ comes after the content.' );
	}

	public function test_nothing_is_added_when_switched_off_for_the_post() {
		update_post_meta( $this->post_id, Data::META_DISABLED, 1 );

		$this->assertStringNotContainsString( 'eeat-pt-', $this->content_on_its_page( $this->post_id ) );
	}

	public function test_sources_keep_titles_and_drop_bad_links() {
		$sources = Data::sources( "Docs | https://developer.wordpress.org/\nhttps://www.example.org/page\njavascript:alert(1)\n" );

		$this->assertSame( array( 'Docs', 'example.org' ), wp_list_pluck( $sources, 'title' ) );
	}

	public function test_schema_has_the_article_author_and_faq() {
		$graph = Schema::graph( Data::for_post( $this->post_id ) )['@graph'];
		$types = wp_list_pluck( $graph, '@type' );

		$this->assertContains( 'BlogPosting', $types );
		$this->assertContains( 'Person', $types );
		$this->assertContains( 'FAQPage', $types );

		$person = $graph[ array_search( 'Person', $types, true ) ];
		$this->assertSame( 'WordPress developer', $person['jobTitle'] );
		$this->assertSame( array( 'WordPress', 'Hosting' ), $person['knowsAbout'] );
		$this->assertSame( array( 'https://github.com/asha' ), $person['sameAs'] );
	}
}
