# MHAIT SEO Pro Architecture

## Current release: 0.3.0

This fresh project now includes the core infrastructure and first admin dashboard shell. SEO features are not implemented yet.

## Main principles

- One clear responsibility per class and file.
- Namespaced PHP classes under `MHAIT\\SEOPro`.
- Feature code belongs in `modules/`.
- External services belong in `integrations/`.
- Shared infrastructure belongs in `includes/`.
- Admin presentation belongs in `admin/`.
- Activation remains lightweight and makes no network requests.
- Deactivation and uninstall preserve data by default.
- No paid tier, license server, feature lock, or subscription system.
- Core SEO features must not depend on an AI provider.

## Current dashboard

- WordPress admin menu: MHAIT SEO.
- Workspace navigation for planned areas.
- Dashboard overview with unavailable metrics clearly marked.
- Roadmap preview.
- Responsive layout.
- Light/dark theme preference stored locally in the browser.
- Dashboard assets load only on MHAIT SEO admin pages.

## Lifecycle

1. WordPress loads the main plugin file.
2. Constants and autoloader are registered.
3. On `plugins_loaded`, the application boots once.
4. ModuleManager registers extension modules.
5. DashboardModule registers admin menu and assets.
6. The `mhait_seo_pro/loaded` action fires.

## Next phases

Setup wizard and general SEO configuration will be implemented after the dashboard shell is installed and verified.
