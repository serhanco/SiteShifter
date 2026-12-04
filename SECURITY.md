# Security policy

## Supported versions

Only the [latest release](https://github.com/serhanco/SiteShifter/releases/latest) receives security fixes.

## Reporting a vulnerability

Please do **not** open a public issue. Report it privately through GitHub: **Security > Report a vulnerability** on this repository ([direct link](https://github.com/serhanco/SiteShifter/security/advisories/new)).

Include the version, which form is affected (plugin, `installer.php`, CLI), the steps to reproduce and what an attacker could do. Never send real packages, database dumps or passwords.

You will get an answer within 7 days. A fix is released as soon as it is ready, and you are credited in the release notes unless you prefer not to be.

## Things to know when using SiteShifter

- A package contains the whole database (including password hashes) and `wp-config.php`. Keep it private and delete it after use.
- Import only packages you made yourself or got from someone you trust. A package carries plugins, themes and a database, so a hostile package can take over the site it is imported into, like installing an unknown plugin.
- `installer.php` belongs to the first browser that opens it and stops working 6 hours after upload. On a server other people can reach before you, set `SITESHIFTER_PASSWORD` at the top of the file before uploading it.
- Delete `installer.php` from the server when the move is finished. The clean-up button on the installer's last screen deletes it with its work files.
- Transfer links last 30 minutes and clone keys 24 hours. Revoke a clone key you no longer need.
