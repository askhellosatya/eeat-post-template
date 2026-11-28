<?php
/**
 * Unit test bootstrap: loads the plugin's classes without WordPress.
 * WordPress functions are mocked per test with Brain Monkey.
 *
 * @package HelloSatya\EEATPostTemplate
 */

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

define( 'ABSPATH', __DIR__ . '/' );
define( 'EEAT_PT_VERSION', '0.0.0-test' );
define( 'EEAT_PT_FILE', dirname( __DIR__ ) . '/hs-eeat-single-post-template.php' );
define( 'EEAT_PT_DIR_PATH', dirname( __DIR__ ) . '/' );
define( 'EEAT_PT_DIR_URL', 'https://example.test/wp-content/plugins/hs-eeat-single-post-template/' );

require_once dirname( __DIR__ ) . '/src/autoload.php';
