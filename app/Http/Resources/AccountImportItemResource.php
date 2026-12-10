<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Enums\AccountImportReasonEnum;
use App\Models\AccountImportItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @mixin AccountImportItem */
class AccountImportItemResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $reason = AccountImportReasonEnum::tryFrom((string) $this->reason);

        return [
            'type' => 'account_import_item',
            'id' => (string) $this->id,
            'attributes' => [
                'kind' => $this->kind,
                'source_uuid' => $this->source_uuid,
                'name' => $this->name,
                'card_number' => $this->resource->getAttribute('card_number'),
                'reason' => $reason === null ? null : __($reason->label()),
            ],
        ];
    }
}
