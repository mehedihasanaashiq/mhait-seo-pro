<?php
/**
 * Admin dashboard module.
 *
 * @package MHAIT\SEOPro\Modules
 */

namespace MHAIT\SEOPro\Modules;

use MHAIT\SEOPro\Security\Capability;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class DashboardModule implements ModuleInterface {

	/**
	 * Dashboard page hook suffix.
	 *
	 * @var string
	 */
	private $page_hook = '';

	/**
	 * Module identifier.
	 *
	 * @return string
	 */
	public function get_id() {
		return 'dashboard';
	}

	/**
	 * Register dashboard hooks.
	 *
	 * @return void
	 */
	public function register() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Register the plugin menu.
	 *
	 * @return void
	 */
	public function register_menu() {
		$this->page_hook = add_menu_page(
			__( 'MHAIT SEO Pro', 'mhait-seo-pro' ),
			__( 'MHAIT SEO', 'mhait-seo-pro' ),
			Capability::manage(),
			'mhait-seo-pro',
			array( $this, 'render_page' ),
			'dashicons-chart-area',
			58
		);

		$submenus = array(
			'mhait-seo-setup' => __( 'Setup Wizard', 'mhait-seo-pro' ),
			'mhait-seo-general' => __( 'General SEO', 'mhait-seo-pro' ),
			'mhait-seo-search-console' => __( 'Search Console', 'mhait-seo-pro' ),
			'mhait-seo-sitemap' => __( 'Sitemap', 'mhait-seo-pro' ),
			'mhait-seo-content' => __( 'Content SEO', 'mhait-seo-pro' ),
			'mhait-seo-technical' => __( 'Technical SEO', 'mhait-seo-pro' ),
			'mhait-seo-adsense' => __( 'AdSense Audit', 'mhait-seo-pro' ),
			'mhait-seo-ai' => __( 'AI Assistant', 'mhait-seo-pro' ),
			'mhait-seo-reports' => __( 'Reports', 'mhait-seo-pro' ),
			'mhait-seo-settings' => __( 'Settings', 'mhait-seo-pro' ),
		);

		foreach ( $submenus as $slug => $label ) {
			add_submenu_page(
				'mhait-seo-pro',
				$label,
				$label,
				Capability::manage(),
				$slug,
				array( $this, 'render_page' )
			);
		}
	}

	/**
	 * Load assets only on this plugin's admin pages.
	 *
	 * @param string $hook Current admin hook.
	 * @return void
	 */
	public function enqueue_assets( $hook ) {
		if ( false === strpos( (string) $hook, 'mhait-seo' ) ) {
			return;
		}

		wp_enqueue_style(
			'mhait-seo-pro-dashboard',
			MHAIT_SEO_PRO_URL . 'admin/css/dashboard.css',
			array(),
			MHAIT_SEO_PRO_VERSION
		);

		wp_enqueue_script(
			'mhait-seo-pro-dashboard',
			MHAIT_SEO_PRO_URL . 'admin/js/dashboard.js',
			array(),
			MHAIT_SEO_PRO_VERSION,
			true
		);

		wp_localize_script(
			'mhait-seo-pro-dashboard',
			'MHAITSEOPro',
			array(
				'pageUrl' => admin_url( 'admin.php?page=' ),
				'labels'  => array(
					'themeLight' => __( 'Switch to light mode', 'mhait-seo-pro' ),
					'themeDark'  => __( 'Switch to dark mode', 'mhait-seo-pro' ),
				),
			)
		);
	}

	/**
	 * Render the dashboard shell and honest phase placeholders.
	 *
	 * @return void
	 */
	public function render_page() {
		if ( ! Capability::current_user_can_manage() ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'mhait-seo-pro' ) );
		}

		$current_page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : 'mhait-seo-pro';
		if ( 'mhait-seo-sitemap' === $current_page ) {
			include MHAIT_SEO_PRO_PATH . 'admin/views/sitemap.php';
			return;
		}
		$pages        = $this->get_pages();
		$current      = isset( $pages[ $current_page ] ) ? $pages[ $current_page ] : $pages['mhait-seo-pro'];

		$stats = array(
			array(
				'label' => __( 'SEO Health', 'mhait-seo-pro' ),
				'value' => '—',
				'note'  => __( 'Available after the audit engine is built', 'mhait-seo-pro' ),
				'icon'  => 'dashicons-chart-pie',
			),
			array(
				'label' => __( 'Indexed URLs', 'mhait-seo-pro' ),
				'value' => '—',
				'note'  => __( 'Connect Search Console in a future phase', 'mhait-seo-pro' ),
				'icon'  => 'dashicons-search',
			),
			array(
				'label' => __( 'SEO Issues', 'mhait-seo-pro' ),
				'value' => '—',
				'note'  => __( 'No audit has been run yet', 'mhait-seo-pro' ),
				'icon'  => 'dashicons-warning',
			),
			array(
				'label' => __( 'Sitemap Status', 'mhait-seo-pro' ),
				'value' => __( 'Not configured', 'mhait-seo-pro' ),
				'note'  => __( 'Sitemap tools are planned for a later phase', 'mhait-seo-pro' ),
				'icon'  => 'dashicons-networking',
			),
		);

		include MHAIT_SEO_PRO_PATH . 'admin/views/dashboard.php';
	}

	/**
	 * Get navigation page definitions.
	 *
	 * @return array
	 */
	private function get_pages() {
		return array(
			'mhait-seo-pro' => array(
				'title' => __( 'Dashboard', 'mhait-seo-pro' ),
				'description' => __( 'A clear overview of your website SEO workspace.', 'mhait-seo-pro' ),
				'status' => 'ready',
			),
			'mhait-seo-setup' => array(
				'title' => __( 'Setup Wizard', 'mhait-seo-pro' ),
				'description' => __( 'Configure your website identity and safe global SEO defaults.', 'mhait-seo-pro' ),
				'status' => 'ready',
			),
			'mhait-seo-general' => array(
				'title' => __( 'General SEO', 'mhait-seo-pro' ),
				'description' => __( 'Manage site-wide titles, descriptions, canonical, robots, and social defaults.', 'mhait-seo-pro' ),
				'status' => 'ready',
			),
			'mhait-seo-search-console' => array(
				'title' => __( 'Search Console', 'mhait-seo-pro' ),
				'description' => __( 'Google Search Console connection and search performance insights.', 'mhait-seo-pro' ),
				'status' => 'planned',
			),
			'mhait-seo-sitemap' => array(
				'title' => __( 'Sitemap', 'mhait-seo-pro' ),
				'description' => __( 'XML sitemap generation, validation, and submission tools.', 'mhait-seo-pro' ),
				'status' => 'ready',
			),
			'mhait-seo-content' => array(
				'title' => __( 'Content SEO', 'mhait-seo-pro' ),
				'description' => __( 'Post, page, product, and media optimization workspace.', 'mhait-seo-pro' ),
				'status' => 'planned',
			),
			'mhait-seo-technical' => array(
				'title' => __( 'Technical SEO', 'mhait-seo-pro' ),
				'description' => __( 'Technical checks for crawlability, indexability, speed, and site health.', 'mhait-seo-pro' ),
				'status' => 'planned',
			),
			'mhait-seo-adsense' => array(
				'title' => __( 'AdSense Audit', 'mhait-seo-pro' ),
				'description' => __( 'A policy-readiness review based on public guidance, not an approval guarantee.', 'mhait-seo-pro' ),
				'status' => 'planned',
			),
			'mhait-seo-ai' => array(
				'title' => __( 'AI Assistant', 'mhait-seo-pro' ),
				'description' => __( 'Optional AI-powered analysis and recommendations using your chosen provider.', 'mhait-seo-pro' ),
				'status' => 'planned',
			),
			'mhait-seo-reports' => array(
				'title' => __( 'Reports', 'mhait-seo-pro' ),
				'description' => __( 'Audit history, progress reports, and actionable SEO roadmaps.', 'mhait-seo-pro' ),
				'status' => 'planned',
			),
			'mhait-seo-settings' => array(
				'title' => __( 'Settings', 'mhait-seo-pro' ),
				'description' => __( 'Plugin preferences and module configuration.', 'mhait-seo-pro' ),
				'status' => 'planned',
			),
		);
	}
}
