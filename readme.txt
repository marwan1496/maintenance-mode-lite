=== Maintenance Mode Lite ===
Contributors: mshokry
Tags: maintenance, maintenance mode, coming soon, under construction, 503
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

One-click coming soon or maintenance page with automatic administrator bypass.

== Description ==

Put your site into maintenance or coming-soon mode with a single click, straight from the admin bar. Logged-in administrators keep seeing the real site, so you can keep working while visitors see a clean, branded message.

**Features**

* One-click on/off toggle in the admin bar and on the settings page
* Maintenance mode (HTTP 503 with Retry-After) or Coming soon mode (HTTP 200); both send noindex headers
* Custom headline, message and colors
* Choose who bypasses: administrators, editors or any logged-in user
* Preview the page without turning the mode on
* Cache-friendly (sends DONOTCACHEPAGE and no-cache headers)
* The login page and admin area always stay reachable
* No tracking, no external requests, no ads

= Hooks =

* `mmlite_bypass` (filter) — return true to let the current request skip the maintenance page.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install it from the Plugins screen.
2. Activate it through the **Plugins** screen.
3. Go to **Settings → Maintenance Mode** to write your message, or use the admin bar toggle.

== Frequently Asked Questions ==

= Will I lock myself out? =

No. The login page and admin area are never blocked, and users allowed by the bypass setting always see the real site.

= Does it affect SEO? =

Maintenance mode sends a 503 status with a Retry-After header, which tells search engines the downtime is temporary.

= Does it block the REST API? =

No. It only replaces front-end pages. You can use the `mmlite_bypass` filter to adjust who sees the page.

= Can I preview the page? =

Yes, use the Preview page button on the settings screen.

== Changelog ==

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
