<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('getting_started_completions', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->foreignIdFor(User::class)->comment('user who completed the step')->constrained()->cascadeOnDelete();
            $table->string('step')->comment('a GettingStartedStepEnum value');
            $table->dateTime('completed_at')->comment('when the step was completed, or recognised from what the account already held');

            $table->unique(['user_id', 'step']);
        });
    }
};
