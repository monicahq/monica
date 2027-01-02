<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\LocaleCollation;
use Collator;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LocaleCollationTest extends TestCase
{
    #[Test]
    public function it_builds_a_sort_key_that_compares_the_way_the_collator_compares(): void
    {
        $collator = LocaleCollation::getCollator('fr_FR');

        $elodie = LocaleCollation::sortKey('Élodie', 'fr_FR');
        $erin = LocaleCollation::sortKey('Erin', 'fr_FR');

        $this->assertSame(
            $collator->compare('Élodie', 'Erin') <=> 0,
            strcmp($elodie, $erin) <=> 0,
        );
    }

    #[Test]
    public function it_keeps_a_sort_key_within_the_length_the_column_holds(): void
    {
        $key = LocaleCollation::sortKey(str_repeat('é', 511), 'fr_FR');

        $this->assertLessThanOrEqual(LocaleCollation::SORT_KEY_LENGTH, strlen($key));
    }

    #[Test]
    public function it_sorts_czech_letters_after_the_ones_they_are_built_on_and_ch_after_h(): void
    {
        $names = collect(['Žák', 'Šimek', 'Ivanov', 'Řezníček', 'Chalupa', 'Zeman', 'Čermák', 'Svoboda', 'Hrubý', 'Ryba', 'Cibulka']);

        $sorted = $names->sortBy(fn (string $name): string => LocaleCollation::sortKey($name, 'cs_CZ'), SORT_STRING)->values()->all();

        $this->assertSame(['Cibulka', 'Čermák', 'Hrubý', 'Chalupa', 'Ivanov', 'Ryba', 'Řezníček', 'Svoboda', 'Šimek', 'Zeman', 'Žák'], $sorted);
    }

    #[Test]
    public function it_sorts_latvian_softened_letters_after_their_plain_ones_and_long_vowels_with_the_short(): void
    {
        $names = collect(['Žagars', 'Zariņš', 'Šmits', 'Saulīte', 'Ņikitins', 'Neimanis', 'Ļaudis', 'Liepa', 'Ķēniņš', 'Kalniņš', 'Čakste', 'Cielēns', 'Ģērmanis', 'Gailis', 'Āboliņš', 'Abra', 'Ērglis', 'Eglīte', 'Ūdris', 'Upītis']);

        $sorted = $names->sortBy(fn (string $name): string => LocaleCollation::sortKey($name, 'lv_LV'), SORT_STRING)->values()->all();

        $this->assertSame(['Āboliņš', 'Abra', 'Cielēns', 'Čakste', 'Eglīte', 'Ērglis', 'Gailis', 'Ģērmanis', 'Kalniņš', 'Ķēniņš', 'Liepa', 'Ļaudis', 'Neimanis', 'Ņikitins', 'Saulīte', 'Šmits', 'Ūdris', 'Upītis', 'Zariņš', 'Žagars'], $sorted);
    }

    #[Test]
    public function it_gives_a_latvian_long_vowel_the_heading_of_its_short_one_and_a_softened_letter_its_own(): void
    {
        $this->assertSame('A', LocaleCollation::headingLetter('Āboliņš', 'lv_LV'));
        $this->assertSame('Č', LocaleCollation::headingLetter('Čakste', 'lv_LV'));
        $this->assertSame('Ķ', LocaleCollation::headingLetter('Ķēniņš', 'lv_LV'));
        $this->assertSame('eriks', LocaleCollation::foldForSearch('Ēriks', 'lv_LV'));
        $this->assertSame('ņina', LocaleCollation::foldForSearch('Ņina', 'lv_LV'));
    }

    #[Test]
    public function it_sorts_the_serbian_latin_letters_in_the_order_of_their_alphabet(): void
    {
        $names = collect(['Žarko', 'Đorđe', 'Šime', 'Džej', 'Njegoš', 'Ljubica', 'Zoran', 'Nada', 'Dušan', 'Ćira', 'Sava', 'Luka', 'Čeda', 'Cveta']);

        $sorted = $names->sortBy(fn (string $name): string => LocaleCollation::sortKey($name, 'sr_Latn'), SORT_STRING)->values()->all();

        $this->assertSame(['Cveta', 'Čeda', 'Ćira', 'Dušan', 'Džej', 'Đorđe', 'Luka', 'Ljubica', 'Nada', 'Njegoš', 'Sava', 'Šime', 'Zoran', 'Žarko'], $sorted);
    }

    #[Test]
    public function it_sorts_the_albanian_letters_after_the_ones_they_are_built_on(): void
    {
        $names = collect(['Zhuka', 'Zeneli', 'Xhafa', 'Xoxa', 'Thaçi', 'Tafa', 'Shehu', 'Sula', 'Rrapaj', 'Rama', 'Njela', 'Nushi', 'Llani', 'Leka', 'Gjoni', 'Guri', 'Ëngjëlli', 'Elezi', 'Dhima', 'Duka', 'Çela', 'Cana']);

        $sorted = $names->sortBy(fn (string $name): string => LocaleCollation::sortKey($name, 'sq_AL'), SORT_STRING)->values()->all();

        $this->assertSame(['Cana', 'Çela', 'Duka', 'Dhima', 'Elezi', 'Ëngjëlli', 'Guri', 'Gjoni', 'Leka', 'Llani', 'Nushi', 'Njela', 'Rama', 'Rrapaj', 'Sula', 'Shehu', 'Tafa', 'Thaçi', 'Xoxa', 'Xhafa', 'Zeneli', 'Zhuka'], $sorted);
    }

    #[Test]
    public function it_sorts_slovenian_letters_with_a_caron_after_the_ones_they_are_built_on(): void
    {
        $names = collect(['Žagar', 'Šuštar', 'Cvetko', 'Zupan', 'Čeh', 'Sever', 'Horvat', 'Cerar']);

        $sorted = $names->sortBy(fn (string $name): string => LocaleCollation::sortKey($name, 'sl_SI'), SORT_STRING)->values()->all();

        $this->assertSame(['Cerar', 'Cvetko', 'Čeh', 'Horvat', 'Sever', 'Šuštar', 'Zupan', 'Žagar'], $sorted);
    }

    #[Test]
    public function it_gives_a_slovenian_letter_with_a_caron_a_heading_of_its_own(): void
    {
        $this->assertSame('Č', LocaleCollation::headingLetter('Čeh', 'sl_SI'));
        $this->assertSame('Š', LocaleCollation::headingLetter('Šuštar', 'sl_SI'));
        $this->assertSame('Ž', LocaleCollation::headingLetter('Žagar', 'sl_SI'));
    }

    #[Test]
    public function it_sorts_estonian_names_with_z_after_s_and_the_vowels_with_marks_after_w(): void
    {
        $names = collect(['Ülane', 'Vaher', 'Zirk', 'Öpik', 'Tamm', 'Žukov', 'Ärm', 'Saar', 'Uus', 'Õun', 'Šmidt']);

        $sorted = $names->sortBy(fn (string $name): string => LocaleCollation::sortKey($name, 'et_EE'), SORT_STRING)->values()->all();

        $this->assertSame(['Saar', 'Šmidt', 'Zirk', 'Žukov', 'Tamm', 'Uus', 'Vaher', 'Õun', 'Ärm', 'Öpik', 'Ülane'], $sorted);
    }

    #[Test]
    public function it_keeps_the_estonian_letters_apart_for_search_and_headings(): void
    {
        $this->assertSame('õunapuu', LocaleCollation::foldForSearch('Õunapuu', 'et_EE'));
        $this->assertSame('šmidt', LocaleCollation::foldForSearch('Šmidt', 'et_EE'));
        $this->assertSame('Õ', LocaleCollation::headingLetter('õunapuu', 'et_EE'));
        $this->assertSame('Š', LocaleCollation::headingLetter('šmidt', 'et_EE'));
    }

    #[Test]
    public function it_sorts_croatian_letters_and_digraphs_after_the_ones_they_are_built_on(): void
    {
        $names = collect(['Žagar', 'Zorić', 'Šimić', 'Sabo', 'Njavro', 'Nuić', 'Ljubić', 'Lukić', 'Đurić', 'Džaja', 'Dubravčić', 'Ćosić', 'Čović', 'Cvitković']);

        $sorted = $names->sortBy(fn (string $name): string => LocaleCollation::sortKey($name, 'hr_HR'), SORT_STRING)->values()->all();

        $this->assertSame(['Cvitković', 'Čović', 'Ćosić', 'Dubravčić', 'Džaja', 'Đurić', 'Lukić', 'Ljubić', 'Nuić', 'Njavro', 'Sabo', 'Šimić', 'Zorić', 'Žagar'], $sorted);
    }

    #[Test]
    public function it_keeps_the_croatian_letters_because_croatian_calls_them_their_own(): void
    {
        $this->assertSame('čćđšž', LocaleCollation::foldForSearch('ČĆĐŠŽ', 'hr_HR'));
    }

    #[Test]
    public function it_sorts_slovak_accented_letters_after_the_ones_they_are_built_on_and_ch_after_h(): void
    {
        $names = collect(['Žiak', 'Šimko', 'Ivanič', 'Chovanec', 'Mäsiar', 'Zeman', 'Kôstka', 'Čech', 'Hruška', 'Mazúr', 'Svoboda', 'Kováč', 'Cibuľa']);

        $sorted = $names->sortBy(fn (string $name): string => LocaleCollation::sortKey($name, 'sk_SK'), SORT_STRING)->values()->all();

        $this->assertSame(['Cibuľa', 'Čech', 'Hruška', 'Chovanec', 'Ivanič', 'Kováč', 'Kôstka', 'Mazúr', 'Mäsiar', 'Svoboda', 'Šimko', 'Zeman', 'Žiak'], $sorted);
    }

    #[Test]
    public function it_lowers_a_turkish_capital_to_its_own_small_letter(): void
    {
        $this->assertSame('ırmak', LocaleCollation::lower('Irmak', 'tr_TR'));
        $this->assertSame('ipek', LocaleCollation::lower('İpek', 'tr_TR'));
        $this->assertSame('irmak', LocaleCollation::lower('Irmak', 'en'));
    }

    /**
     * @param  list<array{0: string, 1: string, 2: string|null}>  $names
     * @param  list<string>  $expectedGivenNames
     */
    #[Test]
    #[DataProviderExternal(NameFilingTest::class, 'filedNames')]
    public function it_changes_the_case_of_a_letter_and_never_the_letter(string $locale, array $names, array $expectedGivenNames): void
    {
        $collator = new Collator(locale: $locale);
        $collator->setStrength(Collator::SECONDARY);

        foreach ($names as $parts) {
            foreach (array_filter($parts) as $part) {
                $this->assertSame(0, $collator->compare($part, LocaleCollation::lower($part, $locale)), "{$locale}: {$part}");
            }
        }
    }

    #[Test]
    public function it_folds_a_french_accent_for_search(): void
    {
        $this->assertSame('elodie', LocaleCollation::foldForSearch('Élodie', 'fr_FR'));
    }

    #[Test]
    public function it_folds_a_german_umlaut_for_search(): void
    {
        $this->assertSame('muller', LocaleCollation::foldForSearch('Müller', 'de_DE'));
    }

    #[Test]
    public function it_keeps_the_spanish_tilde_because_spanish_calls_it_another_letter(): void
    {
        $this->assertSame('ñuñez', LocaleCollation::foldForSearch('Ñuñez', 'es_ES'));
    }

    #[Test]
    public function it_keeps_the_turkish_letters_because_turkish_calls_them_their_own(): void
    {
        $this->assertSame('ışık', LocaleCollation::foldForSearch('Işık', 'tr_TR'));
    }

    #[Test]
    public function it_lowercases_the_turkish_capital_i_the_turkish_way(): void
    {
        $this->assertSame('ırmak', LocaleCollation::foldForSearch('Irmak', 'tr_TR'));
    }

    #[Test]
    public function it_gives_the_turkish_dotted_capital_for_a_dotted_i(): void
    {
        $this->assertSame('İ', LocaleCollation::headingLetter('irmak', 'tr_TR'));
    }

    #[Test]
    public function it_gives_the_turkish_dotless_capital_for_a_dotless_i(): void
    {
        $this->assertSame('I', LocaleCollation::headingLetter('ışık', 'tr_TR'));
    }

    #[Test]
    public function it_folds_the_russian_yo_into_ye_for_search(): void
    {
        $this->assertSame('елкин', LocaleCollation::foldForSearch('Ёлкин', 'ru_RU'));
    }

    #[Test]
    public function it_keeps_the_russian_short_i_because_russian_calls_it_another_letter(): void
    {
        $this->assertSame('йорк', LocaleCollation::foldForSearch('Йорк', 'ru_RU'));
    }

    #[Test]
    public function it_gives_the_russian_short_i_a_heading_of_its_own(): void
    {
        $this->assertSame('Й', LocaleCollation::headingLetter('Йорк', 'ru_RU'));
    }

    #[Test]
    public function it_sorts_names_in_russian_alphabetical_order(): void
    {
        $this->app->setLocale('ru_RU');

        $sorted = LocaleCollation::sortByCollator(
            collect(['Яна', 'Жанна', 'Ёлкин', 'Евгений', 'Анна', 'Иван', 'Йорк']),
            fn (string $name): string => $name,
        );

        $this->assertSame(['Анна', 'Евгений', 'Ёлкин', 'Жанна', 'Иван', 'Йорк', 'Яна'], $sorted->all());
    }

    #[Test]
    public function it_gives_the_same_heading_to_an_accented_and_an_unaccented_name(): void
    {
        $this->assertSame(
            LocaleCollation::headingLetter('Erin', 'fr_FR'),
            LocaleCollation::headingLetter('Élodie', 'fr_FR'),
        );
    }

    #[Test]
    public function it_gives_a_catch_all_heading_to_a_name_that_does_not_start_with_a_letter(): void
    {
        $this->assertSame(LocaleCollation::OTHER_HEADING, LocaleCollation::headingLetter('3 amigos', 'en'));
        $this->assertSame(LocaleCollation::OTHER_HEADING, LocaleCollation::headingLetter('"quoted"', 'en'));
        $this->assertSame(LocaleCollation::OTHER_HEADING, LocaleCollation::headingLetter('🐻 bear', 'en'));
        $this->assertSame(LocaleCollation::OTHER_HEADING, LocaleCollation::headingLetter('', 'en'));
        $this->assertSame(LocaleCollation::OTHER_HEADING, LocaleCollation::headingLetter('   ', 'en'));
    }

    #[Test]
    public function it_falls_back_to_neutral_rules_for_a_language_it_knows_nothing_about(): void
    {
        $this->assertSame('elodie', LocaleCollation::foldForSearch('Élodie', 'zz_ZZ'));
        $this->assertSame('E', LocaleCollation::headingLetter('Élodie', 'zz_ZZ'));
    }

    #[Test]
    public function it_folds_a_family_name_into_a_key_contacts_can_be_grouped_by(): void
    {
        $this->assertSame('halpert', LocaleCollation::matchKey('Halpert'));
        $this->assertSame('halpert', LocaleCollation::matchKey('HALPERT'));
        $this->assertSame('nunez', LocaleCollation::matchKey('Ñuñez'));
        $this->assertSame('beesly', LocaleCollation::matchKey('  Beesly '));
    }

    #[Test]
    public function it_gives_an_empty_key_for_an_empty_name(): void
    {
        $this->assertSame('', LocaleCollation::matchKey(''));
    }

    #[Test]
    public function it_caps_the_key_it_returns(): void
    {
        $key = LocaleCollation::matchKey(str_repeat('a', 200));

        $this->assertEquals(LocaleCollation::MATCH_KEY_LENGTH, mb_strlen($key));
    }
}
