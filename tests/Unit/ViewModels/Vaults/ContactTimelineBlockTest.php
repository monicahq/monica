<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Actions\CreateLifeEvent;
use App\Enums\DateFormatEnum;
use App\Enums\DatePrecisionEnum;
use App\Enums\FieldTypeEnum;
use App\Models\Contact;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\LifeEventType;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\ContactTimelineBlock;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactTimelineBlockTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_renders_a_full_page_without_hydrating_events_types_or_participations(): void
    {
        [$user, $vault, $jim] = $this->jim();
        for ($i = 0; $i <= ContactTimelineBlock::PER_PAGE; $i++) {
            $this->lifeEventWith($jim, '2026-07-03', "Lunch $i");
        }

        $loaded = [];
        foreach ([LifeEvent::class, LifeEventParticipant::class, LifeEventType::class] as $model) {
            $model::retrieved(function ($record) use (&$loaded): void {
                $loaded[] = $record::class;
            });
        }

        $block = $this->block($user, $vault, $jim);
        $this->assertCount(ContactTimelineBlock::PER_PAGE, $block->years()[0]['entries']);
        $this->assertNotNull($block->nextPageUrl());
        $this->assertSame([], $loaded);
    }

    #[Test]
    public function it_lists_the_years_newest_first_and_the_dates_newest_first_within_one(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $this->lifeEventWith($jim, '2025-05-21', 'Engagement at the gas station');
        $this->lifeEventWith($jim, '2026-03-02', 'Weekend in Philadelphia');
        $this->lifeEventWith($jim, '2026-07-03', 'Moved to a house near the office');

        $years = $this->block($user, $vault, $jim)->years();

        $this->assertEquals([2026, 2025], array_column($years, 'year'));
        $this->assertEquals(['Moved to a house near the office', 'Weekend in Philadelphia'], array_column($years[0]['entries'], 'title'));
    }

    #[Test]
    public function it_counts_the_last_day_of_the_year_in_its_year(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $this->lifeEventWith($jim, '2025-12-31', 'New year’s eve');
        $this->lifeEventWith($jim, '2025-06-01', 'Summer');

        $this->assertCount(2, $this->block($user, $vault, $jim)->years()[0]['entries']);
    }

    #[Test]
    public function it_lists_the_latest_recorded_first_within_one_day(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $this->lifeEventWith($jim, '2026-07-03', 'Lunch with Pam');
        $this->lifeEventWith($jim, '2026-07-03', 'Prank on Dwight');

        $entries = $this->block($user, $vault, $jim)->years()[0]['entries'];

        $this->assertEquals(['Prank on Dwight', 'Lunch with Pam'], array_column($entries, 'title'));
    }

    #[Test]
    public function it_leaves_out_a_life_event_the_contact_did_not_take_part_in(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $dwight = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $this->lifeEventWith($dwight, '2026-04-01', 'Dwight told everybody about Jim');

        $block = $this->block($user, $vault, $jim);

        $this->assertEquals([], $block->years());
        $this->assertTrue($block->holdsNothing());
    }

    #[Test]
    public function it_counts_the_whole_year_beyond_the_page(): void
    {
        [$user, $vault, $jim] = $this->jim();

        for ($day = 1; $day <= ContactTimelineBlock::PER_PAGE + 2; $day++) {
            $this->lifeEventWith($jim, now()->setDate(2026, 1, 1)->addDays($day)->toDateString(), "Prank {$day}");
        }

        $block = $this->block($user, $vault, $jim);

        $this->assertCount(ContactTimelineBlock::PER_PAGE, $block->years()[0]['entries']);
        $this->assertNotNull($block->nextPageUrl());
    }

    #[Test]
    public function it_does_not_repeat_the_heading_of_a_year_the_previous_page_ended_in(): void
    {
        [$user, $vault, $jim] = $this->jim();

        for ($day = 1; $day <= ContactTimelineBlock::PER_PAGE + 2; $day++) {
            $this->lifeEventWith($jim, now()->setDate(2026, 1, 1)->addDays($day)->toDateString(), "Prank {$day}");
        }

        $this->lifeEventWith($jim, '2025-12-25', 'Christmas party');

        $years = $this->block($user, $vault, $jim, page: 2)->years();

        $this->assertFalse($years[0]['showsHeading']);
        $this->assertEquals(2026, $years[0]['year']);
        $this->assertTrue($years[1]['showsHeading']);
    }

    #[Test]
    public function it_names_a_life_event_without_a_title_after_its_type(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $lifeEvent = $this->lifeEventWith($jim, '2026-06-01', null);
        $lifeEvent->lifeEventType->update(['name' => 'Booze cruise', 'is_active' => false]);

        $this->assertEquals('Booze cruise', $this->block($user, $vault, $jim)->years()[0]['entries'][0]['title']);
    }

    #[Test]
    public function it_names_the_group_a_life_event_was_recorded_on(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $group = Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Party planning committee']);
        $this->lifeEventWith($jim, '2026-06-01', 'Halloween party')->update(['group_id' => $group->id]);
        $this->lifeEventWith($jim, '2026-05-01', 'Fun run');

        $entries = $this->block($user, $vault, $jim)->years()[0]['entries'];

        $this->assertEquals(['name' => 'Party planning committee', 'url' => route('groups.show', ['vault' => $vault, 'group' => $group])], $entries[0]['group']);
        $this->assertNull($entries[1]['group']);
    }

    #[Test]
    public function it_stops_naming_a_group_once_it_is_deleted(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $group = Group::factory()->create(['vault_id' => $vault->id]);
        $this->lifeEventWith($jim, '2026-06-01', 'Halloween party')->update(['group_id' => $group->id]);
        $group->delete();

        $this->assertNull($this->block($user, $vault, $jim)->years()[0]['entries'][0]['group']);
    }

    #[Test]
    public function it_names_the_other_people_who_were_there_with_a_way_to_their_page(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $lifeEvent = $this->lifeEventWith($jim, '2026-06-01', 'Beach day');
        $pam = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Pam']);
        $cece = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Cece', 'is_partial' => true]);
        LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_id' => $pam->id, 'position' => 1]);
        LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_id' => $cece->id, 'position' => 2]);

        $this->assertEquals([
            ['name' => 'Pam', 'url' => route('contacts.show', ['vault' => $vault, 'contact' => $pam])],
            ['name' => 'Cece', 'url' => null],
        ], $this->block($user, $vault, $jim)->years()[0]['entries'][0]['with']);
    }

    #[Test]
    public function it_says_whether_the_user_was_there(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $this->lifeEventWith($jim, '2026-06-01', 'Beach day');
        $this->lifeEventWith($jim, '2026-05-01', 'Argument with Dwight')->update(['user_was_there' => false]);

        $entries = $this->block($user, $vault, $jim)->years()[0]['entries'];

        $this->assertTrue($entries[0]['userWasThere']);
        $this->assertFalse($entries[1]['userWasThere']);
    }

    #[Test]
    public function it_leaves_the_users_own_contact_out_of_the_people_when_the_user_was_there(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $michael = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael', 'is_me' => true]);
        $attended = $this->lifeEventWith($jim, '2026-06-01', 'Beach day');
        $heardOf = $this->lifeEventWith($jim, '2026-05-01', 'Argument with Dwight');
        $heardOf->update(['user_was_there' => false]);
        LifeEventParticipant::factory()->create(['life_event_id' => $attended->id, 'participant_id' => $michael->id, 'position' => 1]);
        LifeEventParticipant::factory()->create(['life_event_id' => $heardOf->id, 'participant_id' => $michael->id, 'position' => 1]);

        $entries = $this->block($user, $vault, $jim)->years()[0]['entries'];

        $this->assertSame([], $entries[0]['with']);
        $this->assertSame(['Michael'], array_column($entries[1]['with'], 'name'));
    }

    #[Test]
    public function it_does_not_name_the_user_again_on_their_own_timeline(): void
    {
        [$user, $vault] = $this->jim();
        $michael = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael', 'is_me' => true]);
        $this->lifeEventWith($michael, '2026-06-01', 'Dundies');

        $this->assertFalse($this->block($user, $vault, $michael)->years()[0]['entries'][0]['userWasThere']);
    }

    #[Test]
    public function it_names_the_user_last_on_every_page_but_their_own_exactly_when_they_were_there(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $michael = Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael']);
        $pam = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Pam']);
        $lunch = $this->lifeEventTypeAsking($user, 'Lunch');
        $record = fn (string $title, string $on, Contact $contact, array $participants, bool $userWasThere): LifeEvent => new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $contact,
            lifeEventType: $lunch,
            happenedOn: CarbonImmutable::parse($on),
            title: $title,
            participants: $participants,
            userWasThere: $userWasThere,
        )->execute();

        $record('Jim alone, there', '2026-06-06', $jim, [], true);
        $record('Jim alone, not there', '2026-06-05', $jim, [], false);
        $record('Jim and Pam, there', '2026-06-04', $jim, [$pam], true);
        $record('Jim and Pam, not there', '2026-06-03', $jim, [$pam], false);
        $record('About Michael, with Jim', '2026-06-02', $michael, [$jim], true);
        $record('About Michael alone', '2026-06-01', $michael, [], true);

        $lines = fn (Contact $contact): array => collect($this->block($user, $vault, $contact)->years())
            ->flatMap(fn (array $year): array => $year['entries'])
            ->mapWithKeys(fn (array $entry): array => [$entry['title'] => [array_column($entry['with'], 'name'), $entry['userWasThere']]])
            ->all();

        $this->assertSame([
            'Jim alone, there' => [[], true],
            'Jim alone, not there' => [[], false],
            'Jim and Pam, there' => [['Pam'], true],
            'Jim and Pam, not there' => [['Pam'], false],
            'About Michael, with Jim' => [[], true],
        ], $lines($jim));
        $this->assertSame([
            'Jim and Pam, there' => [['Jim'], true],
            'Jim and Pam, not there' => [['Jim'], false],
        ], $lines($pam));
        $this->assertSame([
            'Jim alone, there' => [['Jim'], false],
            'Jim and Pam, there' => [['Jim', 'Pam'], false],
            'About Michael, with Jim' => [['Jim'], false],
            'About Michael alone' => [[], false],
        ], $lines($michael));
    }

    #[Test]
    public function it_lists_everything_else_written_about_the_life_event(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $call = $this->lifeEventTypeAsking($user, 'Phone call', ['Channel' => FieldTypeEnum::Text, 'Mood' => FieldTypeEnum::Text]);
        [$channel] = $call->structure->publishedVersion->inputFields()->all();

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $call,
            happenedOn: CarbonImmutable::parse('2026-08-30'),
            narrative: 'Mostly about the move.',
            location: 'Scranton',
            durationInMinutes: 40,
            values: [$channel->id => 'Mobile'],
        )->execute();

        $entry = $this->block($user, $vault, $jim)->years()[0]['entries'][0];

        $this->assertContains('Scranton', $entry['details']);
        $this->assertContains('Channel: Mobile', $entry['details']);
        $this->assertEquals('Mostly about the move.', $entry['narrative']);
    }

    #[Test]
    public function it_marks_the_life_event_that_was_just_added(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $this->lifeEventWith($jim, '2026-01-01', 'Older');
        $added = $this->lifeEventWith($jim, '2026-02-01', 'Added');

        $entries = $this->block($user, $vault, $jim, justAddedId: $added->id)->years()[0]['entries'];

        $this->assertTrue($entries[0]['isJustAdded']);
        $this->assertFalse($entries[1]['isJustAdded']);
    }

    #[Test]
    public function it_marks_the_life_event_being_corrected_and_the_one_just_corrected(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $older = $this->lifeEventWith($jim, '2026-01-01', 'Older');
        $newer = $this->lifeEventWith($jim, '2026-02-01', 'Newer');

        $entries = (new ContactTimelineBlock(user: $user, vault: $vault, contact: $jim, editingId: $newer->id, editedId: $older->id))->years()[0]['entries'];

        $this->assertTrue($entries[0]['isEditing']);
        $this->assertFalse($entries[0]['isEdited']);
        $this->assertTrue($entries[1]['isEdited']);
        $this->assertEquals(route('contacts.lifeEvents.edit', ['vault' => $vault, 'contact' => $jim, 'lifeEvent' => $newer]), $entries[0]['editUrl']);
    }

    #[Test]
    public function it_knows_which_life_events_this_page_draws(): void
    {
        [$user, $vault, $jim] = $this->jim();

        for ($day = 1; $day <= ContactTimelineBlock::PER_PAGE; $day++) {
            $this->lifeEventWith($jim, now()->setDate(2026, 3, 1)->addDays($day)->toDateString(), "Prank {$day}");
        }

        $older = $this->lifeEventWith($jim, '2025-01-01', 'Older');
        $block = $this->block($user, $vault, $jim);

        $this->assertFalse($block->lists($older->id));
        $this->assertTrue($block->lists((int) $block->years()[0]['entries'][0]['id']));
    }

    #[Test]
    public function it_writes_the_day_in_the_date_format_the_reader_chose(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $user->update(['date_format' => DateFormatEnum::YearFirst]);
        $this->lifeEventWith($jim, '2026-07-03', 'Moved');

        $this->assertEquals('07-03', $this->block($user, $vault, $jim)->years()[0]['entries'][0]['date']);
    }

    /** @return array{0: User, 1: Vault, 2: Contact} */
    #[Test]
    public function it_places_joining_and_leaving_a_group_among_the_life_events(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $this->lifeEventWith($jim, '2026-07-03', 'Moved to a house near the office');
        $this->lifeEventWith($jim, '2025-05-21', 'Engagement at the gas station');
        $branch = Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Stamford branch']);
        GroupMember::factory()->create([
            'group_id' => $branch->id,
            'contact_id' => $jim->id,
            'role' => 'Salesman',
            'joined_on' => '2025-09-01',
            'joined_precision' => DatePrecisionEnum::Day,
            'left_on' => '2026-01-15',
            'left_precision' => DatePrecisionEnum::Month,
        ]);

        $years = $this->block($user, $vault, $jim)->years();

        $this->assertEquals(['Moved to a house near the office', 'Left Stamford branch'], array_column($years[0]['entries'], 'title'));
        $this->assertEquals(['Joined Stamford branch', 'Engagement at the gas station'], array_column($years[1]['entries'], 'title'));
        $this->assertEquals('January 2026', $years[0]['entries'][1]['date']);
        $this->assertEquals(['Salesman'], $years[1]['entries'][0]['details']);
        $this->assertEquals('2 entries', $years[1]['countLabel']);
    }

    #[Test]
    public function it_puts_each_join_on_the_one_page_whose_dates_hold_it(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $this->lifeEventWith($jim, '2026-07-03', 'Moved to a house near the office');
        $this->lifeEventWith($jim, '2020-05-21', 'Booze cruise');
        GroupMember::factory()->create([
            'group_id' => Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Scranton branch'])->id,
            'contact_id' => $jim->id,
            'joined_on' => '2001-03-01',
            'joined_precision' => DatePrecisionEnum::Year,
        ]);

        $first = new ContactTimelineBlock(user: $user, vault: $vault, contact: $jim, page: 1, perPage: 1);
        $second = new ContactTimelineBlock(user: $user, vault: $vault, contact: $jim, page: 2, perPage: 1);

        $this->assertEquals(['Moved to a house near the office'], array_column($first->years()[0]['entries'], 'title'));
        $this->assertEquals(['Booze cruise', 'Joined Scranton branch'], collect($second->years())->flatMap(fn (array $year): array => array_column($year['entries'], 'title'))->all());
    }

    #[Test]
    public function it_leaves_group_entries_out_while_groups_are_off(): void
    {
        [$user, $vault, $jim] = $this->jim();
        GroupMember::factory()->create([
            'group_id' => Group::factory()->create(['vault_id' => $vault->id])->id,
            'contact_id' => $jim->id,
            'joined_on' => '2001-03-01',
            'joined_precision' => DatePrecisionEnum::Year,
        ]);
        $user->account->features()->deactivate('groups');
        Feature::flushCache();

        $this->assertTrue($this->block($user, $vault, $jim)->holdsNothing());
    }

    #[Test]
    public function it_shows_a_join_on_an_otherwise_empty_timeline(): void
    {
        [$user, $vault, $jim] = $this->jim();
        GroupMember::factory()->create([
            'group_id' => Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Scranton branch'])->id,
            'contact_id' => $jim->id,
            'joined_on' => '2001-03-01',
            'joined_precision' => DatePrecisionEnum::Year,
        ]);

        $block = $this->block($user, $vault, $jim);

        $this->assertFalse($block->holdsNothing());
        $this->assertEquals('2001', $block->years()[0]['entries'][0]['date']);
    }

    #[Test]
    public function it_writes_a_period_and_tells_it_apart_from_the_duration(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $user->update(['date_format' => 'j F Y']);
        $this->lifeEventWith($jim, '2026-07-03', 'Conference')->update(['ended_on' => '2026-07-07', 'duration_in_minutes' => 4320, 'location' => null]);
        $this->lifeEventWith($jim, '2026-07-01', 'Lunch')->update(['duration_in_minutes' => 4320, 'location' => null]);

        [$conference, $lunch] = $this->block($user, $vault, $jim)->years()[0]['entries'];

        $this->assertSame('3 July to 7 July · 5 days', $conference['date']);
        $this->assertSame(['Duration: 3 days'], $conference['details']);
        $this->assertSame('1 July', $lunch['date']);
        $this->assertSame(['3 days'], $lunch['details']);
    }

    private function jim(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'first_name' => 'Jim',
            'last_name' => 'Halpert',
        ]);

        return [$user, $vault, $jim];
    }

    private function lifeEventWith(Contact $contact, string $happenedOn, ?string $title): LifeEvent
    {
        $lifeEvent = LifeEvent::factory()->create([
            'vault_id' => $contact->vault_id,
            'happened_on' => $happenedOn,
            'title' => $title,
        ]);

        LifeEventParticipant::factory()->create([
            'life_event_id' => $lifeEvent->id,
            'participant_id' => $contact->id,
        ]);

        return $lifeEvent;
    }

    private function block(User $user, Vault $vault, Contact $contact, int $page = 1, ?int $justAddedId = null): ContactTimelineBlock
    {
        return new ContactTimelineBlock(
            user: $user,
            vault: $vault,
            contact: $contact,
            page: $page,
            justAddedId: $justAddedId,
        );
    }
}
