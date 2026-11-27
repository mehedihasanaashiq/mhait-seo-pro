<?php
/**
 * Main plugin application.
 *
 * @package MHAIT\SEOPro\Core
 */

namespace MHAIT\SEOPro\Core;

use MHAIT\SEOPro\Modules\ModuleManager;
use MHAIT\SEOPro\Modules\DashboardModule;
use MHAIT\SEOPro\Modules\SetupWizardModule;
use MHAIT\SEOPro\Modules\ContentSEOModule;
use MHAIT\SEOPro\Modules\SitemapModule;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Whether the application has booted.
	 *
	 * @var bool
	 */
	private $booted = false;

	/**
	 * Get the plugin instance.
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Boot shared services and feature modules once.
	 *
	 * @return void
	 */
	public function boot() {
		if ( $this->booted ) {
			return;
		}

		$this->booted = true;

		do_action( 'mhait_seo_pro/before_boot' );

		$modules = new ModuleManager();
		$modules->register_default_modules();
		$modules->register( new DashboardModule() );
		$modules->register( new SetupWizardModule() );
		$modules->register( new ContentSEOModule() );
		$modules->register( new SitemapModule() );
		$modules->boot();

		/**
		 * Fires after the MHAIT SEO Pro application has booted.
		 *
		 * @param ModuleManager $modules Module manager instance.
		 */
		do_action( 'mhait_seo_pro/loaded', $modules );
	}
}
