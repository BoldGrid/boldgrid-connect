<?php
/**
 * File: config.plugin.php
 *
 * Plugin configuration file.
 *
 * @link       https://www.boldgrid.com
 * @since      1.0.0
 *
 * @package    Boldgrid_Connect
 * @subpackage Boldgrid_Connect/admin
 * @copyright  BoldGrid.com
 * @version    $Id$
 * @author     BoldGrid <support@boldgrid.com>
 */

if ( ! defined( 'WPINC' ) ) {
	header( 'Status: 403 Forbidden' );
	header( 'HTTP/1.1 403 Forbidden' );
	exit();
}

return array(
	'ajax_calls'   => array(
		'verify_site_token' => '/v1/connect-keys/sites/token',
	),
	'asset_server' => 'https://api.boldgrid.com',
);
