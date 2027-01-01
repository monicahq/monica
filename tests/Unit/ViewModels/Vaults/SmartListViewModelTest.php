<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Models\Contact;
use App\Models\ContactListColumn;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\SmartListViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SmartListViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_only_the_people_who_meet_the_conditions(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $this->contact($user, $vault, 'Pam', favourite: true);
        $this->contact($user, $vault, 'Angela', favourite: true);
        $this->contact($user, $vault, 'Toby');
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id]);

        $viewModel = new SmartListViewModel(user: $user, smartList: $smartList);

        $this->assertSame(2, $viewModel->headcount());
        $this->assertSame('2 people match.', $viewModel->countLine());
        $this->assertSame(['Angela', 'Pam'], $viewModel->contacts()->getCollection()->pluck('first_name')->sort()->values()->all());
    }

    #[Test]
    public function it_narrows_the_people_shown_by_a_search_without_changing_the_definition(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $this->contact($user, $vault, 'Pam', favourite: true);
        $this->contact($user, $vault, 'Angela', favourite: true);
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id]);
        $definition = $smartList->definition;

        $viewModel = new SmartListViewModel(user: $user, smartList: $smartList, query: 'Pam');

        $this->assertSame(2, $viewModel->headcount());
        $this->assertSame(['Pam'], $viewModel->contacts()->getCollection()->pluck('first_name')->all());
        $this->assertEquals($definition, $smartList->refresh()->definition);
    }

    #[Test]
    public function it_shows_nobody_and_says_why_when_the_list_is_on_hold(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $this->contact($user, $vault, 'Pam', favourite: true);
        $smartList = SmartList::factory()->create([
            'vault_id' => $vault->id,
            'definition' => ['match' => 'all', 'conditions' => [['criterion' => 'template', 'operator' => 'is', 'value' => '00000000-0000-0000-0000-000000000000']]],
        ]);

        $viewModel = new SmartListViewModel(user: $user, smartList: $smartList);

        $this->assertTrue($viewModel->isOnHold());
        $this->assertTrue($viewModel->holdsNobody());
        $this->assertNotSame([], $viewModel->onHoldReasons());
        $this->assertSame('', $viewModel->countLine());
    }

    #[Test]
    public function it_leaves_out_the_columns_the_list_hides(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $shown = ContactListColumn::factory()->create(['vault_id' => $vault->id, 'position' => 1]);
        $hidden = ContactListColumn::factory()->create(['vault_id' => $vault->id, 'position' => 2]);
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'hidden_column_ids' => [$hidden->id]]);

        $viewModel = new SmartListViewModel(user: $user, smartList: $smartList);

        $this->assertSame([$shown->id], array_map(fn (ContactListColumn $column): int => $column->id, $viewModel->columns()));
        $this->assertSame([true, false], array_column($viewModel->columnChoices(), 'isShown'));
    }

    /** @return array{0: User, 1: Vault} */
    private function vaultOfSomebody(): array
    {
        $user = User::factory()->create();

        return [$user, Vault::factory()->create(['account_id' => $user->account_id])];
    }

    private function contact(User $user, Vault $vault, string $firstName, bool $favourite = false): Contact
    {
        return Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'first_name' => $firstName,
            'is_favourite' => $favourite,
        ]);
    }
}
