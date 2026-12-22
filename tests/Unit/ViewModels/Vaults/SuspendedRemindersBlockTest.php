<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\ReminderInactiveReasonEnum;
use App\Models\Contact;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\SuspendedRemindersBlock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SuspendedRemindersBlockTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_stopped_reminders_with_their_reason_and_offers_back_only_those_the_death_suspended(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $david = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'David', 'last_name' => 'Wallace']);
        Reminder::factory()->manual($david, '2027-01-09')->create(['name' => 'Still active']);
        $byDeath = Reminder::factory()->manual($david, '2027-01-09')->inactive(ReminderInactiveReasonEnum::ContactDeceased)->create(['name' => 'Ask about Suck It', 'cadence' => 'yearly', 'frequency_interval' => 1]);
        Reminder::factory()->manual($david, '2027-01-09')->inactive(ReminderInactiveReasonEnum::RecordArchived)->create(['name' => 'Archived one']);

        $rows = new SuspendedRemindersBlock(vault: $vault, contact: $david)->rows();

        $this->assertSame(['Ask about Suck It', 'Archived one'], array_column($rows, 'title'));
        $this->assertSame('Every year', $rows[0]['detail']);
        $this->assertSame('Suspended when David Wallace was marked as deceased.', $rows[0]['reason']);
        $this->assertSame(route('contacts.reminders.activation.update', ['vault' => $vault, 'contact' => $david, 'reminder' => $byDeath]), $rows[0]['reactivateUrl']);
        $this->assertSame('Stopped while the record is archived.', $rows[1]['reason']);
        $this->assertNull($rows[1]['reactivateUrl']);
    }
}
