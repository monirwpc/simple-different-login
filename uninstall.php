<?php
/**
 * Uninstall handler for Simple Different Login.
 *
 * Runs only when the plugin is uninstalled (not deactivated).
 *
 * @package Simple_Different_Login
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit; // Exit if accessed directly.
}

delete_option( 'mmisdl_options' );