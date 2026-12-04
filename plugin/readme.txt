=== SiteShifter ===
Contributors: serhandemirel
Tags: migration, backup, move site, change domain, search replace
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.3.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Shift WordPress sites safely: pre-flight checks, resumable export and import, serialization-safe address changes. By Serhan Demirel.

== Description ==

SiteShifter moves a WordPress site to another host or address and checks everything that could make the move fail before it starts.

* Export a package (files and database) in small resumable steps with a live percentage. Choose what goes in: everything, structure only, settings only, content only, or a custom selection of content types.
* Size check before the export: it measures uploads, plugins, themes and the database, checks free disk space and suggests copying a very large uploads folder by hand.
* Packages screen: list, download and delete packages, with optional automatic clean-up.
* Import with a dry run first. Replace mode makes the site exactly the package using staging tables and a single quick switch, and keeps the old data so the import can be undone. Merge mode keeps what is on the site, adds what is new and lets you decide conflicts (themes, plugins, media, settings, users, posts); IDs are translated and links that cannot be translated are listed, never guessed.
* Change address: serialization-safe search and replace (also Elementor, ACF, WPML values), with a backup and undo.
* Clear error messages with a stable code and the fix (permissions, disk space, open_basedir, database rights, time and memory limits).
* Move without downloading: fetch a package from another site with a 30 minute link, keep packages in your own Google Drive, or clone another SiteShifter site with a 24 hour, read-only clone key.
* Turkish and English interface; other languages can be added with a .po file.

Multisite is detected and the plugin stays off there in this version. Package encryption is planned.

SiteShifter is free software. The source code, the command line tool and the standalone installer.php are on [GitHub](https://github.com/serhanco/SiteShifter).

== External services ==

SiteShifter sends nothing anywhere unless you use one of these features.

= Google Drive =

Used only when you connect a Google account on the Cloud screen, to keep packages in your own Drive and bring them into another site. SiteShifter asks only for access to the files it creates itself (drive.file scope). When you connect, the plugin sends a sign-in request to Google and shows you a code to enter at google.com/device. After that it sends the package files you choose to upload, and requests the list of SiteShifter packages and the files you choose to download. Your Google sign-in is stored encrypted on your own server, never in the database or in a package. Disconnecting removes it.

Service provided by Google: [Terms of Service](https://policies.google.com/terms), [Privacy Policy](https://policies.google.com/privacy). SiteShifter's own [privacy policy](https://serhandemirel.com/siteshifter/privacy).

= Your other WordPress sites =

A transfer link (Export > Create a link for another site) or a clone key lets another site you control download a package or a copy of this site. The other site's address is the one you enter; nothing is sent to anyone else.

== Privacy ==

The plugin adds no tracking, cookies or analytics. Packages contain your database (including password hashes) and wp-config.php and stay on your server until you delete them.

By [Serhan Demirel](https://serhandemirel.com).

== Installation ==

1. Download siteshifter.zip from the GitHub releases page.
2. In WordPress go to Plugins > Add New > Upload Plugin, choose the zip and activate it.
3. Open Tools > SiteShifter.

== Frequently Asked Questions ==

= Does an import delete my site? =

Replace mode keeps the previous database tables and files until you delete the backup, so you can undo it. Merge mode never deletes anything.

= What does uninstalling remove? =

Deleting the plugin removes its settings, its scheduled clean-up and the stored Google sign-in and clone keys. Packages and undo backups in wp-content/siteshifter-work are kept so you do not lose them by accident: delete them on the Packages screen first, or remove that folder by hand.

= Is my package safe to share? =

No. A package contains your database (including password hashes) and wp-config.php. Keep it private and delete it after use.

== Changelog ==

= 0.3.1 =
* Fixed: on Windows and macOS one of two Google Drive client files overwrote the other when the zip was unpacked.
* Deleting the plugin removes its settings, schedule, Google sign-in and clone keys; packages and undo backups are kept.
* External services and privacy sections, tested up to WordPress 7.1.

= 0.3.0 =
* Google Drive: keep packages in your own Drive and bring them into another site.
* Clone: copy another SiteShifter site into this one with a 24 hour, read-only clone key.
* Hosts that keep another site's address in the database (such as Hostinger staging) are recognised by the address the site is opened at.
* Check reports name the same old address the import replaces.
* In-page confirmations instead of browser pop-ups.
* Checks and history lists past address changes, imports and copies, with where the old address is still found.
* Clearer disk space note, translated check titles, sign-out notice on the address change screen.

= 0.2.1 =
* Fetch a package straight from another site with a 30 minute link (Export > Create a link for another site, Import > Fetch from another site).
* Removed the installer's "will be replaced" warning from the Export screen.

= 0.2.0 =
* Selective export, size check, packages screen, error codes with fixes.
* Chunked upload, dry run, Replace and Merge import with undo.
* Turkish translation.

= 0.1.0 =
* Plugin skeleton.
