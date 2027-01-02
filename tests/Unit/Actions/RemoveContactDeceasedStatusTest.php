<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\MarkContactAsDeceased;
use App\Actions\RemoveContactDeceasedStatus;
use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\ContactDeathIsNotValid;
use App\Helpers\DeathDate;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\LifeEvent;
use App\Models\LifeEventType;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RemoveContactDeceasedStatusTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Contact $david;

    protected function setUp(): void
    {
        parent::setUp();

        CarbonImmutable::setTestNow('2026-12-11 08:00:00');
        Queue::fake();

        $this->user = User::factory()->create(['timezone' => 'UTC']);
        $vault = Vault::factory()->create(['account_id' => $this->user->account_id]);
        $this->david = Contact::factory()->create(['account_id' => $this->user->account_id, 'vault_id' => $vault->id, 'first_name' => 'David', 'last_name' => 'Wallace']);
    }

    #[Test]
    public function it_clears_the_state_and_restores_only_what_the_death_suspended(): void
    {
        $call = Reminder::factory()->manual($this->david, '2027-01-09')->create();
        $cleared = Reminder::factory()->manual($this->david, '2027-01-09')->inactive(ReminderInactiveReasonEnum::ValueCleared)->create();
        ContactRhythm::factory()->create(['contact_id' => $this->david->id]);
        $this->mark(reminderChoices: [$call->uuid => 'suspend']);

        $living = new RemoveContactDeceasedStatus(user: $this->user, contact: $this->david->fresh())->execute();

        $this->assertDatabaseHas('contacts', ['id' => $this->david->id, 'is_deceased' => false, 'deceased_on' => null, 'deceased_date_precision' => null]);
        $this->assertTrue($call->fresh()->is_active);
        $this->assertSame(ReminderInactiveReasonEnum::ValueCleared, $cleared->fresh()->inactive_reason);
        $this->assertTrue(Gate::forUser($this->user)->allows('keepInTouch', $living));

        Queue::assertPushedOn('low', LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::ContactDeceasedStatusRemoval
            && $job->isAbout($this->david)
            && $job->parameters === ['name' => 'David Wallace']);
    }

    #[Test]
    public function it_leaves_suspended_the_reminders_it_is_not_asked_to_restore(): void
    {
        $call = Reminder::factory()->manual($this->david, '2027-01-09')->create();
        $visit = Reminder::factory()->manual($this->david, '2027-02-09')->create();
        $this->mark(reminderChoices: [$call->uuid => 'suspend', $visit->uuid => 'suspend']);

        new RemoveContactDeceasedStatus(user: $this->user, contact: $this->david->fresh(), restore: [$visit->uuid])->execute();

        $this->assertFalse($call->fresh()->is_active);
        $this->assertTrue($visit->fresh()->is_active);
    }

    #[Test]
    public function it_suspends_the_yearly_reminder_unless_told_to_keep_it_and_keeps_the_life_event(): void
    {
        $type = LifeEventType::factory()->create(['account_id' => $this->user->account_id]);
        $this->mark(remembrance: true, lifeEventTypeId: $type->uuid);
        $remembrance = $this->david->fresh()->remembranceReminder;

        new RemoveContactDeceasedStatus(user: $this->user, contact: $this->david->fresh())->execute();

        $this->assertSame(ReminderInactiveReasonEnum::ContactDeceased, $remembrance->fresh()->inactive_reason);
        $this->assertSame(1, LifeEvent::query()->where('life_event_type_id', $type->id)->count());
    }

    #[Test]
    public function it_keeps_the_yearly_reminder_when_asked(): void
    {
        $this->mark(remembrance: true);
        $remembrance = $this->david->fresh()->remembranceReminder;

        new RemoveContactDeceasedStatus(user: $this->user, contact: $this->david->fresh(), suspendRemembrance: false)->execute();

        $this->assertTrue($remembrance->fresh()->is_active);
    }

    #[Test]
    public function it_refuses_a_reminder_the_death_did_not_suspend(): void
    {
        $cleared = Reminder::factory()->manual($this->david, '2027-01-09')->inactive(ReminderInactiveReasonEnum::ValueCleared)->create();
        $this->mark();

        $this->expectException(ModelNotFoundException::class);

        new RemoveContactDeceasedStatus(user: $this->user, contact: $this->david->fresh(), restore: [$cleared->uuid])->execute();
    }

    #[Test]
    public function it_refuses_a_living_contact(): void
    {
        $this->expectException(ContactDeathIsNotValid::class);

        new RemoveContactDeceasedStatus(user: $this->user, contact: $this->david)->execute();
    }

    #[Test]
    public function it_refuses_a_contact_of_another_account(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new RemoveContactDeceasedStatus(user: $this->user, contact: Contact::factory()->deceased()->create())->execute();
    }

    /** @param  array<string, string>  $reminderChoices */
    private function mark(array $reminderChoices = [], bool $remembrance = false, ?string $lifeEventTypeId = null): void
    {
        new MarkContactAsDeceased(
            user: $this->user,
            contact: $this->david,
            date: new DeathDate(day: 4, month: 3, year: 2024),
            reminderChoices: $reminderChoices,
            lifeEventTypeId: $lifeEventTypeId,
            remembrance: $remembrance,
        )->execute();
    }
}
