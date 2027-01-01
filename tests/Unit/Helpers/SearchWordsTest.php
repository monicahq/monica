<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\SearchWords;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SearchWordsTest extends TestCase
{
    /** @param  list<string>  $words */
    #[Test]
    #[DataProvider('texts')]
    public function it_splits_a_text_into_its_words(string $text, array $words): void
    {
        $this->assertSame($words, SearchWords::split($text));
    }

    /** @return array<string, array{string, list<string>}> */
    public static function texts(): array
    {
        return [
            'English' => ["Conan O'Brien, jim@dundermifflin.com", ['Conan', 'O', 'Brien', 'jim', 'dundermifflin', 'com']],
            'an accent written apart from its letter' => ["Jose\u{301} Marti\u{301}nez", ["Jose\u{301}", "Marti\u{301}nez"]],
            'Sinhala' => ['කමල් පෙරේරා', ['කමල්', 'පෙරේරා']],
            'Sinhala with a joiner' => ["ප්\u{200D}රනාන්දු මහතා", ["ප්\u{200D}රනාන්දු", 'මහතා']],
            'Tamil' => ['முருகன் செல்வன்', ['முருகன்', 'செல்வன்']],
            'Hindi' => ['हिन्दी शर्मा', ['हिन्दी', 'शर्मा']],
            'Persian with a joiner' => ["علی\u{200C}رضا", ["علی\u{200C}رضا"]],
            'emoji' => ["👩\u{200D}💻 Pam ❤\u{FE0F}", ['Pam']],
            'nothing' => ['', []],
        ];
    }
}
