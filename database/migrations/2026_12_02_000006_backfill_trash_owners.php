<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\ContactMerge;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->giveTheMergesWhatTheyDropped();
        $this->startTheRetentionPeriodNow();
    }

    private function giveTheMergesWhatTheyDropped(): void
    {
        DB::table('contact_merges')->whereNull('undone_at')->orderBy('id')->each(function (object $merge): void {
            $decoded = json_decode((string) $merge->ledger, true);
            $ledger = collect(is_array($decoded) ? $decoded : []);
            $owner = ['deleted_with_type' => ContactMerge::class, 'deleted_with_id' => $merge->id];

            DB::table('relationships')
                ->whereNotNull('deleted_at')
                ->whereIn('id', $ledger->where('kind', 'relationship_dropped')->pluck('id')->all())
                ->update($owner);

            DB::table('group_members')
                ->whereNotNull('deleted_at')
                ->whereIn('id', $ledger->where('kind', 'membership_folded')->pluck('dropped')->all())
                ->update($owner);
        });
    }

    private function startTheRetentionPeriodNow(): void
    {
        $now = now();

        DB::table('contacts')
            ->whereNotNull('deleted_at')
            ->where('deleted_with_vault', false)
            ->whereNotIn('id', DB::table('contact_merges')->whereNull('undone_at')->select('merged_contact_id'))
            ->update(['deleted_at' => $now]);

        foreach (['entities', 'groups'] as $table) {
            DB::table($table)
                ->whereNotNull('deleted_at')
                ->where('deleted_with_vault', false)
                ->update(['deleted_at' => $now]);
        }

        foreach (['relationships', 'life_events', 'reminders', 'group_members', 'group_notes'] as $table) {
            DB::table($table)
                ->whereNotNull('deleted_at')
                ->whereNull('deleted_with_type')
                ->update(['deleted_at' => $now]);
        }
    }
};
