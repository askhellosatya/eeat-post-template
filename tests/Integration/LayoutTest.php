<?php
/**
 * The layout on a real post: what is added to the content, and the schema.
 *
 * @package HelloSatya\EEATPostTemplate
 */

namespace HelloSatya\EEATPostTemplate\Tests\Integration;

use HelloSatya\EEATPostTemplate\Api;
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
		update_option( Api::OPTION, array_merge( Api::get_settings(), array( 'placement' => 'auto' ) ) );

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
				'post_content' => '<h2>First part</h2><p>The body.</p><h3>Detail</h3><p>More.</p><h2>First part</h2><p>End.</p>',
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
		$this->assertLessThan( strpos( $html, 'The body.' ), strpos( $html, 'eeat-pt-summary' ), 'The summary comes first.' );
		$this->assertGreaterThan( strpos( $html, 'The body.' ), strpos( $html, 'eeat-pt-faq' ), 'FAQ comes after the content.' );
	}

	public function test_headings_get_ids_that_the_table_of_contents_links_to() {
		$html = $this->content_on_its_page( $this->post_id );

		$this->assertStringContainsString( '<h2 id="first-part">', $html );
		$this->assertStringContainsString( '<h3 id="detail">', $html );
		$this->assertStringContainsString( '<h2 id="first-part-2">', $html, 'Repeated headings get unique ids.' );
		$this->assertStringContainsString( 'href="#first-part-2"', $html );
		$this->assertSame( array( 'first-part', 'detail', 'first-part-2' ), wp_list_pluck( Data::headings( $this->post_id ), 'id' ) );
	}

	public function test_section_block_inside_its_own_post_does_not_recurse() {
		$post_id = self::factory()->post->create(
			array(
				'post_content' => '<!-- wp:heading --><h2 class="wp-block-heading">Alpha</h2><!-- /wp:heading -->'
					. '<!-- wp:heading --><h2 class="wp-block-heading">Beta</h2><!-- /wp:heading -->'
					. '<!-- wp:hs-eeat-single-post-template/section {"part":"toc"} /-->'
					. '<!-- wp:hs-eeat-single-post-template/section {"part":"all"} /-->',
			)
		);

		$this->assertSame( array( 'alpha', 'beta' ), wp_list_pluck( Data::headings( $post_id ), 'id' ) );

		$html = $this->content_on_its_page( $post_id );
		$this->assertStringContainsString( 'href="#alpha"', $html, 'The block shows the table of contents.' );
		$this->assertStringContainsString( 'id="beta"', $html );
	}

	public function test_related_posts_share_a_category() {
		$category = self::factory()->category->create();
		wp_set_post_categories( $this->post_id, array( $category ) );
		$related = self::factory()->post->create( array( 'post_category' => array( $category ) ) );
		self::factory()->post->create(); // Uncategorized: not related.

		$this->assertSame( array( $related ), wp_list_pluck( Data::related( $this->post_id, 3 ), 'ID' ) );
	}

	public function test_summary_falls_back_to_the_excerpt() {
		delete_post_meta( $this->post_id, Data::META_ANSWER );
		wp_update_post(
			array(
				'ID'           => $this->post_id,
				'post_excerpt' => 'The excerpt.',
			)
		);

		$this->assertSame( 'The excerpt.', Data::summary( get_post( $this->post_id ) ) );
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
