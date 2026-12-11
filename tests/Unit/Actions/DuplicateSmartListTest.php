<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DuplicateSmartList;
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

class DuplicateSmartListTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_places_a_copy_last(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $original = SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club', 'position' => 1]);
        SmartList::factory()->create(['vault_id' => $vault->id, 'position' => 2]);

        $copy = new DuplicateSmartList(user: $user, smartList: $original)->execute();

        $this->assertNotSame($original->uuid, $copy->uuid);
        $this->assertDatabaseHas('smart_lists', ['id' => $copy->id, 'name' => 'Finer things club (copy)', 'position' => 3]);
        $this->assertEquals($original->definition, $copy->refresh()->definition);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::SmartListDuplication
                && $job->parameters === ['name' => 'Finer things club'],
        );
    }

    #[Test]
    public function it_refuses_a_list_of_another_account(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new DuplicateSmartList(user: User::factory()->create(), smartList: SmartList::factory()->create())->execute();
    }
}
