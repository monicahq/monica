<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Actions\CreateDefaultValueLists;
use App\Enums\DefaultFieldEnum;
use App\Enums\DefaultTemplateEnum;
use App\Jobs\CreateDefaultTemplate;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\ContactProfilesBlock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactProfilesBlockTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_profiles_naming_the_contact_with_what_they_are_to_it(): void
    {
        [$user, $vault] = $this->accountWithAnimals();
        $angela = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Angela']);
        $sprinkles = $this->animal($user, $vault, 'Sprinkles');
        $bandit = $this->animal($user, $vault, 'Bandit');
        $this->caregiver($sprinkles, $angela, 'Owner');
        $this->caregiver($bandit, $angela, 'Sitter');

        $profiles = new ContactProfilesBlock(contact: $angela)->profiles();

        $this->assertSame(['Bandit', 'Sprinkles'], array_column($profiles, 'name'));
        $this->assertSame('People linked to the animal · Owner', $profiles[1]['detail']);
        $this->assertSame('Animal', $profiles[1]['type']);
        $this->assertSame(
            route('entities.show', ['vault' => $vault, 'entityType' => $sprinkles->entityType, 'entity' => $sprinkles]),
            $profiles[1]['url'],
        );
    }

    #[Test]
    public function it_leaves_out_a_profile_whose_value_a_change_of_template_set_aside(): void
    {
        [$user, $vault] = $this->accountWithAnimals();
        $angela = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $sprinkles = $this->animal($user, $vault, 'Sprinkles');
        $this->caregiver($sprinkles, $angela, 'Owner')->update(['is_detached' => true]);

        $this->assertTrue(new ContactProfilesBlock(contact: $angela)->isEmpty());
    }

    #[Test]
    public function it_orders_the_profiles_by_type_then_by_name(): void
    {
        [$user, $vault] = $this->accountWithAnimals();
        $angela = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $giftIdeas = $this->giftIdeas($user);
        $this->caregiver($this->animal($user, $vault, 'Sprinkles'), $angela, 'Owner');
        $this->caregiver($this->animal($user, $vault, 'Bandit'), $angela, 'Owner');
        $this->caregiver($this->profile($user, $vault, $giftIdeas, 'Cat calendar'), $angela, 'For');

        $profiles = new ContactProfilesBlock(contact: $angela)->profiles();

        $this->assertSame(['Bandit', 'Sprinkles', 'Cat calendar'], array_column($profiles, 'name'));
    }

    #[Test]
    public function it_offers_the_types_naming_the_contact_with_their_count(): void
    {
        [$user, $vault] = $this->accountWithAnimals();
        $angela = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $giftIdeas = $this->giftIdeas($user);
        EntityType::factory()->create(['account_id' => $user->account_id, 'name_plural' => 'Watch lists']);
        $sprinkles = $this->animal($user, $vault, 'Sprinkles');
        $this->caregiver($sprinkles, $angela, 'Owner');
        $this->caregiver($this->animal($user, $vault, 'Bandit'), $angela, 'Owner');
        $this->caregiver($this->profile($user, $vault, $giftIdeas, 'Cat calendar'), $angela, 'For');

        $types = new ContactProfilesBlock(contact: $angela)->types();

        $this->assertSame([
            ['id' => $sprinkles->entityType->uuid, 'name' => $sprinkles->entityType->name_plural, 'count' => 2],
            ['id' => $giftIdeas->uuid, 'name' => 'Gift ideas', 'count' => 1],
        ], $types);
    }

    #[Test]
    public function it_offers_no_type_when_every_profile_is_of_the_same_one(): void
    {
        [$user, $vault] = $this->accountWithAnimals();
        $angela = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $this->caregiver($this->animal($user, $vault, 'Sprinkles'), $angela, 'Owner');

        $this->assertSame([], new ContactProfilesBlock(contact: $angela)->types());
    }

    /** @return array{0: User, 1: Vault} */
    private function accountWithAnimals(): array
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        new CreateDefaultValueLists(user: $user)->execute();
        new CreateDefaultTemplate(user: $user, supplied: DefaultTemplateEnum::Animal)->handle();

        return [$user, $vault];
    }

    private function giftIdeas(User $user): EntityType
    {
        return EntityType::factory()->create([
            'account_id' => $user->account_id,
            'name_plural' => 'Gift ideas',
            'position' => 50,
        ]);
    }

    private function animal(User $user, Vault $vault, string $name): Entity
    {
        $animals = EntityType::query()->where('account_id', $user->account_id)->orderBy('id')->firstOrFail();

        return $this->profile($user, $vault, $animals, $name);
    }

    private function profile(User $user, Vault $vault, EntityType $type, string $name): Entity
    {
        return Entity::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'entity_type_id' => $type->id,
            'structure_version_id' => Template::query()->where('slug', DefaultTemplateEnum::Animal->value)->sole()->publishedVersion->id,
            'name' => $name,
        ]);
    }

    private function caregiver(Entity $animal, Contact $contact, string $role): FieldValue
    {
        $row = FieldValueRow::factory()->create([
            'account_id' => $animal->account_id,
            'valuable_type' => Entity::class,
            'valuable_id' => $animal->id,
            'field_id' => $this->field(DefaultFieldEnum::Caregivers)->id,
        ]);

        FieldValue::factory()->create([
            'account_id' => $animal->account_id,
            'vault_id' => $animal->vault_id,
            'valuable_type' => Entity::class,
            'valuable_id' => $animal->id,
            'field_id' => $this->field(DefaultFieldEnum::CaregiverRole)->id,
            'field_value_row_id' => $row->id,
            'value_string' => $role,
        ]);

        return FieldValue::factory()->create([
            'account_id' => $animal->account_id,
            'vault_id' => $animal->vault_id,
            'valuable_type' => Entity::class,
            'valuable_id' => $animal->id,
            'field_id' => $this->field(DefaultFieldEnum::CaregiverPerson)->id,
            'field_value_row_id' => $row->id,
            'value_string' => null,
            'related_contact_id' => $contact->id,
        ]);
    }

    private function field(DefaultFieldEnum $field): Field
    {
        return Field::query()->where('key', $field->value)->sole();
    }
}
