<?php

namespace Dotbonzaga\PhpUtils;

use UnexpectedValueException;

use function array_sum;
use function count;
use function preg_replace;
use function str_split;
use function strlen;
use function substr;

class Luhn
{
    /**
     * Return the luhn checksum of a number.
     */
    public static function calculateCheckSum(int $i): int
    {
        $digits = str_split($i);
        $nDigits = count($digits);
        $sum = 0;

        for ($i = 0; $i < $nDigits; ++$i) {
            $num = $digits[$i];
            if (0 === $i % 2) {
                $num *= 2;
                $num = array_sum(str_split($num));
            }
            $sum += $num;
        }

        return $sum;
    }

    /**
     * Get checkdigit of CheckSum.
     */
    public static function calculateCheckDigit(int $i): int
    {
        $sum = self::calculateCheckSum($i) * 9;

        return (int) substr($sum, -1);
    }

    /**
     * Validate luhn.
     */
    public static function isValid(int $i): bool
    {
        [$number, $lastDigit] = self::cleanAndSplit($i);

        $checksum = self::calculateCheckSum($number);
        $sum = $checksum + $lastDigit;

        return ($sum % 10) === 0;
    }

    private static function cleanAndSplit(string $number): array
    {
        $input = preg_replace('/\D/', '', $number);
        $inputLength = strlen($input);

        if (0 === $inputLength) {
            throw new UnexpectedValueException('Invalid input string');
        }
        --$inputLength;

        return [
            substr($input, 0, $inputLength),
            (int) $input[$inputLength],
        ];
    }
}
