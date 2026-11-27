<?php
/**
 * Registers and boots feature modules.
 *
 * @package MHAIT\SEOPro\Modules
 */

namespace MHAIT\SEOPro\Modules;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class ModuleManager {

	/**
	 * Registered modules.
	 *
	 * @var ModuleInterface[]
	 */
	private $modules = array();

	/**
	 * Register a module.
	 *
	 * @param ModuleInterface $module Module instance.
	 * @return bool
	 */
	public function register( ModuleInterface $module ) {
		$module_id = sanitize_key( $module->get_id() );

		if ( '' === $module_id || isset( $this->modules[ $module_id ] ) ) {
			return false;
		}

		$this->modules[ $module_id ] = $module;

		return true;
	}

	/**
	 * Register built-in modules.
	 *
	 * Feature modules will be added in later development phases.
	 *
	 * @return void
	 */
	public function register_default_modules() {
		/**
		 * Allows future modules to be registered without modifying the core.
		 *
		 * @param ModuleManager $this_manager Current module manager.
		 */
		do_action( 'mhait_seo_pro/register_modules', $this );
	}

	/**
	 * Boot all registered modules.
	 *
	 * @return void
	 */
	public function boot() {
		foreach ( $this->modules as $module ) {
			$module->register();
		}

		do_action( 'mhait_seo_pro/modules_loaded', $this->modules );
	}

	/**
	 * Get registered modules.
	 *
	 * @return ModuleInterface[]
	 */
	public function all() {
		return $this->modules;
	}
}
