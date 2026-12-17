<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Typographic quotes
    |--------------------------------------------------------------------------
    |
    | Read by laravel-lang when php artisan lang:add publishes the translations
    | of a new locale. The keys are the canonical Laravel Lang codes, never the
    | codes of lang/. The spaces inside the French guillemets are U+202F.
    | The rules the shipped files must follow are in
    | .claude/rules/translations.md.
    |
    */

    'enabled' => true,

    'common' => [
        'double_quote_opener' => '“',
        'double_quote_closer' => '”',
        'single_quote_opener' => '‘',
        'single_quote_closer' => '’',
    ],

    'locales' => [
        'en' => [
            'double_quote_opener' => '“',
            'double_quote_closer' => '”',
            'single_quote_opener' => '‘',
            'single_quote_closer' => '’',
        ],

        'fr' => [
            'double_quote_opener' => "«\u{202F}",
            'double_quote_closer' => "\u{202F}»",
            'single_quote_opener' => '‘',
            'single_quote_closer' => '’',
        ],

        'de' => [
            'double_quote_opener' => '„',
            'double_quote_closer' => '“',
            'single_quote_opener' => '‚',
            'single_quote_closer' => '‘',
        ],

        'es' => [
            'double_quote_opener' => '«',
            'double_quote_closer' => '»',
            'single_quote_opener' => '‘',
            'single_quote_closer' => '’',
        ],

        'pt' => [
            'double_quote_opener' => '«',
            'double_quote_closer' => '»',
            'single_quote_opener' => '‘',
            'single_quote_closer' => '’',
        ],

        'nl' => [
            'double_quote_opener' => '“',
            'double_quote_closer' => '“',
            'single_quote_opener' => '‚',
            'single_quote_closer' => '‘',
        ],

        'pt_BR' => [
            'double_quote_opener' => '“',
            'double_quote_closer' => '“',
            'single_quote_opener' => '‚',
            'single_quote_closer' => '‘',
        ],

        'it' => [
            'double_quote_opener' => '«',
            'double_quote_closer' => '»',
            'single_quote_opener' => '‘',
            'single_quote_closer' => '’',
        ],

        'tr' => [
            'double_quote_opener' => '“',
            'double_quote_closer' => '“',
            'single_quote_opener' => '‚',
            'single_quote_closer' => '‘',
        ],
    ],

];
