<?php
/**
 * Database utility access.
 *
 * @package MHAIT\SEOPro\Database
 */

namespace MHAIT\SEOPro\Database;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Database {

	/**
	 * Get the WordPress database connection.
	 *
	 * @return \wpdb
	 */
	public static function connection() {
		global $wpdb;
		return $wpdb;
	}

	/**
	 * Get the plugin table prefix.
	 *
	 * @param string $suffix Table suffix.
	 * @return string
	 */
	public static function table_name( $suffix ) {
		global $wpdb;

		return $wpdb->prefix . 'mhait_seo_' . sanitize_key( $suffix );
	}
}
