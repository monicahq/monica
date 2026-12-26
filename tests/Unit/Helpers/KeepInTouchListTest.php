<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Actions\CreateLifeEvent;
use App\Actions\DestroyLifeEvent;
use App\Enums\KeepInTouchStatusEnum;
use App\Enums\KeepInTouchViewEnum;
use App\Helpers\KeepInTouchList;
use App\Helpers\KeepInTouchSchedule;
use App\Jobs\RecordLastInTouchOfTheDay;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Override;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KeepInTouchListTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Vault $vault;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        CarbonImmutable::setTestNow('2026-12-07 12:00:00');
        $this->user = User::factory()->create(['timezone' => 'UTC']);
        $this->vault = Vault::factory()->create(['account_id' => $this->user->account_id]);
    }

    #[Test]
    public function it_lists_who_needs_attention_the_longest_overdue_first(): void
    {
        $this->rhythm(firstName: 'Pam', lastInTouch: '2026-11-07');
        $this->rhythm(firstName: 'Dwight', lastInTouch: '2026-10-01');
        $this->rhythm(firstName: 'Jim', lastInTouch: '2026-12-06');
        $this->rhythm(firstName: 'Angela', lastInTouch: '2026-09-01', snoozedUntil: '2026-12-20');

        $this->assertSame(['Dwight', 'Pam'], $this->names(KeepInTouchViewEnum::NeedsAttention));
    }

    #[Test]
    public function it_lists_who_is_upcoming_the_soonest_first_snoozed_included(): void
    {
        $this->rhythm(firstName: 'Pam', lastInTouch: '2026-11-07');
        $this->rhythm(firstName: 'Jim', lastInTouch: '2026-12-06');
        $this->rhythm(firstName: 'Angela', lastInTouch: '2026-09-01', snoozedUntil: '2026-12-20');

        $this->assertSame(['Angela', 'Jim'], $this->names(KeepInTouchViewEnum::Upcoming));
    }

    #[Test]
    public function it_lists_everybody_by_name(): void
    {
        $this->rhythm(firstName: 'Pam', lastInTouch: '2026-11-07');
        $this->rhythm(firstName: 'Jim', lastInTouch: '2026-12-06');
        $this->rhythm(firstName: 'Angela', lastInTouch: null);

        $this->assertSame(['Angela', 'Jim', 'Pam'], $this->names(KeepInTouchViewEnum::All));
    }

    #[Test]
    public function it_leaves_out_the_user_archived_partial_deceased_and_trashed_contacts(): void
    {
        $this->rhythm(firstName: 'Michael', lastInTouch: null, attributes: ['is_me' => true]);
        $this->rhythm(firstName: 'David', lastInTouch: null, attributes: ['is_deceased' => true]);
        $this->rhythm(firstName: 'Toby', lastInTouch: null, attributes: ['is_archived' => true]);
        $this->rhythm(firstName: 'Roy', lastInTouch: null, attributes: ['is_partial' => true]);
        $jan = $this->rhythm(firstName: 'Jan', lastInTouch: null);
        $jan->contact->delete();
        $this->rhythm(firstName: 'Jim', lastInTouch: null);

        $this->assertSame(['Jim'], $this->names(KeepInTouchViewEnum::All));
    }

    #[Test]
    public function it_leaves_out_another_vault_and_another_account(): void
    {
        $this->rhythm(firstName: 'Jim', lastInTouch: null);
        $otherVault = Vault::factory()->create(['account_id' => $this->user->account_id]);
        ContactRhythm::factory()->create(['contact_id' => Contact::factory()->create(['vault_id' => $otherVault->id, 'first_name' => 'Karen'])->id]);
        ContactRhythm::factory()->create(['contact_id' => Contact::factory()->create(['first_name' => 'David'])->id]);

        $this->assertSame(['Jim'], $this->names(KeepInTouchViewEnum::All));
        $this->assertCount(2, new KeepInTouchList(user: $this->user)->schedules());
    }

    #[Test]
    public function it_pages_a_view(): void
    {
        foreach (['Angela', 'Dwight', 'Jim', 'Pam', 'Ryan'] as $name) {
            $this->rhythm(firstName: $name, lastInTouch: null);
        }

        $schedules = KeepInTouchList::view(new KeepInTouchList(user: $this->user)->schedules($this->vault), KeepInTouchViewEnum::All);
        $page = KeepInTouchList::page(schedules: $schedules, perPage: 2, page: 3);

        $this->assertSame(5, $page->total());
        $this->assertSame(3, $page->currentPage());
        $this->assertSame(['Ryan'], $page->getCollection()->map(fn (KeepInTouchSchedule $schedule): string => $schedule->rhythm()->contact->first_name)->all());
    }

    /** @param  array<string, mixed>  $attributes */
    private function rhythm(string $firstName, ?string $lastInTouch, ?string $snoozedUntil = null, array $attributes = []): ContactRhythm
    {
        $contact = Contact::factory()->create([
            'vault_id' => $this->vault->id,
            'first_name' => $firstName,
            'last_name' => 'Schrute',
            'last_interaction_at' => $lastInTouch,
            ...$attributes,
        ]);

        return ContactRhythm::factory()->create([
            'contact_id' => $contact->id,
            'started_on' => '2026-12-01',
            'snoozed_until' => $snoozedUntil,
        ]);
    }

    /** @return list<string> */
    private function names(KeepInTouchViewEnum $view): array
    {
        $schedules = new KeepInTouchList(user: $this->user)->schedules($this->vault);

        return KeepInTouchList::view($schedules, $view)
            ->map(fn (KeepInTouchSchedule $schedule): string => $schedule->rhythm()->contact->first_name ?? '')
            ->values()
            ->all();
    }

    #[Test]
    public function it_follows_last_in_touch_as_life_events_are_recorded_and_removed(): void
    {
        Queue::fake();

        $jim = Contact::factory()->create(['vault_id' => $this->vault->id, 'last_interaction_at' => null]);
        ContactRhythm::factory()->create(['contact_id' => $jim->id, 'started_on' => '2026-10-01']);

        $this->assertSame(KeepInTouchStatusEnum::Overdue, $this->statusOf($jim));

        $lunch = new CreateLifeEvent(
            user: $this->user,
            vault: $this->vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($this->user, 'Lunch'),
            happenedOn: CarbonImmutable::parse('2026-12-05'),
            userWasThere: true,
        )->execute();

        $this->assertSame(KeepInTouchStatusEnum::Upcoming, $this->statusOf($jim));

        new DestroyLifeEvent(user: $this->user, vault: $this->vault, contact: $jim->refresh(), lifeEvent: $lunch)->execute();

        $this->assertSame(KeepInTouchStatusEnum::Overdue, $this->statusOf($jim));
    }

    #[Test]
    public function it_follows_a_life_event_still_to_come_once_the_daily_job_records_it(): void
    {
        Queue::fake();

        $jim = Contact::factory()->create(['vault_id' => $this->vault->id, 'last_interaction_at' => null]);
        ContactRhythm::factory()->create(['contact_id' => $jim->id, 'started_on' => '2026-10-01']);

        new CreateLifeEvent(
            user: $this->user,
            vault: $this->vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($this->user, 'Dinner'),
            happenedOn: CarbonImmutable::parse('2026-12-08'),
            userWasThere: true,
        )->execute();

        $this->assertSame(KeepInTouchStatusEnum::Overdue, $this->statusOf($jim));

        CarbonImmutable::setTestNow('2026-12-08 12:00:00');
        new RecordLastInTouchOfTheDay()->handle();

        $this->assertSame(KeepInTouchStatusEnum::Upcoming, $this->statusOf($jim));
    }

    private function statusOf(Contact $contact): KeepInTouchStatusEnum
    {
        return new KeepInTouchList($this->user)->schedules($this->vault)
            ->first(fn (KeepInTouchSchedule $schedule): bool => $schedule->rhythm()->contact_id === $contact->id)
            ->status();
    }
}
