<?php

namespace App\Shared\Helpers;

class UnicodeSanitizer
{
    private const REPLACEMENT = "\u{FFFD}";

    public static function clean(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        $value = self::decodeNumericEntities($value);
        $value = str_replace('ï¿½', self::REPLACEMENT, $value);
        $value = self::normalizeReplacementCharacters($value);
        $value = self::repairDoubleEncodedText($value);

        return self::removeInvisibleCharacters($value);
    }

    private static function decodeNumericEntities(string $value): string
    {
        return preg_replace_callback(
            '/&#(?:0*65533|0*[xX]0*fffd);/i',
            fn () => self::REPLACEMENT,
            $value
        ) ?? $value;
    }

    private static function normalizeReplacementCharacters(string $value): string
    {
        $value = str_replace(
            [
                'Cup '.self::REPLACEMENT.' Premium',
                'Cup '.self::REPLACEMENT.'Premium',
            ],
            'Cup — Premium',
            $value
        );

        $value = preg_replace('/(\d{4}-)\x{FFFD}{2,}(-)/u', '$1****$2', $value) ?? $value;
        $value = preg_replace('/\s+\x{FFFD}+\s+/u', ' · ', $value) ?? $value;

        return str_replace(self::REPLACEMENT, '-', $value);
    }

    private static function repairDoubleEncodedText(string $value): string
    {
        $value = strtr($value, [
            'â€”' => '—',
            'â€“' => '–',
            'â€™' => '’',
            'â€˜' => '‘',
            'â€œ' => '“',
            "â€\x9d" => '”',
            'â€¦' => '…',
            'Ã—' => '×',
            "Â\u{00A0}" => ' ',
            'Â ' => ' ',
        ]);

        if (! self::hasMojibake($value)) {
            return $value;
        }

        $converted = @mb_convert_encoding($value, 'Windows-1252', 'UTF-8');

        if ($converted !== false
            && mb_check_encoding($converted, 'UTF-8')
            && ! str_contains($converted, self::REPLACEMENT)) {
            return $converted;
        }

        return $value;
    }

    private static function hasMojibake(string $value): bool
    {
        return preg_match('/â€|Ã.|Â.|ð.|ï¿½/u', $value) === 1;
    }

    private static function removeInvisibleCharacters(string $value): string
    {
        return preg_replace('/[\x{00AD}\x{200B}-\x{200F}\x{FEFF}]/u', '', $value) ?? $value;
    }
}
