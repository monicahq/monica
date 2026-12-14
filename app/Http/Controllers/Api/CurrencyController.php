<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Enums\ValueListEnum;
use App\Helpers\CurrencyCodes;
use App\Http\Controllers\Controller;
use App\Models\ValueListItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $currencies = ValueListItem::query()
            ->where('account_id', $request->user()->account_id)
            ->whereRelation('valueList', 'key', ValueListEnum::Currencies->value)
            ->where('is_active', true)
            ->orderBy('position')
            ->get()
            ->filter(fn (ValueListItem $item): bool => $item->currencyCode() !== null)
            ->unique(fn (ValueListItem $item): ?string => $item->currencyCode())
            ->map(fn (ValueListItem $item): array => [
                'code' => mb_strtolower((string) $item->currencyCode()),
                'name' => CurrencyCodes::label((string) $item->currencyCode()),
                'position' => $item->position,
                'value_list_item_id' => $item->id,
            ]);

        return response()->json(['data' => $currencies->values()->all()]);
    }
}
