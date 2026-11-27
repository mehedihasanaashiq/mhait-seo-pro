# Development Guide

## Requirements

- WordPress 6.2+
- PHP 7.4+
- No third-party runtime dependency in the foundation release.

## Coding rules

- Guard directly accessed PHP files with `ABSPATH` or the appropriate WordPress uninstall constant.
- Use the `MHAIT\\SEOPro` namespace.
- Escape output, sanitize input, validate permissions, and verify nonces in all admin actions.
- Use WordPress APIs where possible.
- Do not perform network requests during activation.
- Add database tables only when required by an implemented feature and include a migration.
- Do not delete user data during deactivation.
- Never log access tokens, secrets, personal data, or raw request payloads.
- Load admin assets only on plugin pages.
- Keep all plugin functionality open source; no paid tier or feature gating.
