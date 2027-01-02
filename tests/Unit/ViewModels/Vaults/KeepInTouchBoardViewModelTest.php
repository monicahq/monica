<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\KeepInTouchLaneEnum;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\KeepInTouchBoardViewModel;
use App\ViewModels\Vaults\KeepInTouchCard;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Override;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KeepInTouchBoardViewModelTest extends TestCase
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
    public function it_draws_eight_lanes_with_their_titles_counts_and_lines(): void
    {
        $this->person(firstName: 'Kevin');
        $this->person(firstName: 'Jim', rhythm: ['interval_count' => 1, 'interval_unit' => 'week']);

        $lanes = new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault)->lanes();

        $this->assertSame(
            ['Not decided yet', 'Every week', 'Every two weeks', 'Every month', 'Every three months', 'Every six months', 'Every year', 'Another rhythm'],
            array_column($lanes, 'title'),
        );
        $this->assertSame([1, 1, 0, 0, 0, 0, 0, 0], array_column($lanes, 'count'));
        $this->assertSame('Nobody has chosen for them. Nothing is suggested.', $lanes[0]['line']);
        $this->assertNull($lanes[1]['line']);
        $this->assertFalse($lanes[7]['accepts']);
    }

    #[Test]
    public function it_says_where_each_person_stands(): void
    {
        $monthly = ['interval_count' => 1, 'interval_unit' => 'month'];
        $this->person(firstName: 'Oscar', lastInTouch: '2026-10-01', rhythm: $monthly);
        $this->person(firstName: 'Holly', lastInTouch: '2026-11-21', rhythm: $monthly);
        $this->person(firstName: 'Angela', lastInTouch: '2026-11-07', rhythm: $monthly);
        $this->person(firstName: 'Andy', lastInTouch: '2026-09-01', rhythm: [...$monthly, 'snoozed_until' => '2026-12-14']);

        $cards = new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault)->lane(KeepInTouchLaneEnum::Monthly)['cards'];

        $this->assertSame(
            ['Overdue by 5 weeks', 'Due today', 'Next in 2 weeks', 'Snoozed until 14/12'],
            array_map(fn (KeepInTouchCard $card): ?string => $card->badge()['label'] ?? null, $cards),
        );
        $this->assertSame('Last in touch 2 months ago', $cards[0]->since());
    }

    #[Test]
    public function it_says_when_somebody_not_decided_yet_was_last_in_touch(): void
    {
        $this->person(firstName: 'Creed');
        $this->person(firstName: 'Kevin', lastInTouch: '2026-12-07');

        $cards = new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault)->lane(KeepInTouchLaneEnum::Undecided)['cards'];

        $this->assertSame(['Never in touch', 'In touch today'], array_map(fn (KeepInTouchCard $card): string => $card->since(), $cards));
        $this->assertNull($cards[0]->badge());
        $this->assertNull($cards[0]->removalWarning());
    }

    #[Test]
    public function it_names_a_number_of_days_of_ones_own_on_the_card(): void
    {
        $this->person(firstName: 'Erin', lastInTouch: '2026-12-01', rhythm: ['interval_count' => 10, 'interval_unit' => 'day']);

        $card = new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault)->lane(KeepInTouchLaneEnum::Days)['cards'][0];

        $this->assertSame('Every 10 days · Last in touch 6 days ago', $card->since());
    }

    #[Test]
    public function it_offers_show_more_on_a_lane_longer_than_a_page(): void
    {
        foreach (range(1, 21) as $index) {
            $this->person(firstName: sprintf('Temp %02d', $index));
        }

        $lane = new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault, query: 'temp')->lane(KeepInTouchLaneEnum::Undecided);

        $this->assertCount(20, $lane['cards']);
        $this->assertSame(route('vaults.keepInTouch.lanes.show', ['vault' => $this->vault, 'lane' => 'undecided', 'page' => 2, 'query' => 'temp']), $lane['nextPageUrl']);
    }

    #[Test]
    public function it_offers_every_lane_but_another_rhythm_as_a_place_to_move(): void
    {
        $targets = new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault)->moveTargets();

        $this->assertSame(['undecided', 'weekly', 'fortnightly', 'monthly', 'quarterly', 'half_yearly', 'yearly'], array_column($targets, 'value'));
    }

    #[Test]
    public function it_says_what_the_last_move_did_and_that_it_was_undone(): void
    {
        $pam = $this->person(firstName: 'Pam', lastInTouch: '2026-12-01', rhythm: ['interval_count' => 1, 'interval_unit' => 'month']);
        $kevin = $this->person(firstName: 'Kevin');

        $moved = new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault, movedContactId: $pam->id)->status();
        $removed = new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault, movedContactId: $kevin->id)->status();
        $undone = new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault, movedContactId: $pam->id, undone: true)->status();

        $this->assertSame('Pam Scott: Every month. Next in 3 weeks.', $moved['sentence'] ?? null);
        $this->assertSame('Kevin Scott moved to Not decided yet.', $removed['sentence'] ?? null);
        $this->assertSame(['The move of Pam Scott is undone.', false], [$undone['sentence'] ?? null, $undone['undoable'] ?? null]);
    }

    #[Test]
    public function it_says_nothing_about_a_move_of_somebody_in_another_vault(): void
    {
        $karen = Contact::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $this->user->account_id])->id]);

        $this->assertNull(new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault, movedContactId: $karen->id)->status());
    }

    #[Test]
    public function it_tells_an_empty_vault_from_a_filter_that_matches_nobody(): void
    {
        $this->assertSame('Nobody in this vault yet.', new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault)->lane(KeepInTouchLaneEnum::Undecided)['empty']);
        $this->assertSame('Nobody here matches your search.', new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault, query: 'kev')->lane(KeepInTouchLaneEnum::Undecided)['empty']);
    }

    #[Test]
    public function it_tells_a_vault_without_contacts_from_one_whose_contacts_are_all_left_off_the_board(): void
    {
        Contact::factory()->create(['vault_id' => $this->vault->id, 'is_me' => true]);

        $this->assertTrue(new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault)->holdsNoContact());

        Contact::factory()->create(['vault_id' => $this->vault->id, 'first_name' => 'Creed', 'is_archived' => true]);

        $this->assertFalse(new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault)->holdsNoContact());
    }

    #[Test]
    public function it_says_what_each_empty_lane_is_for(): void
    {
        $this->person(firstName: 'Jim', rhythm: ['interval_count' => 1, 'interval_unit' => 'week']);

        $lanes = new KeepInTouchBoardViewModel(user: $this->user, vault: $this->vault)->lanes();

        $this->assertSame('Everybody has a rhythm.', $lanes[0]['empty']);
        $this->assertSame('Nobody yet. Drag someone here to give them this rhythm.', $lanes[2]['empty']);
        $this->assertSame('Nobody yet. Set a number of days on a person’s page.', $lanes[7]['empty']);
    }

    /** @param  array<string, mixed>|null  $rhythm */
    private function person(string $firstName, ?string $lastInTouch = null, ?array $rhythm = null): Contact
    {
        $contact = Contact::factory()->create([
            'vault_id' => $this->vault->id,
            'first_name' => $firstName,
            'last_name' => 'Scott',
            'last_interaction_at' => $lastInTouch,
        ]);

        if ($rhythm !== null) {
            ContactRhythm::factory()->create(['contact_id' => $contact->id, 'started_on' => '2026-08-01', ...$rhythm]);
        }

        return $contact;
    }
}
