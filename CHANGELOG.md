# Changelog

All notable changes to SiteShifter. Versions follow [Semantic Versioning](https://semver.org/); until 1.0 a minor version may change how things work.

## 0.3.1 (2026-12-04)

- Ready for public use: README in English and Turkish, contributing guide, security policy, issue templates.
- WordPress plugin: `uninstall.php` removes settings, the clean-up schedule and stored sign-ins and clone keys; packages and undo backups are kept.
- Fixed: the built plugin had `includes/Cloud/Client.php` and `client.php` side by side, so on Windows and macOS one overwrote the other when the zip was unpacked.
- readme.txt: external services and privacy sections, tested up to WordPress 7.1.
- CI runs the WordPress Plugin Check on every change.

## 0.3.0 (2026-12-04)

- Google Drive: keep packages in your own Drive and bring them into another site.
- Clone: copy another SiteShifter site into this one with a 24 hour, read-only clone key (`wp siteshifter-clone`).
- Hosts that keep another site's address in the database (such as Hostinger staging) are recognised by the address the site is opened at.
- Check reports name the same old address the import replaces.
- In-page confirmations instead of browser pop-ups.
- Checks and history lists past address changes, imports and copies, with where the old address is still found.
- Clearer disk space note, translated check titles, sign-out notice on the address change screen.
- Release workflow attaches the files to a release published from the GitHub website.

## 0.2.1 (2026-11-16)

- Fetch a package straight from another site with a 30 minute link (Export > Create a link for another site, Import > Fetch from another site).
- Removed the installer's "will be replaced" warning from the Export screen.

## 0.2.0 (2026-11-15)

- WordPress plugin: selective export, size check, packages screen, error codes with fixes.
- Chunked upload, dry run, Replace and Merge import with undo.
- Turkish translation.
- Version mismatch warnings for PHP, the database server and WordPress.

## 0.1.0

- Core engine: pre-flight checks, packaging, serialization-safe address replacement, verification scan.
- Command line tool, WP-CLI commands and the standalone `installer.php`.
- https, proxy/CDN and www handling, live site check.
