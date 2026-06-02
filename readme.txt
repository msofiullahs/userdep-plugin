=== User Department ===
Contributors: sofi
Tags: users, profile, user-meta, admin
Requires at least: 6.0
Tested up to: 6.5
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds a Department field to WordPress user profiles and exposes it in the Users list table.

== Description ==

User Department adds a simple Department dropdown to every WordPress user profile screen and surfaces the chosen department in the Users list table inside wp-admin.

Features:

* Department dropdown on the user's own profile screen and on the admin "Edit User" screen.
* Selection is saved as user meta (`user_department`).
* New "Department" column on the Users list table.
* Filter the Users list by department.
* Settings page under Users → Departments to edit the available list.
* Self-contained: activating the plugin is enough — no manual database setup required.

Default departments: Management, Designer, Developer, SEO Team, Finance, Operations.

== Installation ==

1. Upload the `user-department` folder to the `/wp-content/plugins/` directory, or install the plugin through the WordPress Plugins screen.
2. Activate the plugin through the Plugins screen in WordPress.
3. Edit any user under Users → All Users to assign a department.
4. Optionally visit Users → Departments to customise the available list.

== Frequently Asked Questions ==

= Does this plugin create any database tables? =

No. The department selection is stored as user meta and the editable list is stored as a single WordPress option.

= What happens when I uninstall the plugin? =

The plugin deletes its option on uninstall. User meta is preserved so reinstalling and rebuilding the same list will keep existing assignments aligned.

= Can I change the available departments? =

Yes. Visit Users → Departments and edit the list, one label per line. Slugs are derived automatically.

== Changelog ==

= 0.1.0 =
* Initial release: profile dropdown, save handler, Users list column, department filter, settings page, uninstall cleanup.
