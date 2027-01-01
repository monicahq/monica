<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Migrations;

use App\Jobs\SendRecordsToSearch;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ReindexValuesOfSensitiveRepeatersTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_moves_a_value_held_in_a_sensitive_repeater_out_of_the_searchable_body(): void
    {
        $dwight = $this->contactHolding('brine', inASensitiveRepeater: true);
        DB::table('contacts')->where('id', $dwight->id)->update(['search_body' => 'brine', 'search_sensitive_body' => '']);
        config(['scout.driver' => 'database']);

        $this->migration()->up();

        $columns = DB::table('contacts')->where('id', $dwight->id)->first(['search_body', 'search_sensitive_body']);
        $this->assertSame('', $columns->search_body);
        $this->assertSame('brine', $columns->search_sensitive_body);
    }

    #[Test]
    public function it_queues_only_the_records_holding_such_a_value(): void
    {
        Queue::fake();
        $dwight = $this->contactHolding('brine', inASensitiveRepeater: true);
        $this->contactHolding('paper', inASensitiveRepeater: false);

        $this->migration()->up();

        Queue::assertPushed(SendRecordsToSearch::class, 1);
        Queue::assertPushedOn('low', SendRecordsToSearch::class, fn (SendRecordsToSearch $job): bool => $job->models->modelKeys() === [$dwight->id] && $job->delay !== null);
    }

    private function contactHolding(string $text, bool $inASensitiveRepeater): Contact
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $repeater = Field::factory()->repeater()->create(['account_id' => $user->account_id, 'is_sensitive' => $inASensitiveRepeater]);
        $field = Field::factory()->create(['account_id' => $user->account_id, 'section_version_id' => $repeater->section_version_id, 'parent_field_id' => $repeater->id]);
        FieldValue::factory()->create(['valuable_id' => $contact->id, 'field_id' => $field->id, 'value_string' => $text]);

        return $contact;
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2026_12_23_000000_reindex_values_of_sensitive_repeaters.php');
    }
}
