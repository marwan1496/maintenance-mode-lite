<?php
/**
 * Removes plugin data on uninstall.
 *
 * @package Maintenance_Mode_Lite
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids' ) ) as $mmlite_site_id ) {
		switch_to_blog( $mmlite_site_id );
		delete_option( 'mmlite_settings' );
		restore_current_blog();
	}
} else {
	delete_option( 'mmlite_settings' );
}
