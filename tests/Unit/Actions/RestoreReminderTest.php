<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\RestoreReminder;
use App\Enums\UserActionEnum;
use App\Exceptions\CannotRestoreFromTheTrash;
use App\Jobs\LogUserAction;
use App\Models\Group;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RestoreReminderTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_brings_it_back_from_the_trash(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $group = Group::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $reminder = Reminder::factory()->manual($group, '2027-12-01')->create(['deleted_at' => now()]);

        new RestoreReminder(user: $user, vault: $vault, reminder: $reminder)->execute();

        $this->assertNotSoftDeleted($reminder);

        Queue::assertPushedOn('low', LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::ReminderRestoration);
    }

    #[Test]
    public function it_refuses_a_record_of_another_vault(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $group = Group::factory()->create(['account_id' => $user->account_id]);
        $reminder = Reminder::factory()->manual($group, '2027-12-01')->create(['deleted_at' => now()]);

        $this->expectException(ModelNotFoundException::class);

        new RestoreReminder(user: $user, vault: $vault, reminder: $reminder)->execute();
    }

    #[Test]
    public function it_refuses_a_reminder_on_a_date_that_was_given_another_one(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $reminder = Reminder::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'deleted_at' => now()]);
        Reminder::factory()->create(['field_value_id' => $reminder->field_value_id, 'account_id' => $user->account_id, 'vault_id' => $vault->id]);

        try {
            new RestoreReminder(user: $user, vault: $vault, reminder: $reminder)->execute();
            $this->fail('A second reminder was restored on the same date.');
        } catch (CannotRestoreFromTheTrash $e) {
            $this->assertSame('There is already a reminder on this date.', $e->getMessage());
        }

        $this->assertSoftDeleted($reminder);
    }
}
