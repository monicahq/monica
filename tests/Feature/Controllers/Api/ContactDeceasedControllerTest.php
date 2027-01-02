<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Enums\DatePrecisionEnum;
use App\Enums\ReminderInactiveReasonEnum;
use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\LifeEventType;
use App\Models\Reminder;
use App\Models\StructureVersion;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactDeceasedControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'data' => ['type', 'id', 'attributes' => ['is_deceased', 'deceased_on', 'age', 'next_birthday_on'], 'links'],
    ];

    private User $user;

    private Vault $vault;

    private Contact $david;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2026-12-11 12:00:00', 'UTC'));
        Queue::fake();

        $this->user = User::factory()->create(['timezone' => 'UTC']);
        $this->vault = Vault::factory()->create(['account_id' => $this->user->account_id]);
        $this->david = Contact::factory()->create([
            'account_id' => $this->user->account_id,
            'vault_id' => $this->vault->id,
            'structure_version_id' => StructureVersion::factory()->published()->create(['account_id' => $this->user->account_id]),
            'first_name' => 'David',
            'last_name' => 'Wallace',
        ]);
    }

    #[Test]
    public function it_marks_a_contact_as_deceased(): void
    {
        $call = Reminder::factory()->manual($this->david, '2027-01-09')->create();
        $type = LifeEventType::factory()->create(['account_id' => $this->user->account_id]);

        Sanctum::actingAs($this->user);

        $this->json('POST', $this->url(), [
            'day' => 4,
            'month' => 3,
            'year' => 2024,
            'reminders' => [$call->uuid => 'suspend'],
            'life_event' => ['type' => $type->uuid],
            'remembrance' => true,
        ])
            ->assertOk()
            ->assertJsonStructure($this->jsonStructure)
            ->assertJsonPath('data.attributes.is_deceased', true)
            ->assertJsonPath('data.attributes.deceased_on', ['day' => 4, 'month' => 3, 'year' => 2024]);

        $this->assertFalse($call->fresh()->is_active);
        $this->assertSame(1, LifeEvent::query()->where('life_event_type_id', $type->id)->count());
        $this->assertNotNull($this->david->fresh()->remembrance_reminder_id);
    }

    #[Test]
    public function it_refuses_to_mark_a_contact_twice(): void
    {
        $this->david->update(['is_deceased' => true]);

        Sanctum::actingAs($this->user);

        $this->json('POST', $this->url())
            ->assertUnprocessable()
            ->assertJsonValidationErrors('deceased');
    }

    #[Test]
    public function it_reuses_an_existing_life_event_without_editing_it(): void
    {
        $event = LifeEvent::factory()->create([
            'account_id' => $this->user->account_id,
            'vault_id' => $this->vault->id,
            'happened_on' => '2024-02-11',
        ]);
        LifeEventParticipant::factory()->create(['life_event_id' => $event->id, 'participant_id' => $this->david->id]);

        Sanctum::actingAs($this->user);

        $this->json('POST', $this->url(), ['year' => 2024, 'life_event' => ['existing' => $event->uuid]])
            ->assertOk();

        $this->assertSame([$event->id], $this->david->lifeEvents()->pluck('life_events.id')->all());
        $this->assertSame('2024-02-11', $event->refresh()->happened_on->toDateString());
    }

    #[Test]
    public function it_refuses_a_date_in_the_future_under_date(): void
    {
        Sanctum::actingAs($this->user);

        $this->json('POST', $this->url(), ['year' => 2030])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('date');
    }

    #[Test]
    public function it_changes_the_date_of_death(): void
    {
        $this->david->update(['is_deceased' => true]);

        Sanctum::actingAs($this->user);

        $this->json('PUT', $this->url(), ['year' => 2024])
            ->assertOk()
            ->assertJsonPath('data.attributes.deceased_on', ['day' => null, 'month' => null, 'year' => 2024]);
    }

    #[Test]
    public function it_preserves_omitted_date_parts_and_clears_an_explicit_null(): void
    {
        $this->david->update([
            'is_deceased' => true,
            'deceased_on' => '2024-03-04',
            'deceased_date_precision' => DatePrecisionEnum::Day,
        ]);

        Sanctum::actingAs($this->user);

        $this->json('PUT', $this->url(), ['day' => null])
            ->assertOk()
            ->assertJsonPath('data.attributes.deceased_on', ['day' => null, 'month' => 3, 'year' => 2024]);
    }

    #[Test]
    public function it_refuses_to_change_the_date_of_a_living_contact(): void
    {
        Sanctum::actingAs($this->user);

        $this->json('PUT', $this->url(), ['year' => 2024])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('deceased');
    }

    #[Test]
    public function it_removes_the_status_and_restores_every_reminder_the_death_suspended_by_default(): void
    {
        $this->david->update(['is_deceased' => true]);
        $call = Reminder::factory()->manual($this->david, '2027-01-09')->inactive(ReminderInactiveReasonEnum::ContactDeceased)->create();

        Sanctum::actingAs($this->user);

        $this->json('DELETE', $this->url())
            ->assertOk()
            ->assertJsonPath('data.attributes.is_deceased', false)
            ->assertJsonPath('data.attributes.deceased_on', null);

        $this->assertTrue($call->fresh()->is_active);
    }

    #[Test]
    public function it_answers_not_found_for_a_contact_of_another_vault(): void
    {
        $elsewhere = Contact::factory()->create();

        Sanctum::actingAs($this->user);

        $this->json('POST', "/api/v1/vaults/{$this->vault->uuid}/contacts/{$elsewhere->uuid}/deceased")
            ->assertNotFound();
    }

    private function url(): string
    {
        return "/api/v1/vaults/{$this->vault->uuid}/contacts/{$this->david->uuid}/deceased";
    }
}
