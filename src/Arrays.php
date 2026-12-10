<?php

namespace Dotbonzaga\PhpUtils;

use function explode;
use function str_replace;

class Arrays
{
    /**
     * Multiple Seaparator string.
     *
     * @param array<string> $separator
     *
     * @return array<string>
     */
    public static function MultiExplode(array $separator, string $str): array
    {
        $str = str_replace($separator, $separator[0], $str);

        return explode($separator[0], $str);
    }

    /**
     * Delete empty value from array recursively.
     *
     * @param array<mixed> $arr
     *
     * @return array<mixed>
     */
    public static function DeleteEmptyKeys(array &$arr): array
    {
        foreach ($arr as $i => $value) {
            if (is_array($value)) {
                $arr[$i] = self::DeleteEmptyKeys($value);
            }
            if ((empty($value) || null === $value || '""' == $value || "''" == $value) && !is_bool($value)) {
                unset($arr[$i]);
            }
        }

        return $arr;
    }
}
