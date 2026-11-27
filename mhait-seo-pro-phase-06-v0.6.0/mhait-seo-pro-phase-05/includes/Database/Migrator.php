<?php
/**
 * Versioned database migration runner.
 *
 * @package MHAIT\SEOPro\Database
 */

namespace MHAIT\SEOPro\Database;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Migrator {

	/**
	 * Current schema version.
	 *
	 * Increment only when a real migration is added.
	 *
	 * @var int
	 */
	const SCHEMA_VERSION = 1;

	/**
	 * Run pending migrations.
	 *
	 * No custom tables are required by the foundation release.
	 *
	 * @return void
	 */
	public static function run() {
		$installed_version = absint( get_option( 'mhait_seo_pro_schema_version', 0 ) );

		if ( $installed_version >= self::SCHEMA_VERSION ) {
			return;
		}

		// Future migrations will be run here in explicit, versioned steps.
		update_option( 'mhait_seo_pro_schema_version', self::SCHEMA_VERSION, false );
	}
}
