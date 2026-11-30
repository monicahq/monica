<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('life_events', function (Blueprint $table): void {
            $table->boolean('user_was_there')->default(true)->after('participant_count')->comment('whether the user took part, which decides with its type whether it sets the last in touch date of its participants');
        });
    }
};
