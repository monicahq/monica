<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\LocaleResolution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LocaleResolutionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_falls_back_to_the_language_of_the_installation(): void
    {
        config(['app.locale' => 'de_DE']);

        $this->assertSame('de_DE', LocaleResolution::fromApplication());
    }

    #[Test]
    public function it_records_a_choice_in_the_session_on_the_device_and_on_the_screen(): void
    {
        LocaleResolution::remember(locale: 'it_IT');

        $this->assertSame('it_IT', Session::get(LocaleResolution::SESSION_KEY));
        $this->assertSame('it_IT', App::getLocale());

        $queued = Cookie::getQueuedCookies();

        $this->assertCount(1, $queued);
        $this->assertSame(LocaleResolution::COOKIE_NAME, $queued[0]->getName());
        $this->assertSame('it_IT', $queued[0]->getValue());
    }

    #[Test]
    public function it_reads_a_choice_made_in_this_session(): void
    {
        Session::put(LocaleResolution::SESSION_KEY, 'nl_NL');

        $this->assertSame('nl_NL', LocaleResolution::fromSession());
    }

    #[Test]
    public function it_reads_nothing_from_a_session_holding_nothing(): void
    {
        $this->assertNull(LocaleResolution::fromSession());
    }

    #[Test]
    public function it_refuses_a_session_holding_a_language_the_product_does_not_ship(): void
    {
        Session::put(LocaleResolution::SESSION_KEY, 'kl_GL');

        $this->assertNull(LocaleResolution::fromSession());
    }

    #[Test]
    public function it_reads_the_preference_stored_against_the_signed_in_account(): void
    {
        $dwight = User::factory()->create(['locale' => 'de_DE']);

        $this->actingAs($dwight);

        $this->assertSame('de_DE', LocaleResolution::fromUser());
    }

    #[Test]
    public function it_reads_nothing_from_the_account_of_a_visitor_who_is_not_signed_in(): void
    {
        $this->assertNull(LocaleResolution::fromUser());
    }

    #[Test]
    public function it_refuses_an_account_holding_a_language_the_product_does_not_ship(): void
    {
        $michael = User::factory()->create(['locale' => 'kl_GL']);

        $this->actingAs($michael);

        $this->assertNull(LocaleResolution::fromUser());
    }

    #[Test]
    public function it_reads_a_choice_made_on_this_device_before(): void
    {
        $this->assertSame('tr_TR', $this->resolutionFor(cookies: [LocaleResolution::COOKIE_NAME => 'tr_TR']));
    }

    #[Test]
    public function it_reads_nothing_from_a_device_holding_nothing(): void
    {
        $this->assertNull($this->resolutionFor(cookies: []));
    }

    #[Test]
    public function it_refuses_a_device_holding_a_language_the_product_has_since_withdrawn(): void
    {
        $this->assertNull($this->resolutionFor(cookies: [LocaleResolution::COOKIE_NAME => 'kl_GL']));
    }

    #[Test]
    #[DataProvider('announcedLanguages')]
    public function it_matches_what_a_device_announces_to_a_language_the_product_ships(string $header, ?string $expected): void
    {
        $this->assertSame($expected, LocaleResolution::fromAnnouncedLanguage($this->requestAnnouncing($header)));
    }

    /** @return array<string, array{0: string, 1: ?string}> */
    public static function announcedLanguages(): array
    {
        return [
            'a language and a region both shipped' => ['fr-FR', 'fr_FR'],
            'canadian french, named' => ['fr-CA', 'fr_CA'],
            'belgian french, which france answers for' => ['fr-BE', 'fr_FR'],
            'a language shipped, with no region named' => ['fr', 'fr_FR'],
            'marathi, named with its region' => ['mr-IN', 'mr_IN'],
            'marathi, with no region named' => ['mr', 'mr_IN'],
            'a region not shipped, for a language that is' => ['fr-CH', 'fr_FR'],
            'czech, named' => ['cs-CZ', 'cs_CZ'],
            'czech with no region named' => ['cs', 'cs_CZ'],
            'albanian, named' => ['sq-AL', 'sq_AL'],
            'albanian with no region named' => ['sq', 'sq_AL'],
            'albanian as kosovo announces it' => ['sq-XK', 'sq_AL'],
            'albanian as north macedonia announces it' => ['sq-MK', 'sq_AL'],
            'bulgarian, named' => ['bg-BG', 'bg_BG'],
            'bulgarian with no region named' => ['bg', 'bg_BG'],
            'estonian, named' => ['et-EE', 'et_EE'],
            'estonian with no region named' => ['et', 'et_EE'],
            'croatian, named' => ['hr-HR', 'hr_HR'],
            'croatian with no region named' => ['hr', 'hr_HR'],
            'bosnia and herzegovina, which reads the croatian shipped' => ['hr-BA', 'hr_HR'],
            'slovak, named' => ['sk-SK', 'sk_SK'],
            'slovak with no region named' => ['sk', 'sk_SK'],
            'brazilian portuguese, named' => ['pt-BR', 'pt_BR'],
            'european portuguese, named' => ['pt-PT', 'pt_PT'],
            'portuguese with no region, which one locale answers for' => ['pt', 'pt_BR'],
            'simplified chinese, named' => ['zh-CN', 'zh_CN'],
            'traditional chinese, named' => ['zh-TW', 'zh_TW'],
            'chinese with no region, which one locale answers for' => ['zh', 'zh_CN'],
            'the simplified script' => ['zh-Hans-CN', 'zh_CN'],
            'the simplified script, in a region reading the traditional one' => ['zh-Hans-HK', 'zh_CN'],
            'singapore, which reads simplified chinese' => ['zh-SG', 'zh_CN'],
            'the traditional script' => ['zh-Hant', 'zh_TW'],
            'the traditional script, with a region' => ['zh-Hant-TW', 'zh_TW'],
            'hong kong, which reads traditional chinese' => ['zh-HK', 'zh_TW'],
            'macau, which reads traditional chinese' => ['zh-MO', 'zh_TW'],
            'swahili, named' => ['sw-KE', 'sw_KE'],
            'swahili of Tanzania' => ['sw-TZ', 'sw_KE'],
            'swahili with no region' => ['sw', 'sw_KE'],
            'ukrainian, named' => ['uk-UA', 'uk_UA'],
            'ukrainian with no region' => ['uk', 'uk_UA'],
            'afrikaans, named' => ['af-ZA', 'af_ZA'],
            'afrikaans with no region' => ['af', 'af_ZA'],
            'namibia, which reads afrikaans' => ['af-NA', 'af_ZA'],
            'hebrew, named' => ['he-IL', 'he_IL'],
            'hebrew with no region' => ['he', 'he_IL'],
            'american english, named' => ['en-US', 'en_US'],
            'british english, named' => ['en-GB', 'en'],
            'english of a region not shipped, which one locale answers for' => ['en-AU', 'en'],
            'english with no region, which one locale answers for' => ['en', 'en'],
            'persian, named' => ['fa-IR', 'fa_IR'],
            'persian with no region, which one locale answers for' => ['fa', 'fa_IR'],
            'the persian of afghanistan, reaching the one persian shipped' => ['fa-AF', 'fa_IR'],
            'malay, named' => ['ms-MY', 'ms_MY'],
            'malay with no region' => ['ms', 'ms_MY'],
            'malay as singapore announces it' => ['ms-SG', 'ms_MY'],
            'romanian, named' => ['ro-RO', 'ro_RO'],
            'romanian with no region' => ['ro', 'ro_RO'],
            'moldova, which reads romanian' => ['ro-MD', 'ro_RO'],
            'slovenian, named' => ['sl-SI', 'sl_SI'],
            'slovenian with no region' => ['sl', 'sl_SI'],
            'spanish with no region, which one locale answers for' => ['es', 'es_ES'],
            'the spanish of spain, named' => ['es-ES', 'es_ES'],
            'equatorial guinea, which reads the spanish of spain' => ['es-GQ', 'es_ES'],
            'the spanish of latin america, named by its numeric region' => ['es-419', 'es_419'],
            'latin american spanish ahead of plain spanish' => ['es-419,es;q=0.9', 'es_419'],
            'mexico, which reads latin american spanish' => ['es-MX', 'es_419'],
            'argentina, which reads latin american spanish' => ['es-AR', 'es_419'],
            'colombia, which reads latin american spanish' => ['es-CO', 'es_419'],
            'chile, which reads latin american spanish' => ['es-CL', 'es_419'],
            'peru, which reads latin american spanish' => ['es-PE', 'es_419'],
            'spanish speakers in the united states' => ['es-US', 'es_419'],
            'a refused language is not announced' => ['es-MX;q=0,fr', 'fr_FR'],
            'indonesian, named' => ['id-ID', 'id_ID'],
            'indonesian with no region' => ['id', 'id_ID'],
            'urdu, named' => ['ur-PK', 'ur_PK'],
            'urdu with no region' => ['ur', 'ur_PK'],
            'the urdu of india, reaching the one urdu shipped' => ['ur-IN', 'ur_PK'],
            'serbian in latin letters, named' => ['sr-Latn-RS', 'sr_Latn'],
            'serbian in latin letters, with no region' => ['sr-Latn', 'sr_Latn'],
            'serbian with no script, which one locale answers for' => ['sr', 'sr_Latn'],
            'serbia, with no script named' => ['sr-RS', 'sr_Latn'],
            'montenegro, which reads latin serbian' => ['sr-ME', 'sr_Latn'],
            'bosnia and herzegovina, which reads latin serbian' => ['sr-BA', 'sr_Latn'],
            'serbian cyrillic, better served by latin serbian than by english' => ['sr-Cyrl', 'sr_Latn'],
            'serbian cyrillic ahead of english' => ['sr-Cyrl-RS,sr-Cyrl;q=0.9,en;q=0.8', 'sr_Latn'],
            'punjabi, named' => ['pa-IN', 'pa_IN'],
            'punjabi with no region' => ['pa', 'pa_IN'],
            'gujarati, named' => ['gu-IN', 'gu_IN'],
            'gujarati with no region' => ['gu', 'gu_IN'],
            'telugu, named' => ['te-IN', 'te_IN'],
            'telugu with no region' => ['te', 'te_IN'],
            'a language not shipped' => ['kl-GL', null],
            'a bare language not shipped' => ['kl', null],
            'case is not meaning' => ['FR-fr', 'fr_FR'],
            'a script the product does not ship' => ['kl-Latn-GL', null],
            'nothing announced at all' => ['', null],
            'a malformed header' => ['!!!', null],
        ];
    }

    #[Test]
    public function it_takes_the_first_announced_language_the_product_ships_and_skips_the_ones_it_does_not(): void
    {
        $request = $this->requestAnnouncing('kl-GL,fr;q=0.8,de;q=0.7');

        $this->assertSame('fr_FR', LocaleResolution::fromAnnouncedLanguage($request));
    }

    #[Test]
    public function it_reads_the_announced_languages_in_the_order_of_preference_the_device_gives(): void
    {
        $request = $this->requestAnnouncing('de;q=0.5,it;q=0.9');

        $this->assertSame('it_IT', LocaleResolution::fromAnnouncedLanguage($request));
    }

    #[Test]
    public function on_a_screen_a_choice_made_in_this_session_beats_the_account(): void
    {
        $jim = User::factory()->create(['locale' => 'de_DE']);
        $this->actingAs($jim);
        Session::put(LocaleResolution::SESSION_KEY, 'es_ES');

        $this->assertSame('es_ES', LocaleResolution::forWeb($this->requestAnnouncing('')));
    }

    #[Test]
    public function on_a_screen_the_account_beats_a_choice_made_on_the_device_before(): void
    {
        $pam = User::factory()->create(['locale' => 'de_DE']);
        $this->actingAs($pam);

        $request = $this->requestAnnouncing('', [LocaleResolution::COOKIE_NAME => 'it_IT']);

        $this->assertSame('de_DE', LocaleResolution::forWeb($request));
    }

    #[Test]
    public function on_a_screen_a_choice_made_on_the_device_beats_what_the_browser_announces(): void
    {
        $request = $this->requestAnnouncing('fr-FR', [LocaleResolution::COOKIE_NAME => 'it_IT']);

        $this->assertSame('it_IT', LocaleResolution::forWeb($request));
    }

    #[Test]
    public function on_a_screen_what_the_browser_announces_beats_the_language_of_the_installation(): void
    {
        config(['app.locale' => 'en']);

        $this->assertSame('fr_FR', LocaleResolution::forWeb($this->requestAnnouncing('fr-FR')));
    }

    #[Test]
    public function on_a_screen_the_language_of_the_installation_answers_when_nothing_else_does(): void
    {
        config(['app.locale' => 'nl_NL']);

        $this->assertSame('nl_NL', LocaleResolution::forWeb($this->requestAnnouncing('')));
    }

    #[Test]
    public function on_the_api_what_the_caller_announces_beats_the_account(): void
    {
        $angela = User::factory()->create(['locale' => 'de_DE']);
        $this->actingAs($angela);

        $this->assertSame('fr_FR', LocaleResolution::forApi($this->requestAnnouncing('fr-FR')));
    }

    #[Test]
    public function on_the_api_the_account_answers_a_caller_who_announced_nothing(): void
    {
        $oscar = User::factory()->create(['locale' => 'de_DE']);
        $this->actingAs($oscar);

        $this->assertSame('de_DE', LocaleResolution::forApi($this->requestAnnouncing('')));
    }

    #[Test]
    public function on_the_api_a_language_the_product_does_not_ship_falls_through_to_the_account(): void
    {
        $kevin = User::factory()->create(['locale' => 'de_DE']);
        $this->actingAs($kevin);

        $this->assertSame('de_DE', LocaleResolution::forApi($this->requestAnnouncing('kl-GL')));
    }

    #[Test]
    public function on_the_api_the_language_of_the_installation_answers_a_caller_with_neither(): void
    {
        config(['app.locale' => 'en']);

        $this->assertSame('en', LocaleResolution::forApi($this->requestAnnouncing('')));
    }

    #[Test]
    public function on_the_api_a_choice_kept_on_a_device_takes_no_part(): void
    {
        $creed = User::factory()->create(['locale' => 'de_DE']);
        $this->actingAs($creed);

        $request = $this->requestAnnouncing('', [LocaleResolution::COOKIE_NAME => 'it_IT']);

        $this->assertSame('de_DE', LocaleResolution::forApi($request));
    }

    /** @param  array<string, string>  $cookies */
    private function requestAnnouncing(string $header, array $cookies = []): Request
    {
        $request = Request::create('/', 'GET', [], $cookies, [], ['HTTP_ACCEPT_LANGUAGE' => $header]);

        $this->app->instance('request', $request);

        return $request;
    }

    /** @param  array<string, string>  $cookies */
    private function resolutionFor(array $cookies): ?string
    {
        $this->requestAnnouncing('', $cookies);

        return LocaleResolution::fromCookie();
    }
}
