=== Chamika Announcement Bar ===
Contributors: chamikafernando
Tags: announcement-bar, notification-bar, customization
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight WordPress announcement bar with editable text, background color, text color, and an enable/disable setting.

== Features ==
* Enable or disable the announcement bar.
* Change the announcement message from the WordPress dashboard.
* Customize background and text colors.
* Uses WordPress Settings API and standard escaping/sanitization functions.
* Displays the bar using the wp_body_open action hook.

== Installation ==
1. Upload the `chamika-announcement-bar` folder to `/wp-content/plugins/`.
2. Activate "Chamika Announcement Bar" from the Plugins screen.
3. Go to Settings > Announcement Bar.
4. Update the message and colors, then save changes.

== Requirements ==
* WordPress 5.8 or later.
* PHP 7.4 or later.

== Notes ==
The active theme must call `wp_body_open()` for the announcement bar to appear.
Test on a staging site before using it on a production website.

== Author ==
Chamika Fernando
