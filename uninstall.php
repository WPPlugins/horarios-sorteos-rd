<?php
/**
 * Removes the plugin option when the plugin is deleted.
 *
 * @package Horarios_Sorteos_RD
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'hsrd_settings' );
