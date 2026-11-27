<?php
/**
 * WordPress transient cache wrapper.
 *
 * @package MHAIT\SEOPro\Cache
 */

namespace MHAIT\SEOPro\Cache;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Cache {

	/**
	 * Build a namespaced cache key.
	 *
	 * @param string $key Raw key.
	 * @return string
	 */
	private static function key( $key ) {
		return 'msp_' . md5( (string) $key );
	}

	/**
	 * Get a cached value.
	 *
	 * @param string $key Cache key.
	 * @param mixed  $default Default value.
	 * @return mixed
	 */
	public static function get( $key, $default = false ) {
		$value = get_transient( self::key( $key ) );

		return false === $value ? $default : $value;
	}

	/**
	 * Store a cached value.
	 *
	 * @param string $key Cache key.
	 * @param mixed  $value Value.
	 * @param int    $expiration Expiration in seconds.
	 * @return bool
	 */
	public static function set( $key, $value, $expiration = 300 ) {
		return set_transient( self::key( $key ), $value, absint( $expiration ) );
	}

	/**
	 * Delete a cached value.
	 *
	 * @param string $key Cache key.
	 * @return bool
	 */
	public static function delete( $key ) {
		return delete_transient( self::key( $key ) );
	}
}
