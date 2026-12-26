<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdateSmartListPosition;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateSmartListPositionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_moves_a_list_and_closes_the_gap(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $first = SmartList::factory()->create(['vault_id' => $vault->id, 'position' => 1]);
        $second = SmartList::factory()->create(['vault_id' => $vault->id, 'position' => 2]);
        $third = SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club', 'position' => 3]);

        new UpdateSmartListPosition(user: $user, smartList: $third, position: 1)->execute();

        $this->assertSame([1, 2, 3], [$third->refresh()->position, $first->refresh()->position, $second->refresh()->position]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::SmartListPositionUpdate
                && $job->parameters === ['name' => 'Finer things club'],
        );
    }

    #[Test]
    public function it_puts_a_list_last_when_the_position_is_past_the_end(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $first = SmartList::factory()->create(['vault_id' => $vault->id, 'position' => 1]);
        SmartList::factory()->create(['vault_id' => $vault->id, 'position' => 2]);

        new UpdateSmartListPosition(user: $user, smartList: $first, position: 40)->execute();

        $this->assertSame(2, $first->refresh()->position);
    }

    #[Test]
    public function it_refuses_a_list_of_another_account(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new UpdateSmartListPosition(user: User::factory()->create(), smartList: SmartList::factory()->create(), position: 1)->execute();
    }
}
