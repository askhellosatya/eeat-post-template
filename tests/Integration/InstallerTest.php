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

		$this->assertSame( 'template', Api::get_setting( 'placement' ) );
	}


	public function test_activation_keeps_existing_settings() {
		update_option( Api::OPTION, array( 'placement' => 'manual' ) );

		Installer::activate();

		$this->assertSame( 'manual', Api::get_setting( 'placement' ) );
	}
}
