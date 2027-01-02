<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Actions\UpdateUserPhoto;
use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Pennant\Feature;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

final class MeControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'data' => [
            'type',
            'id',
            'attributes' => [
                'first_name',
                'last_name',
                'email',
                'email_verified',
                'locale',
                'timezone',
                'time_format',
                'date_format',
                'name_order',
                'number_format',
                'contact_list_grouping',
                'contact_list_sort',
                'contact_list_direction',
                'uses_readable_addresses',
                'shows_vault_list',
                'shows_getting_started_guide',
                'is_getting_started_guide_minimized',
                'getting_started_steps',
                'has_photo',
                'has_password',
                'uploads_available',
                'has_subscription',
                'created_at',
                'updated_at',
            ],
            'links' => ['self', 'photo'],
        ],
    ];

    #[Test]
    public function it_refuses_the_key_of_a_deactivated_person_until_they_are_reactivated(): void
    {
        $user = User::factory()->create();
        $key = $user->createToken('Dundie awards bot')->plainTextToken;

        $user->update(['is_active' => false]);
        $this->withToken($key)->json('GET', '/api/v1/me')->assertUnauthorized();

        $this->app['auth']->forgetGuards();

        $user->update(['is_active' => true]);
        $this->withToken($key)->json('GET', '/api/v1/me')->assertOk();
    }

    #[Test]
    public function it_shows_the_view_the_contact_list_opens_on(): void
    {
        $user = User::factory()->create([
            'contact_list_grouping' => 'favourites',
            'contact_list_sort' => 'last-spoke',
            'contact_list_direction' => 'desc',
        ]);

        Sanctum::actingAs($user);

        $this->json('GET', '/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.attributes.contact_list_grouping', 'favourites')
            ->assertJsonPath('data.attributes.contact_list_sort', 'last-spoke')
            ->assertJsonPath('data.attributes.contact_list_direction', 'desc');
    }

    #[Test]
    public function it_shows_no_contact_list_view_until_somebody_has_opened_the_list(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', '/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.attributes.contact_list_grouping', null)
            ->assertJsonPath('data.attributes.contact_list_sort', null)
            ->assertJsonPath('data.attributes.contact_list_direction', null);
    }

    #[Test]
    public function it_shows_the_user_the_token_belongs_to(): void
    {
        $user = User::factory()->create([
            'first_name' => 'Michael',
            'last_name' => 'Scott',
            'email' => 'michael.scott@dundermifflin.com',
        ]);

        Sanctum::actingAs($user);

        $response = $this->json('GET', '/api/v1/me');

        $response->assertOk();
        $response->assertJsonStructure($this->jsonStructure);
        $response->assertJsonPath('data.type', 'user');
        $response->assertJsonPath('data.id', (string) $user->id);
        $response->assertJsonPath('data.attributes.email', 'michael.scott@dundermifflin.com');
    }

    #[Test]
    public function it_never_hands_out_a_credential(): void
    {
        $user = User::factory()->twoFactor()->create();

        Sanctum::actingAs($user);

        $response = $this->json('GET', '/api/v1/me');

        $response->assertOk();
        $response->assertJsonMissingPath('data.attributes.password');
        $response->assertJsonMissingPath('data.attributes.two_factor_secret');
        $response->assertJsonMissingPath('data.attributes.two_factor_recovery_codes');
        $response->assertJsonMissingPath('data.attributes.last_login_ip');
    }

    #[Test]
    public function it_updates_the_profile(): void
    {
        Queue::fake();

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', '/api/v1/me', [
            'first_name' => 'Michael',
            'last_name' => 'Scarn',
        ]);

        $response->assertOk();
        $response->assertJsonStructure($this->jsonStructure);
        $response->assertJsonPath('data.attributes.last_name', 'Scarn');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'last_name' => 'Scarn',
        ]);
    }

    #[Test]
    public function it_refuses_a_name_sent_as_null(): void
    {
        $user = User::factory()->create(['first_name' => 'Michael']);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', '/api/v1/me', [
            'first_name' => null,
            'last_name' => null,
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['first_name', 'last_name']);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'first_name' => 'Michael']);
    }

    #[Test]
    public function it_keeps_what_is_left_out_of_an_update(): void
    {
        Queue::fake();
        $user = User::factory()->create([
            'first_name' => 'Michael',
            'last_name' => 'Scott',
        ]);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', '/api/v1/me', [
            'last_name' => 'Scarn',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'first_name' => 'Michael',
            'last_name' => 'Scarn',
        ]);
    }

    #[Test]
    public function it_leaves_the_sign_in_address_alone(): void
    {
        Queue::fake();

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        Sanctum::actingAs($user, ['*']);

        $response = $this->json('PUT', '/api/v1/me', [
            'first_name' => 'Michael',
            'last_name' => 'Scott',
            'email' => 'prison.mike@dundermifflin.com',
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.attributes.email', 'michael.scott@dundermifflin.com');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'michael.scott@dundermifflin.com',
        ]);
    }

    #[Test]
    public function it_opens_no_browser_session_for_a_request_coming_from_the_interface(): void
    {
        $response = $this->withHeader('Referer', config('app.url'))->json('GET', '/api/v1/me');

        $response->assertUnauthorized();
        $response->assertCookieMissing(config('session.cookie'));
    }

    #[Test]
    public function it_says_what_the_profile_screen_needs_to_know(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', '/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.attributes.has_photo', false)
            ->assertJsonPath('data.attributes.has_password', true)
            ->assertJsonPath('data.attributes.uploads_available', true)
            ->assertJsonPath('data.attributes.has_subscription', false)
            ->assertJsonPath('data.links.photo', null);
    }

    #[Test]
    public function it_says_how_links_are_written(): void
    {
        Sanctum::actingAs(User::factory()->create(['uses_readable_addresses' => false]));

        $this->json('GET', '/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.attributes.uses_readable_addresses', false);
    }

    #[Test]
    public function it_gives_the_address_of_the_photo_when_there_is_one(): void
    {
        Queue::fake();
        Storage::fake('local');
        $user = User::factory()->create();

        new UpdateUserPhoto(
            user: $user,
            file: UploadedFile::fake()->image('pam.jpg', 400, 400),
        )->execute();

        Sanctum::actingAs($user->refresh());

        $this->json('GET', '/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.attributes.has_photo', true)
            ->assertJsonPath('data.links.photo', route('api.v1.me.photo.show', ['size' => 96]));
    }

    #[Test]
    public function it_says_when_the_account_has_no_password_or_no_uploads(): void
    {
        $user = User::factory()->singleSignOn()->create();
        $user->account->features()->deactivate('file-upload');
        Feature::flushCache();

        Sanctum::actingAs($user);

        $this->json('GET', '/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.attributes.has_password', false)
            ->assertJsonPath('data.attributes.uploads_available', false);
    }

    #[Test]
    public function it_says_when_deleting_the_account_stops_a_subscription(): void
    {
        $user = User::factory()->create();
        $this->subscribeAccount($user->account);

        Sanctum::actingAs($user);

        $this->json('GET', '/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.attributes.has_subscription', true);
    }

    #[Test]
    public function it_deletes_the_account_and_every_key_stops_working(): void
    {
        $user = User::factory()->create();
        $account = $user->account;
        $key = $user->createToken('Dundie awards bot')->plainTextToken;

        $this->withToken($key)
            ->json('DELETE', '/api/v1/me', ['password' => 'password'])
            ->assertNoContent();

        $this->assertModelMissing($account);
        $this->assertModelMissing($user);

        $this->app['auth']->forgetGuards();

        $this->withToken($key)->json('GET', '/api/v1/me')->assertUnauthorized();
    }

    #[Test]
    public function it_refuses_to_delete_the_account_with_the_wrong_password(): void
    {
        Queue::fake();
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->json('DELETE', '/api/v1/me', ['password' => 'threat-level-midnight']);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['password' => 'That is not the right password.']);
        $this->assertModelExists($user);
    }

    #[Test]
    public function it_sends_an_account_without_a_password_to_the_web_to_delete_it(): void
    {
        $user = User::factory()->singleSignOn()->create();

        Sanctum::actingAs($user);

        $response = $this->json('DELETE', '/api/v1/me', ['password' => 'password']);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['password' => 'Your account has no password. Do this from Monica on the web, where you can confirm it is you with a passkey.']);
        $this->assertModelExists($user);
    }

    #[Test]
    public function it_deletes_nothing_when_stripe_will_not_stop_the_subscription(): void
    {
        Queue::fake();
        $client = $this->fakeStripe();
        $client->failOn('subscriptions*');

        $user = User::factory()->create();
        $this->subscribeAccount($user->account);

        Sanctum::actingAs($user);

        $response = $this->json('DELETE', '/api/v1/me', ['password' => 'password']);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['account' => 'We could not reach Stripe to stop your subscription, so nothing was deleted. Please try again in a moment.']);
        $this->assertModelExists($user);
        $this->assertModelExists($user->account);
    }

    #[Test]
    public function it_says_nothing_was_deleted_when_the_database_refuses(): void
    {
        Queue::fake();
        Exceptions::fake();
        $user = User::factory()->create();
        Event::listen('eloquent.deleting: '.Account::class, fn (): never => throw new RuntimeException('The database went away.'));

        Sanctum::actingAs($user);

        $response = $this->json('DELETE', '/api/v1/me', ['password' => 'password']);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['account' => 'Something went wrong, so nothing was deleted. Please try again in a moment.']);
        $this->assertModelExists($user->account);
    }

    #[Test]
    public function it_stops_answering_a_deletion_after_five_attempts_in_a_minute(): void
    {
        Queue::fake();
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->json('DELETE', '/api/v1/me', ['password' => 'threat-level-midnight'])->assertUnprocessable();
        }

        $this->json('DELETE', '/api/v1/me', ['password' => 'password'])->assertTooManyRequests();
        $this->assertModelExists($user);
    }
}
