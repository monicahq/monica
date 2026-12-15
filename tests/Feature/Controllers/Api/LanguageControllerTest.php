<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Helpers\AvailableLocales;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LanguageControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int|string, mixed> */
    private array $jsonStructure = ['code', 'label', 'region', 'date_format', 'number_format', 'is_default'];

    #[Test]
    public function it_lists_every_language_of_the_instance_with_its_formats(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->json('GET', '/api/v1/languages');

        $response->assertOk();
        $response->assertJsonStructure(['data' => ['*' => $this->jsonStructure]]);
        $response->assertJsonCount(count(AvailableLocales::codes()), 'data');

        $french = collect($response->json('data'))->firstWhere('code', 'fr_FR');
        $this->assertSame(AvailableLocales::details('fr_FR')['label'], $french['label']);
        $this->assertSame(AvailableLocales::details('fr_FR')['date_format'], $french['date_format']);
        $this->assertSame(AvailableLocales::details('fr_FR')['number_format'], $french['number_format']);
    }

    #[Test]
    public function it_marks_the_language_of_the_instance_for_somebody_who_never_chose_one(): void
    {
        $instance = config('app.locale');
        Sanctum::actingAs(User::factory()->create(['locale' => null]));

        $defaults = collect($this->json('GET', '/api/v1/languages')->json('data'))->where('is_default', true);

        $this->assertCount(1, $defaults);
        $this->assertSame($instance, $defaults->first()['code']);
    }

    #[Test]
    public function it_marks_the_language_asked_for_when_the_request_asks_for_one(): void
    {
        Sanctum::actingAs(User::factory()->create(['locale' => null]));

        $defaults = collect($this->json('GET', '/api/v1/languages', [], ['Accept-Language' => 'fr-FR'])->json('data'))->where('is_default', true);

        $this->assertSame(['fr_FR'], $defaults->pluck('code')->all());
    }

    #[Test]
    public function it_orders_the_languages_by_their_label(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $labels = collect($this->json('GET', '/api/v1/languages')->json('data'))->pluck('label')->all();

        $sorted = $labels;
        collator_create('en')->sort($sorted);
        $this->assertSame($sorted, $labels);
    }

    #[Test]
    public function it_answers_a_visitor_with_unauthorized(): void
    {
        $this->json('GET', '/api/v1/languages')->assertUnauthorized();
    }
}
