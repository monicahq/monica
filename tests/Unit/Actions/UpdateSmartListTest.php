<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdateSmartList;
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

final class UpdateSmartListTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_replaces_the_list_with_what_was_sent(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $smartList = SmartList::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);
        $definition = ['match' => 'any', 'conditions' => [['criterion' => 'partial', 'operator' => 'is_true']]];

        $this->update($user, $smartList, $definition);

        $this->assertDatabaseHas('smart_lists', [
            'id' => $smartList->id,
            'name' => 'Dunder Mifflin infinity',
            'description' => 'Ryan was right, once',
            'colour' => VaultColourEnum::Plum->value,
        ]);
        $this->assertEquals($definition, $smartList->refresh()->definition);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::SmartListUpdate
                && $job->parameters === ['name' => 'Dunder Mifflin infinity'],
        );
    }

    #[Test]
    public function it_keeps_the_old_definition_when_the_new_one_is_invalid(): void
    {
        $user = User::factory()->create();
        $smartList = SmartList::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);
        $before = $smartList->definition;

        try {
            $this->update($user, $smartList, ['match' => 'all', 'conditions' => [['criterion' => 'beets']]]);
            $this->fail('The definition was accepted.');
        } catch (ValidationException) {
            $this->assertEquals($before, $smartList->refresh()->definition);
        }
    }

    #[Test]
    public function it_refuses_a_list_of_another_account(): void
    {
        $this->expectException(ModelNotFoundException::class);

        $this->update(User::factory()->create(), SmartList::factory()->create(), ['match' => 'all', 'conditions' => [['criterion' => 'favourite', 'operator' => 'is_true']]]);
    }

    /** @param  array<string, mixed>  $definition */
    private function update(User $user, SmartList $smartList, array $definition): SmartList
    {
        return new UpdateSmartList(
            user: $user,
            smartList: $smartList,
            name: 'Dunder Mifflin infinity',
            description: 'Ryan was right, once',
            icon: null,
            colour: VaultColourEnum::Plum,
            templateIds: null,
            definition: $definition,
        )->execute();
    }
}
