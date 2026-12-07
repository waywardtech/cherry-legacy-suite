# Cherry Framework Legacy Suite

[![CI](https://github.com/waywardtech/cherry-legacy-suite/actions/workflows/ci.yml/badge.svg)](https://github.com/waywardtech/cherry-legacy-suite/actions/workflows/ci.yml)
[![Release](https://img.shields.io/github/v/release/waywardtech/cherry-legacy-suite)](https://github.com/waywardtech/cherry-legacy-suite/releases/latest)

Maintenance forks of select Cherry Framework plugins and the parent theme, updated for **PHP 8.2 / 8.4** and **WordPress 6.7+** compatibility. This repository aggregates the patched code so site maintainers can keep legacy Cherry-based sites running without modern-PHP deprecations or fatal errors.

## Quick links

- Plugins: [`plugins/`](plugins/)
- Theme: [`themes/cherryframework4/`](themes/cherryframework4/)
- License: [`LICENSE`](LICENSE)

## Installation

- **Releases (recommended):** Download individual component zips from [GitHub Releases](https://github.com/waywardtech/cherry-legacy-suite/releases) (built automatically on release).
- **Manual:** Copy the plugin folder(s) into `wp-content/plugins/` or `themes/cherryframework4/` into `wp-content/themes/` and activate in WordPress Admin.

## Included forks

- **`cherry-plugin`** *(v1.2.8.3)* — Core Cherry extensions and widgets. Fixes PHP 7.4+ string-offset deprecations while preserving upstream behaviour.
- **`cherry-portfolio`** *(v1.0.5.2)* — Portfolio CPT and templates. Deferred textdomain and template-call fixes.
- **`cherry-shortcodes`** *(v1.0.7.7)* — Shortcodes library. Replaces removed jQuery patterns and modernises AJAX script injection.
- **`cherry-team`** *(v1.0.9)* — Team CPT and widgets. Internationalization and template deferral.
- **`cherry-testimonials`** *(v1.1.4)* — Testimonials CPT and shortcodes. Minor compatibility fixes and template updates.
- **`cherryframework4`** *(v4.0.5.7)* — Parent theme. Removes `each()`, fixes dynamic properties, and modernises admin UI scripts.

## Per-component READMEs

Each plugin and theme directory includes its own README with install/usage and changelog notes:

- [`plugins/cherry-portfolio/README.md`](plugins/cherry-portfolio/README.md)
- [`plugins/cherry-shortcodes/README.md`](plugins/cherry-shortcodes/README.md)
- [`plugins/cherry-plugin/README.md`](plugins/cherry-plugin/README.md)
- [`plugins/cherry-team/README.md`](plugins/cherry-team/README.md)
- [`plugins/cherry-testimonials/README.md`](plugins/cherry-testimonials/README.md)
- [`themes/cherryframework4/README.md`](themes/cherryframework4/README.md)

## Contributing

Issues and pull requests are welcome. Keep changes small and focused: core compatibility fixes, PHP 8+ support, and security patches only.

## License

GPL (same license as upstream Cherry Framework). See [`LICENSE`](LICENSE) for details.

## Support

Forked and maintained by SitesFareEdge. For context on the site and local Docker development environment, see [`waywardtech/thefaredge-space-wp-dev`](https://github.com/waywardtech/thefaredge-space-wp-dev).
