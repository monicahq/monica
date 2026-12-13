<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use Stevebauman\Purify\Facades\Purify;

class TextSanitizer
{
    private static function stripped(string $value): string
    {
        $stripped = Purify::config(['HTML.Allowed' => ''])->clean(str_replace('&', '&amp;', $value));

        return html_entity_decode($stripped, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public static function plainText(string $value): string
    {
        return mb_trim(self::stripped($value));
    }

    public static function nullablePlainText(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $sanitized = self::plainText($value);

        return $sanitized === '' ? null : $sanitized;
    }

    // A note is Markdown, where leading indentation and a closing newline are part of the text.
    public static function nullablePlainTextAsWritten(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $sanitized = self::stripped($value);

        return mb_trim($sanitized) === '' ? null : $sanitized;
    }

    public static function html(string $value): string
    {
        return Purify::clean($value);
    }

    public static function nullableHtml(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $stripped = strip_tags(self::html($value));

        $sanitized = mb_trim(html_entity_decode($stripped, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return $sanitized === '' ? null : $sanitized;
    }
}
