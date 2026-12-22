<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\DatePrecisionEnum;
use App\Enums\DefaultFieldEnum;
use App\Enums\ReminderInactiveReasonEnum;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\LifeEventType;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\ContactDeceasedBlock;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactDeceasedBlockTest extends TestCase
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
    public function it_writes_the_badge_with_the_years_and_the_age_at_death(): void
    {
        $this->birthday('1958-06-12');
        $this->die('2024-03-04', DatePrecisionEnum::Day);

        $this->assertSame('Deceased · 1958–2024 · Aged 65', $this->block()->badge());
    }

    #[Test]
    public function it_writes_the_date_when_the_years_of_life_are_not_both_known(): void
    {
        $this->die('2024-03-01', DatePrecisionEnum::Month);

        $this->assertSame('Deceased · Died March 2024', $this->block()->badge());
        $this->assertSame('March 2024', $this->block()->diedLine());
    }

    #[Test]
    public function it_writes_only_deceased_when_the_date_is_unknown(): void
    {
        $this->birthday('1958-06-12');
        $this->david->update(['is_deceased' => true]);

        $this->assertSame('Deceased', $this->block()->badge());
        $this->assertSame('Date unknown', $this->block()->diedLine());
    }

    #[Test]
    public function it_writes_no_badge_for_a_living_contact(): void
    {
        $this->assertNull($this->block()->badge());
        $this->assertNull($this->block()->refusal());
    }

    #[Test]
    public function it_gives_the_reason_the_contact_representing_the_user_cannot_be_marked(): void
    {
        $this->david->update(['is_me' => true]);

        $this->assertSame('This is the contact that represents you.', $this->block()->refusal());
    }

    #[Test]
    public function it_suspends_the_birthday_by_default_and_keeps_the_rest(): void
    {
        $birthday = Reminder::factory()->create(['field_value_id' => $this->birthday('1958-06-12')->id, 'name' => 'Birthday — David Wallace']);
        $call = Reminder::factory()->manual($this->david, '2027-01-09')->create(['name' => 'Ask about Suck It']);
        Reminder::factory()->manual($this->david, '2027-01-09')->inactive()->create();

        $rows = $this->block()->reminders();

        $this->assertSame([$birthday->uuid, $call->uuid], array_column($rows, 'uuid'));
        $this->assertSame([true, false], array_column($rows, 'suspendsByDefault'));
        $this->assertSame(['Birthday', 'Manual'], array_column($rows, 'kind'));
        $this->assertSame('Every year', $rows[0]['detail']);
    }

    #[Test]
    public function it_offers_back_only_the_reminders_the_death_suspended(): void
    {
        $byDeath = Reminder::factory()->manual($this->david, '2027-01-09')->inactive(ReminderInactiveReasonEnum::ContactDeceased)->create();
        Reminder::factory()->manual($this->david, '2027-01-09')->inactive(ReminderInactiveReasonEnum::ValueCleared)->create();
        $remembrance = Reminder::factory()->manual($this->david, '2027-03-04')->inactive(ReminderInactiveReasonEnum::ContactDeceased)->create();
        $this->david->update(['is_deceased' => true, 'remembrance_reminder_id' => $remembrance->id]);

        $this->assertSame([$byDeath->uuid], array_column($this->block()->restorable(), 'uuid'));
        $this->assertFalse($this->block()->hasActiveRemembrance());
    }

    #[Test]
    public function it_lists_the_active_life_event_types_of_the_account(): void
    {
        LifeEventType::factory()->create(['account_id' => $this->user->account_id, 'name' => 'Death', 'position' => 1]);
        LifeEventType::factory()->inactive()->create(['account_id' => $this->user->account_id, 'name' => 'Hidden']);
        LifeEventType::factory()->create(['name' => 'Elsewhere']);

        $this->assertSame(['Death'], array_column($this->block()->lifeEventTypes(), 'name'));
    }

    private function block(): ContactDeceasedBlock
    {
        return new ContactDeceasedBlock(user: $this->user, vault: $this->vault, contact: $this->david->fresh());
    }

    private function die(string $on, DatePrecisionEnum $precision): void
    {
        $this->david->update(['is_deceased' => true, 'deceased_on' => $on, 'deceased_date_precision' => $precision]);
    }

    private function birthday(string $date): FieldValue
    {
        $field = Field::factory()->recurringDate()->create(['account_id' => $this->user->account_id, 'key' => DefaultFieldEnum::Birthday->value]);

        return FieldValue::factory()->create([
            'valuable_id' => $this->david->id,
            'field_id' => $field->id,
            'value_string' => null,
            'value_date' => $date,
        ]);
    }
}
