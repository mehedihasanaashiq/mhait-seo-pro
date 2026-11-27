# Phase 06 — XML Sitemap Engine

Implemented:
- `/mhait-sitemap.xml` sitemap index.
- Paginated `/mhait-sitemap-{type}-{page}.xml` URL sets (500 URLs per page).
- Selectable public post types and public taxonomies; attachments excluded.
- Excluded content IDs and MHAIT noindex metadata are omitted.
- Optional lastmod, virtual robots.txt Sitemap directive, admin settings.
- Rewrite rules are flushed once per plugin version after initialization.

Limitations:
- No Google Search Console submission or Indexing API calls in this phase.
- No automatic detection/suppression of other SEO plugin sitemaps yet. Disable other plugin sitemap features to avoid duplicate sitemap endpoints.
- XML output is generated on request; pagination caps each response at 500 entries.
- Search engines decide whether to crawl and index URLs.
