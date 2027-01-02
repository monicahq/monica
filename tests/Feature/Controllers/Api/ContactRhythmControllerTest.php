<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactRhythmControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int|string, mixed> */
    private array $jsonStructure = [
        'type',
        'id',
        'attributes' => [
            'status',
            'frequency',
            'days',
            'started_on',
            'last_in_touch_on',
            'next_on',
            'effective_on',
            'snoozed_until',
            'overdue_days',
        ],
        'contact' => ['id', 'name', 'links' => ['self', 'web']],
        'links' => ['self', 'web'],
    ];

    #[Test]
    public function it_shows_a_rhythm_with_where_things_stand(): void
    {
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        [$user, $jim] = $this->contact();
        $jim->update(['last_interaction_at' => '2026-10-01']);
        ContactRhythm::factory()->create(['contact_id' => $jim->id]);
        Sanctum::actingAs($user);

        $this->json('GET', $this->url($jim))
            ->assertOk()
            ->assertJsonStructure(['data' => $this->jsonStructure])
            ->assertJsonPath('data.attributes.status', 'overdue')
            ->assertJsonPath('data.attributes.frequency', 'monthly')
            ->assertJsonPath('data.attributes.next_on', '2026-11-01')
            ->assertJsonPath('data.attributes.overdue_days', 36);
    }

    #[Test]
    public function it_shows_a_contact_without_a_rhythm_as_disabled(): void
    {
        [$user, $jim] = $this->contact();
        Sanctum::actingAs($user);

        $this->json('GET', $this->url($jim))
            ->assertOk()
            ->assertJsonPath('data.attributes.status', 'disabled')
            ->assertJsonPath('data.attributes.next_on', null);
    }

    #[Test]
    public function it_returns_not_found_for_a_contact_from_another_account(): void
    {
        [, $jim] = $this->contact();
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', $this->url($jim))->assertNotFound();
    }

    #[Test]
    public function it_creates_a_rhythm(): void
    {
        Queue::fake();

        [$user, $jim] = $this->contact();
        Sanctum::actingAs($user);

        $this->json('POST', $this->url($jim), ['frequency' => 'days', 'days' => 45])
            ->assertCreated()
            ->assertJsonStructure(['data' => $this->jsonStructure])
            ->assertJsonPath('data.attributes.frequency', 'days')
            ->assertJsonPath('data.attributes.days', 45);
    }

    #[Test]
    public function it_validates_the_number_of_days_when_creating_a_rhythm(): void
    {
        [$user, $jim] = $this->contact();
        Sanctum::actingAs($user);

        $this->json('POST', $this->url($jim), ['frequency' => 'days'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('days');
    }

    #[Test]
    public function it_relays_the_refusal_for_the_own_contact(): void
    {
        [$user, $jim] = $this->contact();
        $jim->update(['is_me' => true]);
        Sanctum::actingAs($user);

        $this->json('POST', $this->url($jim), ['frequency' => 'monthly'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['frequency' => 'This is the contact that represents you, so there is nobody to reconnect with.']);
    }

    #[Test]
    public function it_updates_a_rhythm(): void
    {
        Queue::fake();

        [$user, $jim] = $this->contact();
        ContactRhythm::factory()->create(['contact_id' => $jim->id]);
        Sanctum::actingAs($user);

        $this->json('PUT', $this->url($jim), ['frequency' => 'quarterly'])
            ->assertOk()
            ->assertJsonStructure(['data' => $this->jsonStructure])
            ->assertJsonPath('data.attributes.frequency', 'quarterly');
    }

    #[Test]
    public function it_deletes_a_rhythm(): void
    {
        Queue::fake();

        [$user, $jim] = $this->contact();
        $rhythm = ContactRhythm::factory()->create(['contact_id' => $jim->id]);
        Sanctum::actingAs($user);

        $this->json('DELETE', $this->url($jim))->assertNoContent();

        $this->assertModelMissing($rhythm);
    }

    #[Test]
    public function it_snoozes_and_cancels_the_snooze(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        [$user, $jim] = $this->contact();
        $jim->update(['last_interaction_at' => '2026-10-01']);
        ContactRhythm::factory()->create(['contact_id' => $jim->id]);
        Sanctum::actingAs($user);

        $this->json('PUT', $this->url($jim).'/snooze', ['until' => '2026-12-14'])
            ->assertOk()
            ->assertJsonPath('data.attributes.status', 'snoozed')
            ->assertJsonPath('data.attributes.snoozed_until', '2026-12-14');

        $this->json('PUT', $this->url($jim).'/snooze', ['until' => '2026-12-01'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('until');

        $this->json('DELETE', $this->url($jim).'/snooze')
            ->assertOk()
            ->assertJsonPath('data.attributes.status', 'overdue');
    }

    #[Test]
    public function it_relays_the_refusal_to_snooze_an_archived_contact(): void
    {
        [$user, $jim] = $this->contact();
        $jim->update(['is_archived' => true]);
        ContactRhythm::factory()->create(['contact_id' => $jim->id]);
        Sanctum::actingAs($user);

        $this->json('PUT', $this->url($jim).'/snooze', ['until' => '2099-01-01'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['until' => 'Jim Halpert is archived, so Monica does not suggest reconnecting with them.']);
    }

    /** @return array{User, Contact} */
    private function contact(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'first_name' => 'Jim',
            'last_name' => 'Halpert',
        ]);

        return [$user, $jim];
    }

    private function url(Contact $contact): string
    {
        return route('api.v1.contacts.rhythm.show', [$contact->vault, $contact]);
    }
}
