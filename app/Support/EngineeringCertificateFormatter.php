<?php

namespace App\Support;

class EngineeringCertificateFormatter
{
    public static function sessionTitle(?string $title): string
    {
        $title = trim((string) $title);

        if ($title === '') {
            return '';
        }

        return preg_replace_callback(
            '/(20\\d{2})\\s*[-–]\\s*(20\\d{2})(\\s*\\(LE\\))?/i',
            static function ($matches) {
                $startYear = (int) $matches[1];
                $endYear = (int) $matches[2];
                $suffix = !empty($matches[3]) ? '(LE)' : '';

                if (($endYear - $startYear) >= 4) {
                    $endYear = $startYear + 3;
                }

                return $startYear . '-' . $endYear . $suffix;
            },
            $title
        );
    }
}
