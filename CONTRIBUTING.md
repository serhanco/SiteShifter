# Contributing to SiteShifter

Thank you for helping. Bug reports, translations and pull requests are all welcome. Issues and pull requests can be written in English or Turkish.

## Reporting a bug

Open an [issue](https://github.com/serhanco/SiteShifter/issues/new/choose) and include:

- the SiteShifter version and which form you used (plugin, `installer.php`, CLI);
- PHP, database and WordPress versions on both sites, and the hosts;
- the error code and message shown (for example `SS_E_DISK_FULL`), and what you did just before.

Never attach a package, a database dump or `wp-config.php`: they contain passwords. Security problems go to [SECURITY.md](SECURITY.md), not to a public issue.

## How the code is organised

| Folder | What is in it |
|---|---|
| `src/` | The shared engine, namespace `SiteShifter\`. Plain PHP 7.4, no runtime dependencies, no WordPress functions. |
| `plugin/` | The WordPress plugin, namespace `SiteShifter\Plugin\`. The build copies `src/` into it as `SiteShifter\Core\`. |
| `installer/` | The standalone `installer.php` user interface. |
| `wp-cli.php`, `bin/siteshifter` | Command line front ends. |
| `bin/build-*.php` | Build `dist/siteshifter.zip` and `dist/installer.php`. |
| `tests/` | PHPUnit unit and integration tests, and an end-to-end script against a real WordPress. |

## Making a change

1. Fork the repository and create a branch from `main`.
2. `composer install`
3. Make the change and add or update a test for it.
4. Run the tests. Integration tests need MySQL or MariaDB:

   ```bash
   SS_DB_HOST=127.0.0.1 SS_DB_USER=root SS_DB_PASS=root composer test
   php bin/build-plugin.php && php bin/build-installer.php
   ```

5. Open a pull request. The CI runs the tests on PHP 7.4 to 8.4 with MariaDB and MySQL.

Some rules the code follows:

- **Nothing may fail halfway.** If something can stop a move, check it in the pre-flight report before anything is changed.
- **Everything can be undone.** Keep the previous data until the user removes it.
- **Long work runs in short, resumable steps** and reports a percentage.
- **Every message the user sees is translatable.** Use the `siteshifter` text domain in the plugin, then run `php bin/make-pot.php` and update `plugin/languages/siteshifter-tr_TR.po` and `php bin/make-mo.php`.
- **Keep PHP 7.4 compatibility** and avoid new runtime dependencies.
- Keep the "by Serhan Demirel" credit in the interface.

## Translations

Copy `plugin/languages/siteshifter.pot` to `siteshifter-<locale>.po` (for example `siteshifter-de_DE.po`), translate it with Poedit or any `.po` editor, and open a pull request. `php bin/make-mo.php` builds the `.mo` file.

## License

By contributing you agree that your contribution is licensed under [GPL-2.0-or-later](LICENSE), the license of the project.
