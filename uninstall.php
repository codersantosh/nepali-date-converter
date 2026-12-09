<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * Removes plugin settings. Deactivation keeps the settings so they are
 * preserved across updates; uninstalling always removes them.
 *
 * Multisite: options are stored per site, and WordPress runs this file
 * once per site being uninstalled (inside a switched-to-blog context on
 * network-wide uninstall), so a plain delete_option() is correct.
 *
 * @package Nepali Date Converter
 * @since   3.0.7
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'ndc_post_date_options' );
