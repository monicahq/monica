<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Enums\ValueListEnum;
use App\Jobs\LogUserAction;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use Illuminate\Support\Facades\DB;

/**
 * Give a fresh account the value lists it starts with, so the first field somebody builds has
 * something to offer. Given a few lists, it adds only those the account does not hold yet, which is
 * how an existing account receives a list the product started supplying later.
 */
class CreateDefaultValueLists
{
    /** @param  list<ValueListEnum>|null  $lists */
    public function __construct(
        private readonly User $user,
        private readonly ?array $lists = null,
    ) {}

    /** @return list<ValueList> */
    public function execute(): array
    {
        if ($this->lists === null && $this->user->account->valueLists()->exists()) {
            return [];
        }

        $lists = DB::transaction(fn (): array => $this->create());

        if ($lists === []) {
            return [];
        }

        $this->log();

        return $lists;
    }

    /** @return list<ValueList> */
    private function create(): array
    {
        $lists = [];
        $items = [];
        $held = $this->user->account->valueLists()->withTrashed()->whereNotNull('key')->pluck('key')->all();
        $position = ($this->user->account->valueLists()->max('position') ?? 0) + 1;

        foreach ($this->lists ?? ValueListEnum::cases() as $case) {
            if (in_array($case->value, $held, true)) {
                continue;
            }

            $list = ValueList::query()->create([
                'account_id' => $this->user->account_id,
                'key' => $case->value,
                'name' => null,
                'name_translation_key' => $case->label(),
                'description' => $case->description(),
                'is_system' => true,
                'allows_user_values' => true,
                'position' => $position,
            ]);

            $items = [...$items, ...$this->itemsOf($list, $case)];

            $lists[] = $list;
            $position++;
        }

        ValueListItem::query()->insert($items);

        return $lists;
    }

    /** @return list<array<string, mixed>> */
    private function itemsOf(ValueList $list, ValueListEnum $case): array
    {
        $now = now();
        $position = 1;
        $rows = [];

        foreach ($case->items() as $item) {
            $rows[] = [
                'account_id' => $this->user->account_id,
                'value_list_id' => $list->id,
                'key' => (string) $item->value,
                'label' => null,
                'label_translation_key' => $item->label(),
                'position' => $position,
                'is_system' => true,
                'is_active' => true,
                'usage_count' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $position++;
        }

        return $rows;
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::ValueListsSeeded,
        )->afterCommit();
    }
}
