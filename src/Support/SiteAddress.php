<?php

namespace SiteShifter\Support;

/**
 * The address a site is really reached at. Some hosts (Hostinger staging, for one) keep the
 * original site's address in the database and rewrite it on output, so the stored "home"
 * names another site. In an admin request the browser's Host header is the truth.
 */
class SiteAddress
{
    /**
     * @param string $stored  the address WordPress reports (home_url())
     * @param string $host    the request's Host header, '' outside a web request
     * @param bool   $secure  whether the request came over https (proxies included)
     */
    public static function effective(string $stored, string $host, bool $secure): string
    {
        $stored = rtrim($stored, '/');
        $host = strtolower(trim($host));
        $parts = parse_url($stored);
        if (!is_array($parts) || empty($parts['host']) || !self::isDomain($host)) {
            return $stored;
        }
        $storedHost = strtolower($parts['host']) . (isset($parts['port']) ? ':' . $parts['port'] : '');
        if (self::bare($storedHost) === self::bare($host)) {
            // Same site (www or not): only the scheme may need fixing, which importUrl() does.
            return $stored;
        }
        $scheme = $secure ? 'https' : (string) ($parts['scheme'] ?? 'http');

        return $scheme . '://' . $host . rtrim((string) ($parts['path'] ?? ''), '/');
    }

    /** True when the two addresses name the same site (scheme, www. and trailing slash ignored). */
    public static function same(string $a, string $b): bool
    {
        $key = static function ($u) {
            $h = self::bare(strtolower((string) parse_url($u, PHP_URL_HOST)) . (parse_url($u, PHP_URL_PORT) ? ':' . parse_url($u, PHP_URL_PORT) : ''));

            return $h === '' ? '' : $h . rtrim((string) parse_url($u, PHP_URL_PATH), '/');
        };

        return $key($a) !== '' && $key($a) === $key($b);
    }

    /**
     * Only a real domain name overrides the stored address. An IP, localhost or an internal
     * name (a reverse proxy passing its own Host) is not how visitors reach the site.
     */
    private static function isDomain(string $host): bool
    {
        if (!preg_match('/^([a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z]{2,63}(:\d{1,5})?$/', $host)) {
            return false;
        }
        $name = preg_replace('/:\d+$/', '', $host);

        return !in_array($name, ['localhost.localdomain'], true) && !preg_match('/\.(local|localhost|internal|lan|test)$/', $name);
    }

    private static function bare(string $host): string
    {
        return strpos($host, 'www.') === 0 ? substr($host, 4) : $host;
    }
}
