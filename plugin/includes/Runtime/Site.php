<?php
/**
 * @package SiteShifter
 */

namespace SiteShifter\Plugin\Runtime;

use SiteShifter\Database\Connection;
use SiteShifter\Support\SiteAddress;

defined('ABSPATH') || exit;

/** Facts about the running WordPress site, in the shapes the core expects. */
class Site
{
    /**
     * A separate mysqli connection from the DB_* constants. Not $wpdb: raw
     * queries must not touch $wpdb's caches or other plugins' query hooks.
     */
    public static function connection()
    {
        return new Connection(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, defined('DB_CHARSET') && DB_CHARSET ? DB_CHARSET : 'utf8mb4');
    }

    public static function prefix()
    {
        global $wpdb;

        return $wpdb->base_prefix;
    }

    /**
     * The address this site is really reached at. Hosts that keep another site's address in the
     * database and rewrite it on output (Hostinger staging) would otherwise make this site look
     * like the original: see SiteAddress::effective().
     */
    public static function homeUrl()
    {
        return SiteAddress::effective(untrailingslashit((string) home_url()), self::requestHost(), is_ssl());
    }

    /** Like homeUrl(), for the WordPress address (siteurl). */
    public static function siteUrl()
    {
        return SiteAddress::effective(untrailingslashit((string) site_url()), self::requestHost(), is_ssl());
    }

    /** The address stored in the database, which the content's links are written with. */
    public static function storedHomeUrl()
    {
        return untrailingslashit((string) get_option('home'));
    }

    /** The browser's Host in an admin or REST request; '' for WP-CLI and cron, which have none. */
    private static function requestHost()
    {
        if ((defined('WP_CLI') && WP_CLI) || wp_doing_cron() || !isset($_SERVER['HTTP_HOST'])) {
            return '';
        }

        return strtolower(sanitize_text_field(wp_unslash($_SERVER['HTTP_HOST'])));
    }

    /**
     * An import keeps this site's own address. When the admin is open over https but the stored
     * address is still http (common behind a proxy), the imported site should use https.
     */
    public static function importUrl($url)
    {
        $url = untrailingslashit((string) $url);

        return is_ssl() && strpos($url, 'http://') === 0 ? 'https://' . substr($url, 7) : $url;
    }

    /** Context for Preflight::run() for an in-place check. */
    /** Facts about this site that the import dry run compares a package against. */
    public static function importTarget()
    {
        global $wp_db_version;
        $target = [
            'prefix' => self::prefix(),
            'home' => self::importUrl(self::homeUrl()),
            'abspath' => untrailingslashit(ABSPATH),
            'wp_version' => get_bloginfo('version'),
            'wp_db_version' => isset($wp_db_version) ? (int) $wp_db_version : null,
            'db' => null,
        ];
        try {
            $target['db'] = self::connection();
        } catch (\Throwable $e) {
            $target['db_error'] = $e->getMessage();
        }

        return $target;
    }

    public static function preflightContext($newUrl = '')
    {
        $ctx = [
            'target_dir' => untrailingslashit(ABSPATH),
            'old_url' => self::storedHomeUrl(),
            'manifest' => [
                'site' => [
                    'wp_version' => get_bloginfo('version'),
                    'php_version' => PHP_VERSION,
                    'home' => self::storedHomeUrl(),
                    'url' => untrailingslashit((string) get_option('siteurl')),
                ],
            ],
        ];
        if ($newUrl !== '') {
            $ctx['new_url'] = $newUrl;
        }
        try {
            $ctx['db'] = self::connection();
        } catch (\Throwable $e) {
            $ctx['db'] = null;
            $ctx['db_error'] = $e->getMessage();
        }

        return $ctx;
    }
}
