<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\Account;
use App\Models\Vault;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('smart_lists', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->uuid('uuid')->unique()->comment('identifier used in addresses and by the API');
            $table->foreignIdFor(Account::class)->comment('account of the vault')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Vault::class)->comment('vault whose contacts the list gathers')->constrained()->cascadeOnDelete();
            $table->string('name')->comment('name of the list');
            $table->text('description')->nullable()->comment('what the list is for, in the words of its author');
            $table->string('icon', 64)->nullable()->comment('name of the icon shown beside the list, null for the default');
            $table->string('colour', 16)->comment('colour of the list, a VaultColourEnum value');
            $table->unsignedInteger('position')->comment('order of the list in the vault, 1 upward');
            $table->json('template_ids')->nullable()->comment('uuids of the templates whose contacts the list looks at, null for every template including later ones');
            $table->json('definition')->comment('groups and conditions deciding who belongs, written with the identifiers the API exposes');
            $table->string('sort', 32)->nullable()->comment('ContactSortEnum value the list is sorted by, null for the person’s usual sort');
            $table->string('direction', 4)->nullable()->comment('asc or desc, null for the person’s usual direction');
            $table->json('hidden_column_ids')->nullable()->comment('ids of the vault’s contact list columns this list does not show');
            $table->timestamps();

            $table->index(['vault_id', 'position']);
        });
    }
};
