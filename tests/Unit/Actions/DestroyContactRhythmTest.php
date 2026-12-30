<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DestroyContactRhythm;
use App\Enums\UserActionEnum;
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

final class DestroyContactRhythmTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_turns_keep_in_touch_off_and_leaves_last_in_touch_alone(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $dwight = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Dwight', 'last_name' => 'Schrute', 'last_interaction_at' => '2026-10-01 00:00:00']);
        $rhythm = ContactRhythm::factory()->create(['contact_id' => $dwight->id]);

        new DestroyContactRhythm(user: $user, contact: $dwight)->execute();

        $this->assertModelMissing($rhythm);
        $this->assertSame('2026-10-01', $dwight->refresh()->last_interaction_at?->toDateString());

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ContactRhythmDeletion
                && $job->parameters === ['name' => 'Dwight Schrute'],
        );
    }

    #[Test]
    public function it_refuses_a_contact_of_another_account(): void
    {
        $user = User::factory()->create();
        $karen = Contact::factory()->create();
        ContactRhythm::factory()->create(['contact_id' => $karen->id]);

        $this->expectException(ModelNotFoundException::class);

        new DestroyContactRhythm(user: $user, contact: $karen)->execute();
    }
}
