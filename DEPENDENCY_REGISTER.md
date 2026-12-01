# Dependency register

No application dependencies or manifests exist. WordPress core and PHP 8.0 or later are platform prerequisites. Third-party runtime libraries and plugin dependencies are prohibited. CI uses PHP and Node syntax checks and GitHub Actions checkout. Additional tooling requires supervisor approval. Do not distribute CI tools in the plugin.

The plugin scripts use script handles that WordPress core includes: `wp-api-fetch`, `wp-i18n`, and `wp-a11y`. The plugin does not bundle them. The optional PHP `intl` extension improves locale-aware sorting. Without it, sorting is case-insensitive and ignores accents.
