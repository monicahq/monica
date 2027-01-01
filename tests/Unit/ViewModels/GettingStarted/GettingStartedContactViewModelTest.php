<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\GettingStarted;

use App\Enums\GettingStartedStepEnum;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\GettingStarted\GettingStartedContactViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class GettingStartedContactViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_offers_the_contacts_of_the_vault_with_the_user_first_and_nobody_archived(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Angela', 'last_name' => 'Martin']);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Pam', 'last_name' => 'Beesly', 'is_me' => true]);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Ryan', 'last_name' => 'Howard', 'is_archived' => true]);
        Contact::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id, 'first_name' => 'Jan', 'last_name' => 'Levinson']);

        $contacts = $this->contactsFor($user, $vault, GettingStartedStepEnum::FirstRelationship);

        $this->assertSame(['Pam Beesly', 'Angela Martin'], array_column($contacts, 'name'));
        $this->assertSame([true, false], array_column($contacts, 'isMe'));
    }

    #[Test]
    public function each_contact_leads_to_the_form_of_the_step(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['vault_id' => $vault->id]);

        $this->assertSame(
            route('contacts.relationships.new', ['vault' => $vault, 'contact' => $jim]),
            $this->contactsFor($user, $vault, GettingStartedStepEnum::FirstRelationship)[0]['url'],
        );
        $this->assertSame(
            route('contacts.reminders.new', ['vault' => $vault, 'contact' => $jim]),
            $this->contactsFor($user, $vault, GettingStartedStepEnum::FirstManualReminder)[0]['url'],
        );
    }

    #[Test]
    public function it_narrows_the_contacts_to_what_is_typed(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Jim', 'last_name' => 'Halpert']);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Dwight', 'last_name' => 'Schrute']);

        $contacts = $this->contactsFor($user, $vault, GettingStartedStepEnum::FirstRelationship, 'halp');

        $this->assertSame(['Jim Halpert'], array_column($contacts, 'name'));
    }

    /** @return list<array{name: string, isMe: bool, url: string}> */
    private function contactsFor(User $user, Vault $vault, GettingStartedStepEnum $step, string $query = ''): array
    {
        return new GettingStartedContactViewModel(user: $user, vault: $vault, step: $step, query: $query)->contacts();
    }
}
