<p align="center"><img src=".wordpress-org/banner-1544x500.png" alt="Maintenance Mode Lite"></p>

# Maintenance Mode Lite

[![WordPress](https://img.shields.io/badge/WordPress-6.2%2B-21759b?logo=wordpress&logoColor=white)](https://wordpress.org) [![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?logo=php&logoColor=white)](https://www.php.net) [![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](LICENSE) [![CI](https://github.com/marwan1496/maintenance-mode-lite/actions/workflows/ci.yml/badge.svg)](https://github.com/marwan1496/maintenance-mode-lite/actions/workflows/ci.yml)

One-click coming soon or maintenance page with automatic administrator bypass.

Put your site into maintenance or coming-soon mode with a single click, straight from the admin bar. Logged-in administrators keep seeing the real site, so you can keep working while visitors see a clean, branded message.

## Features

* One-click on/off toggle in the admin bar and on the settings page
* Maintenance mode (HTTP 503 with Retry-After) or Coming soon mode (HTTP 200); both send noindex headers
* Custom headline, message and colors
* Choose who bypasses: administrators, editors or any logged-in user
* Preview the page without turning the mode on
* Cache-friendly (sends DONOTCACHEPAGE and no-cache headers)
* The login page and admin area always stay reachable
* No tracking, no external requests, no ads

## Hooks

* `mmlite_bypass` (filter) — return true to let the current request skip the maintenance page.

## Requirements

* WordPress 6.2 or newer
* PHP 7.4 or newer

## Installation

1. Upload the plugin folder to `/wp-content/plugins/`, or install it from the Plugins screen.
2. Activate it through the **Plugins** screen.
3. Go to **Settings → Maintenance Mode** to write your message, or use the admin bar toggle.

## FAQ

**Will I lock myself out?**  

No. The login page and admin area are never blocked, and users allowed by the bypass setting always see the real site.

**Does it affect SEO?**  

Maintenance mode sends a 503 status with a Retry-After header, which tells search engines the downtime is temporary.

**Does it block the REST API?**  

No. It only replaces front-end pages. You can use the `mmlite_bypass` filter to adjust who sees the page.

**Can I preview the page?**  

Yes, use the Preview page button on the settings screen.

## Development

```bash
composer install
composer lint   # WordPress Coding Standards (phpcs)
composer fix    # auto-fix what can be fixed
```

The plugin follows the [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/). User-facing strings are translatable with the `maintenance-mode-lite` text domain.

```
maintenance-mode-lite/
|-- maintenance-mode-lite.php      # plugin header and bootstrap
|-- includes/       # classes
|-- assets/         # admin CSS/JS
|-- uninstall.php   # removes plugin data
`-- readme.txt      # WordPress.org listing
```

## Release

Bump the version in the plugin header, `readme.txt` (Stable tag and changelog) and the version constant, then push a tag such as `1.0.0`. The workflow in `.github/workflows/deploy-wporg.yml` publishes to WordPress.org when the `SVN_USERNAME` and `SVN_PASSWORD` repository secrets are set. Listing images live in `.wordpress-org/`.

## License

GPL-2.0-or-later. Copyright Marwan Shokry ([@marwan1496](https://github.com/marwan1496)).
