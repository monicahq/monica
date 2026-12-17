<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Enums\DateFormatEnum;
use App\Enums\NumberFormatEnum;
use App\Enums\TimeFormatEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class MePreferencesControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'data' => [
            'type',
            'id',
            'attributes' => [
                'locale',
                'time_format',
                'date_format',
                'number_format',
                'uses_readable_addresses',
                'uses_gravatar',
            ],
            'links' => ['self'],
        ],
    ];

    private function user(): User
    {
        return User::factory()->create([
            'locale' => 'en',
            'time_format' => TimeFormatEnum::TwentyFourHour,
            'date_format' => DateFormatEnum::DayFirst,
            'number_format' => NumberFormatEnum::DotAndComma,
            'uses_readable_addresses' => true,
            'uses_gravatar' => true,
        ]);
    }

    #[Test]
    public function it_changes_one_preference_and_keeps_the_others(): void
    {
        Queue::fake();
        $user = $this->user();
        Sanctum::actingAs($user);

        $response = $this->json('PUT', route('api.v1.me.preferences.update'), [
            'time_format' => '12',
        ]);

        $response->assertOk();
        $response->assertJsonStructure($this->jsonStructure);
        $response->assertJsonPath('data.attributes.time_format', '12');
        $response->assertJsonPath('data.attributes.locale', 'en');
        $response->assertJsonPath('data.attributes.date_format', 'd/m/Y');
        $response->assertJsonPath('data.attributes.number_format', 'dot_comma');
        $response->assertJsonPath('data.attributes.uses_readable_addresses', true);
        $response->assertJsonPath('data.attributes.uses_gravatar', true);

        Queue::assertPushed(LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::UserPreferencesUpdate);
    }

    #[Test]
    public function it_changes_every_preference_at_once(): void
    {
        Queue::fake();
        $user = $this->user();
        Sanctum::actingAs($user);

        $response = $this->json('PUT', route('api.v1.me.preferences.update'), [
            'locale' => 'fr_FR',
            'time_format' => '12',
            'date_format' => 'j F Y',
            'number_format' => 'space_comma',
            'uses_readable_addresses' => false,
            'uses_gravatar' => false,
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'locale' => 'fr_FR',
            'time_format' => '12',
            'date_format' => 'j F Y',
            'number_format' => 'space_comma',
            'uses_readable_addresses' => false,
            'uses_gravatar' => false,
        ]);
    }

    #[Test]
    public function a_format_sent_as_null_follows_the_language_again(): void
    {
        Queue::fake();
        $user = $this->user();
        Sanctum::actingAs($user);

        $response = $this->json('PUT', route('api.v1.me.preferences.update'), [
            'date_format' => null,
            'number_format' => null,
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.attributes.date_format', null);
        $response->assertJsonPath('data.attributes.number_format', null);
        $response->assertJsonPath('data.attributes.time_format', '24');
    }

    #[Test]
    public function somebody_who_never_chose_a_language_still_has_none_after_changing_a_format(): void
    {
        Queue::fake();
        $user = User::factory()->create(['locale' => null]);
        Sanctum::actingAs($user);

        $this->json('PUT', route('api.v1.me.preferences.update'), ['time_format' => '12'], ['Accept-Language' => 'fr-FR'])->assertOk();

        $this->assertNull($user->refresh()->locale);
        $this->assertSame('12', $user->time_format->value);
    }

    #[Test]
    public function the_language_of_the_request_never_replaces_a_language_already_chosen(): void
    {
        Queue::fake();
        $user = $this->user();
        Sanctum::actingAs($user);

        $this->json('PUT', route('api.v1.me.preferences.update'), ['time_format' => '12'], ['Accept-Language' => 'fr-FR'])->assertOk();

        $this->assertSame('en', $user->refresh()->locale);
    }

    #[Test]
    public function it_refuses_a_value_the_preferences_screen_does_not_offer(): void
    {
        $user = $this->user();
        Sanctum::actingAs($user);

        $response = $this->json('PUT', route('api.v1.me.preferences.update'), [
            'locale' => 'xx_XX',
            'time_format' => '25',
            'date_format' => 'Y/m/d',
            'number_format' => 'dots',
            'uses_readable_addresses' => 'maybe',
            'uses_gravatar' => 'sometimes',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['locale', 'time_format', 'date_format', 'number_format', 'uses_readable_addresses', 'uses_gravatar']);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'locale' => 'en', 'time_format' => '24']);
    }

    #[Test]
    public function it_refuses_a_language_or_a_clock_sent_as_null(): void
    {
        Sanctum::actingAs($this->user());

        $response = $this->json('PUT', route('api.v1.me.preferences.update'), [
            'locale' => null,
            'time_format' => null,
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['locale', 'time_format']);
    }

    #[Test]
    public function it_answers_a_visitor_with_unauthorized(): void
    {
        $this->json('PUT', route('api.v1.me.preferences.update'), ['time_format' => '12'])->assertUnauthorized();
    }
}
