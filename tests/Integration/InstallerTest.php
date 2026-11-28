<?php
/**
 * Activation and deactivation in a real WordPress.
 *
 * @package HelloSatya\EEATPostTemplate
 */

namespace HelloSatya\EEATPostTemplate\Tests\Integration;

use HelloSatya\EEATPostTemplate\Api;
use HelloSatya\EEATPostTemplate\Installer;

/**
 * Installer.
 */
class InstallerTest extends \WP_UnitTestCase {

	public function test_activation_saves_default_settings() {
		delete_option( Api::OPTION );

		Installer::activate();

		$this->assertSame( 6, Api::get_setting( 'items_per_page' ) );
	}


	public function test_activation_keeps_existing_settings() {
		update_option( Api::OPTION, array( 'items_per_page' => 12 ) );

		Installer::activate();

		$this->assertSame( 12, Api::get_setting( 'items_per_page' ) );
	}
}
