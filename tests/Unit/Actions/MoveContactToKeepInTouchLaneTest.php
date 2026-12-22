<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\MoveContactToKeepInTouchLane;
use App\Enums\KeepInTouchLaneEnum;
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
use Override;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MoveContactToKeepInTouchLaneTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Contact $pam;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        $this->user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $this->user->account_id]);
        $this->pam = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Pam', 'last_name' => 'Beesly']);
    }

    #[Test]
    public function it_gives_a_rhythm_to_somebody_not_decided_yet(): void
    {
        $rhythm = new MoveContactToKeepInTouchLane(user: $this->user, contact: $this->pam, lane: KeepInTouchLaneEnum::Monthly)->execute();

        $this->assertInstanceOf(ContactRhythm::class, $rhythm);
        $this->assertDatabaseHas('contact_rhythms', ['contact_id' => $this->pam->id, 'interval_count' => 1, 'interval_unit' => 'month']);
        Queue::assertPushedOn(queue: 'low', job: LogUserAction::class, callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ContactRhythmCreation);
    }

    #[Test]
    public function it_changes_the_rhythm_and_ends_the_snooze(): void
    {
        ContactRhythm::factory()->snoozedUntil('2026-12-20')->create(['contact_id' => $this->pam->id, 'interval_count' => 1, 'interval_unit' => 'week', 'started_on' => '2026-11-01']);

        new MoveContactToKeepInTouchLane(user: $this->user, contact: $this->pam, lane: KeepInTouchLaneEnum::Quarterly)->execute();

        $rhythm = $this->pam->rhythm()->firstOrFail();
        $this->assertSame([3, 'month', '2026-11-01', null], [$rhythm->interval_count, $rhythm->interval_unit->value, $rhythm->started_on->toDateString(), $rhythm->snoozed_until]);
        Queue::assertPushedOn(queue: 'low', job: LogUserAction::class, callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ContactRhythmUpdate);
    }

    #[Test]
    public function it_removes_the_rhythm_of_somebody_moved_to_not_decided_yet(): void
    {
        ContactRhythm::factory()->create(['contact_id' => $this->pam->id]);

        $rhythm = new MoveContactToKeepInTouchLane(user: $this->user, contact: $this->pam, lane: KeepInTouchLaneEnum::Undecided)->execute();

        $this->assertNull($rhythm);
        $this->assertDatabaseMissing('contact_rhythms', ['contact_id' => $this->pam->id]);
        Queue::assertPushedOn(queue: 'low', job: LogUserAction::class, callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::ContactRhythmDeletion);
    }

    #[Test]
    public function it_changes_nothing_for_a_move_to_the_lane_somebody_is_in(): void
    {
        ContactRhythm::factory()->snoozedUntil('2026-12-20')->create(['contact_id' => $this->pam->id, 'interval_count' => 1, 'interval_unit' => 'week']);

        new MoveContactToKeepInTouchLane(user: $this->user, contact: $this->pam, lane: KeepInTouchLaneEnum::Weekly)->execute();

        $this->assertSame('2026-12-20', $this->pam->rhythm()->firstOrFail()->snoozed_until?->toDateString());
        Queue::assertNothingPushed();
    }

    #[Test]
    public function it_refuses_another_rhythm_which_is_chosen_on_the_contact_page(): void
    {
        $this->expectException(RhythmIsNotValid::class);

        new MoveContactToKeepInTouchLane(user: $this->user, contact: $this->pam, lane: KeepInTouchLaneEnum::Days)->execute();
    }

    #[Test]
    public function it_refuses_a_contact_of_another_account(): void
    {
        $karen = Contact::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new MoveContactToKeepInTouchLane(user: $this->user, contact: $karen, lane: KeepInTouchLaneEnum::Weekly)->execute();
    }
}
