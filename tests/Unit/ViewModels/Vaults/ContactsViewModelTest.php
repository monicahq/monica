<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\ContactGroupingEnum;
use App\Enums\ContactListColumnSourceEnum;
use App\Enums\ContactSortEnum;
use App\Enums\FieldTypeEnum;
use App\Enums\SortDirectionEnum;
use App\Enums\ValueListEnum;
use App\Models\Contact;
use App\Models\ContactListColumn;
use App\Models\ContactNameRepresentation;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Section;
use App\Models\StructureVersion;
use App\Models\Template;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Models\Vault;
use App\Models\VaultDefaultTemplate;
use App\ViewModels\Vaults\ContactsViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactsViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_counts_the_people_each_chip_would_show(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $this->contact($vault, 'Michael', 'Scott', ['is_favourite' => true]);
        $this->contact($vault, 'Dwight', 'Schrute');
        $this->contact($vault, 'Devon', 'White', ['is_archived' => true]);
        $this->contact($vault, 'Bob', 'Vance', ['is_partial' => true]);
        $this->contact($vault, 'Holly', 'Flax', ['is_partial' => true, 'is_favourite' => true]);

        $chips = collect(new ContactsViewModel(user: $user, vault: $vault)->scopeMenu()['entries'])
            ->pluck('count', 'label');

        $this->assertEquals(2, $chips['Everybody']);
        $this->assertEquals(1, $chips['Favourites']);
        $this->assertEquals(2, $chips['Partial contacts']);
    }

    #[Test]
    public function it_leaves_the_number_off_a_chip_with_nobody_behind_it(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $this->contact($vault, 'Michael', 'Scott');

        $chips = collect(new ContactsViewModel(user: $user, vault: $vault)->scopeMenu()['entries'])
            ->pluck('count', 'label');

        $this->assertEquals(1, $chips['Everybody']);
        $this->assertNull($chips['Favourites']);
        $this->assertNull($chips['Partial contacts']);
    }

    #[Test]
    public function it_counts_the_vault_in_the_bar_whatever_the_list_is_showing(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $this->contact($vault, 'Michael', 'Scott');
        $this->contact($vault, 'Dwight', 'Schrute');

        $this->assertSame(
            2,
            new ContactsViewModel(user: $user, vault: $vault, query: 'schrute')->headcount(),
        );
    }

    #[Test]
    public function it_keeps_the_search_and_the_sort_while_a_chip_changes_the_filter(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $viewModel = new ContactsViewModel(
            user: $user,
            vault: $vault,
            query: 'schrute',
            sort: ContactSortEnum::Added,
            direction: SortDirectionEnum::Descending,
        );

        $favourites = collect($viewModel->scopeMenu()['entries'])->firstWhere('label', 'Favourites');

        $this->assertStringContainsString('query=schrute', $favourites['url']);
        $this->assertStringContainsString('sort=added', $favourites['url']);
        $this->assertStringContainsString('direction=desc', $favourites['url']);
        $this->assertFalse($favourites['checked']);
    }

    #[Test]
    public function it_counts_what_is_showing_against_what_the_vault_holds(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $this->contact($vault, 'Michael', 'Scott');
        $this->contact($vault, 'Dwight', 'Schrute');

        $everybody = new ContactsViewModel(user: $user, vault: $vault);
        $this->assertSame('', $everybody->resultLine());

        $narrowed = new ContactsViewModel(user: $user, vault: $vault, query: 'schrute');
        $this->assertNotSame('', $narrowed->resultLine());
    }

    #[Test]
    public function it_pages_at_the_size_asked_and_keeps_the_view_in_its_links(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        foreach (range(1, 3) as $number) {
            $this->contact($vault, "Schrute {$number}", 'Farms');
        }

        $this->app['request']->merge(['page' => 2, 'size' => 2, 'sort' => 'name', 'direction' => 'desc']);
        $second = new ContactsViewModel(user: $user, vault: $vault, sort: ContactSortEnum::Name, direction: SortDirectionEnum::Descending, size: 2);

        $this->assertSame(2, $second->contacts()->perPage());
        $this->assertSame(3, $second->contacts()->total());
        $this->assertCount(1, $second->groups()[0]['people']);
        $this->assertStringContainsString('size=2', (string) $second->contacts()->previousPageUrl());
        $this->assertStringContainsString('direction=desc', (string) $second->contacts()->previousPageUrl());
        $this->assertStringContainsString('size=2', $second->scopeMenu()['entries'][0]['url']);
        $this->assertStringContainsString('size=2', $second->headings()[0]['url']);

        $this->app['request']->merge(['page' => 1, 'size' => 'all']);
        $everybody = new ContactsViewModel(user: $user, vault: $vault, size: 'all');

        $this->assertCount(3, $everybody->groups()[0]['people']);
        $this->assertFalse($everybody->contacts()->hasPages());
        $this->assertStringNotContainsString('size=', $everybody->searchUrl());
    }

    #[Test]
    public function it_tells_a_favourite_run_apart_from_a_page_boundary_at_any_size(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        foreach (range(1, 3) as $number) {
            $this->contact($vault, "Stanley {$number}", 'Hudson', ['is_favourite' => true]);
        }

        $this->contact($vault, 'Dwight', 'Schrute');

        Paginator::currentPageResolver(fn (): int => 2);

        $groups = new ContactsViewModel(user: $user, vault: $vault, size: 2)->groups();

        $this->assertCount(2, $groups);
        $this->assertNull($groups[0]['label']);
        $this->assertCount(1, $groups[0]['people']);
        $this->assertCount(1, $groups[1]['people']);
    }

    #[Test]
    public function it_tells_an_empty_vault_apart_from_a_search_that_matched_nobody(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $empty = new ContactsViewModel(user: $user, vault: $vault);
        $this->assertTrue($empty->vaultIsEmpty());
        $this->assertFalse($empty->noResults());

        $this->contact($vault, 'Michael', 'Scott');

        $missed = new ContactsViewModel(user: $user, vault: $vault, query: 'Filippelli');
        $this->assertFalse($missed->vaultIsEmpty());
        $this->assertTrue($missed->noResults());
    }

    #[Test]
    public function it_reads_the_names_of_a_page_of_people_without_a_query_per_person(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $queriesFor = function (int $people) use ($user, $vault): int {
            Contact::query()->where('vault_id', $vault->id)->forceDelete();

            for ($index = 0; $index < $people; $index++) {
                $contact = $this->contact($vault, "Kevin{$index}", 'Malone');
                ContactNameRepresentation::factory()->transliteration()->create(['contact_id' => $contact->id, 'formatted_name' => "ケビン{$index}"]);
                ContactNameRepresentation::factory()->phonetic('ipa')->create(['contact_id' => $contact->id, 'formatted_name' => "ˈkɛvɪn{$index}"]);
            }

            DB::flushQueryLog();
            DB::enableQueryLog();
            new ContactsViewModel(user: $user, vault: $vault)->groups();
            $count = count(DB::getQueryLog());
            DB::disableQueryLog();

            return $count;
        };

        $queriesFor(1);

        $this->assertSame($queriesFor(3), $queriesFor(12));
    }

    #[Test]
    public function it_counts_the_people_found_only_once(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);
        $this->contact($vault, 'Dwight', 'Schrute');
        $this->contact($vault, 'Mose', 'Schrute', ['is_favourite' => true]);
        $this->contact($vault, 'Pam', 'Beesly');
        $viewModel = new ContactsViewModel(user: $user, vault: $vault, query: 'schrute');

        DB::enableQueryLog();
        $viewModel->groups();
        $total = $viewModel->contacts()->total();
        $counts = array_filter(DB::getQueryLog(), fn (array $query): bool => str_contains($query['query'], 'count(*)'));
        DB::disableQueryLog();

        $this->assertSame(2, $total);
        $this->assertCount(1, $counts);
    }

    /** @param  array<string, mixed>  $attributes */
    private function contact(Vault $vault, string $firstName, string $lastName, array $attributes = []): Contact
    {
        return Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $vault->account_id,
            'structure_version_id' => $vault->defaultTemplates()->sole()->structure_version_id,
            'first_name' => $firstName,
            'last_name' => $lastName,
            ...$attributes,
        ]);
    }

    private function vaultReadyForContacts(User $user): Vault
    {
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $template = Template::factory()->create([
            'account_id' => $user->account_id,
            'name' => 'Basic contact',
        ]);

        $version = StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id]);

        $template->structure->update(['published_version_id' => $version->id]);

        VaultDefaultTemplate::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'structure_version_id' => $version->id,
        ]);

        return $vault;
    }

    #[Test]
    public function it_files_a_letter_carrying_a_ring_with_its_plain_letter(): void
    {
        $user = $this->readerIn('de_DE');
        $vault = $this->vaultReadyForContacts($user);

        $this->contact($vault, 'Michael', 'Scott');
        $this->contact($vault, 'Anders', 'Ångström');
        $this->contact($vault, 'Angela', 'Martin');

        $this->assertSame(
            ['Ångström', 'Martin', 'Scott'],
            $this->surnamesOrderedFor($user, $vault),
        );
    }

    #[Test]
    public function it_reads_the_other_way_round_as_the_exact_reverse(): void
    {
        $user = $this->readerIn('fr_FR');
        $vault = $this->vaultReadyForContacts($user);

        $this->contact($vault, 'Dwight', 'Schrute');
        $this->contact($vault, 'Elodie', 'Élodie');
        $this->contact($vault, 'Erin', 'Erin');

        $ascending = $this->surnamesOrderedFor($user, $vault);
        $descending = $this->surnamesOrderedFor($user, $vault, SortDirectionEnum::Descending);

        $this->assertSame(array_reverse($ascending), $descending);
    }

    #[Test]
    public function it_shows_everybody_exactly_once_across_the_pages(): void
    {
        $user = $this->readerIn('fr_FR');
        $vault = $this->vaultReadyForContacts($user);

        for ($index = 1; $index <= 55; $index++) {
            $this->contact($vault, 'Erin', $index % 5 === 0 ? "Élodie {$index}" : "Bernard {$index}");
        }

        $seen = [];
        $page = 1;

        do {
            $this->app['request']->merge(['page' => $page]);
            $viewModel = new ContactsViewModel(user: $user, vault: $vault);

            foreach ($viewModel->groups() as $group) {
                foreach ($group['people'] as $person) {
                    $seen[] = $person['name'];
                }
            }

            $page++;
        } while ($viewModel->contacts()->hasMorePages());

        $this->assertSame(3, $page);

        $this->assertCount(55, $seen);
        $this->assertCount(55, array_unique($seen));
    }

    private function readerIn(string $locale): User
    {
        $user = User::factory()->create(['locale' => $locale]);
        $this->app->setLocale($locale);

        return $user;
    }

    /** @return array<int, string> */
    private function surnamesOrderedFor(User $user, Vault $vault, SortDirectionEnum $direction = SortDirectionEnum::Ascending): array
    {
        $viewModel = new ContactsViewModel(user: $user, vault: $vault, direction: $direction);

        $surnames = [];

        foreach ($viewModel->groups() as $group) {
            foreach ($group['people'] as $person) {
                $surnames[] = mb_substr($person['name'], mb_strpos($person['name'], ' ') + 1);
            }
        }

        return $surnames;
    }

    #[Test]
    public function it_finds_a_french_name_typed_without_its_accent(): void
    {
        $user = $this->readerIn('fr_FR');
        $vault = $this->vaultReadyForContacts($user);
        $this->contact($vault, 'Dwight', 'Élodie');

        $this->assertSame(['Élodie'], $this->surnamesMatching($user, $vault, 'elodie'));
    }

    #[Test]
    public function it_finds_a_german_name_typed_without_its_umlaut(): void
    {
        $user = $this->readerIn('de_DE');
        $vault = $this->vaultReadyForContacts($user);
        $this->contact($vault, 'Anna', 'Müller');

        $this->assertSame(['Müller'], $this->surnamesMatching($user, $vault, 'muller'));
    }

    #[Test]
    public function it_still_finds_a_name_typed_with_its_accent(): void
    {
        $user = $this->readerIn('fr_FR');
        $vault = $this->vaultReadyForContacts($user);
        $this->contact($vault, 'Dwight', 'Élodie');

        $this->assertSame(['Élodie'], $this->surnamesMatching($user, $vault, 'Élodie'));
    }

    #[Test]
    public function it_does_not_find_a_spanish_enye_typed_as_an_n_because_spanish_calls_it_another_letter(): void
    {
        $user = $this->readerIn('es_ES');
        $vault = $this->vaultReadyForContacts($user);
        $this->contact($vault, 'Carlos', 'Ñuñez');

        $this->assertSame([], $this->surnamesMatching($user, $vault, 'nunez'));
        $this->assertSame(['Ñuñez'], $this->surnamesMatching($user, $vault, 'ñuñez'));
    }

    #[Test]
    public function it_does_not_find_a_turkish_dotless_i_typed_as_a_dotted_one_because_turkish_calls_them_their_own(): void
    {
        $user = $this->readerIn('tr_TR');
        $vault = $this->vaultReadyForContacts($user);
        $this->contact($vault, 'Deniz', 'ışık');

        $this->assertSame([], $this->surnamesMatching($user, $vault, 'isik'));
        $this->assertSame(['ışık'], $this->surnamesMatching($user, $vault, 'ışık'));
    }

    #[Test]
    public function it_keeps_matching_anywhere_in_the_name_and_not_only_at_its_start(): void
    {
        $user = $this->readerIn('fr_FR');
        $vault = $this->vaultReadyForContacts($user);
        $this->contact($vault, 'Dwight', 'Bérnard');

        $this->assertSame(['Bérnard'], $this->surnamesMatching($user, $vault, 'rnard'));
    }

    #[Test]
    public function it_keeps_finding_somebody_by_their_nickname(): void
    {
        $user = $this->readerIn('fr_FR');
        $vault = $this->vaultReadyForContacts($user);
        $this->contact($vault, 'Michael', 'Scott', ['nickname' => 'Prison Mike']);

        $this->assertSame(['Scott'], $this->surnamesMatching($user, $vault, 'prison'));
    }

    /** @return array<int, string> */
    private function surnamesMatching(User $user, Vault $vault, string $term): array
    {
        $viewModel = new ContactsViewModel(user: $user, vault: $vault, query: $term);

        $surnames = [];

        foreach ($viewModel->groups() as $group) {
            foreach ($group['people'] as $person) {
                $surnames[] = mb_substr($person['name'], mb_strpos($person['name'], ' ') + 1);
            }
        }

        return $surnames;
    }

    #[Test]
    public function it_orders_the_list_exactly_as_the_collator_would(): void
    {
        $user = $this->readerIn('fr_FR');
        $vault = $this->vaultReadyForContacts($user);

        $surnames = ['Schrute', 'Élodie', 'Erin', 'Ångström', 'Œuvre', 'ñuñez', 'Zoe', 'Anzù'];

        foreach ($surnames as $surname) {
            $this->contact($vault, 'Reader', $surname);
        }

        $expected = new Collection($surnames)
            ->sortByCollator(fn (string $surname): string => mb_strtolower($surname))
            ->all();

        $this->assertSame($expected, $this->surnamesOrderedFor($user, $vault));
    }

    #[Test]
    public function it_shows_the_default_columns_until_the_vault_chooses_its_own(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $headings = new ContactsViewModel(user: $user, vault: $vault)->headings();

        $this->assertCount(4, $headings);
    }

    #[Test]
    public function it_writes_a_row_the_way_it_is_read(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $this->contact($vault, 'Dwight', 'Schrute');

        $person = new ContactsViewModel(user: $user, vault: $vault)->groups()[0]['people'][0];

        $this->assertEquals('Dwight Schrute', $person['name']);
        $this->assertFalse($person['isArchived']);
        $this->assertNull($person['avatarUrl']);
        $this->assertSame([[], [], []], array_column($person['cells'], 'values'));
        $this->assertSame(['—', '—'], array_slice(array_column($person['cells'], 'whenEmpty'), 0, 2));
    }

    #[Test]
    public function it_puts_the_favourites_first_under_a_heading_of_their_own(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $this->contact($vault, 'Pam', 'Beesly');
        $this->contact($vault, 'Michael', 'Scott', ['is_favourite' => true]);
        $this->contact($vault, 'Dwight', 'Schrute');

        $groups = new ContactsViewModel(user: $user, vault: $vault)->groups();

        $this->assertCount(2, $groups);
        $this->assertSame([1, 2], array_column($groups, 'count'));
        $this->assertEquals('Michael Scott', $groups[0]['people'][0]['name']);
        $this->assertFalse($groups[0]['people'][0]['showsStar']);
    }

    #[Test]
    public function it_does_not_split_a_list_holding_no_favourite_or_another_grouping(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $this->contact($vault, 'Pam', 'Beesly');
        $this->contact($vault, 'Michael', 'Scott', ['is_favourite' => true]);

        $everybody = new ContactsViewModel(user: $user, vault: $vault, query: 'Pam')->groups();
        $favourites = new ContactsViewModel(user: $user, vault: $vault, grouping: ContactGroupingEnum::Favourites)->groups();

        $this->assertSame([null], array_column($everybody, 'label'));
        $this->assertSame([null], array_column($favourites, 'label'));
        $this->assertTrue($favourites[0]['people'][0]['showsStar']);
    }

    #[Test]
    public function it_labels_the_first_page_after_the_favourites_without_loading_the_previous_contact(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $this->contact($vault, 'Michael', 'Scott', ['is_favourite' => true]);
        $dwight = $this->contact($vault, 'Dwight', 'Schrute');

        Paginator::currentPageResolver(fn (): int => 2);

        $loaded = [];
        Contact::retrieved(function (Contact $contact) use (&$loaded): void {
            $loaded[] = $contact->id;
        });

        $groups = new ContactsViewModel(user: $user, vault: $vault, size: 1)->groups();

        $this->assertSame('Everybody else', $groups[0]['label']);
        $this->assertSame([$dwight->id], $loaded);
    }

    #[Test]
    public function it_repeats_no_heading_when_a_page_opens_inside_a_run(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $this->contact($vault, 'Michael', 'Scott', ['is_favourite' => true]);

        foreach (range(1, 3) as $number) {
            $this->contact($vault, "Schrute {$number}", 'Farms');
        }

        Paginator::currentPageResolver(fn (): int => 2);

        $groups = new ContactsViewModel(user: $user, vault: $vault, size: 2)->groups();

        $this->assertCount(1, $groups);
        $this->assertNull($groups[0]['label']);
        $this->assertCount(2, $groups[0]['people']);
    }

    #[Test]
    public function it_leaves_out_a_hidden_column_and_one_no_template_supplies(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);
        $section = Section::factory()->create(['account_id' => $user->account_id]);

        ContactListColumn::factory()->create(['vault_id' => $vault->id, 'source' => ContactListColumnSourceEnum::Email, 'heading' => 'Where to write', 'position' => 1]);
        ContactListColumn::factory()->create(['vault_id' => $vault->id, 'source' => ContactListColumnSourceEnum::Phone, 'is_visible' => false, 'position' => 2]);
        ContactListColumn::factory()->field($section, 'sales_region')->create(['vault_id' => $vault->id, 'position' => 3]);

        $headings = new ContactsViewModel(user: $user, vault: $vault)->headings();

        $this->assertCount(2, $headings);
        $this->assertContains('Where to write', array_column($headings, 'label'));
    }

    #[Test]
    public function it_links_a_heading_to_its_order_and_says_which_way_the_list_runs(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $headings = new ContactsViewModel(user: $user, vault: $vault)->headings();

        $this->assertSame('ascending', $headings[0]['ariaSort']);
        $this->assertStringContainsString('sort=name&direction=desc', (string) $headings[0]['url']);
        $this->assertNull($headings[1]['url']);
        $this->assertNull($headings[3]['ariaSort']);
        $this->assertStringContainsString('sort=last-spoke&direction=desc', (string) $headings[3]['url']);
    }

    #[Test]
    public function it_narrows_the_grouping_to_the_categories_chosen_and_keeps_them_on_every_link(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);
        $list = ValueList::factory()->supplied(ValueListEnum::ContactCategories)->create(['account_id' => $user->account_id]);
        $sales = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Sales', 'position' => 1]);
        $accounting = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Accounting', 'position' => 2]);
        $field = Field::factory()->create(['type' => FieldTypeEnum::Multiselect, 'value_list_id' => $list->id]);

        $jim = $this->contact($vault, 'Jim', 'Halpert', ['is_favourite' => true]);
        $dwight = $this->contact($vault, 'Dwight', 'Schrute');
        $angela = $this->contact($vault, 'Angela', 'Martin', ['is_favourite' => true]);
        $this->contact($vault, 'Toby', 'Flenderson', ['is_favourite' => true]);
        $this->hold($jim, $field, [$sales->id]);
        $this->hold($dwight, $field, [$sales->id]);
        $this->hold($angela, $field, [$accounting->id]);

        $viewModel = new ContactsViewModel(
            user: $user,
            vault: $vault,
            grouping: ContactGroupingEnum::Favourites,
            categoryIds: [$sales->id],
        );

        $this->assertSame([$jim->id], $viewModel->contacts()->pluck('id')->all());
        $this->assertSame(
            [['Any category', null, false], ['Sales', 1, true], ['Accounting', 1, false]],
            array_map(fn (array $entry): array => [$entry['label'], $entry['count'], $entry['checked']], $viewModel->categoryMenu()['entries']),
        );
        $this->assertSame('Sales', $viewModel->categoryMenu()['label']);
        $this->assertStringNotContainsString('categories', $viewModel->categoryMenu()['entries'][1]['url']);
        $this->assertStringContainsString('categories%5B1%5D='.$accounting->id, $viewModel->categoryMenu()['entries'][2]['url']);
        $this->assertSame('2 categories', new ContactsViewModel(user: $user, vault: $vault, categoryIds: [$sales->id, $accounting->id])->categoryMenu()['label']);
        $this->assertStringContainsString('categories%5B0%5D='.$sales->id, $viewModel->scopeMenu()['entries'][0]['url']);
        $this->assertStringContainsString('categories%5B0%5D='.$sales->id, (string) $viewModel->headings()[0]['url']);
    }

    #[Test]
    public function it_narrows_the_list_to_the_living_or_the_deceased_and_keeps_the_choice_on_every_link(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);
        $jim = $this->contact($vault, 'Jim', 'Halpert');
        $david = $this->contact($vault, 'David', 'Wallace', ['is_deceased' => true]);

        $everybody = new ContactsViewModel(user: $user, vault: $vault);
        $deceased = new ContactsViewModel(user: $user, vault: $vault, lifeState: Contact::DECEASED);
        $living = new ContactsViewModel(user: $user, vault: $vault, lifeState: Contact::LIVING);

        $this->assertEqualsCanonicalizing([$jim->id, $david->id], $everybody->contacts()->pluck('id')->all());
        $this->assertSame([$david->id], $deceased->contacts()->pluck('id')->all());
        $this->assertSame([$jim->id], $living->contacts()->pluck('id')->all());
        $this->assertTrue(collect($deceased->groups())->flatMap(fn (array $group): array => $group['people'])->sole()['isDeceased']);
        $this->assertSame([false, false, true], array_column($deceased->lifeStateMenu()['entries'], 'checked'));
        $this->assertSame('Deceased', $deceased->lifeStateMenu()['label']);
        $this->assertSame('Living and deceased', $everybody->lifeStateMenu()['label']);
        $this->assertStringContainsString('deceased=deceased', $deceased->scopeMenu()['entries'][0]['url']);
        $this->assertStringContainsString('deceased=deceased', (string) $deceased->headings()[0]['url']);
        $this->assertStringNotContainsString('deceased=', $deceased->lifeStateMenu()['entries'][0]['url']);
    }

    #[Test]
    public function it_narrows_to_the_members_of_the_groups_chosen_and_counts_them_within_the_grouping(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);
        $jim = $this->contact($vault, 'Jim', 'Halpert');
        $pam = $this->contact($vault, 'Pam', 'Beesly', ['is_favourite' => true]);
        $ryan = $this->contact($vault, 'Ryan', 'Howard');
        $party = Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Party planning committee']);
        $branch = Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Scranton branch']);
        GroupMember::factory()->create(['group_id' => $party->id, 'contact_id' => $pam->id]);
        GroupMember::factory()->create(['group_id' => $branch->id, 'contact_id' => $pam->id]);
        GroupMember::factory()->create(['group_id' => $branch->id, 'contact_id' => $jim->id]);
        GroupMember::factory()->former()->create(['group_id' => $branch->id, 'contact_id' => $ryan->id]);

        $one = new ContactsViewModel(user: $user, vault: $vault, groupIds: [$party->id]);
        $both = new ContactsViewModel(user: $user, vault: $vault, groupIds: [$party->id, $branch->id]);
        $favourites = new ContactsViewModel(user: $user, vault: $vault, grouping: ContactGroupingEnum::Favourites);

        $this->assertSame([$pam->id], $one->contacts()->pluck('id')->all());
        $this->assertSame('Party planning committee', $one->groupMenu()['label']);
        $this->assertSame(
            [['Any group', null, false], ['Party planning committee', 1, true], ['Scranton branch', 2, false]],
            array_map(fn (array $entry): array => [$entry['label'], $entry['count'], $entry['checked']], $one->groupMenu()['entries']),
        );
        $this->assertStringNotContainsString('groups', $one->groupMenu()['entries'][1]['url']);
        $this->assertStringContainsString($party->uuid, $one->groupMenu()['entries'][2]['url']);
        $this->assertStringContainsString($branch->uuid, $one->groupMenu()['entries'][2]['url']);
        $this->assertStringContainsString($party->uuid, (string) $one->headings()[0]['url']);
        $this->assertSame([$party->uuid], $one->groupUuids());

        $this->assertEqualsCanonicalizing([$pam->id, $jim->id], $both->contacts()->pluck('id')->all());
        $this->assertSame('2 groups', $both->groupMenu()['label']);
        $this->assertStringNotContainsString('groups', $both->groupMenu()['entries'][0]['url']);

        $this->assertSame([1, 1], array_column(array_slice($favourites->groupMenu()['entries'], 1), 'count'));
    }

    #[Test]
    public function it_narrows_to_the_people_matching_both_a_group_and_a_category(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);
        $list = ValueList::factory()->supplied(ValueListEnum::ContactCategories)->create(['account_id' => $user->account_id]);
        $sales = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Sales']);
        $field = Field::factory()->create(['type' => FieldTypeEnum::Multiselect, 'value_list_id' => $list->id]);
        $jim = $this->contact($vault, 'Jim', 'Halpert');
        $dwight = $this->contact($vault, 'Dwight', 'Schrute');
        $pam = $this->contact($vault, 'Pam', 'Beesly');
        $this->hold($jim, $field, [$sales->id]);
        $this->hold($dwight, $field, [$sales->id]);
        $branch = Group::factory()->create(['vault_id' => $vault->id]);
        GroupMember::factory()->create(['group_id' => $branch->id, 'contact_id' => $jim->id]);
        GroupMember::factory()->create(['group_id' => $branch->id, 'contact_id' => $pam->id]);

        $viewModel = new ContactsViewModel(user: $user, vault: $vault, categoryIds: [$sales->id], groupIds: [$branch->id]);

        $this->assertSame([$jim->id], $viewModel->contacts()->pluck('id')->all());
    }

    #[Test]
    public function it_offers_no_group_menu_without_a_group_or_while_groups_are_withdrawn(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $this->assertNull(new ContactsViewModel(user: $user, vault: $vault)->groupMenu());

        Group::factory()->create(['vault_id' => $vault->id]);
        $this->assertNotNull(new ContactsViewModel(user: $user, vault: $vault)->groupMenu());

        Feature::for($user->account)->deactivate('groups');
        Feature::flushCache();

        $this->assertNull(new ContactsViewModel(user: $user, vault: $vault)->groupMenu());
    }

    #[Test]
    public function it_clears_every_dropdown_and_keeps_the_search_and_the_sort(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $narrowed = new ContactsViewModel(
            user: $user,
            vault: $vault,
            query: 'schrute',
            grouping: ContactGroupingEnum::Favourites,
            sort: ContactSortEnum::Added,
            direction: SortDirectionEnum::Descending,
            categoryIds: [7],
            lifeState: Contact::DECEASED,
        );

        $this->assertFalse(new ContactsViewModel(user: $user, vault: $vault, query: 'schrute')->hasFilters());
        $this->assertTrue($narrowed->hasFilters());
        $this->assertSame(
            route('contacts.index', ['vault' => $vault, 'filter' => 'all', 'query' => 'schrute', 'sort' => 'added', 'direction' => 'desc']),
            $narrowed->clearUrl(),
        );
    }

    #[Test]
    public function it_offers_the_active_categories_in_the_order_of_the_list(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);
        $list = ValueList::factory()->supplied(ValueListEnum::ContactCategories)->create(['account_id' => $user->account_id]);
        $accounting = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Accounting', 'position' => 2]);
        $sales = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Sales', 'position' => 1]);
        ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'Annex', 'position' => 3, 'is_active' => false]);

        $this->assertSame(
            [['id' => $sales->id, 'label' => 'Sales'], ['id' => $accounting->id, 'label' => 'Accounting']],
            new ContactsViewModel(user: $user, vault: $vault)->menuCategories(),
        );
    }

    #[Test]
    public function it_words_a_change_of_category_and_what_its_undo_puts_back(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $change = new ContactsViewModel(user: $user, vault: $vault, categoryChange: [
            'category' => 'Sales',
            'changed' => 2,
            'unchanged' => ['Their template has no category field.'],
            'previous' => ['jim-uuid' => [4], 'dwight-uuid' => []],
        ])->categoryChange();

        $this->assertSame('2 people moved to Sales', $change['line']);
        $this->assertSame('1 person was left as they were. Their template has no category field.', $change['unchangedLine']);
        $this->assertSame(
            [['contact' => 'jim-uuid', 'categories' => [4]], ['contact' => 'dwight-uuid', 'categories' => []]],
            $change['restorations'],
        );
    }

    #[Test]
    public function it_words_the_removal_of_a_category(): void
    {
        $user = User::factory()->create();
        $vault = $this->vaultReadyForContacts($user);

        $change = new ContactsViewModel(user: $user, vault: $vault, categoryChange: [
            'category' => null,
            'changed' => 1,
            'unchanged' => [],
            'previous' => ['pam-uuid' => [3]],
        ])->categoryChange();

        $this->assertSame('Category removed from 1 person', $change['line']);
        $this->assertNull($change['unchangedLine']);
    }

    /** @param  list<int>  $itemIds */
    private function hold(Contact $contact, Field $field, array $itemIds): void
    {
        FieldValue::factory()->create([
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'value_string' => null,
            'value_list_item_ids' => $itemIds,
        ]);
    }
}
