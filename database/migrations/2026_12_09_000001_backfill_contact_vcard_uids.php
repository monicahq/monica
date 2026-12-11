<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('contacts')
            ->whereNotNull('vcard')
            ->orderBy('id')
            ->chunkById(200, function (Collection $contacts): void {
                foreach ($contacts as $contact) {
                    $unfolded = preg_replace('/\r?\n[ \t]/', '', (string) $contact->vcard);

                    if (preg_match('/^(?:[A-Za-z0-9-]+\.)?UID(?:;[^:\r\n]*)?:([^\r\n]+)/mi', (string) $unfolded, $found) !== 1) {
                        continue;
                    }

                    $uid = mb_trim($found[1]);

                    if ($uid === '' || mb_strlen($uid) > 64) {
                        continue;
                    }

                    DB::table('contacts')->where('id', $contact->id)->update(['vcard_uid' => $uid]);
                }
            });
    }
};
