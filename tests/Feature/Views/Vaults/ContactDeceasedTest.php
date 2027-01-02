<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Vaults;

use App\Enums\DatePrecisionEnum;
use App\Enums\ReminderInactiveReasonEnum;
use App\Models\Contact;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactDeceasedTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Vault $vault;

    private Contact $david;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2026-12-11 12:00:00', 'UTC'));

        $this->user = User::factory()->create(['timezone' => 'UTC']);
        $this->vault = Vault::factory()->create(['account_id' => $this->user->account_id]);
        $this->david = Contact::factory()->create([
            'account_id' => $this->user->account_id,
            'vault_id' => $this->vault->id,
            'first_name' => 'David',
            'last_name' => 'Wallace',
        ]);
    }

    #[Test]
    public function it_offers_to_mark_a_living_contact_as_deceased_with_a_choice_per_reminder(): void
    {
        $call = Reminder::factory()->manual($this->david, '2027-01-09')->create(['name' => 'Ask about Suck It']);

        $this->page()
            ->assertSee('Mark David Wallace as deceased')
            ->assertSee(route('contacts.deceased.create', ['vault' => $this->vault, 'contact' => $this->david]))
            ->assertSee('x-data="deceasedDialog(', false)
            ->assertSee('Ask about Suck It')
            ->assertSee('name="reminders['.$call->uuid.']"', false)
            ->assertSee('name="remembrance"', false)
            ->assertDontSee('Remove deceased status');
    }

    #[Test]
    public function it_refuses_to_mark_the_contact_representing_the_user(): void
    {
        $this->david->update(['is_me' => true]);

        $this->page()
            ->assertSee('aria-describedby="contact-deceased-refusal"', false)
            ->assertSee('This is the contact that represents you.')
            ->assertDontSee(route('contacts.deceased.create', ['vault' => $this->vault, 'contact' => $this->david]));
    }

    #[Test]
    public function it_shows_a_deceased_contact_with_the_ways_to_edit_and_remove_the_status(): void
    {
        $this->david->update(['is_deceased' => true, 'deceased_on' => '2024-03-01', 'deceased_date_precision' => DatePrecisionEnum::Month]);

        $this->page()
            ->assertSee('Deceased · Died March 2024')
            ->assertSee('Edit death information')
            ->assertSee(route('contacts.deceased.update', ['vault' => $this->vault, 'contact' => $this->david]))
            ->assertSee('Remove deceased status')
            ->assertSee(route('contacts.deceased.destroy', ['vault' => $this->vault, 'contact' => $this->david]))
            ->assertDontSee('Mark David Wallace as deceased');
    }

    #[Test]
    public function it_lists_a_reminder_the_death_suspended_with_the_way_to_reactivate_it(): void
    {
        $reminder = Reminder::factory()->manual($this->david, '2027-01-09')->inactive(ReminderInactiveReasonEnum::ContactDeceased)->create(['name' => 'Ask about Suck It']);
        $this->david->update(['is_deceased' => true]);
        $action = route('contacts.reminders.activation.update', ['vault' => $this->vault, 'contact' => $this->david, 'reminder' => $reminder]);

        $this->page()
            ->assertSee('Suspended when David Wallace was marked as deceased.')
            ->assertSee($action);

        $this->actingAs($this->user)
            ->get(route('contacts.reminders.index', ['vault' => $this->vault, 'contact' => $this->david]))
            ->assertOk()
            ->assertSee('aria-labelledby="reminders-suspended"', false)
            ->assertSee('Reactivate “Ask about Suck It”')
            ->assertSee($action);
    }

    private function page(): TestResponse
    {
        return $this->actingAs($this->user)
            ->get(route('contacts.show', ['vault' => $this->vault, 'contact' => $this->david]))
            ->assertStatus(200);
    }
}
