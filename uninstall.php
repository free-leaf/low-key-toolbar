<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @since      1.0.0
 *
 * @package    Low-Key-Toolbar
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$options = array(
	'opacity',
	'scale',
	'on_flg',
	'margin',
);

foreach ( $options as $value ) {
	delete_option( 'low_key_toolbar_' . $value );
}

// Delete settings of all users.
global $wpdb;

$site_ids = is_multisite() ? get_sites(
	array(
		'fields' => 'ids',
		'number' => 0,
	)
) : array( get_current_blog_id() );

foreach ( $site_ids as $site_id ) {
	delete_metadata( 'user', 0, $wpdb->get_blog_prefix( $site_id ) . 'low_key_toolbar_settings', '', true );
}
