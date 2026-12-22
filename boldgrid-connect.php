<?php
/**
 * File: boldgrid-connect.php
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://www.boldgrid.com
 * @since             1.0.0
 * @package           Boldgrid_Connect
 *
 * @wordpress-plugin
 * Plugin Name:       BoldGrid Central Connect
 * Plugin URI:        https://www.boldgrid.com
 * Description:       Toolkit for BoldGrid Central Connect.
 * Version:           1.0.3
 * Requires at least: 4.4
 * Requires PHP:      5.6
 * Author:            BoldGrid
 * Author URI:        https://www.boldgrid.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       boldgrid-connect
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


if ( ! defined( 'BOLDGRID_CONNECT_EOL_NOTICE' ) ) {
	define( 'BOLDGRID_CONNECT_EOL_NOTICE', true );
	require_once dirname( __FILE__ ) . '/includes/class-boldgrid-connect-eol-notice.php';
}

if ( ! defined( 'BOLDGRID_CONNECT_VERSION' ) ) {
	define( 'BOLDGRID_CONNECT_VERSION', implode( get_file_data( __FILE__, array( 'Version' ), 'plugin' ) ) );
}

if ( ! defined( 'BOLDGRID_CONNECT_PATH' ) ) {
	define( 'BOLDGRID_CONNECT_PATH', plugin_dir_path( __FILE__ ) );
}

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require BOLDGRID_CONNECT_PATH . '/includes/class-boldgrid-connect.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_boldgrid_connect() {
	// Load the BoldGrid Library.
	$loader = require BOLDGRID_CONNECT_PATH . '/vendor/autoload.php';

	/**
	 * Register the BoldGrid Library version before Load.
	 *
	 * The library only reads Composer 1's flat installed.json. With Composer 2 it finds no
	 * version and never starts, which leaves its classes missing.
	 */
	$plugin_file = plugin_basename( __FILE__ );
	Boldgrid\Library\Util\Option::init();
	$libraries = Boldgrid\Library\Util\Option::get( 'library' );
	if ( empty( $libraries[ $plugin_file ] ) ) {
		$installed_file = BOLDGRID_CONNECT_PATH . 'vendor/composer/installed.json';
		$installed      = is_readable( $installed_file ) ? json_decode( file_get_contents( $installed_file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$packages       = isset( $installed['packages'] ) ? $installed['packages'] : (array) $installed;

		foreach ( $packages as $package ) {
			if ( isset( $package['name'], $package['version_normalized'] ) && 'boldgrid/library' === $package['name'] ) {
				Boldgrid\Library\Util\Option::set( $plugin_file, $package['version_normalized'] );
				break;
			}
		}
	}

	$load = new Boldgrid\Library\Util\Load(
		array(
			'type'            => 'plugin',
			'file'            => $plugin_file,
			'loader'          => $loader,
			'keyValidate'     => true,
			'licenseActivate' => false,
		)
	);

	/**
	 * Drop the library's activation callback, which would overwrite the version registered
	 * above with null.
	 */
	global $wp_filter;
	$activate_hook = 'activate_' . $plugin_file;
	if ( isset( $wp_filter[ $activate_hook ] ) ) {
		foreach ( $wp_filter[ $activate_hook ]->callbacks as $priority => $callbacks ) {
			foreach ( $callbacks as $callback ) {
				if (
					is_array( $callback['function'] ) &&
					$callback['function'][0] instanceof Boldgrid\Library\Util\Registration\Plugin &&
					'register' === $callback['function'][1]
				) {
					remove_action( $activate_hook, $callback['function'], $priority );
				}
			}
		}
	}

	// Load the plugin.
	$plugin = new Boldgrid_Connect();
	$plugin->run();
}

run_boldgrid_connect();
