<?php

namespace Dotbonzaga\PhpUtils;

use Exception;

class Numbers
{
    public static function genRandom(int $length = 1): int
    {
        $ints = '0123456789';
        $num = 0;

        for ($i = 0; $i < $length; ++$i) {
            $num .= $ints[mt_rand(0, 9)];
        }

        return $num;
    }

    public static function getPercentage(float|int $i, float|int $total = 100): float|int
    {
        return ($i * 100) / $total;
    }

    public static function toInt(string $str): int
    {
        if (!is_numeric($str)) {
            throw new Exception('This a not number');
        }

        return (int) $str;
    }

    public static function toFloat(string $str): float
    {
        if (!is_numeric($str)) {
            throw new Exception('This a not float');
        }

        return (float) $str;
    }
}
