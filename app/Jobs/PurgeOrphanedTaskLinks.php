<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use App\Enums\TaskLinkKindEnum;
use App\Models\TaskLink;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Remove the links of tasks whose record is gone for good. A record in the trash keeps its links, so
 * restoring it finds them again. A record can also disappear with its type or its folder, which the
 * database does on its own, so the links are swept every day rather than at each deletion.
 */
class PurgeOrphanedTaskLinks implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        foreach (TaskLinkKindEnum::cases() as $kind) {
            $table = new ($kind->model())()->getTable();

            TaskLink::query()
                ->where('linkable_type', $kind->morphClass())
                ->whereNotExists(fn (Builder $record): Builder => $record
                    ->from($table)
                    ->whereColumn("{$table}.id", 'task_links.linkable_id'))
                ->delete();
        }
    }
}
