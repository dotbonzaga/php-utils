<?php

namespace Dotbonzaga\PhpUtils;

class Timers
{
    public static function getElapsedTime(bool $float = false, int $rounded = 4, mixed $startTime = null): string
    {
        $start = $startTime ?? $_SERVER['REQUEST_TIME_FLOAT'] ?? $_SERVER['REQUEST_TIME'];
        $end = microtime(true);
        $time_elapsed = $end - $start;

        return $float ? (float) round($time_elapsed, $rounded) : (int) $time_elapsed;
    }

    public static function trackDuration(callable $callable, bool $float = false): string
    {
        $start = microtime(true);
        $callable();
        $end = microtime(true);
        $time_elapsed = $end - $start;

        return $float ? (float) $time_elapsed : (int) $time_elapsed;
    }
}
