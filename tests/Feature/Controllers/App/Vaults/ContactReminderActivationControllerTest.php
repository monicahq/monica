<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Enums\ReminderInactiveReasonEnum;
use App\Models\Contact;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactReminderActivationControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Contact $david;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2026-12-11 12:00:00', 'UTC'));
        Queue::fake();

        $this->user = User::factory()->create(['timezone' => 'UTC']);
        $vault = Vault::factory()->create(['account_id' => $this->user->account_id]);
        $this->david = Contact::factory()->create(['account_id' => $this->user->account_id, 'vault_id' => $vault->id, 'is_deceased' => true]);
    }

    #[Test]
    public function it_reactivates_a_reminder_the_death_suspended(): void
    {
        $reminder = Reminder::factory()->manual($this->david, '2027-01-09')->inactive(ReminderInactiveReasonEnum::ContactDeceased)->create(['name' => 'Ask about Suck It']);

        $this->actingAs($this->user)
            ->from(route('contacts.reminders.index', ['vault' => $this->david->vault, 'contact' => $this->david]))
            ->put(route('contacts.reminders.activation.update', ['vault' => $this->david->vault, 'contact' => $this->david, 'reminder' => $reminder]))
            ->assertRedirect(route('contacts.reminders.index', ['vault' => $this->david->vault, 'contact' => $this->david]))
            ->assertSessionHas('status', '“Ask about Suck It” is active again.');

        $this->assertTrue($reminder->fresh()->is_active);
    }

    #[Test]
    public function it_refuses_a_reminder_stopped_for_another_reason(): void
    {
        $reminder = Reminder::factory()->manual($this->david, '2027-01-09')->inactive(ReminderInactiveReasonEnum::RecordArchived)->create();

        $this->actingAs($this->user)
            ->put(route('contacts.reminders.activation.update', ['vault' => $this->david->vault, 'contact' => $this->david, 'reminder' => $reminder]))
            ->assertSessionHasErrors('reminder');

        $this->assertFalse($reminder->fresh()->is_active);
    }

    #[Test]
    public function it_answers_not_found_for_a_reminder_about_somebody_else(): void
    {
        $jan = Contact::factory()->create(['account_id' => $this->user->account_id, 'vault_id' => $this->david->vault_id]);
        $reminder = Reminder::factory()->manual($jan, '2027-01-09')->inactive(ReminderInactiveReasonEnum::ContactDeceased)->create();

        $this->actingAs($this->user)
            ->put(route('contacts.reminders.activation.update', ['vault' => $this->david->vault, 'contact' => $this->david, 'reminder' => $reminder]))
            ->assertNotFound();
    }
}
