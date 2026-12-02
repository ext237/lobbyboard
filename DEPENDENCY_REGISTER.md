# Dependency register

No application dependencies or manifests exist. WordPress core and PHP 8.0 or later are platform prerequisites. Third-party runtime libraries and plugin dependencies are prohibited. CI uses PHP and Node syntax checks and GitHub Actions checkout. Additional tooling requires supervisor approval. Do not distribute CI tools in the plugin.

The plugin scripts use script handles that WordPress core includes: `wp-api-fetch`, `wp-i18n`, and `wp-a11y`. The plugin does not bundle them. The optional PHP `intl` extension improves locale-aware sorting. Without it, sorting is case-insensitive and ignores accents.

## Development tools (approved 2026-12-01, not distributed)

Installed globally on the developer machine with Composer 2.11.3, not in this repository:

| Package | Version | Purpose |
| --- | --- | --- |
| wp-coding-standards/wpcs | 3.4.1 | WordPress coding standards for PHP_CodeSniffer |
| phpcompatibility/phpcompatibility-wp | 2.1.8 | PHP 8.0+ compatibility checks |

Composer resolved these dependencies with them: PHP_CodeSniffer, phpcsstandards/phpcsutils 1.2.3, phpcsstandards/phpcsextra 1.5.1, phpcompatibility/php-compatibility 9.3.5, and dealerdirect/phpcodesniffer-composer-installer 1.2.1. The Composer audit reported no security advisories.

Run `phpcs` from the repository root. It reads `phpcs.xml.dist`.

