<?php
/**
 * Lightweight, opt-in plugin logger.
 *
 * @package MHAIT\SEOPro\Logging
 */

namespace MHAIT\SEOPro\Logging;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Logger {

	/**
	 * Write a message only when debug logging is enabled.
	 *
	 * Avoid logging secrets, tokens, personal data, or full request payloads.
	 *
	 * @param string $level Log level.
	 * @param string $message Safe diagnostic message.
	 * @param array  $context Non-sensitive context.
	 * @return void
	 */
	public static function log( $level, $message, $context = array() ) {
		if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
			return;
		}

		$allowed_levels = array( 'debug', 'info', 'warning', 'error' );
		$level           = sanitize_key( $level );

		if ( ! in_array( $level, $allowed_levels, true ) ) {
			$level = 'info';
		}

		$entry = array(
			'plugin'   => 'mhait-seo-pro',
			'level'    => $level,
			'message' => sanitize_text_field( $message ),
			'context' => is_array( $context ) ? $context : array(),
		);

		/**
		 * Allows a site owner to route safe diagnostics to a logger.
		 *
		 * @param array $entry Log entry.
		 */
		do_action( 'mhait_seo_pro/log', $entry );
	}
}
