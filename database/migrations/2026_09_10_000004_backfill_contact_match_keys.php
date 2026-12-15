<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\Contact;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Contact::withTrashed()
            ->with('account')
            ->chunkById(200, function ($contacts): void {
                foreach ($contacts as $contact) {
                    $contact->save();
                }
            });
    }
};
