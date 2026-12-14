<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Enums\ValueListEnum;
use App\Models\ValueListItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @mixin ValueListItem */
class ValueListItemResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'type' => 'value_list_item',
            'id' => $this->id,
            'attributes' => [
                'label' => $this->label,
                'country_code' => $this->valueList->key === ValueListEnum::Countries->value ? $this->countryCode() : null,
                'currency_code' => $this->valueList->key === ValueListEnum::Currencies->value ? $this->currencyCode() : null,
                'is_active' => $this->is_active,
                'position' => $this->position,
            ],
        ];
    }
}
