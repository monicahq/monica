<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateContactRhythm;
use App\Enums\RhythmFrequencyEnum;
use App\Enums\RhythmUnitEnum;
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
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CreateContactRhythmTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_turns_keep_in_touch_on_from_today(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2026-12-07 23:30:00');

        $user = User::factory()->create(['timezone' => 'Asia/Tokyo']);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Jim', 'last_name' => 'Halpert']);

        $rhythm = new CreateContactRhythm(user: $user, contact: $jim, frequency: RhythmFrequencyEnum::Quarterly)->execute();

        $this->assertInstanceOf(ContactRhythm::class, $rhythm);
        $this->assertDatabaseHas('contact_rhythms', [
            'contact_id' => $jim->id,
            'interval_count' => 3,
            'interval_unit' => 'month',
            'snoozed_until' => null,
        ]);
        $this->assertSame('2026-12-08', $rhythm->started_on->toDateString());

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ContactRhythmCreation
                && $job->vault->id === $vault->id
                && $job->isAbout($jim)
                && $job->parameters === ['name' => 'Jim Halpert', 'frequency' => 'Every three months'],
        );

        $this->assertDatabaseHas('getting_started_completions', ['user_id' => $user->id, 'step' => 'first_keep_in_touch']);
    }

    #[Test]
    public function it_stores_a_number_of_days_of_its_own(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['vault_id' => $vault->id]);

        $rhythm = new CreateContactRhythm(user: $user, contact: $jim, frequency: RhythmFrequencyEnum::Days, days: 45)->execute();

        $this->assertSame(45, $rhythm->interval_count);
        $this->assertSame(RhythmUnitEnum::Day, $rhythm->interval_unit);
    }

    #[Test]
    public function it_refuses_a_number_of_days_out_of_range(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['vault_id' => $vault->id]);

        $this->expectException(RhythmIsNotValid::class);

        new CreateContactRhythm(user: $user, contact: $jim, frequency: RhythmFrequencyEnum::Days, days: 0)->execute();
    }

    #[Test]
    public function it_refuses_a_second_rhythm_for_the_same_contact(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['vault_id' => $vault->id]);
        ContactRhythm::factory()->create(['contact_id' => $jim->id]);

        $this->expectException(RhythmIsNotValid::class);

        new CreateContactRhythm(user: $user, contact: $jim, frequency: RhythmFrequencyEnum::Weekly)->execute();
    }

    #[Test]
    public function it_refuses_a_rhythm_another_request_has_just_created(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['vault_id' => $vault->id]);
        DB::listen(function (QueryExecuted $query) use ($jim): void {
            if (str_starts_with($query->sql, 'select') && str_contains($query->sql, 'contact_rhythms')) {
                DB::table('contact_rhythms')->insertOrIgnore([
                    'contact_id' => $jim->id,
                    'interval_count' => 9,
                    'interval_unit' => 'month',
                    'started_on' => '2026-12-31',
                ]);
            }
        });

        try {
            new CreateContactRhythm(user: $user, contact: $jim, frequency: RhythmFrequencyEnum::Weekly)->execute();
            $this->fail('A second rhythm was accepted.');
        } catch (RhythmIsNotValid) {
            $this->assertSame(9, $jim->rhythm()->sole()->interval_count);
        }

        Queue::assertNothingPushed();
    }

    #[Test]
    public function it_refuses_the_contact_representing_the_user(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $michael = Contact::factory()->create(['vault_id' => $vault->id, 'is_me' => true]);

        $this->expectException(AuthorizationException::class);

        new CreateContactRhythm(user: $user, contact: $michael, frequency: RhythmFrequencyEnum::Weekly)->execute();
    }

    #[Test]
    public function it_refuses_a_contact_of_another_account(): void
    {
        $user = User::factory()->create();
        $karen = Contact::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new CreateContactRhythm(user: $user, contact: $karen, frequency: RhythmFrequencyEnum::Weekly)->execute();
    }
}
