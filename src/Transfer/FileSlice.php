<?php

namespace SiteShifter\Transfer;

/**
 * Reads the part of a package file one request sends. Shared by the curl
 * client (CLI, installer) and the WordPress HTTP client (plugin).
 */
final class FileSlice
{
    /** @param array{file:string,offset:int,length:int} $spec */
    public static function read(array $spec)
    {
        $data = @file_get_contents($spec['file'], false, null, (int) $spec['offset'], (int) $spec['length']);
        if ($data === false || strlen($data) !== (int) $spec['length']) {
            throw new TransferError('Cannot read the package file.');
        }

        return $data;
    }
}
