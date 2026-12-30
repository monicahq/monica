<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\KeepInTouchLaneEnum;
use App\Helpers\KeepInTouchBoard;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Override;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KeepInTouchBoardTest extends TestCase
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
    public function it_puts_everybody_in_the_lane_of_their_rhythm(): void
    {
        $this->person(firstName: 'Kevin');
        $this->person(firstName: 'Jim', rhythm: ['interval_count' => 1, 'interval_unit' => 'week']);
        $this->person(firstName: 'Oscar', rhythm: ['interval_count' => 1, 'interval_unit' => 'month']);
        $this->person(firstName: 'Erin', rhythm: ['interval_count' => 10, 'interval_unit' => 'day']);

        $board = new KeepInTouchBoard(user: $this->user, vault: $this->vault);

        $this->assertSame(['Kevin'], $this->names($board, KeepInTouchLaneEnum::Undecided));
        $this->assertSame(['Jim'], $this->names($board, KeepInTouchLaneEnum::Weekly));
        $this->assertSame(['Oscar'], $this->names($board, KeepInTouchLaneEnum::Monthly));
        $this->assertSame(['Erin'], $this->names($board, KeepInTouchLaneEnum::Days));
        $this->assertSame(0, $board->count(KeepInTouchLaneEnum::Yearly));
    }

    #[Test]
    public function it_orders_a_rhythm_lane_the_most_overdue_first_and_the_snoozed_last(): void
    {
        $monthly = ['interval_count' => 1, 'interval_unit' => 'month'];
        $this->person(firstName: 'Holly', lastInTouch: '2026-12-01', rhythm: $monthly);
        $this->person(firstName: 'Oscar', lastInTouch: '2026-10-01', rhythm: $monthly);
        $this->person(firstName: 'Angela', lastInTouch: '2026-09-01', rhythm: [...$monthly, 'snoozed_until' => '2026-12-14']);
        $this->person(firstName: 'Phyllis', lastInTouch: '2026-11-01', rhythm: $monthly);

        $board = new KeepInTouchBoard(user: $this->user, vault: $this->vault);

        $this->assertSame(['Oscar', 'Phyllis', 'Holly', 'Angela'], $this->names($board, KeepInTouchLaneEnum::Monthly));
    }

    #[Test]
    public function it_orders_not_decided_yet_by_name(): void
    {
        $this->person(firstName: 'Meredith');
        $this->person(firstName: 'Creed');
        $this->person(firstName: 'Kevin');

        $board = new KeepInTouchBoard(user: $this->user, vault: $this->vault);

        $this->assertSame(['Creed', 'Kevin', 'Meredith'], $this->names($board, KeepInTouchLaneEnum::Undecided));
    }

    #[Test]
    public function it_leaves_out_the_user_archived_partial_deceased_trashed_and_other_vaults(): void
    {
        $this->person(firstName: 'Michael', attributes: ['is_me' => true]);
        $this->person(firstName: 'David', attributes: ['is_deceased' => true]);
        $this->person(firstName: 'Toby', attributes: ['is_archived' => true]);
        $this->person(firstName: 'Roy', attributes: ['is_partial' => true]);
        $this->person(firstName: 'Jan')->delete();
        Contact::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $this->user->account_id])->id, 'first_name' => 'Karen']);
        $this->person(firstName: 'Jim');

        $board = new KeepInTouchBoard(user: $this->user, vault: $this->vault);

        $this->assertSame(['Jim'], $this->names($board, KeepInTouchLaneEnum::Undecided));
    }

    #[Test]
    public function it_narrows_every_lane_to_the_people_a_search_matches(): void
    {
        $this->person(firstName: 'Kevin');
        $this->person(firstName: 'Creed');
        $this->person(firstName: 'Dwight', attributes: ['nickname' => 'Kev']);
        $this->person(firstName: 'Jim', rhythm: ['interval_count' => 1, 'interval_unit' => 'week']);

        $board = new KeepInTouchBoard(user: $this->user, vault: $this->vault, query: 'kev');

        $this->assertSame(['Dwight', 'Kevin'], $this->names($board, KeepInTouchLaneEnum::Undecided));
        $this->assertSame(0, $board->count(KeepInTouchLaneEnum::Weekly));
    }

    #[Test]
    public function it_pages_a_lane(): void
    {
        foreach (['Angela', 'Creed', 'Dwight', 'Kevin', 'Pam'] as $name) {
            $this->person(firstName: $name);
        }

        $page = new KeepInTouchBoard(user: $this->user, vault: $this->vault)->page(KeepInTouchLaneEnum::Undecided, page: 3, perPage: 2);

        $this->assertSame(5, $page->total());
        $this->assertSame(['Pam'], $page->getCollection()->map(fn (Contact $contact): ?string => $contact->first_name)->all());
    }

    #[Test]
    public function it_only_loads_the_requested_undecided_cards_even_when_names_tie(): void
    {
        $this->person(firstName: 'Jim', rhythm: ['interval_count' => 1, 'interval_unit' => 'week']);
        $this->person(firstName: 'Angela');
        $secondAngela = $this->person(firstName: 'Angela');
        $this->person(firstName: 'Kevin');

        $loaded = [];
        Contact::retrieved(function (Contact $contact) use (&$loaded): void {
            $loaded[] = $contact->id;
        });

        $board = new KeepInTouchBoard(user: $this->user, vault: $this->vault);
        $page = $board->page(KeepInTouchLaneEnum::Undecided, page: 2, perPage: 1);

        $this->assertSame(3, $board->count(KeepInTouchLaneEnum::Undecided));
        $this->assertSame(3, $page->total());
        $this->assertSame([$secondAngela->id], $page->getCollection()->pluck('id')->all());
        $this->assertSame([$secondAngela->id], $loaded);
    }

    #[Test]
    public function it_answers_an_empty_page_past_the_end_of_a_lane(): void
    {
        $this->person(firstName: 'Angela');

        $page = new KeepInTouchBoard(user: $this->user, vault: $this->vault)->page(KeepInTouchLaneEnum::Undecided, page: 2, perPage: 1);

        $this->assertSame(1, $page->total());
        $this->assertSame(2, $page->currentPage());
        $this->assertTrue($page->getCollection()->isEmpty());
        $this->assertFalse($page->hasMorePages());
    }

    /**
     * @param  array<string, mixed>|null  $rhythm
     * @param  array<string, mixed>  $attributes
     */
    private function person(string $firstName, ?string $lastInTouch = null, ?array $rhythm = null, array $attributes = []): Contact
    {
        $contact = Contact::factory()->create([
            'vault_id' => $this->vault->id,
            'first_name' => $firstName,
            'last_name' => 'Scott',
            'last_interaction_at' => $lastInTouch,
            ...$attributes,
        ]);

        if ($rhythm !== null) {
            ContactRhythm::factory()->create(['contact_id' => $contact->id, 'started_on' => '2026-12-01', ...$rhythm]);
        }

        return $contact;
    }

    /** @return list<string|null> */
    private function names(KeepInTouchBoard $board, KeepInTouchLaneEnum $lane): array
    {
        return $board->page($lane)->getCollection()->map(fn (Contact $contact): ?string => $contact->first_name)->values()->all();
    }
}
