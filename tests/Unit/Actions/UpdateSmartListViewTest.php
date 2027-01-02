<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdateSmartListView;
use App\Enums\ContactSortEnum;
use App\Enums\SortDirectionEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\ContactListColumn;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateSmartListViewTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_remembers_the_order_and_the_hidden_columns(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club']);
        $column = ContactListColumn::factory()->create(['vault_id' => $vault->id]);

        new UpdateSmartListView(user: $user, smartList: $smartList, sort: ContactSortEnum::Added, direction: SortDirectionEnum::Descending, hiddenColumnIds: [$column->id])->execute();

        $smartList->refresh();
        $this->assertSame(ContactSortEnum::Added, $smartList->sort);
        $this->assertSame(SortDirectionEnum::Descending, $smartList->direction);
        $this->assertSame([$column->id], $smartList->hidden_column_ids);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::SmartListViewUpdate
                && $job->parameters === ['name' => 'Finer things club'],
        );
    }

    #[Test]
    public function it_refuses_a_column_of_another_vault(): void
    {
        $user = User::factory()->create();
        $smartList = SmartList::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);
        $column = ContactListColumn::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);

        $this->expectException(ValidationException::class);

        new UpdateSmartListView(user: $user, smartList: $smartList, sort: null, direction: null, hiddenColumnIds: [$column->id])->execute();
    }

    #[Test]
    public function it_refuses_a_list_of_another_account(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new UpdateSmartListView(user: User::factory()->create(), smartList: SmartList::factory()->create(), sort: null, direction: null, hiddenColumnIds: [])->execute();
    }
}
