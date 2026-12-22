<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\RestoreContactKeepInTouch;
use App\Helpers\KeepInTouchSnapshot;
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

final class RestoreContactKeepInTouchTest extends TestCase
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
        $this->pam = Contact::factory()->create(['vault_id' => $vault->id]);
    }

    #[Test]
    public function it_puts_back_a_removed_rhythm_with_its_start_and_its_snooze(): void
    {
        ContactRhythm::factory()->everyDays(10)->snoozedUntil('2026-12-20')->create(['contact_id' => $this->pam->id, 'started_on' => '2026-11-01']);
        $snapshot = KeepInTouchSnapshot::of($this->pam->refresh());
        $this->pam->rhythm()->delete();

        new RestoreContactKeepInTouch(user: $this->user, contact: $this->pam->refresh(), snapshot: $snapshot)->execute();

        $rhythm = $this->pam->rhythm()->firstOrFail();
        $this->assertSame([10, 'day', '2026-11-01', '2026-12-20'], [$rhythm->interval_count, $rhythm->interval_unit->value, $rhythm->started_on->toDateString(), $rhythm->snoozed_until?->toDateString()]);
    }

    #[Test]
    public function it_puts_back_a_changed_rhythm(): void
    {
        ContactRhythm::factory()->create(['contact_id' => $this->pam->id, 'interval_count' => 1, 'interval_unit' => 'week', 'started_on' => '2026-11-01']);
        $snapshot = KeepInTouchSnapshot::of($this->pam->refresh());
        $this->pam->rhythm()->update(['interval_count' => 1, 'interval_unit' => 'year']);

        new RestoreContactKeepInTouch(user: $this->user, contact: $this->pam->refresh(), snapshot: $snapshot)->execute();

        $rhythm = $this->pam->rhythm()->firstOrFail();
        $this->assertSame([1, 'week', '2026-11-01'], [$rhythm->interval_count, $rhythm->interval_unit->value, $rhythm->started_on->toDateString()]);
    }

    #[Test]
    public function it_removes_the_rhythm_somebody_did_not_have(): void
    {
        $snapshot = KeepInTouchSnapshot::of($this->pam);
        ContactRhythm::factory()->create(['contact_id' => $this->pam->id]);

        $rhythm = new RestoreContactKeepInTouch(user: $this->user, contact: $this->pam->refresh(), snapshot: $snapshot)->execute();

        $this->assertNull($rhythm);
        $this->assertDatabaseMissing('contact_rhythms', ['contact_id' => $this->pam->id]);
    }

    #[Test]
    public function it_refuses_a_snapshot_of_another_contact(): void
    {
        $jim = Contact::factory()->create(['vault_id' => $this->pam->vault_id]);

        $this->expectException(ModelNotFoundException::class);

        new RestoreContactKeepInTouch(user: $this->user, contact: $this->pam, snapshot: KeepInTouchSnapshot::of($jim))->execute();
    }

    #[Test]
    public function it_refuses_a_contact_of_another_account(): void
    {
        $karen = Contact::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new RestoreContactKeepInTouch(user: $this->user, contact: $karen, snapshot: KeepInTouchSnapshot::of($karen))->execute();
    }
}
