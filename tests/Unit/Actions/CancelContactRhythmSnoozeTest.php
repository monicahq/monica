<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CancelContactRhythmSnooze;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CancelContactRhythmSnoozeTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_brings_the_suggestion_back(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $angela = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Angela', 'last_name' => 'Martin']);
        $rhythm = ContactRhythm::factory()->snoozedUntil('2099-01-01')->create(['contact_id' => $angela->id]);

        new CancelContactRhythmSnooze(user: $user, contact: $angela)->execute();

        $this->assertDatabaseHas('contact_rhythms', ['id' => $rhythm->id, 'snoozed_until' => null]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ContactRhythmSnoozeCancellation
                && $job->parameters === ['name' => 'Angela Martin'],
        );
    }

    #[Test]
    public function it_refuses_a_partial_contact_whose_rhythm_is_kept(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $lorraine = Contact::factory()->create(['vault_id' => $vault->id, 'is_partial' => true]);
        ContactRhythm::factory()->snoozedUntil('2099-01-01')->create(['contact_id' => $lorraine->id]);

        $this->expectException(AuthorizationException::class);

        new CancelContactRhythmSnooze(user: $user, contact: $lorraine)->execute();
    }

    #[Test]
    public function it_refuses_a_contact_of_another_account(): void
    {
        $user = User::factory()->create();
        $karen = Contact::factory()->create();
        ContactRhythm::factory()->snoozedUntil('2099-01-01')->create(['contact_id' => $karen->id]);

        $this->expectException(ModelNotFoundException::class);

        new CancelContactRhythmSnooze(user: $user, contact: $karen)->execute();
    }
}
