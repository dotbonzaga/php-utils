<?php

namespace Dotbonzaga\PhpUtils;

class Strings
{
    public static function contains(string $string, string $needle, $caseSensitive = true): bool
    {
        if (!$caseSensitive) {
            $string = strtolower($string);
            $needle = strtolower($needle);
        }
        return strpos($string, $needle) !== false;
    }

    public static function endsWith(string $string, string $needle, $caseSensitive = true): bool
    {
        if (!$caseSensitive) {
            $string = strtolower($string);
            $needle = strtolower($needle);
        }
        return substr($string, -strlen($needle)) === $needle;
    }

    public static function getFromString(string $string, string $start, string $end, $caseSensitive = true): string|bool
    {
        if (!$caseSensitive) {
            $string = strtolower($string);
            $start = strtolower($start);
            $end = strtolower($end);
        }
        $startPos = strpos($string, $start);
        $endPos = strpos($string, $end);
        if ($startPos === false || $endPos === false) {
            return false;
        }
        return substr($string, $startPos + strlen($start), $endPos - $startPos - strlen($start));
    }

    public static function startsWith(string $string, string $needle, $caseSensitive = true): bool
    {
        if (!$caseSensitive) {
            $string = strtolower($string);
            $needle = strtolower($needle);
        }
        return substr($string, 0, strlen($needle)) === $needle;
    }

    public static function camelCaseToSnakeCase(string $string): string
    {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_\0', $string));
    }

    public static function snakeCaseToCamelCase(string $string): string
    {
        return lcfirst(str_replace('_', '', ucwords($string, '_')));
    }

    public static function isEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

}