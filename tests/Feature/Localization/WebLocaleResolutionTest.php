<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Localization;

use App\Helpers\LocaleResolution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class WebLocaleResolutionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    #[DataProvider('screensOpenToAnybody')]
    public function it_puts_every_screen_in_the_readers_language_without_the_route_asking(string $route): void
    {
        $this->withSession([LocaleResolution::SESSION_KEY => 'fr_FR'])->get(route($route));

        $this->assertSame('fr_FR', App::getLocale());
    }

    /** @return array<string, array{0: string}> */
    public static function screensOpenToAnybody(): array
    {
        return [
            'the sign in screen' => ['auth.login.new'],
            'the registration screen' => ['auth.register.new'],
            'the api reference' => ['docs.api.index'],
        ];
    }

    #[Test]
    public function it_puts_a_signed_in_screen_in_the_readers_language(): void
    {
        $dwight = User::factory()->create(['locale' => 'de_DE']);

        $this->actingAs($dwight)->get(route('home.index'));

        $this->assertSame('de_DE', App::getLocale());
    }

    #[Test]
    public function it_shows_a_guest_screen_translated_and_not_merely_resolved(): void
    {
        $this->withSession([LocaleResolution::SESSION_KEY => 'fr_FR'])
            ->get(route('auth.register.new'))
            ->assertSee('Créez votre compte');
    }

    #[Test]
    public function it_keeps_nothing_on_the_device_of_a_visitor_who_never_chose_a_language(): void
    {
        $response = $this->withHeader('Accept-Language', 'fr-FR')->get(route('auth.login.new'));

        $this->assertNull($response->getCookie(LocaleResolution::COOKIE_NAME, false));
    }
}
