<?php
/**
 * Plugin Name:       EEAT Post Template
 * Plugin URI:        https://github.com/askhellosatya/eeat-post-template
 * Description:       A writer-friendly single post template that adds E-E-A-T signals: author byline, quick answer, disclosure, FAQ, author bio and schema.
 * Version:           1.2.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Satyam Vishwakarma
 * Author URI:        https://hellosatya.com
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       eeat-post-template
 * Domain Path:       /languages
 *
 * @package HelloSatya\EEATPostTemplate
 */

defined( 'ABSPATH' ) || exit;

// The release workflow keeps EEAT_PT_VERSION in sync with the Version header.
define( 'EEAT_PT_VERSION', '1.2.0' );
define( 'EEAT_PT_FILE', __FILE__ );
define( 'EEAT_PT_DIR_PATH', plugin_dir_path( __FILE__ ) );
define( 'EEAT_PT_DIR_URL', plugin_dir_url( __FILE__ ) );

// Loads HelloSatya\EEATPostTemplate\* classes from src/. No Composer needed at runtime.
require_once EEAT_PT_DIR_PATH . 'src/autoload.php';

register_activation_hook( __FILE__, array( 'HelloSatya\EEATPostTemplate\Installer', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'HelloSatya\EEATPostTemplate\Installer', 'deactivate' ) );
// Cleanup when the plugin is deleted lives in uninstall.php.

add_action( 'plugins_loaded', array( 'HelloSatya\EEATPostTemplate\Plugin', 'boot' ) );
