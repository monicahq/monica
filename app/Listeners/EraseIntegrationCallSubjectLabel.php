<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Listeners;

use App\Models\Concerns\ResolvesModelInAccount;
use App\Models\Concerns\ResolvesModelInVault;
use App\Models\IntegrationCall;
use Illuminate\Database\Eloquent\Model;

class EraseIntegrationCallSubjectLabel
{
    /** @param  array<int, mixed>  $data */
    public function handle(string $event, array $data): void
    {
        $record = $data[0] ?? null;

        if (! $record instanceof Model) {
            return;
        }

        $traits = class_uses_recursive($record);

        if (! in_array(ResolvesModelInAccount::class, $traits, true) && ! in_array(ResolvesModelInVault::class, $traits, true)) {
            return;
        }

        // A record moved to the trash can still be restored, so it keeps its name until it is gone for good.
        if (method_exists($record, 'isForceDeleting') && ! $record->isForceDeleting()) {
            return;
        }

        IntegrationCall::query()
            ->where('subject_type', $record->getMorphClass())
            ->where('subject_id', $record->getKey())
            ->whereNotNull('subject_label')
            ->update(['subject_label' => null]);
    }
}
