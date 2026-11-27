<?php
/**
 * XML sitemap generation module.
 *
 * @package MHAIT\SEOPro\Modules
 */
namespace MHAIT\SEOPro\Modules;

use MHAIT\SEOPro\Security\Capability;
use MHAIT\SEOPro\Cache\Cache;

if ( ! defined( 'ABSPATH' ) ) { exit; }

final class SitemapModule implements ModuleInterface {
	const OPTION = 'mhait_seo_pro_sitemap_settings';
	const PER_PAGE = 500;

	public function get_id() { return 'sitemap'; }

	public function register() {
		add_action( 'init', array( $this, 'register_rewrites' ) );
		add_filter( 'query_vars', array( $this, 'query_vars' ) );
		add_action( 'template_redirect', array( $this, 'maybe_render_sitemap' ), 0 );
		add_filter( 'robots_txt', array( $this, 'add_robots_sitemap' ), 20, 2 );
		add_action( 'admin_post_mhait_seo_pro_save_sitemap', array( $this, 'save_settings' ) );
		add_action( 'save_post', array( $this, 'clear_cache' ) );
		add_action( 'edited_term', array( $this, 'clear_cache' ) );
		add_action( 'created_term', array( $this, 'clear_cache' ) );
		add_action( 'delete_term', array( $this, 'clear_cache' ) );
		add_action( 'init', array( $this, 'maybe_flush_rewrites' ), 99 );
	}

	public static function defaults() {
		return array(
			'enabled' => 1,
			'post_types' => array_values( array_filter( array( 'post', 'page', post_type_exists( 'product' ) ? 'product' : '' ) ) ),
			'taxonomies' => array( 'category', 'post_tag' ),
			'excluded_ids' => '',
			'include_lastmod' => 1,
		);
	}

	public static function get_settings() {
		$saved = get_option( self::OPTION, array() );
		return wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
	}

	public function register_rewrites() {
		add_rewrite_rule( '^mhait-sitemap\.xml$', 'index.php?mhait_sitemap=index', 'top' );
		add_rewrite_rule( '^mhait-sitemap-([a-z0-9_-]+)-([0-9]+)\.xml$', 'index.php?mhait_sitemap_type=$matches[1]&mhait_sitemap_page=$matches[2]', 'top' );
	}

	public function query_vars( $vars ) {
		$vars[] = 'mhait_sitemap';
		$vars[] = 'mhait_sitemap_type';
		$vars[] = 'mhait_sitemap_page';
		return $vars;
	}

	public function maybe_flush_rewrites() {
		if ( get_option( 'mhait_seo_pro_sitemap_rewrite_version' ) !== MHAIT_SEO_PRO_VERSION ) {
			$this->register_rewrites();
			flush_rewrite_rules( false );
			update_option( 'mhait_seo_pro_sitemap_rewrite_version', MHAIT_SEO_PRO_VERSION, false );
		}
	}

	public function maybe_render_sitemap() {
		$index = get_query_var( 'mhait_sitemap' );
		$type = get_query_var( 'mhait_sitemap_type' );
		if ( ! $index && ! $type ) { return; }
		if ( ! self::get_settings()['enabled'] ) {
			status_header( 404 ); exit;
		}
		nocache_headers();
		header( 'Content-Type: application/xml; charset=UTF-8' );
		echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
		if ( 'index' === $index ) {
			$this->render_index();
		} else {
			$page = max( 1, absint( get_query_var( 'mhait_sitemap_page' ) ) );
			$this->render_urlset( sanitize_key( $type ), $page );
		}
		exit;
	}

	private function render_index() {
		$settings = self::get_settings();
		$entries = array();
		foreach ( $this->enabled_post_types( $settings ) as $post_type ) {
			$count = $this->count_posts( $post_type );
			$pages = (int) ceil( $count / self::PER_PAGE );
			for ( $page = 1; $page <= max( 1, $pages ); $page++ ) {
				if ( $count > 0 ) {
					$entries[] = home_url( '/mhait-sitemap-' . rawurlencode( $post_type ) . '-' . $page . '.xml' );
				}
			}
		}
		foreach ( $this->enabled_taxonomies( $settings ) as $taxonomy ) {
			$count = wp_count_terms( $taxonomy, array( 'hide_empty' => true ) );
			if ( is_wp_error( $count ) || ! $count ) { continue; }
			$pages = (int) ceil( (int) $count / self::PER_PAGE );
			for ( $page = 1; $page <= $pages; $page++ ) {
				$entries[] = home_url( '/mhait-sitemap-' . rawurlencode( $taxonomy ) . '-' . $page . '.xml' );
			}
		}
		echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
		foreach ( $entries as $url ) {
			echo '<sitemap><loc>' . esc_url( $url ) . '</loc></sitemap>';
		}
		echo '</sitemapindex>';
	}

	private function render_urlset( $type, $page ) {
		$settings = self::get_settings();
		$excluded = $this->excluded_ids( $settings );
		echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
		if ( in_array( $type, $this->enabled_post_types( $settings ), true ) ) {
			$items = get_posts( array(
				'post_type' => $type, 'post_status' => 'publish', 'posts_per_page' => self::PER_PAGE,
				'offset' => ( $page - 1 ) * self::PER_PAGE, 'orderby' => 'modified', 'order' => 'DESC',
				'no_found_rows' => true, 'suppress_filters' => false,
			) );
			foreach ( $items as $post ) {
				if ( in_array( (int) $post->ID, $excluded, true ) || 'noindex' === get_post_meta( $post->ID, '_mhait_seo_robots', true ) ) { continue; }
				$robots = get_post_meta( $post->ID, '_mhait_seo_robots', true );
				if ( is_array( $robots ) && in_array( 'noindex', $robots, true ) ) { continue; }
				$url = get_permalink( $post );
				if ( ! $url ) { continue; }
				echo '<url><loc>' . esc_url( $url ) . '</loc>';
				if ( ! empty( $settings['include_lastmod'] ) && $post->post_modified_gmt ) {
					echo '<lastmod>' . esc_html( mysql2date( 'c', $post->post_modified_gmt, false ) ) . '</lastmod>';
				}
				echo '</url>';
			}
		} elseif ( in_array( $type, $this->enabled_taxonomies( $settings ), true ) ) {
			$terms = get_terms( array(
				'taxonomy' => $type, 'hide_empty' => true, 'number' => self::PER_PAGE,
				'offset' => ( $page - 1 ) * self::PER_PAGE,
			) );
			if ( ! is_wp_error( $terms ) ) {
				foreach ( $terms as $term ) {
					$link = get_term_link( $term );
					if ( ! is_wp_error( $link ) ) {
						echo '<url><loc>' . esc_url( $link ) . '</loc></url>';
					}
				}
			}
		}
		echo '</urlset>';
	}

	private function enabled_post_types( $settings ) {
		$public = get_post_types( array( 'public' => true ), 'names' );
		unset( $public['attachment'] );
		$selected = array_intersect( (array) $settings['post_types'], array_keys( $public ) );
		return array_values( array_filter( $selected, 'post_type_exists' ) );
	}

	private function enabled_taxonomies( $settings ) {
		$public = get_taxonomies( array( 'public' => true ), 'names' );
		return array_values( array_intersect( (array) $settings['taxonomies'], array_keys( $public ) ) );
	}

	private function count_posts( $post_type ) {
		$counts = wp_count_posts( $post_type );
		return isset( $counts->publish ) ? (int) $counts->publish : 0;
	}

	private function excluded_ids( $settings ) {
		$raw = preg_split( '/[\s,]+/', (string) $settings['excluded_ids'] );
		return array_values( array_filter( array_map( 'absint', $raw ) ) );
	}

	public function add_robots_sitemap( $output, $public ) {
		if ( $public && self::get_settings()['enabled'] ) {
			$output .= "\nSitemap: " . home_url( '/mhait-sitemap.xml' ) . "\n";
		}
		return $output;
	}

	public function save_settings() {
		if ( ! current_user_can( Capability::manage() ) ) {
			wp_die( esc_html__( 'You do not have permission to change sitemap settings.', 'mhait-seo-pro' ) );
		}
		check_admin_referer( 'mhait_seo_pro_save_sitemap', 'mhait_seo_pro_sitemap_nonce' );
		$input = isset( $_POST['mhait_sitemap'] ) && is_array( $_POST['mhait_sitemap'] ) ? wp_unslash( $_POST['mhait_sitemap'] ) : array();
		$public_types = get_post_types( array( 'public' => true ), 'names' );
		unset( $public_types['attachment'] );
		$public_tax = get_taxonomies( array( 'public' => true ), 'names' );
		$post_types = isset( $input['post_types'] ) && is_array( $input['post_types'] ) ? array_map( 'sanitize_key', $input['post_types'] ) : array();
		$taxonomies = isset( $input['taxonomies'] ) && is_array( $input['taxonomies'] ) ? array_map( 'sanitize_key', $input['taxonomies'] ) : array();
		$excluded = isset( $input['excluded_ids'] ) ? sanitize_text_field( $input['excluded_ids'] ) : '';
		$excluded = implode( ',', array_unique( array_filter( array_map( 'absint', preg_split( '/[\s,]+/', $excluded ) ) ) ) );
		$clean = array(
			'enabled' => isset( $input['enabled'] ) ? 1 : 0,
			'post_types' => array_values( array_intersect( $post_types, array_keys( $public_types ) ) ),
			'taxonomies' => array_values( array_intersect( $taxonomies, array_keys( $public_tax ) ) ),
			'excluded_ids' => $excluded,
			'include_lastmod' => isset( $input['include_lastmod'] ) ? 1 : 0,
		);
		update_option( self::OPTION, $clean, false );
		$this->clear_cache();
		wp_safe_redirect( add_query_arg( 'sitemap-updated', '1', admin_url( 'admin.php?page=mhait-seo-sitemap' ) ) );
		exit;
	}

	public function clear_cache() {
		// Cache invalidation hook reserved for later optimized sitemap fragments.
		Cache::delete( 'sitemap_index' );
	}
}
