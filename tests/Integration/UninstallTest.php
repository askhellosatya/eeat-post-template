<?php
/**
 * What uninstall.php keeps and deletes.
 *
 * @package HelloSatya\EEATPostTemplate
 */

namespace HelloSatya\EEATPostTemplate\Tests\Integration;

use HelloSatya\EEATPostTemplate\Api;
use HelloSatya\EEATPostTemplate\Data;
use HelloSatya\EEATPostTemplate\Installer;

/**
 * Uninstall.
 */
class UninstallTest extends \WP_UnitTestCase {

	/**
	 * A post with E-E-A-T details.
	 *
	 * @var int
	 */
	private $post_id;

	/**
	 * An author with profile fields.
	 *
	 * @var int
	 */
	private $user_id;

	/**
	 * Activate, and save E-E-A-T details on a post and a user.
	 */
	public function set_up() {
		parent::set_up();
		Installer::activate();

		$this->user_id = self::factory()->user->create( array( 'role' => 'author' ) );
		$this->post_id = self::factory()->post->create( array( 'post_author' => $this->user_id ) );
		update_post_meta( $this->post_id, Data::META_ANSWER, 'Yes.' );
		update_user_meta( $this->user_id, Data::USER_JOB_TITLE, 'Editor' );
	}

	/**
	 * Run uninstall.php for the current site. The file can be loaded only
	 * once (it declares functions), so later tests call them.
	 */
	private function uninstall() {
		if ( function_exists( 'eeat_pt_uninstall_site' ) ) {
			eeat_pt_uninstall_site();
			$settings = get_option( Api::OPTION );
			if ( false === $settings ) {
				eeat_pt_uninstall_users();
			}
			return;
		}
		if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
			define( 'WP_UNINSTALL_PLUGIN', 'hs-eeat-single-post-template/hs-eeat-single-post-template.php' );
		}
		require dirname( __DIR__, 2 ) . '/uninstall.php';
	}

	public function test_data_is_kept_unless_the_user_asked_to_delete_it() {
		$this->uninstall();

		$this->assertSame( 'Yes.', get_post_meta( $this->post_id, Data::META_ANSWER, true ) );
		$this->assertSame( 'Editor', get_user_meta( $this->user_id, Data::USER_JOB_TITLE, true ) );
		$this->assertIsArray( get_option( Api::OPTION ) );
	}

	public function test_everything_is_deleted_when_the_user_asked() {
		update_option( Api::OPTION, array_merge( Api::get_settings(), array( 'delete_data' => 1 ) ) );

		$this->uninstall();

		$this->assertSame( '', get_post_meta( $this->post_id, Data::META_ANSWER, true ) );
		$this->assertSame( '', get_user_meta( $this->user_id, Data::USER_JOB_TITLE, true ) );
		$this->assertFalse( get_option( Api::OPTION ) );
	}
}
