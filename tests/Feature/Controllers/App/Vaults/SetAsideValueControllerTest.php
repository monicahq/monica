<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\StructureVersion;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SetAsideValueControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_what_the_structure_stopped_asking_for(): void
    {
        $user = User::factory()->create();
        $contact = $this->contactOf($user);
        $this->setAside($contact, 'Twisted it skiing');

        $this->actingAs($user)
            ->get(route('contacts.setAside.index', ['vault' => $contact->vault, 'contact' => $contact]))
            ->assertStatus(200)
            ->assertSee('Twisted it skiing');
    }

    #[Test]
    public function it_dates_an_unused_answer_in_the_time_zone_of_the_user(): void
    {
        $user = User::factory()->create(['timezone' => 'Asia/Tokyo']);
        $contact = $this->contactOf($user);
        $this->setAside($contact, 'Twisted it skiing')->update(['detached_at' => '2026-12-30 20:00:00']);

        $this->actingAs($user)
            ->get(route('contacts.setAside.index', ['vault' => $contact->vault, 'contact' => $contact]))
            ->assertSee('December 31, 2026')
            ->assertDontSee('December 30, 2026');
    }

    #[Test]
    public function it_leaves_out_what_is_still_on_the_page(): void
    {
        $user = User::factory()->create();
        $contact = $this->contactOf($user);
        $field = Field::factory()->create(['account_id' => $user->account_id, 'label' => 'Knee']);
        FieldValue::factory()->create([
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'value_string' => 'Still asked about',
        ]);

        $this->actingAs($user)
            ->get(route('contacts.setAside.index', ['vault' => $contact->vault, 'contact' => $contact]))
            ->assertStatus(200)
            ->assertDontSee('Still asked about');
    }

    #[Test]
    public function it_says_so_when_nothing_has_been_set_aside(): void
    {
        $user = User::factory()->create();
        $contact = $this->contactOf($user);

        $this->actingAs($user)
            ->get(route('contacts.setAside.index', ['vault' => $contact->vault, 'contact' => $contact]))
            ->assertStatus(200);
    }

    private function contactOf(User $user): Contact
    {
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'structure_version_id' => StructureVersion::factory()->published()->create([
                'account_id' => $user->account_id,
            ]),
            'first_name' => 'Michael',
            'last_name' => 'Scott',
        ]);
    }

    private function setAside(Contact $contact, string $value): FieldValue
    {
        $field = Field::factory()->create(['account_id' => $contact->account_id, 'label' => 'Knee']);

        return FieldValue::factory()->detached()->create([
            'account_id' => $contact->account_id,
            'vault_id' => $contact->vault_id,
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'field_key' => $field->key,
            'value_string' => $value,
        ]);
    }
}
