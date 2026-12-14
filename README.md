# Chamika Announcement Bar

A lightweight custom WordPress plugin that adds a configurable announcement bar near the top of a website.

## Features
- Enable / disable the bar from the WordPress dashboard
- Edit the announcement message
- Customize background and text colors
- Uses the WordPress Settings API
- Sanitizes saved settings and escapes output
- Displays via the `wp_body_open` action hook

## Installation
1. Upload the `chamika-announcement-bar` folder to `wp-content/plugins/`, or upload the ZIP through **Plugins → Add New → Upload Plugin**.
2. Activate **Chamika Announcement Bar**.
3. Open **Settings → Announcement Bar**.
4. Customize the message and colors, then save.

## Requirements
- WordPress 5.8+
- PHP 7.4+

## Important
The active theme must call `wp_body_open()` for the bar to display. Test on a staging site before production use.

## Author
Chamika Fernando
