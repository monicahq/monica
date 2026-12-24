<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Actions\SearchRecords;
use App\Enums\FieldTypeEnum;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\SearchViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SearchViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_waits_for_something_to_search(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $viewModel = new SearchViewModel(user: $user, vault: $vault, query: '  ');

        $this->assertSame(SearchViewModel::IDLE, $viewModel->status());
        $this->assertSame([], $viewModel->groups());
    }

    #[Test]
    public function it_shows_each_result_with_the_words_marked_where_they_were_found(): void
    {
        $this->useSearchEngine();
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $dwight = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Dwight', 'last_name' => 'Schrute', 'is_archived' => true, 'is_deceased' => true, 'is_partial' => true]);
        $field = Field::factory()->create(['account_id' => $user->account_id, 'type' => FieldTypeEnum::Text, 'label' => 'Employer']);
        FieldValue::factory()->create(['valuable_type' => Contact::class, 'valuable_id' => $dwight->id, 'field_id' => $field->id, 'value_string' => 'Schrute Farms & Bed']);
        $this->waitForSearchEngine();

        $viewModel = new SearchViewModel(user: $user, vault: $vault, query: 'farms');

        $this->assertSame(SearchRecords::SEARCHED, $viewModel->status());
        $this->assertSame(1, $viewModel->resultCount());

        $row = $viewModel->groups()[0]['rows'][0];

        $this->assertSame('Dwight Schrute', $row['name']);
        $this->assertSame('Dwight Schrute', (string) $row['markedName']);
        $this->assertFalse($row['isLifeEvent']);
        $this->assertSame(route('contacts.show', ['vault' => $vault, 'contact' => $dwight]), $row['url']);
        $this->assertTrue($row['isArchived']);
        $this->assertTrue($row['isDeceased']);
        $this->assertTrue($row['isPartial']);
        $this->assertNull($row['vault']);
        $this->assertSame('Employer', $row['matchedLabel']);
        $this->assertSame('Schrute <mark>Farms</mark> &amp; Bed', (string) $row['matchedExcerpt']);
    }

    #[Test]
    public function it_shows_a_contact_found_by_their_nickname_under_their_name(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            $this->markTestSkipped('A full-text index sees only committed rows, and RefreshDatabase never commits.');
        }

        config(['scout.driver' => 'database']);
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Jim', 'last_name' => 'Halpert', 'nickname' => 'Big Tuna']);

        $viewModel = new SearchViewModel(user: $user, vault: $vault, query: 'tuna');
        $row = $viewModel->groups()[0]['rows'][0];

        $this->assertSame('Jim Halpert', $row['name']);
        $this->assertSame("Jim Halpert\nBig <mark>Tuna</mark>", (string) $row['markedName']);
        $this->assertNull($row['matchedLabel']);
    }

    #[Test]
    public function it_says_nothing_was_found(): void
    {
        $this->useSearchEngine();
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $viewModel = new SearchViewModel(user: $user, vault: $vault, query: 'kevin');

        $this->assertSame(0, $viewModel->resultCount());
    }

    #[Test]
    public function it_marks_the_words_found_in_a_name_and_says_which_vaults_were_searched(): void
    {
        $this->useSearchEngine();
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Kevin', 'last_name' => 'Malone']);
        $this->waitForSearchEngine();

        $viewModel = new SearchViewModel(user: $user, vault: $vault, query: 'kevin', acrossAccount: true);
        $row = $viewModel->groups()[0]['rows'][0];

        $this->assertSame('<mark>Kevin</mark> Malone', (string) $row['markedName']);
        $this->assertNull($row['matchedLabel']);
        $this->assertNull($row['avatarUrl']);
    }

    #[Test]
    public function it_shows_a_life_event_with_its_date_and_who_was_there(): void
    {
        $this->useSearchEngine();
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jan = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Jan', 'last_name' => 'Levinson']);
        $dinner = LifeEvent::factory()->create(['vault_id' => $vault->id, 'title' => 'Dinner party', 'happened_on' => '2026-03-14']);
        LifeEventParticipant::factory()->create(['account_id' => $user->account_id, 'life_event_id' => $dinner->id, 'participant_type' => Contact::class, 'participant_id' => $jan->id]);
        $this->waitForSearchEngine();

        $group = collect(new SearchViewModel(user: $user, vault: $vault, query: 'levinson')->groups())->firstWhere('key', 'life-events');
        $row = $group['rows'][0];

        $this->assertSame('Dinner party', $row['name']);
        $this->assertTrue($row['isLifeEvent']);
        $this->assertSame('14/03/2026', $row['date']);
        $this->assertStringContainsString('Jan Levinson', $row['matchedLabel']);
        $this->assertSame(route('contacts.show', ['vault' => $vault, 'contact' => $jan]), $row['url']);
    }

    #[Test]
    public function it_shows_the_entities_found_without_a_query_per_entity(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            $this->markTestSkipped('A full-text index sees only committed rows, and RefreshDatabase never commits.');
        }

        config(['scout.driver' => 'database']);
        $user = User::factory()->create();
        $type = EntityType::factory()->create(['account_id' => $user->account_id]);

        $queriesFor = function (int $entities) use ($user, $type): int {
            $vault = Vault::factory()->create(['account_id' => $user->account_id]);
            $farms = Entity::factory()->count($entities)->create(['vault_id' => $vault->id, 'entity_type_id' => $type->id, 'name' => 'Schrute Farms']);

            DB::flushQueryLog();
            DB::enableQueryLog();
            $rows = new SearchViewModel(user: $user, vault: $vault, query: 'farms')->groups()[0]['rows'];
            $count = count(DB::getQueryLog());
            DB::disableQueryLog();

            $this->assertCount($entities, $rows);
            $this->assertEqualsCanonicalizing(
                $farms->map(fn (Entity $farm): string => route('entities.show', ['vault' => $vault, 'entityType' => $type, 'entity' => $farm]))->all(),
                array_column($rows, 'url'),
            );

            return $count;
        };

        $queriesFor(1);

        $this->assertSame($queriesFor(1), $queriesFor(20));
    }

    #[Test]
    public function it_links_an_entity_to_its_own_page(): void
    {
        $this->useSearchEngine();
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $companies = EntityType::factory()->create(['account_id' => $user->account_id]);
        $farm = Entity::factory()->create(['vault_id' => $vault->id, 'entity_type_id' => $companies->id, 'name' => 'Schrute Farms']);
        $this->waitForSearchEngine();

        $row = new SearchViewModel(user: $user, vault: $vault, query: 'schrute')->groups()[0]['rows'][0];

        $this->assertSame('Schrute Farms', $row['name']);
        $this->assertSame(route('entities.show', ['vault' => $vault, 'entityType' => $companies, 'entity' => $farm]), $row['url']);
    }
}
