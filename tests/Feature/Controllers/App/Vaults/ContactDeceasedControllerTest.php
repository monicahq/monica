<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\LifeEventCategory;
use App\Models\Reminder;
use App\Models\StructureVersion;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactDeceasedControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2026-12-11 12:00:00', 'UTC'));
        Queue::fake();
    }

    #[Test]
    public function it_marks_a_contact_as_deceased_with_every_choice_of_the_dialog(): void
    {
        $user = User::factory()->create(['timezone' => 'UTC']);
        $david = $this->davidOf($user);
        $call = Reminder::factory()->manual($david, '2027-01-09')->create();
        LifeEventCategory::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)
            ->post(route('contacts.deceased.create', ['vault' => $david->vault, 'contact' => $david]), [
                'day' => '4',
                'month' => '3',
                'year' => '2024',
                'reminders' => [$call->uuid => 'suspend'],
                'life_event' => '1',
                'life_event_type' => 'new',
                'life_event_type_name' => 'Passing',
                'remembrance' => '1',
            ])
            ->assertRedirect(route('contacts.show', ['vault' => $david->vault, 'contact' => $david]))
            ->assertSessionHas('status', 'David Wallace is marked as deceased.');

        $david->refresh();

        $this->assertTrue($david->is_deceased);
        $this->assertNotNull($david->remembrance_reminder_id);
        $this->assertFalse($call->fresh()->is_active);
        $this->assertSame(1, LifeEvent::query()->count());
    }

    #[Test]
    public function it_sends_a_refused_date_back_to_the_dialog(): void
    {
        $user = User::factory()->create(['timezone' => 'UTC']);
        $david = $this->davidOf($user);

        $this->actingAs($user)
            ->post(route('contacts.deceased.create', ['vault' => $david->vault, 'contact' => $david]), ['year' => '2030'])
            ->assertSessionHasErrors(['date' => 'The date of death cannot be in the future.']);

        $this->assertFalse($david->refresh()->is_deceased);
    }

    #[Test]
    public function it_refuses_a_reminder_choice_it_does_not_know(): void
    {
        $user = User::factory()->create();
        $david = $this->davidOf($user);

        $this->actingAs($user)
            ->post(route('contacts.deceased.create', ['vault' => $david->vault, 'contact' => $david]), ['reminders' => ['abc' => 'forget']])
            ->assertSessionHasErrors('reminders.abc');
    }

    #[Test]
    public function it_changes_the_date_of_death(): void
    {
        $user = User::factory()->create(['timezone' => 'UTC']);
        $david = $this->davidOf($user, deceased: true);

        $this->actingAs($user)
            ->put(route('contacts.deceased.update', ['vault' => $david->vault, 'contact' => $david]), ['month' => '3', 'year' => '2024'])
            ->assertRedirect(route('contacts.show', ['vault' => $david->vault, 'contact' => $david]))
            ->assertSessionHas('status', 'The date of death of David Wallace is saved.');

        $this->assertSame('2024-03-01', $david->refresh()->deceased_on->toDateString());
    }

    #[Test]
    public function it_removes_the_deceased_status(): void
    {
        $user = User::factory()->create();
        $david = $this->davidOf($user, deceased: true);

        $this->actingAs($user)
            ->delete(route('contacts.deceased.destroy', ['vault' => $david->vault, 'contact' => $david]))
            ->assertRedirect(route('contacts.show', ['vault' => $david->vault, 'contact' => $david]))
            ->assertSessionHas('status', 'David Wallace is no longer marked as deceased.');

        $this->assertFalse($david->refresh()->is_deceased);
    }

    #[Test]
    public function it_answers_not_found_through_another_vault(): void
    {
        $user = User::factory()->create();
        $david = $this->davidOf($user);
        $otherVault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)
            ->post(route('contacts.deceased.create', ['vault' => $otherVault, 'contact' => $david]))
            ->assertNotFound();

        $this->actingAs($user)
            ->put(route('contacts.deceased.update', ['vault' => $otherVault, 'contact' => $david]))
            ->assertNotFound();

        $this->actingAs($user)
            ->delete(route('contacts.deceased.destroy', ['vault' => $otherVault, 'contact' => $david]))
            ->assertNotFound();
    }

    private function davidOf(User $user, bool $deceased = false): Contact
    {
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'structure_version_id' => StructureVersion::factory()->published()->create(['account_id' => $user->account_id]),
            'first_name' => 'David',
            'last_name' => 'Wallace',
            'is_deceased' => $deceased,
        ]);
    }
}
