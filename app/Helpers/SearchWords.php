<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use Transliterator;

/**
 * How the product reads the words of a search the way the search engines do, so that what it
 * shows about a result agrees with why the engine returned it: case and accents ignored as the
 * language of the account ignores them, a word found at the start of a longer one, and one typing
 * mistake tolerated from five letters, two from nine, two swapped letters counting as one.
 */
class SearchWords
{
    /** The characters, invisible, that tie two letters of one word together in Sinhala or Persian. */
    public const string JOINERS = '\x{200C}\x{200D}';

    /** A combining mark stays in its word, or the vowel signs of Sinhala, Tamil and Hindi would cut a name into single letters. */
    public const string WORD = '[\p{L}\p{N}][\p{L}\p{M}\p{N}'.self::JOINERS.']*';

    private static ?Transliterator $likeFolder = null;

    /** @return list<string> */
    public static function split(string $text): array
    {
        return preg_match_all('/'.self::WORD.'/u', $text, $words) > 0 ? $words[0] : [];
    }

    /**
     * The text as SQLite's LIKE can search it. LIKE folds the case of ASCII letters only and no
     * accent at all, so the text is lowercased and stripped of its accents, and every run of
     * characters split() cuts on becomes one space, the one word boundary the patterns look for.
     */
    public static function foldForLike(string $text): string
    {
        self::$likeFolder ??= Transliterator::create('Any-Lower; NFD; [:Nonspacing Mark:] Remove; NFC');

        $folded = (string) self::$likeFolder?->transliterate($text);

        return implode(' ', self::split($folded));
    }

    public static function matches(string $written, string $typed, string $locale): bool
    {
        $written = LocaleCollation::foldForSearch($written, $locale);
        $typed = LocaleCollation::foldForSearch($typed, $locale);

        $tolerated = match (true) {
            mb_strlen($typed) >= 9 => 2,
            mb_strlen($typed) >= 5 => 1,
            default => 0,
        };

        return str_starts_with($written, $typed) || self::distance($written, $typed) <= $tolerated;
    }

    /**
     * Whether any word of the text matches any of the words typed.
     *
     * @param  list<string>  $typed
     */
    public static function holdsAny(string $text, array $typed, string $locale): bool
    {
        foreach (self::split($text) as $written) {
            foreach ($typed as $word) {
                if (self::matches($written, $word, $locale)) {
                    return true;
                }
            }
        }

        return false;
    }

    private static function distance(string $written, string $typed): int
    {
        $distance = levenshtein($written, $typed);

        if ($distance !== 2 || mb_strlen($written) !== mb_strlen($typed)) {
            return $distance;
        }

        $letters = mb_str_split($typed);

        for ($i = 0; $i < count($letters) - 1; $i++) {
            $swapped = $letters;
            [$swapped[$i], $swapped[$i + 1]] = [$letters[$i + 1], $letters[$i]];

            if (implode('', $swapped) === $written) {
                return 1;
            }
        }

        return $distance;
    }
}
