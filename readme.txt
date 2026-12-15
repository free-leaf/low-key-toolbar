=== Low-Key ToolBar ===
Contributors:      freeleaf
Tags:              editor,gutenberg,toolbar
Stable tag:        1.2.0
Tested up to:      7.2
Requires at least: 6.6
Requires PHP:      7.4
License:           GPL-2.0-or-later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

This plugin makes the block editor toolbar less noticeable and improve block editor UX.
You can control Scale, Opacity, Vertical Position of the block editor toolbar.

== Description ==

Low-Key ToolBar makes the block editor toolbar less noticeable and improve block editor UX.

I think block editor toolbar is useful, but too big and too conspicuous and disturbing.
Sure, top toolbar mode is not disturbing, but is not user-friendly.

This plugin add its own setting sidebar to block editor and You can control scale, opacity, vertical position of the block editor toolbar.

By adjusting these properteis, the toolbar will be less noticeable, and it will improve UX.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/low-key-toolbar` directory, or install the plugin through the WordPress plugins screen directly.
1. Activate the plugin through the 'Plugins' screen in WordPress.

== Frequently Asked Questions ==

== Screenshots ==

1. Low-Key ToolBar makes the block editor toolbar less noticeable.
2. Change opasity.
3. Scaling toolbar.
4. Control vertical position
5. Toggle hovering zoomup

== Changelog ==

= 1.2.0 =
* Settings are now saved for each user. Existing settings are used as the initial values.
* Now available in the site editor.
* Show a message when settings could not be saved.
* Fixed an issue where the bottom margin setting was always saved as 0.
* Fixed an issue where reopening the settings sidebar reverted changes to the values from page load.
* Fixed an issue where the toolbar of nested blocks was not aligned to the left edge when scaled.
* Fixed an issue where the settings were also applied in top toolbar mode.
* Settings are now saved only when they are changed.
* Fixed a deprecation warning on PHP 8.1 or later.
* Fixed a notice on the block-based widgets screen.
* Fixed a possible conflict with other plugins that add admin body classes.
* Requires WordPress 6.6 or later.

= 1.1.1 =
* Fixed deprecation warning.

= 1.1.0 =
* Now available for all post types.
* Fixed problem with sidebar not displaying initial values.
* Remove dependency on jQuery.
* Change icon to original one.

= 1.0.1 =

* Fixed an issue where transparency settings were not applied when reloading.

= 1.0.0 =
* First Release

