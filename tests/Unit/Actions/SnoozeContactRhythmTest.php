<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\SnoozeContactRhythm;
use App\Enums\UserActionEnum;
use App\Exceptions\RhythmIsNotValid;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SnoozeContactRhythmTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_snoozes_without_touching_last_in_touch_or_the_rhythm(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2027-01-20 10:00:00');

        $user = User::factory()->create(['timezone' => 'UTC']);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $lorraine = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Lorraine', 'last_name' => 'Giacco', 'last_interaction_at' => '2026-12-06 00:00:00']);
        ContactRhythm::factory()->create(['contact_id' => $lorraine->id, 'started_on' => '2026-12-07']);

        $rhythm = new SnoozeContactRhythm(user: $user, contact: $lorraine, until: '2027-01-27')->execute();

        $this->assertDatabaseHas('contact_rhythms', [
            'id' => $rhythm->id,
            'interval_count' => 1,
            'interval_unit' => 'month',
        ]);
        $this->assertSame('2026-12-07', $rhythm->refresh()->started_on->toDateString());
        $this->assertSame('2027-01-27', $rhythm->snoozed_until?->toDateString());
        $this->assertSame('2026-12-06', $lorraine->refresh()->last_interaction_at?->toDateString());

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ContactRhythmSnooze
                && $job->parameters === ['name' => 'Lorraine Giacco', 'date' => '2027-01-27'],
        );
    }

    /** @return array<string, array{string}> */
    public static function refusedDays(): array
    {
        return [
            'today' => ['2027-01-20'],
            'yesterday' => ['2027-01-19'],
            'not a day' => ['2027-02-30'],
            'not a date' => ['next monday'],
        ];
    }

    #[Test]
    #[DataProvider('refusedDays')]
    public function it_refuses_a_day_that_is_not_after_today(string $until): void
    {
        CarbonImmutable::setTestNow('2027-01-20 10:00:00');

        $user = User::factory()->create(['timezone' => 'UTC']);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $lorraine = Contact::factory()->create(['vault_id' => $vault->id]);
        ContactRhythm::factory()->create(['contact_id' => $lorraine->id]);

        $this->expectException(RhythmIsNotValid::class);

        new SnoozeContactRhythm(user: $user, contact: $lorraine, until: $until)->execute();
    }

    #[Test]
    public function it_refuses_a_contact_without_a_rhythm(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $lorraine = Contact::factory()->create(['vault_id' => $vault->id]);

        $this->expectException(ModelNotFoundException::class);

        new SnoozeContactRhythm(user: $user, contact: $lorraine, until: '2099-01-01')->execute();
    }

    #[Test]
    public function it_refuses_an_archived_contact_whose_rhythm_is_kept(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $lorraine = Contact::factory()->create(['vault_id' => $vault->id, 'is_archived' => true]);
        ContactRhythm::factory()->create(['contact_id' => $lorraine->id]);

        $this->expectException(AuthorizationException::class);

        new SnoozeContactRhythm(user: $user, contact: $lorraine, until: '2099-01-01')->execute();
    }

    #[Test]
    public function it_refuses_a_contact_of_another_account(): void
    {
        $user = User::factory()->create();
        $karen = Contact::factory()->create();
        ContactRhythm::factory()->create(['contact_id' => $karen->id]);

        $this->expectException(ModelNotFoundException::class);

        new SnoozeContactRhythm(user: $user, contact: $karen, until: '2099-01-01')->execute();
    }
}
