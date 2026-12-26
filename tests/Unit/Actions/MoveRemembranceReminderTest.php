<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\MoveRemembranceReminder;
use App\Enums\ReminderCadenceEnum;
use App\Enums\ReminderInactiveReasonEnum;
use App\Helpers\DeathDate;
use App\Helpers\ReminderSchedule;
use App\Models\Contact;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MoveRemembranceReminderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        CarbonImmutable::setTestNow('2026-12-11 08:00:00');
        Queue::fake();
    }

    #[Test]
    public function it_starts_again_a_suspended_reminder_on_the_new_anniversary(): void
    {
        $user = User::factory()->create(['timezone' => 'UTC']);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $david = Contact::factory()->deceased('2024-03-04')->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $reminder = Reminder::factory()->manual($david, '2027-03-04')->inactive(ReminderInactiveReasonEnum::ContactDeceased)->create(['timezone' => 'UTC']);
        $david->update(['remembrance_reminder_id' => $reminder->id]);

        $moved = new MoveRemembranceReminder(user: $user, contact: $david->fresh(), date: new DeathDate(day: 12, month: 12, year: 2024), reactivate: true)->execute();

        $this->assertTrue($moved->is_active);
        $this->assertSame('2026-12-12', $moved->starts_on->toDateString());
    }

    #[Test]
    public function it_does_nothing_for_a_contact_without_one(): void
    {
        $user = User::factory()->create();
        $david = Contact::factory()->deceased()->create(['account_id' => $user->account_id, 'vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);

        $this->assertNull(new MoveRemembranceReminder(user: $user, contact: $david, date: new DeathDate(day: 4, month: 3, year: 2024))->execute());
    }

    #[Test]
    public function it_puts_the_29th_of_february_on_the_28th_in_another_year(): void
    {
        $anchor = MoveRemembranceReminder::anniversaryAnchor(month: 2, day: 29, timezone: 'UTC');
        $contact = Contact::factory()->create();
        $rule = Reminder::factory()->manual($contact, $anchor->toDateString())->make([
            'cadence' => ReminderCadenceEnum::Yearly,
            'timezone' => 'UTC',
        ]);

        $this->assertSame('2027-02-28', ReminderSchedule::nextDate($rule, CarbonImmutable::parse('2027-01-01', 'UTC'))->toDateString());
        $this->assertSame('2028-02-29', ReminderSchedule::nextDate($rule, CarbonImmutable::parse('2028-01-01', 'UTC'))->toDateString());
    }

    #[Test]
    public function it_refuses_a_contact_of_another_account(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new MoveRemembranceReminder(user: User::factory()->create(), contact: Contact::factory()->create(), date: new DeathDate(day: null, month: null, year: null))->execute();
    }
}
