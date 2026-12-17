<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Helpers\ContactIdentifierNormalizer;
use App\Models\Contact;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        $contactType = (new Contact)->getMorphClass();

        DB::table('field_values')
            ->where('valuable_type', $contactType)
            ->whereNotNull('value_string')
            ->whereIn('field_id', DB::table('fields')->whereIn('type', ['email', 'phone'])->select('id'))
            ->select('id')
            ->chunkById(500, function (Collection $batch) use ($contactType): void {
                DB::transaction(function () use ($batch, $contactType): void {
                    $rows = DB::table('field_values')
                        ->whereIn('field_values.id', $batch->pluck('id')->all())
                        ->where('field_values.valuable_type', $contactType)
                        ->join('fields', 'fields.id', '=', 'field_values.field_id')
                        ->orderBy('field_values.id')
                        ->lockForUpdate()
                        ->get(['field_values.id', 'field_values.value_string', 'fields.type']);

                    foreach ($rows as $row) {
                        DB::table('field_values')->where('id', $row->id)->update([
                            'resolution_key' => ContactIdentifierNormalizer::storedKey($row->type, $row->value_string),
                        ]);
                    }
                }, attempts: 3);
            });
    }
};
