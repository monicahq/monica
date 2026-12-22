<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Vaults;

use App\Models\Contact;
use App\Models\Relationship;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ImmediateFamilyTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Vault $vault;

    private Contact $michael;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->vault = Vault::factory()->create(['account_id' => $this->user->account_id]);
        $this->michael = $this->personIn('Michael', 'Scott');
    }

    #[Test]
    public function it_names_the_block_and_offers_the_way_to_record_a_relationship(): void
    {
        $this->parentage($this->michael, $this->personIn('Pam', 'Beesly'));

        $this->overview()
            ->assertSee(route('contacts.relationships.new', ['vault' => $this->vault, 'contact' => $this->michael]));
    }

    #[Test]
    public function it_names_a_parent_instead_of_drawing_the_empty_family(): void
    {
        $this->parentage($this->personIn('Robert', 'California'), $this->michael);

        $this->overview()
            ->assertSee('Robert California')
            ->assertSee('No children recorded')
            ->assertDontSee('Add a parent')
            ->assertSee(route('contacts.relationships.new', ['vault' => $this->vault, 'contact' => $this->michael]));
    }

    #[Test]
    public function it_offers_to_add_a_parent_when_nobody_is_recorded(): void
    {
        $this->overview()->assertSee('Add a parent');
    }

    #[Test]
    public function it_does_not_name_somebody_whose_partnership_ended(): void
    {
        $jan = $this->personIn('Jan', 'Levinson');

        Relationship::factory()->romantic()->ended()->create([
            'vault_id' => $this->vault->id,
            'account_id' => $this->vault->account_id,
            'contact_a_id' => $this->michael->id,
            'contact_b_id' => $jan->id,
        ]);

        $this->overview()->assertDontSee('Jan Levinson');
    }

    private function overview(): TestResponse
    {
        return $this->actingAs($this->user)
            ->get(route('contacts.show', ['vault' => $this->vault, 'contact' => $this->michael]))
            ->assertStatus(200);
    }

    private function personIn(string $first, string $last): Contact
    {
        return Contact::factory()->create([
            'account_id' => $this->user->account_id,
            'vault_id' => $this->vault->id,
            'first_name' => $first,
            'last_name' => $last,
        ]);
    }

    private function parentage(Contact $parent, Contact $child): void
    {
        Relationship::factory()->parentage()->create([
            'vault_id' => $this->vault->id,
            'account_id' => $this->vault->account_id,
            'contact_a_id' => $parent->id,
            'contact_b_id' => $child->id,
        ]);
    }
}
