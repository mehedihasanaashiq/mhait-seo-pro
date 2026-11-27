<?php
/**
 * Admin dashboard view.
 *
 * @package MHAIT\SEOPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$navigation = array(
	'mhait-seo-pro' => array( 'label' => __( 'Dashboard', 'mhait-seo-pro' ), 'icon' => 'dashicons-dashboard' ),
	'mhait-seo-setup' => array( 'label' => __( 'Setup Wizard', 'mhait-seo-pro' ), 'icon' => 'dashicons-admin-tools' ),
	'mhait-seo-general' => array( 'label' => __( 'General SEO', 'mhait-seo-pro' ), 'icon' => 'dashicons-admin-generic' ),
	'mhait-seo-search-console' => array( 'label' => __( 'Search Console', 'mhait-seo-pro' ), 'icon' => 'dashicons-google' ),
	'mhait-seo-sitemap' => array( 'label' => __( 'Sitemap', 'mhait-seo-pro' ), 'icon' => 'dashicons-networking' ),
	'mhait-seo-content' => array( 'label' => __( 'Content SEO', 'mhait-seo-pro' ), 'icon' => 'dashicons-edit-page' ),
	'mhait-seo-technical' => array( 'label' => __( 'Technical SEO', 'mhait-seo-pro' ), 'icon' => 'dashicons-admin-site-alt3' ),
	'mhait-seo-adsense' => array( 'label' => __( 'AdSense Audit', 'mhait-seo-pro' ), 'icon' => 'dashicons-shield' ),
	'mhait-seo-ai' => array( 'label' => __( 'AI Assistant', 'mhait-seo-pro' ), 'icon' => 'dashicons-superhero' ),
	'mhait-seo-reports' => array( 'label' => __( 'Reports', 'mhait-seo-pro' ), 'icon' => 'dashicons-chart-bar' ),
	'mhait-seo-settings' => array( 'label' => __( 'Settings', 'mhait-seo-pro' ), 'icon' => 'dashicons-admin-settings' ),
);
?>
<div class="wrap mhait-seo-wrap">
	<div class="msp-app" data-msp-app>
		<aside class="msp-sidebar" aria-label="<?php esc_attr_e( 'MHAIT SEO navigation', 'mhait-seo-pro' ); ?>">
			<div class="msp-brand">
				<div class="msp-brand-mark" aria-hidden="true">M</div>
				<div class="msp-brand-copy">
					<strong>MHAIT SEO</strong>
					<span><?php esc_html_e( 'PRO WORKSPACE', 'mhait-seo-pro' ); ?></span>
				</div>
			</div>

			<div class="msp-nav-label"><?php esc_html_e( 'WORKSPACE', 'mhait-seo-pro' ); ?></div>
			<nav class="msp-nav">
				<?php foreach ( $navigation as $slug => $item ) : ?>
					<a class="msp-nav-link <?php echo $current_page === $slug ? 'is-active' : ''; ?>"
						href="<?php echo esc_url( admin_url( 'admin.php?page=' . $slug ) ); ?>"
						<?php echo $current_page === $slug ? 'aria-current="page"' : ''; ?>>
						<span class="dashicons <?php echo esc_attr( $item['icon'] ); ?>" aria-hidden="true"></span>
						<span><?php echo esc_html( $item['label'] ); ?></span>
						<?php if ( ! in_array( $slug, array( 'mhait-seo-pro', 'mhait-seo-setup', 'mhait-seo-general' ), true ) ) : ?>
							<span class="msp-nav-dot" aria-label="<?php esc_attr_e( 'Planned', 'mhait-seo-pro' ); ?>"></span>
						<?php endif; ?>
					</a>
				<?php endforeach; ?>
			</nav>

			<div class="msp-sidebar-bottom">
				<div class="msp-open-source">
					<span class="dashicons dashicons-unlock" aria-hidden="true"></span>
					<div>
						<strong><?php esc_html_e( 'Free & Open Source', 'mhait-seo-pro' ); ?></strong>
						<small><?php esc_html_e( 'No paid edition. No feature locks.', 'mhait-seo-pro' ); ?></small>
					</div>
				</div>
				<div class="msp-version">MHAIT SEO Pro v<?php echo esc_html( MHAIT_SEO_PRO_VERSION ); ?></div>
			</div>
		</aside>

		<main class="msp-main">
			<header class="msp-topbar">
				<div class="msp-breadcrumb">
					<span><?php esc_html_e( 'Workspace', 'mhait-seo-pro' ); ?></span>
					<span class="msp-breadcrumb-separator">/</span>
					<strong><?php echo esc_html( $current['title'] ); ?></strong>
				</div>
				<div class="msp-top-actions">
					<a class="msp-site-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
						<?php esc_html_e( 'View Website', 'mhait-seo-pro' ); ?>
					</a>
					<button type="button" class="msp-theme-toggle" data-msp-theme-toggle aria-label="<?php esc_attr_e( 'Toggle color theme', 'mhait-seo-pro' ); ?>">
						<span class="dashicons dashicons-moon" aria-hidden="true"></span>
					</button>
				</div>
			</header>

			<div class="msp-content">
				<?php if ( 'mhait-seo-pro' === $current_page ) : ?>
					<section class="msp-welcome">
						<div>
							<div class="msp-eyebrow"><?php esc_html_e( 'SEO CONTROL CENTER', 'mhait-seo-pro' ); ?></div>
							<h1><?php esc_html_e( 'Welcome to your SEO workspace', 'mhait-seo-pro' ); ?></h1>
							<p><?php esc_html_e( 'Build a healthier, more discoverable website with clear insights and practical next steps.', 'mhait-seo-pro' ); ?></p>
							<div class="msp-welcome-actions">
								<a class="msp-button msp-button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=mhait-seo-setup' ) ); ?>">
									<?php esc_html_e( 'Explore setup wizard', 'mhait-seo-pro' ); ?>
									<span class="dashicons dashicons-arrow-right-alt2" aria-hidden="true"></span>
								</a>
								<span class="msp-phase-note"><?php esc_html_e( 'Foundation is ready. SEO tools are being built phase by phase.', 'mhait-seo-pro' ); ?></span>
							</div>
						</div>
						<div class="msp-welcome-art" aria-hidden="true">
							<div class="msp-art-orbit msp-art-orbit-one"></div>
							<div class="msp-art-orbit msp-art-orbit-two"></div>
							<div class="msp-art-core"><span class="dashicons dashicons-chart-line"></span></div>
							<div class="msp-art-node msp-art-node-one"><span class="dashicons dashicons-search"></span></div>
							<div class="msp-art-node msp-art-node-two"><span class="dashicons dashicons-admin-site"></span></div>
							<div class="msp-art-node msp-art-node-three"><span class="dashicons dashicons-analytics"></span></div>
						</div>
					</section>

					<div class="msp-section-heading">
						<div>
							<h2><?php esc_html_e( 'Website overview', 'mhait-seo-pro' ); ?></h2>
							<p><?php esc_html_e( 'Live metrics will appear when their data integrations are available.', 'mhait-seo-pro' ); ?></p>
						</div>
						<span class="msp-status-pill"><span></span><?php esc_html_e( 'Foundation installed', 'mhait-seo-pro' ); ?></span>
					</div>

					<section class="msp-stat-grid" aria-label="<?php esc_attr_e( 'Website overview metrics', 'mhait-seo-pro' ); ?>">
						<?php foreach ( $stats as $stat ) : ?>
							<article class="msp-stat-card">
								<div class="msp-stat-top">
									<span><?php echo esc_html( $stat['label'] ); ?></span>
									<span class="msp-stat-icon dashicons <?php echo esc_attr( $stat['icon'] ); ?>" aria-hidden="true"></span>
								</div>
								<strong class="msp-stat-value"><?php echo esc_html( $stat['value'] ); ?></strong>
								<p><?php echo esc_html( $stat['note'] ); ?></p>
							</article>
						<?php endforeach; ?>
					</section>

					<section class="msp-lower-grid">
						<article class="msp-panel msp-roadmap-panel">
							<div class="msp-panel-heading">
								<div>
									<h2><?php esc_html_e( 'Your SEO roadmap', 'mhait-seo-pro' ); ?></h2>
									<p><?php esc_html_e( 'A guided path from setup to ongoing optimization.', 'mhait-seo-pro' ); ?></p>
								</div>
								<span class="msp-panel-icon dashicons dashicons-route" aria-hidden="true"></span>
							</div>
							<div class="msp-roadmap-list">
								<div class="msp-roadmap-item is-current">
									<span class="msp-roadmap-marker">1</span>
									<div><strong><?php esc_html_e( 'Plugin foundation', 'mhait-seo-pro' ); ?></strong><small><?php esc_html_e( 'Core architecture and dashboard shell', 'mhait-seo-pro' ); ?></small></div>
									<span class="msp-roadmap-state"><?php esc_html_e( 'Ready', 'mhait-seo-pro' ); ?></span>
								</div>
								<div class="msp-roadmap-item">
									<span class="msp-roadmap-marker">2</span>
									<div><strong><?php esc_html_e( 'Website configuration', 'mhait-seo-pro' ); ?></strong><small><?php esc_html_e( 'Guided setup and global SEO defaults', 'mhait-seo-pro' ); ?></small></div>
									<span class="msp-roadmap-state"><?php esc_html_e( 'Next', 'mhait-seo-pro' ); ?></span>
								</div>
								<div class="msp-roadmap-item">
									<span class="msp-roadmap-marker">3</span>
									<div><strong><?php esc_html_e( 'Content optimization', 'mhait-seo-pro' ); ?></strong><small><?php esc_html_e( 'Posts, pages, products, and media', 'mhait-seo-pro' ); ?></small></div>
									<span class="msp-roadmap-state"><?php esc_html_e( 'Planned', 'mhait-seo-pro' ); ?></span>
								</div>
								<div class="msp-roadmap-item">
									<span class="msp-roadmap-marker">4</span>
									<div><strong><?php esc_html_e( 'Search intelligence', 'mhait-seo-pro' ); ?></strong><small><?php esc_html_e( 'Google data, audits, and improvement plans', 'mhait-seo-pro' ); ?></small></div>
									<span class="msp-roadmap-state"><?php esc_html_e( 'Planned', 'mhait-seo-pro' ); ?></span>
								</div>
							</div>
						</article>

						<article class="msp-panel msp-quick-panel">
							<div class="msp-panel-heading">
								<div>
									<h2><?php esc_html_e( 'Quick access', 'mhait-seo-pro' ); ?></h2>
									<p><?php esc_html_e( 'Your main SEO workspaces.', 'mhait-seo-pro' ); ?></p>
								</div>
								<span class="msp-panel-icon dashicons dashicons-admin-links" aria-hidden="true"></span>
							</div>
							<a class="msp-quick-link" href="<?php echo esc_url( admin_url( 'admin.php?page=mhait-seo-general' ) ); ?>">
								<span class="dashicons dashicons-admin-generic"></span><span><strong><?php esc_html_e( 'General SEO', 'mhait-seo-pro' ); ?><small><?php esc_html_e( 'Site-wide SEO settings', 'mhait-seo-pro' ); ?></small></span><span class="dashicons dashicons-arrow-right-alt2"></span>
							</a>
							<a class="msp-quick-link" href="<?php echo esc_url( admin_url( 'admin.php?page=mhait-seo-search-console' ) ); ?>">
								<span class="dashicons dashicons-search"></span><span><strong><?php esc_html_e( 'Search Console', 'mhait-seo-pro' ); ?><small><?php esc_html_e( 'Google search performance', 'mhait-seo-pro' ); ?></small></span><span class="dashicons dashicons-arrow-right-alt2"></span>
							</a>
							<a class="msp-quick-link" href="<?php echo esc_url( admin_url( 'admin.php?page=mhait-seo-technical' ) ); ?>">
								<span class="dashicons dashicons-admin-site-alt3"></span><span><strong><?php esc_html_e( 'Technical SEO', 'mhait-seo-pro' ); ?><small><?php esc_html_e( 'Site health and technical checks', 'mhait-seo-pro' ); ?></small></span><span class="dashicons dashicons-arrow-right-alt2"></span>
							</a>
							<a class="msp-quick-link" href="<?php echo esc_url( admin_url( 'admin.php?page=mhait-seo-adsense' ) ); ?>">
								<span class="dashicons dashicons-shield"></span><span><strong><?php esc_html_e( 'AdSense Audit', 'mhait-seo-pro' ); ?><small><?php esc_html_e( 'Policy readiness review', 'mhait-seo-pro' ); ?></small></span><span class="dashicons dashicons-arrow-right-alt2"></span>
							</a>
						</article>
					</section>
				<?php elseif ( 'mhait-seo-setup' === $current_page ) : ?>
					<?php include MHAIT_SEO_PRO_PATH . 'admin/views/setup-wizard.php'; ?>
				<?php elseif ( 'mhait-seo-general' === $current_page ) : ?>
					<?php include MHAIT_SEO_PRO_PATH . 'admin/views/general-seo.php'; ?>
				<?php else : ?>
					<section class="msp-page-intro">
						<div class="msp-eyebrow"><?php esc_html_e( 'SEO WORKSPACE', 'mhait-seo-pro' ); ?></div>
						<h1><?php echo esc_html( $current['title'] ); ?></h1>
						<p><?php echo esc_html( $current['description'] ); ?></p>
					</section>
					<section class="msp-coming-card">
						<div class="msp-coming-icon"><span class="dashicons dashicons-admin-tools"></span></div>
						<span class="msp-coming-badge"><?php esc_html_e( 'Planned for a future phase', 'mhait-seo-pro' ); ?></span>
						<h2><?php esc_html_e( 'This workspace is not active yet', 'mhait-seo-pro' ); ?></h2>
						<p><?php esc_html_e( 'This section is part of the project roadmap. It will become functional after its development and testing phase is complete.', 'mhait-seo-pro' ); ?></p>
						<a class="msp-button msp-button-secondary" href="<?php echo esc_url( admin_url( 'admin.php?page=mhait-seo-pro' ) ); ?>">
							<span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
							<?php esc_html_e( 'Back to dashboard', 'mhait-seo-pro' ); ?>
						</a>
					</section>
				<?php endif; ?>

				<footer class="msp-footer">
					<span><?php esc_html_e( 'MHAIT SEO Pro', 'mhait-seo-pro' ); ?> · <?php esc_html_e( 'Built for a better web.', 'mhait-seo-pro' ); ?></span>
					<span><?php esc_html_e( 'Free and open source under GPL-2.0-or-later.', 'mhait-seo-pro' ); ?></span>
				</footer>
			</div>
		</main>
	</div>
</div>
