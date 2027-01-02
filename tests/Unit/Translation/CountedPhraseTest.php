<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Translation;

use App\Helpers\AvailableLocales;
use Illuminate\Support\Facades\Lang;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CountedPhraseTest extends TestCase
{
    /** @var array<string, int> */
    private const array WORDINGS_PER_LOCALE = [
        'af_ZA' => 2,
        'ar_SA' => 6,
        'bg_BG' => 2,
        'fa_IR' => 2,
        'bn_BD' => 2,
        'ca_ES' => 2,
        'cs_CZ' => 3,
        'da_DK' => 2,
        'de_DE' => 2,
        'el_GR' => 2,
        'en' => 2,
        'en_US' => 2,
        'es_419' => 2,
        'es_ES' => 2,
        'et_EE' => 2,
        'fi_FI' => 2,
        'fil_PH' => 2,
        'fr_CA' => 2,
        'fr_FR' => 2,
        'ga_IE' => 3,
        'gu_IN' => 2,
        'he_IL' => 2,
        'hi_IN' => 2,
        'hr_HR' => 3,
        'hu_HU' => 2,
        'id_ID' => 1,
        'is_IS' => 2,
        'it_IT' => 2,
        'ja_JP' => 1,
        'ko_KR' => 1,
        'lt_LT' => 3,
        'lv_LV' => 3,
        'mr_IN' => 2,
        'ml_IN' => 2,
        'ms_MY' => 1,
        'nb_NO' => 2,
        'nl_NL' => 2,
        'pa_IN' => 2,
        'pl_PL' => 3,
        'pt_BR' => 2,
        'pt_PT' => 2,
        'ro_RO' => 3,
        'ru_RU' => 3,
        'si_LK' => 1,
        'sr_Latn' => 3,
        'sq_AL' => 2,
        'sl_SI' => 4,
        'sk_SK' => 3,
        'sv_SE' => 2,
        'sw_KE' => 2,
        'ta_IN' => 2,
        'te_IN' => 2,
        'th_TH' => 1,
        'tr_TR' => 1,
        'uk_UA' => 3,
        'uz_UZ' => 1,
        'vi_VN' => 1,
        'zh_CN' => 1,
        'zh_TW' => 1,
    ];

    #[Test]
    public function it_asks_each_shipped_language_for_the_number_of_wordings_that_language_needs(): void
    {
        $selector = Lang::getSelector();

        $needed = function (string $locale) use ($selector): int {
            $highest = 0;

            foreach (range(0, 200) as $number) {
                $highest = max($highest, $selector->getPluralIndex($locale, $number));
            }

            return $highest + 1;
        };

        foreach (self::WORDINGS_PER_LOCALE as $locale => $wordings) {
            $this->assertSame($wordings, $needed($locale), $locale);
        }
    }

    #[Test]
    public function every_shipped_language_says_how_many_wordings_it_needs(): void
    {
        foreach (AvailableLocales::codes() as $locale) {
            $this->assertArrayHasKey($locale, self::WORDINGS_PER_LOCALE, $locale);
        }
    }

    #[Test]
    public function every_counted_phrase_renders_cleanly_at_zero_one_two_and_a_thousand_in_every_shipped_locale(): void
    {
        $catalogue = json_decode((string) file_get_contents(lang_path('en.json')), true);
        $counted = array_filter(array_keys($catalogue), fn (string $key): bool => str_contains($key, '|'));

        $this->assertGreaterThan(40, count($counted));

        foreach (AvailableLocales::codes() as $locale) {
            $this->app->setLocale($locale);

            foreach ($counted as $key) {
                foreach ([0, 1, 2, 1000] as $number) {
                    $reading = trans_choice($key, $number);
                    $where = "{$locale} at {$number}: {$key}";

                    $this->assertNotSame('', $reading, $where);
                    $this->assertStringNotContainsString(':count', $reading, $where);
                    $this->assertStringNotContainsString('|', $reading, $where);
                    $this->assertDoesNotMatchRegularExpression('/^[{\[]\s*[-\d*,]+\s*[}\]]/', $reading, $where);
                }
            }
        }
    }

    #[Test]
    public function it_says_the_plural_in_latin_american_spanish(): void
    {
        $this->app->setLocale('es_419');

        $this->assertSame('0 personas', trans_choice(':count person|:count people', 0));
        $this->assertSame('1 persona', trans_choice(':count person|:count people', 1));
        $this->assertSame('2 personas', trans_choice(':count person|:count people', 2));
        $this->assertSame('1000 personas', trans_choice(':count person|:count people', 1000));
    }

    #[Test]
    public function it_says_the_latvian_wording_for_zero_for_a_number_ending_in_one_and_for_the_rest(): void
    {
        $this->app->setLocale('lv_LV');

        $this->assertSame('0 kontaktu', trans_choice(':count contact|:count contacts', 0));
        $this->assertSame('1 kontakts', trans_choice(':count contact|:count contacts', 1));
        $this->assertSame('2 kontakti', trans_choice(':count contact|:count contacts', 2));
        $this->assertSame('11 kontakti', trans_choice(':count contact|:count contacts', 11));
        $this->assertSame('21 kontakts', trans_choice(':count contact|:count contacts', 21));
        $this->assertSame('Vakar', trans_choice('{1}Yesterday|:count days ago', 1));
        $this->assertSame('pirms 2 dienām', trans_choice('{1}Yesterday|:count days ago', 2));
        $this->assertSame('pirms 21 dienas', trans_choice('{1}Yesterday|:count days ago', 21));
    }

    #[Test]
    public function it_says_each_of_the_three_serbian_plurals(): void
    {
        $this->app->setLocale('sr_Latn');

        $readings = [
            1 => '1 kontakt',
            2 => '2 kontakta',
            4 => '4 kontakta',
            5 => '5 kontakata',
            11 => '11 kontakata',
            12 => '12 kontakata',
            21 => '21 kontakt',
            22 => '22 kontakta',
            25 => '25 kontakata',
            101 => '101 kontakt',
        ];

        foreach ($readings as $number => $reading) {
            $this->assertSame($reading, trans_choice(':count contact|:count contacts', $number), (string) $number);
        }
    }

    #[Test]
    public function it_keeps_the_wording_a_segment_pinned_to_exactly_one_asks_for(): void
    {
        $pinned = '{1}Opened once|Opened :count times';

        $this->app->setLocale('tr_TR');

        $this->assertSame(trans_choice($pinned, 1), str_replace('5', '1', trans_choice($pinned, 5)));
    }
}
