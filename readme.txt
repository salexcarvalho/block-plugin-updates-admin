=== Bloqueador de Atualizações de Plugins com Interface ===
Contributors: salexcarvalho
Tags: updates, plugins, block updates, plugin updates, admin
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Block updates of selected plugins through a simple admin screen.

== Description ==

This plugin lets administrators choose which installed plugins must not receive update notices, avoiding unwanted changes or compatibility problems (for example with customized plugins).

**Features**

* Admin screen (menu **Bloquear Atualizações**) listing all installed plugins with a checkbox to block each one.
* Blocked plugins are removed from the update transient, so WordPress no longer offers their updates.
* Only users with the `manage_options` capability can change the list.

Note: this hides updates offered through the WordPress update transient. It does not stop updates made manually by uploading files or by other tools.

*Nota (PT-BR):* a interface do plugin está em português do Brasil.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install the ZIP through **Plugins > Add New**.
2. Activate the plugin through the **Plugins** menu.
3. Open **Bloquear Atualizações** in the admin menu, tick the plugins to block and save.

== Frequently Asked Questions ==

= Can I unblock a plugin later? =

Yes. Untick it on the same screen and save.

= Does it block automatic updates too? =

Blocked plugins are removed from the list of available updates, so WordPress has nothing to install for them.

= Does it block security updates? =

Yes, for the plugins you select. Review blocked plugins regularly to keep your site secure.

== Changelog ==

= 1.0 =
* Initial release.
* Setting sanitized against the list of installed plugins; checkboxes rendered with `checked()`; strings internationalized.

== Upgrade Notice ==

= 1.0 =
Initial release.
