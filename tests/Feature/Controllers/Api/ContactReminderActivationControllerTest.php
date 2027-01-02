<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Enums\ReminderInactiveReasonEnum;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactReminderActivationControllerTest extends TestCase
{
    use RefreshDatabase;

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
        $this->david = Contact::factory()->create(['account_id' => $this->user->account_id, 'vault_id' => $this->vault->id, 'is_deceased' => true]);
    }

    #[Test]
    public function it_reactivates_a_reminder_the_death_suspended(): void
    {
        $reminder = Reminder::factory()->manual($this->david, '2027-01-09')->inactive(ReminderInactiveReasonEnum::ContactDeceased)->create();

        Sanctum::actingAs($this->user);

        $this->json('PUT', $this->url($reminder))
            ->assertOk()
            ->assertJsonPath('data.id', $reminder->uuid)
            ->assertJsonPath('data.attributes.is_active', true);
    }

    #[Test]
    public function it_refuses_a_reminder_stopped_for_another_reason(): void
    {
        $reminder = Reminder::factory()->manual($this->david, '2027-01-09')->inactive(ReminderInactiveReasonEnum::RecordArchived)->create();

        Sanctum::actingAs($this->user);

        $this->json('PUT', $this->url($reminder))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('reminder');
    }

    #[Test]
    public function it_answers_not_found_for_a_reminder_about_somebody_else(): void
    {
        $jan = Contact::factory()->create(['account_id' => $this->user->account_id, 'vault_id' => $this->vault->id]);
        $reminder = Reminder::factory()->manual($jan, '2027-01-09')->inactive(ReminderInactiveReasonEnum::ContactDeceased)->create();

        Sanctum::actingAs($this->user);

        $this->json('PUT', $this->url($reminder))->assertNotFound();
    }

    #[Test]
    public function it_does_not_find_a_reminder_reading_a_sensitive_field(): void
    {
        $field = Field::factory()->recurringDate()->sensitive()->create(['account_id' => $this->user->account_id]);
        $value = FieldValue::factory()->recurringDate('2010-04-17')->create(['valuable_id' => $this->david->id, 'field_id' => $field->id]);
        $reminder = Reminder::factory()->inactive(ReminderInactiveReasonEnum::ContactDeceased)->create(['field_value_id' => $value->id]);

        Sanctum::actingAs($this->user);

        $this->json('PUT', $this->url($reminder))->assertNotFound();
        $this->assertFalse($reminder->refresh()->is_active);
    }

    private function url(Reminder $reminder): string
    {
        return "/api/v1/vaults/{$this->vault->uuid}/contacts/{$this->david->uuid}/reminders/{$reminder->uuid}/activation";
    }
}
