<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Jobs\SendRecordsToSearch;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\LifeEvent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $fieldIds = DB::table('fields')
            ->join('fields as repeaters', 'repeaters.id', '=', 'fields.parent_field_id')
            ->where('repeaters.is_sensitive', true)
            ->where('fields.is_sensitive', false)
            ->select('fields.id');

        foreach ([Contact::class, Entity::class, LifeEvent::class] as $type) {
            $type::query()
                ->whereIn('id', DB::table('field_values')
                    ->where('valuable_type', $type)
                    ->whereIn('field_id', $fieldIds)
                    ->select('valuable_id'))
                ->chunkById(500, function (Collection $records): void {
                    dispatch(new SendRecordsToSearch($records))
                        ->onQueue('low')
                        ->delay(now()->addMinutes(5));
                });
        }
    }
};
