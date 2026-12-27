<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\DatePrecisionEnum;
use App\Enums\DefaultFieldEnum;
use App\Enums\RelationshipTypeEnum;
use App\Models\Contact;
use App\Models\FieldValue;
use App\Models\Relationship;
use App\Models\RelationshipType;
use App\Models\Vault;
use App\ViewModels\Vaults\ImmediateFamilyBlock;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ImmediateFamilyBlockTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_children_of_a_contact(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');
        $child = $this->personIn($vault, 'Pam', 'Beesly');

        $this->parentage($vault, $michael, $child);

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now());

        $this->assertSame(1, $block->childCount());
        $this->assertSame('Pam Beesly', $block->children()[0]['name']);
        $this->assertSame(
            route('contacts.show', ['vault' => $vault, 'contact' => $child]),
            $block->children()[0]['url'],
        );
    }

    #[Test]
    public function it_lists_every_current_partner(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');
        $holly = $this->personIn($vault, 'Holly', 'Flax');
        $jan = $this->personIn($vault, 'Jan', 'Levinson');

        $this->romance($vault, $michael, $holly);
        $this->romance($vault, $jan, $michael);

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now());

        $this->assertSame(2, $block->currentPartnerCount());
        $this->assertSame(
            ['Holly Flax', 'Jan Levinson'],
            array_column($block->currentPartners(), 'name'),
        );
    }

    #[Test]
    public function it_marks_a_deceased_partner_without_a_current_age_and_drops_current_from_the_heading(): void
    {
        $vault = Vault::factory()->create();
        $jan = $this->personIn($vault, 'Jan', 'Levinson');
        $david = $this->personIn($vault, 'David', 'Wallace');
        $david->update(['is_deceased' => true, 'deceased_on' => '2024-03-04', 'deceased_date_precision' => DatePrecisionEnum::Day]);
        $this->birthday($david, '1958-06-12');
        $this->romance($vault, $jan, $david);

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $jan, today: CarbonImmutable::now());
        $row = $block->currentPartners()[0];

        $this->assertSame('Partner', $block->partnerHeading());
        $this->assertSame('Deceased · 1958–2024', $row['deceased']);
        $this->assertNull($row['age']);
    }

    #[Test]
    public function it_keeps_current_partner_while_one_partner_is_living(): void
    {
        $vault = Vault::factory()->create();
        $jan = $this->personIn($vault, 'Jan', 'Levinson');
        $michael = $this->personIn($vault, 'Michael', 'Scott');
        $this->romance($vault, $jan, $michael);

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $jan, today: CarbonImmutable::now());

        $this->assertSame('Current partner', $block->partnerHeading());
        $this->assertNull($block->currentPartners()[0]['deceased']);
    }

    #[Test]
    public function it_orders_each_list_by_name(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');

        foreach ([['Dwight', 'Schrute'], ['Pam', 'Beesly'], ['Jim', 'Halpert']] as [$first, $last]) {
            $this->parentage($vault, $michael, $this->personIn($vault, $first, $last));
        }

        $this->assertSame(
            ['Pam Beesly', 'Jim Halpert', 'Dwight Schrute'],
            array_column((new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now()))->children(), 'name'),
        );
    }

    #[Test]
    public function it_names_a_child_written_down_without_a_name_the_way_the_rest_of_the_product_does(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');
        $child = Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $vault->account_id,
            'first_name' => null,
            'last_name' => null,
        ]);

        $this->parentage($vault, $michael, $child);

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now());

        $this->assertSame($child->name, $block->children()[0]['name']);
    }

    #[Test]
    public function it_offers_no_way_through_to_somebody_who_is_only_a_name(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');
        $child = Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $vault->account_id,
            'first_name' => 'Jack',
            'last_name' => null,
            'is_partial' => true,
        ]);

        $this->parentage($vault, $michael, $child);

        $row = (new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now()))->children()[0];

        $this->assertSame('Jack', $row['name']);
        $this->assertNull($row['url']);
    }

    #[Test]
    public function it_reads_the_age_of_somebody_whose_birthday_carries_a_year(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');
        $child = $this->personIn($vault, 'Pam', 'Beesly');

        $this->parentage($vault, $michael, $child);
        $this->birthday($child, now()->subYears(22)->subMonth()->format('Y-m-d'));

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now());

        $this->assertSame(22, $block->children()[0]['age']);
    }

    #[Test]
    public function it_reads_no_age_when_the_birthday_year_is_unknown(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');
        $child = $this->personIn($vault, 'Pam', 'Beesly');

        $this->parentage($vault, $michael, $child);
        $this->birthday($child, '1900-03-15', yearIsUnknown: true);

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now());

        $this->assertNull($block->children()[0]['age']);
    }

    #[Test]
    public function it_reads_no_age_when_no_birthday_is_recorded(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');

        $this->parentage($vault, $michael, $this->personIn($vault, 'Pam', 'Beesly'));

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now());

        $this->assertNull($block->children()[0]['age']);
    }

    #[Test]
    public function it_holds_nothing_when_no_family_is_written_down(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now());

        $this->assertTrue($block->holdsNothing());
        $this->assertSame(0, $block->childCount());
        $this->assertSame(0, $block->currentPartnerCount());
    }

    #[Test]
    public function it_opens_the_form_on_the_partner_type_and_on_the_parent_type_from_either_side(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');
        $partner = RelationshipType::factory()->system(RelationshipTypeEnum::Partner)->create(['account_id' => $vault->account_id, 'position' => 1]);
        RelationshipType::factory()->system(RelationshipTypeEnum::Spouse)->create(['account_id' => $vault->account_id, 'position' => 2]);
        $parentage = RelationshipType::factory()->system(RelationshipTypeEnum::ParentChild)->create(['account_id' => $vault->account_id]);

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now());

        $this->assertSame(route('contacts.relationships.new', ['vault' => $vault, 'contact' => $michael, 'type' => $partner->id]), $block->addPartnerUrl());
        $this->assertSame(route('contacts.relationships.new', ['vault' => $vault, 'contact' => $michael, 'type' => $parentage->id]), $block->addChildUrl());
        $this->assertSame(route('contacts.relationships.new', ['vault' => $vault, 'contact' => $michael, 'type' => $parentage->id, 'swapped' => 1]), $block->addParentUrl());
    }

    #[Test]
    public function it_opens_the_form_without_a_type_when_the_account_no_longer_offers_one(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');
        RelationshipType::factory()->system(RelationshipTypeEnum::Partner)->inactive()->create(['account_id' => $vault->account_id]);

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now());

        $this->assertSame(route('contacts.relationships.new', ['vault' => $vault, 'contact' => $michael]), $block->addPartnerUrl());
        $this->assertSame(route('contacts.relationships.new', ['vault' => $vault, 'contact' => $michael]), $block->addChildUrl());
        $this->assertSame(route('contacts.relationships.new', ['vault' => $vault, 'contact' => $michael]), $block->addParentUrl());
    }

    #[Test]
    public function it_names_the_contact_by_first_name_and_draws_their_initials_from_the_whole_name(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now());

        $this->assertSame('Michael', $block->contactName());
        $this->assertSame($michael->name, $block->contactFullName());
        $this->assertNull($block->contactAvatarUrl());
    }

    #[Test]
    public function it_lists_the_parents_of_a_contact_ordered_by_surname(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');
        $robert = $this->personIn($vault, 'Robert', 'California');
        $holly = $this->personIn($vault, 'Holly', 'Flax');

        $this->parentage($vault, $robert, $michael);
        $this->parentage($vault, $holly, $michael);

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now());

        $this->assertSame(2, $block->parentCount());
        $this->assertSame(['Robert California', 'Holly Flax'], array_column($block->parents(), 'name'));
        $this->assertSame(
            route('contacts.show', ['vault' => $vault, 'contact' => $robert]),
            $block->parents()[0]['url'],
        );
    }

    #[Test]
    public function it_offers_no_way_through_to_a_parent_who_is_only_a_name(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');
        $father = Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $vault->account_id,
            'first_name' => 'Father1',
            'last_name' => null,
            'is_partial' => true,
        ]);

        $this->parentage($vault, $father, $michael);

        $row = (new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now()))->parents()[0];

        $this->assertSame('Father1', $row['name']);
        $this->assertNull($row['url']);
    }

    #[Test]
    public function it_does_not_hold_nothing_when_only_a_parent_is_written_down(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');

        $this->parentage($vault, $this->personIn($vault, 'Robert', 'California'), $michael);

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now());

        $this->assertFalse($block->holdsNothing());
        $this->assertSame(0, $block->childCount());
        $this->assertSame(0, $block->currentPartnerCount());
    }

    #[Test]
    public function it_lists_a_parent_whose_link_ended_and_leaves_out_grandparents_and_siblings(): void
    {
        $vault = Vault::factory()->create();
        $michael = $this->personIn($vault, 'Michael', 'Scott');
        $robert = $this->personIn($vault, 'Robert', 'California');
        $grandparent = $this->personIn($vault, 'Old', 'California');
        $sibling = $this->personIn($vault, 'Pam', 'Beesly');

        Relationship::factory()->parentage()->ended()->create([
            'vault_id' => $vault->id,
            'account_id' => $vault->account_id,
            'contact_a_id' => $robert->id,
            'contact_b_id' => $michael->id,
        ]);
        $this->parentage($vault, $grandparent, $robert);
        $this->parentage($vault, $robert, $sibling);

        $block = new ImmediateFamilyBlock(vault: $vault, contact: $michael, today: CarbonImmutable::now());

        $this->assertSame(['Robert California'], array_column($block->parents(), 'name'));
        $this->assertSame([], $block->children());
    }

    #[Test]
    public function it_asks_the_database_no_more_often_for_twenty_people_than_for_one(): void
    {
        $vault = Vault::factory()->create();

        $one = $this->personIn($vault, 'Michael', 'Scott');
        $this->parentage($vault, $one, $this->personIn($vault, 'Pam', 'Beesly'));
        $this->parentage($vault, $this->personIn($vault, 'Holly', 'Flax'), $one);

        $many = $this->personIn($vault, 'Robert', 'California');

        for ($index = 0; $index < 20; $index++) {
            $child = $this->personIn($vault, "Child{$index}", 'California');
            $this->parentage($vault, $many, $child);
            $this->birthday($child, '1990-01-01');

            $parent = $this->personIn($vault, "Parent{$index}", 'California');
            $this->parentage($vault, $parent, $many);
            $this->birthday($parent, '1960-01-01');
        }

        $this->warmTheAccountPreferences($vault, $one);

        $this->assertSame($this->queriesDrawing($vault, $one), $this->queriesDrawing($vault, $many));
    }

    /**
     * The first URL built in a request asks the account once whether it writes
     * readable addresses. That lookup is per request rather than per person, so
     * it is drawn here before either measurement rather than counted against
     * whichever list happens to run first.
     */
    private function warmTheAccountPreferences(Vault $vault, Contact $contact): void
    {
        new ImmediateFamilyBlock(vault: $vault, contact: $contact, today: CarbonImmutable::now())->children();
    }

    private function queriesDrawing(Vault $vault, Contact $contact): int
    {
        $block = new ImmediateFamilyBlock(vault: $vault, contact: $contact, today: CarbonImmutable::now());

        DB::flushQueryLog();
        DB::enableQueryLog();

        $block->parents();
        $block->children();
        $block->currentPartners();

        $count = count(DB::getRawQueryLog());

        DB::disableQueryLog();

        return $count;
    }

    private function personIn(Vault $vault, string $first, string $last): Contact
    {
        return Contact::factory()->create([
            'vault_id' => $vault->id,
            'account_id' => $vault->account_id,
            'first_name' => $first,
            'last_name' => $last,
        ]);
    }

    private function parentage(Vault $vault, Contact $parent, Contact $child): void
    {
        Relationship::factory()->parentage()->create([
            'vault_id' => $vault->id,
            'account_id' => $vault->account_id,
            'contact_a_id' => $parent->id,
            'contact_b_id' => $child->id,
        ]);
    }

    private function romance(Vault $vault, Contact $one, Contact $other): void
    {
        Relationship::factory()->romantic()->create([
            'vault_id' => $vault->id,
            'account_id' => $vault->account_id,
            'contact_a_id' => $one->id,
            'contact_b_id' => $other->id,
        ]);
    }

    private function birthday(Contact $contact, string $date, bool $yearIsUnknown = false): void
    {
        FieldValue::factory()->recurringDate($date)->create([
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_key' => DefaultFieldEnum::Birthday->value,
            'year_is_unknown' => $yearIsUnknown,
        ]);
    }
}
