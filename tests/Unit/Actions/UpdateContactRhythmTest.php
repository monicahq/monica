<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdateContactRhythm;
use App\Enums\RhythmFrequencyEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\RhythmIsNotValid;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateContactRhythmTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_changes_the_rhythm_and_keeps_the_start_and_the_snooze(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $pam = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Pam', 'last_name' => 'Beesly']);
        ContactRhythm::factory()->snoozedUntil('2026-12-20')->create(['contact_id' => $pam->id, 'started_on' => '2026-11-01']);

        $rhythm = new UpdateContactRhythm(user: $user, contact: $pam, frequency: RhythmFrequencyEnum::Days, days: 10)->execute();

        $this->assertDatabaseHas('contact_rhythms', ['id' => $rhythm->id, 'interval_count' => 10, 'interval_unit' => 'day']);
        $this->assertSame('2026-11-01', $rhythm->started_on->toDateString());
        $this->assertSame('2026-12-20', $rhythm->snoozed_until?->toDateString());

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ContactRhythmUpdate
                && $job->parameters === ['name' => 'Pam Beesly', 'frequency' => 'Every 10 days'],
        );
    }

    #[Test]
    public function it_refuses_a_contact_without_a_rhythm(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $pam = Contact::factory()->create(['vault_id' => $vault->id]);

        $this->expectException(ModelNotFoundException::class);

        new UpdateContactRhythm(user: $user, contact: $pam, frequency: RhythmFrequencyEnum::Weekly)->execute();
    }

    #[Test]
    public function it_refuses_a_number_of_days_out_of_range(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $pam = Contact::factory()->create(['vault_id' => $vault->id]);
        ContactRhythm::factory()->create(['contact_id' => $pam->id]);

        $this->expectException(RhythmIsNotValid::class);

        new UpdateContactRhythm(user: $user, contact: $pam, frequency: RhythmFrequencyEnum::Days, days: 3651)->execute();
    }

    #[Test]
    public function it_refuses_a_contact_of_another_account(): void
    {
        $user = User::factory()->create();
        $karen = Contact::factory()->create();
        ContactRhythm::factory()->create(['contact_id' => $karen->id]);

        $this->expectException(ModelNotFoundException::class);

        new UpdateContactRhythm(user: $user, contact: $karen, frequency: RhythmFrequencyEnum::Weekly)->execute();
    }
}
