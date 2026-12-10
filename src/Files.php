<?php

namespace Dotbonzaga\PhpUtils;

use CURLFile;
use Exception;

use function file_exists;
use function is_file;
use function is_readable;

class Files
{
    /**
     * Validate if is a file and is readable.
     */
    public static function isFile(string $file): bool
    {
        clearstatcache();

        return is_file($file)
            && is_readable($file)
            && file_exists($file);
    }

    /**
     * Intentar abrir un archivo con CURLFile, si es una url valida devuelve el mismo string.
     */
    public static function tryOpen(string $file): CURLFile|string
    {
        if (self::isFile($file)) {
            return new CURLFile($file);
        }
        if (Network::IsValidUrl($file)) {
            return $file;
        }

        throw new Exception('File not found or not readable');
    }
}
