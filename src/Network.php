<?php

namespace Dotbonzaga\PhpUtils;

class Network
{
    private static array $regex = [
        'validate_url' => "/(?i)\\b((?:https?://|www\\d{0,3}[.]|[a-z0-9.\\-]+[.][a-z]{2,4}/)(?:[^\\s()<>]+|\\(([^\\s()<>]+|(\\([^\\s()<>]+\\)))*\\))+(?:\\(([^\\s()<>]+|(\\([^\\s()<>]+\\)))*\\)|[^\\s`!()\\[\\]{};:'\".,<>?«»“”‘’]))/",
        'ip' => [
            'v4' => '/^((2[0-4]|1\d|[1-9])?\d|25[0-5])(\.(?1)){3}\z/',
            'v6' => '/^(((?=(?>.*?(::))(?!.+\3)))\3?|([\dA-F]{1,4}(\3|:(?!$)|$)|\2))(?4){5}((?4){2}|((2[0-4]|1\d|[1-9])?\d|25[0-5])(\.(?7)){3})\z/i',
        ],
    ];

    public static function IsValidUrl(string $url): bool
    {
        if (false === filter_var($url, FILTER_VALIDATE_URL)) {
            return 1 === preg_match(self::$regex['validate_url'], $url);
        }

        return true;
    }

    public static function IsValidIp(string $ip, bool $only_ipv4 = false): bool
    {
        if ($only_ipv4) {
            return 1 === preg_match(self::$regex['ip']['v4'], $ip);
        }
        if (preg_match(self::$regex['ip']['v4'], $ip)) {
            return true;
        }
        if (preg_match(self::$regex['ip']['v6'], $ip)) {
            return true;
        }

        return false;
    }
}
