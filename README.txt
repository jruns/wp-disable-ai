=== Disable AI ===
Contributors: jruns
Tags: ai, disable ai, disable-ai, sustainability, turn off
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 1.2.0
License: GPL-2.0+
License URI: http://www.gnu.org/licenses/gpl-2.0.txt

An easy way to turn off AI features and notifications in plugins, themes, and WordPress Core.

== Description ==

Disable AI lets you turn off AI features in plugins and WordPress Core. Tired of WordPress, plugins and themes adding AI features you don't want? Tired of getting bothered all the time to pay for AI features? Remove them now, easily.

Features:

* Turn off AI features in specific plugins from Settings > Disable AI.
* Turn off AI support in WordPress Core from Settings > Disable AI.

This plugin currently supports disabling AI features and notifications in:

* All in One SEO
* Elementor
* Enable Media Replace
* Jetpack
* Rank Math SEO
* WPForms Lite
* Yoast SEO
* WordPress Core and the Abilities API

== Installation ==

From your WordPress dashboard

1. Visit Plugins > Add New
2. Search for "Disable AI"
3. Install and Activate Disable AI from your Plugins page
4. Visit Settings > Disable AI to configure

== Screenshots ==

1. Admin Settings Page

== Frequently Asked Questions ==

= Why is this free? =

Because AI can have negative impacts on people and the planet. And because AI should not be forced on anyone.

= How can I configure plugin settings from my wp-config.php file? =

There is a Settings page for the plugin in your wp-admin. But you can also disable AI in specific plugins by setting their related constants to true in your wp-config.php file. Ex: DISAI_PLUGIN_AIOSEO, DISAI_PLUGIN_ELEMENTOR, DISAI_PLUGIN_ENABLE_MEDIA_REPLACE, DISAI_PLUGIN_RANKMATH

If you also want to make a few less database queries and only configure plugin settings from wp-config.php, you can set the DISAI_ENABLE_WPCONFIG_MODE constant to true in your wp-config.php file.

== Changelog ==

= 1.2.0 =
* New: Add support for Enable Media Replace - Disable AI features: Remove background, Upscale image, and Bulk Enhance.
* Updated: Modify how utilities are loaded to be a little faster.

= 1.1.0 = 
* New: Add support for Jetpack - Disable Jetpack AI, and remove related menus and features.
* New: Elementor - Hide Angie button and Custom Widget panel from Elementor Editor.
* New: Confirm support for WordPress 7.2.

= 1.0.1 =
* Fixed: Add Core utilities that were missing in 1.0.0. Disabling AI in WordPress Core and hiding the Connectors page will now work.

= 1.0.0 =
* New: Elementor - Disable Elementor MCP feature and remove related admin menus.
* New: Add option to hide WP Core Connectors page from the Settings menu.
* Updated: Compatibility with WordPress 7.1.
* Fixed: Correctly disable WP Core AI features in WP 7.0+.

= 0.5.0 =
* New: Add support for disabling WordPress Core AI features and the Abilities API.
* New: Remove AIOSEO's AI admin menu items.
* New: Remove AIOSEO's AI-related Block editor options and buttons.

= 0.4.2 =
* New: Remove Yoast SEO's AI Brand Insights admin menu items.

= 0.4.1 =
* New: Support wp-config.php constant DISAI_ENABLE_WPCONFIG_MODE for enabling/disabling plugin settings from wp-config.php.
* Updated: Convert wp-config.php string constants to booleans so 'false' evaluates to false.
* Updated: Compatibility with WordPress 6.9.

= 0.4.0 =
* New: Add support for Rank Math SEO - Disable Content AI module and features, and hide the module from the Rank Math admin Dashboard.
* Updated: Add AIOSEO editor styles to fewer admin pages, and disable the AI features on custom post type edit screens.
* Updated: Load utilities earlier in the WP sequence so Rank Math SEO's options can be overridden.
* Fixed: Correctly update Yoast SEO settings when disabling AI.

= 0.3.0 =
* Updated: Rename plugin option and add sanitization.
* Updated: Update PHP file structure and comments.
* Updated: Move css to enqueued files.
* Updated: Hide AIOSEO AI tab in AIOSEO's General Settings, and load style in Elementor editor too.

= 0.2.0 =
* New: Add support for All in One SEO. Hide AI menu items and tabs, hide AI buttons, and remove the Writing Assistant metabox in the post editor.
* Updated: Remove WP from more instances of the plugin's name to comply with WordPress plugin repository rules.

= 0.1.0 =
* Initial release with support for disabling AI in Elementor, WPForms Lite, and Yoast SEO.