<?php
/**
 * Runs when SiteShifter is deleted from the Plugins screen.
 *
 * Removes the plugin's settings, its scheduled clean-up and the encrypted
 * vault with Google Drive sign-ins and clone keys. Packages and undo backups
 * in wp-content/siteshifter-work are the site owner's data and are kept: they
 * are deleted on the Packages screen, or by removing that folder by hand.
 *
 * @package SiteShifter
 */

defined('WP_UNINSTALL_PLUGIN') || exit;

delete_option('siteshifter_retention');
wp_clear_scheduled_hook('siteshifter_prune');

$siteshifter_vault = WP_CONTENT_DIR . '/siteshifter-work/vault.php';
if (is_file($siteshifter_vault)) {
    wp_delete_file($siteshifter_vault);
}
unset($siteshifter_vault);
