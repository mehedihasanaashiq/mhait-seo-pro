<?php
/**
 * Contract for feature modules.
 *
 * @package MHAIT\SEOPro\Modules
 */

namespace MHAIT\SEOPro\Modules;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

interface ModuleInterface {

	/**
	 * Unique module identifier.
	 *
	 * @return string
	 */
	public function get_id();

	/**
	 * Register module hooks.
	 *
	 * @return void
	 */
	public function register();
}
