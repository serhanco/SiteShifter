<?php
/**
 * @package SiteShifter
 */

namespace SiteShifter\Plugin\Admin;

defined('ABSPATH') || exit;

/**
 * Translated titles and levels for the check reports. The core writes its checks in English
 * (it also runs in installer.php and the CLI); the screen shows each known title in the admin's
 * language and keeps the English one for anything new.
 */
class ReportText
{
    /** @return array<string,string> English title => translated title */
    public static function titles()
    {
        return [
            'Address change' => __('Address change', 'siteshifter'),
            'Address scheme' => __('Address scheme', 'siteshifter'),
            'Character set' => __('Character set', 'siteshifter'),
            'Database connection' => __('Database connection', 'siteshifter'),
            'Database privileges' => __('Database privileges', 'siteshifter'),
            'Database server' => __('Database server', 'siteshifter'),
            'Different SiteShifter versions' => __('Different SiteShifter versions', 'siteshifter'),
            'Disk space' => __('Disk space', 'siteshifter'),
            'Domain DNS' => __('Domain DNS', 'siteshifter'),
            'Domain-bound services' => __('Domain-bound services', 'siteshifter'),
            'Existing WordPress' => __('Existing WordPress', 'siteshifter'),
            'Existing tables' => __('Existing tables', 'siteshifter'),
            'Files' => __('Files', 'siteshifter'),
            'Folder permissions' => __('Folder permissions', 'siteshifter'),
            'Hard-coded paths' => __('Hard-coded paths', 'siteshifter'),
            'Multisite' => __('Multisite', 'siteshifter'),
            'Multisite package' => __('Multisite package', 'siteshifter'),
            'Not a SiteShifter package' => __('Not a SiteShifter package', 'siteshifter'),
            'Package description unreadable' => __('Package description unreadable', 'siteshifter'),
            'Package file' => __('Package file', 'siteshifter'),
            'PHP major version change' => __('PHP major version change', 'siteshifter'),
            'PHP memory' => __('PHP memory', 'siteshifter'),
            'PHP version' => __('PHP version', 'siteshifter'),
            'Plugin requirements' => __('Plugin requirements', 'siteshifter'),
            'Site size' => __('Site size', 'siteshifter'),
            'SSL certificate' => __('SSL certificate', 'siteshifter'),
            'Table prefix' => __('Table prefix', 'siteshifter'),
            'Tables without the site prefix' => __('Tables without the site prefix', 'siteshifter'),
            'The uploads folder is large' => __('The uploads folder is large', 'siteshifter'),
            'Time limit' => __('Time limit', 'siteshifter'),
            'Upload limit' => __('Upload limit', 'siteshifter'),
            'Uploads are not in this package' => __('Uploads are not in this package', 'siteshifter'),
            'Users are not in this package' => __('Users are not in this package', 'siteshifter'),
            'Web server' => __('Web server', 'siteshifter'),
            'What an import would do' => __('What an import would do', 'siteshifter'),
            'WordPress version' => __('WordPress version', 'siteshifter'),
            'www / non-www' => __('www / non-www', 'siteshifter'),
        ];
    }

    /** @return array<string,string> level => label */
    public static function levels()
    {
        return [
            'ok' => __('OK', 'siteshifter'),
            'info' => __('Info', 'siteshifter'),
            'warn' => __('Warning', 'siteshifter'),
            'block' => __('Blocker', 'siteshifter'),
        ];
    }
}
