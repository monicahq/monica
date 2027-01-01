<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('shows_getting_started_guide')->default(false)->after('uses_gravatar')->comment('whether the getting started guide is shown on every screen');
            $table->boolean('is_getting_started_guide_minimized')->nullable()->after('shows_getting_started_guide')->comment('whether the guide is reduced to its title and count; null until the user chooses, so the width of the screen decides');
        });
    }
};
