<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateSmartList;
use App\Enums\UserActionEnum;
use App\Enums\VaultColourEnum;
use App\Jobs\LogUserAction;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CreateSmartListTest extends TestCase
{
    use RefreshDatabase;

    private const array FAVOURITES = ['match' => 'all', 'conditions' => [['criterion' => 'favourite', 'operator' => 'is_true']]];

    #[Test]
    public function it_saves_a_list_after_the_others(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        SmartList::factory()->create(['vault_id' => $vault->id, 'position' => 1]);

        $smartList = $this->create($user, $vault, name: ' <b>Party planning committee</b> ');

        $this->assertInstanceOf(SmartList::class, $smartList);
        $this->assertDatabaseHas('smart_lists', [
            'id' => $smartList->id,
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'name' => 'Party planning committee',
            'icon' => 'star',
            'colour' => VaultColourEnum::Teal->value,
            'position' => 2,
        ]);
        $this->assertEquals(self::FAVOURITES, $smartList->refresh()->definition);
        $this->assertNull($smartList->template_ids);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::SmartListCreation
                && $job->parameters === ['name' => 'Party planning committee'],
        );
    }

    #[Test]
    public function it_refuses_a_definition_with_something_left_to_complete(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->expectException(ValidationException::class);

        $this->create($user, $vault, definition: ['match' => 'all', 'conditions' => [['criterion' => 'name', 'operator' => 'is']]]);
    }

    #[Test]
    public function it_refuses_a_definition_without_a_condition(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->expectException(ValidationException::class);

        $this->create($user, $vault, definition: ['match' => 'all', 'conditions' => []]);
    }

    #[Test]
    public function it_refuses_a_template_the_account_does_not_hold(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->expectException(ValidationException::class);

        $this->create($user, $vault, templateIds: ['00000000-0000-0000-0000-000000000000']);
    }

    #[Test]
    public function it_refuses_an_icon_that_is_not_offered(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->expectException(ValidationException::class);

        $this->create($user, $vault, icon: 'beet');
    }

    #[Test]
    public function it_refuses_a_vault_of_another_account(): void
    {
        $this->expectException(ModelNotFoundException::class);

        $this->create(User::factory()->create(), Vault::factory()->create());
    }

    /**
     * @param  list<string>|null  $templateIds
     * @param  array<string, mixed>  $definition
     */
    private function create(User $user, Vault $vault, string $name = 'Finer things club', string $icon = 'star', ?array $templateIds = null, array $definition = self::FAVOURITES): SmartList
    {
        return new CreateSmartList(
            user: $user,
            vault: $vault,
            name: $name,
            description: null,
            icon: $icon,
            colour: VaultColourEnum::Teal,
            templateIds: $templateIds,
            definition: $definition,
        )->execute();
    }
}
