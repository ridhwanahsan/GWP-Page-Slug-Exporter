=== GWP Page URL Exporter ===
Contributors: GRT Woo Press
Tags: export, urls, pages, snippets, admin, copy
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

== Description ==

GWP Page URL Exporter is a lightweight, developer-friendly admin tool that exports WordPress URLs as PHP code snippets using esc_url and home_url(). It supports search, pagination, copying individual snippets and slugs, copying all, and exporting all or selected items to TXT. Works with pages, posts, and any public custom post type, with an option to include parent slugs in the path.

Key features:
- Admin page: Dashboard → GWP Page Exporter
- List items with Search and Pagination
- Generate PHP snippet automatically per item
- Copy snippet and Copy slug buttons
- Copy Selected, Copy All
- Export Selected (TXT), Export All (TXT)
- Settings: Include Home URL, Items per page, Include Parent Slug in URL
- Scoped CSS (gwp-*) and scripts loaded only on plugin page

Example snippet:
<?php echo esc_url( home_url( '/about-us' ) ); ?>

== Installation ==

1. Upload the plugin folder to wp-content/plugins
2. Activate “GWP Page URL Exporter” from Plugins
3. Open Dashboard → GWP Page Exporter
4. Optional: Configure Settings under GWP Page Exporter → Settings

== Usage ==

1. Open Dashboard → GWP Page Exporter
2. Choose Post Type (Page, Post, or a public CPT)
3. Use Search to filter items; navigate via Pagination
4. Click “Copy” to copy a PHP snippet; “Copy Slug” or click the slug to copy only the slug
5. Select items and use “Copy Selected” or “Export Selected (TXT)”
6. Use “Export All Pages (TXT)” or “Copy All” for the full list
7. Settings:
   - Include Home URL snippet: Adds <?php echo esc_url( home_url( '/' ) ); ?> at the top of preview and exports
   - Items per page: Adjust pagination size
   - Include Parent Slug in URL: ON uses full hierarchical path; OFF uses only the child slug

== Screenshots ==

1. Exporter list with search, pagination, and copy controls
2. Settings page (Include Home URL, Items per page, Include Parent Slug in URL)
3. TXT export of snippets

== Frequently Asked Questions ==

= Does it override theme CSS? =
No. Styles are scoped with gwp-* classes and loaded only on the plugin admin page.

= Can I export custom post types? =
Yes. Select the post type from the dropdown. Export All and Export Selected respect the chosen post type.

= What does “Include Parent Slug in URL” do? =
ON: builds the full path from the permalink (e.g., /parent/child). OFF: uses only the child slug (e.g., /child).

= Is it secure? =
Yes. Actions require manage_options, are protected by nonces, and all outputs are escaped.

== Changelog ==

= 1.0.0 =
- Initial release: exporter page, search, pagination, copy actions, TXT export (all/selected), post type selector, settings (home URL, per-page, parent slugs).

== Upgrade Notice ==

= 1.0.0 =
First stable release. Review settings after upgrading.

