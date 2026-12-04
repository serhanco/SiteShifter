# SiteShifter

**Shift WordPress sites safely.** By [Serhan Demirel](https://serhandemirel.com)

[Türkçe](README.tr.md) · [Download](https://github.com/serhanco/SiteShifter/releases/latest) · [Changelog](CHANGELOG.md) · [Contributing](CONTRIBUTING.md) · [Security](SECURITY.md)

SiteShifter moves a WordPress site from any host (localhost, GoDaddy, Hostinger, cPanel/hPanel, a VPS) to a new one, including a change of domain, and checks everything that could make the move fail *before* it starts. It is free software under the GPL.

It comes in three forms that share one engine:

| Form | Use it when | Get it |
|---|---|---|
| **WordPress plugin** | You can log in to WordPress on both sites. | `siteshifter.zip` from [releases](https://github.com/serhanco/SiteShifter/releases/latest) |
| **`installer.php`** | The new server has no WordPress yet, or you only have a SQL dump and a zip. | `installer.php` from [releases](https://github.com/serhanco/SiteShifter/releases/latest) |
| **Command line (CLI / WP-CLI)** | You have SSH access. | this repository |

Requirements: PHP 7.4 or newer, MySQL 5.7+ or MariaDB 10.4+ recommended, WordPress 5.8 or newer. Multisite is detected and not supported yet.

## What it does

- **Checks before the move.** PHP version and extensions, memory, time limits, upload limits, disk space, database version and collation, file permissions, cache and firewall files with hard-coded paths, DNS and SSL for the new address, and plugins with domain-bound licences (Elementor Pro, WP Rocket, ACF Pro, WPML, Gravity Forms and more). Each item is *block*, *warn* or *ok*, so nothing fails halfway.
- **Safe address change.** Replaces the old address in every table: plain, `www`, protocol-relative, JSON-escaped (Elementor, block editor) and URL-encoded forms, and server paths. Serialized PHP data is rewritten by a parser, never instantiated, and string lengths are recalculated.
- **https, proxies and www.** If the new address is `https://`, every `http://` and `www` variant becomes that address. Sites behind Cloudflare or any other proxy or CDN get a small `wp-config.php` block so WordPress sees https correctly.
- **Resumable steps with a live percentage.** Export, import and transfer run in short steps, so low PHP time limits are not a problem.
- **Undo.** Replace mode keeps the previous tables and files until you delete them.
- **Verification after the move.** Every place the old address is still found is listed by table and column, and row counts are compared.

## WordPress plugin

1. Download `siteshifter.zip` from the [latest release](https://github.com/serhanco/SiteShifter/releases/latest).
2. In WordPress go to **Plugins > Add New > Upload Plugin**, choose the zip and activate it.
3. Open **SiteShifter** in the admin menu.

What you can do there:

- **Export** a package: everything, structure only, settings only, content only, or a custom selection. A size check runs first and suggests copying a very large uploads folder by hand.
- **Import** a package with a dry run first, then apply it in *Replace* mode (the site becomes exactly the package, with undo) or *Merge* mode (keeps what is there, adds what is new, you decide conflicts).
- **Move without downloading:** fetch a package from another site with a 30 minute link, keep packages in your own **Google Drive**, or **clone** another SiteShifter site with a 24 hour read-only clone key.
- **Change address** of the current site with backup and undo.
- **Packages** and **Checks and history** screens.

The interface is English and Turkish. Other languages can be added with a `.po` file.

## installer.php

Use it on a server that has no WordPress yet.

1. Upload `installer.php` and either a SiteShifter package or your own SQL dump and zip (for example from cPanel) to the new site's folder.
2. Open `https://new-domain.com/installer.php` in a browser.
3. Enter the new database details and address and follow the three steps.

If your zip has no WordPress core files, they are downloaded from wordpress.org. Delete `installer.php` when you are done.

## Command line

```bash
git clone https://github.com/serhanco/SiteShifter.git && cd SiteShifter && composer install --no-dev

# on the old server
bin/siteshifter export --path=/var/www/old-site --out=site.zip

# on the new server
bin/siteshifter preflight --dir=/var/www/new-site --zip=site.zip --url=https://new-domain.com \
    --db-name=new_db --db-user=new_user --db-pass=secret
bin/siteshifter install   --dir=/var/www/new-site --zip=site.zip --url=https://new-domain.com \
    --db-name=new_db --db-user=new_user --db-pass=secret

# only change the address of an existing site
bin/siteshifter replace --path=/var/www/site --from=http://old.test --to=https://new.com

# check the live site after DNS points to the new server (Cloudflare, SSL, redirects, mixed content)
bin/siteshifter check --url=https://new.com
```

`bin/siteshifter help` lists every option. With WP-CLI: `wp --require=/path/to/SiteShifter/wp-cli.php siteshifter export|replace|preflight`. With the plugin active, `wp siteshifter-cloud` and `wp siteshifter-clone` are available too.

### What happens on the new server

`backup` (existing tables renamed, `wp-config.php` saved) → `extract` → `core` → `config` → `import` → `replace` → `finalize` (caches with old addresses cleared, server-specific drop-ins disabled, `.user.ini` and `.htaccess` paths fixed) → `verify`. Every step can be resumed, and if one fails the previous tables and `wp-config.php` can be restored.

## Privacy and external services

SiteShifter sends nothing anywhere unless you ask it to. It connects to:

- **Google Drive**, only when you connect your own Google account in the plugin. It can see only the files SiteShifter itself created (`drive.file` scope). [Privacy policy](https://serhandemirel.com/siteshifter/privacy).
- **wordpress.org**, only to download WordPress core files when your zip has none.
- **Your other site**, when you use a transfer link or a clone key.
- **Your new address**, when you run the live site check.

A package contains your database (including password hashes) and `wp-config.php`. Keep it private and delete it after use.

## Development

```bash
composer install
composer test                                   # unit + integration (MySQL/MariaDB: SS_DB_HOST, SS_DB_USER, SS_DB_PASS)
php bin/build-installer.php                     # writes dist/installer.php
php bin/build-plugin.php                        # writes dist/siteshifter.zip
php bin/make-pot.php && php bin/make-mo.php     # translations
WP_CORE=/path/to/wordpress tests/e2e/run.sh     # real WordPress, both import modes
```

See [CONTRIBUTING.md](CONTRIBUTING.md) for how the code is organised and how to send a change.

### Releasing

Update the version in `plugin/siteshifter.php`, `plugin/readme.txt`, `src/Cli/Application.php` and `installer/ui.php` (a test checks they match) and add it to `CHANGELOG.md`. After merging, publish a release on GitHub with a tag such as `v0.3.0` on `main`. The `release` workflow builds `siteshifter.zip`, `installer.php` and `SHA256SUMS` and attaches them to the release.

## License

[GPL-2.0-or-later](LICENSE), the same as WordPress.

SiteShifter is made by [Serhan Demirel](https://serhandemirel.com).
