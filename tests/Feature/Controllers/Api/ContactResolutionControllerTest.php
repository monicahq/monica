<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Enums\FieldTypeEnum;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactResolutionControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_resolves_distinct_contacts_on_both_routes_without_retaining_calls(): void
    {
        [$user, $vault, $contact] = $this->fixture();
        $this->value($contact, FieldTypeEnum::Email, ' Thomas@EXAMPLE.com ');
        $this->value($contact, FieldTypeEnum::Email, 'thomas@example.com');
        $other = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);
        $this->value($other, FieldTypeEnum::Email, 'thomas@example.com');
        $other->delete();
        $this->withToken($user->createToken('Resolver')->plainTextToken);
        $input = ['type' => 'email', 'value' => ' THOMAS@example.com '];

        foreach (['/api', '/api/v1'] as $prefix) {
            $this->postJson("$prefix/vaults/{$vault->uuid}/contacts/resolve", $input)
                ->assertOk()->assertHeader('Cache-Control', 'no-store, private')->assertExactJson([
                    'status' => 'matched',
                    'contacts' => [['id' => $contact->uuid, 'name' => $contact->name]],
                ]);
        }

        $other->restore();
        $this->postJson("/api/v1/vaults/{$vault->uuid}/contacts/resolve", $input)
            ->assertOk()->assertJsonPath('status', 'ambiguous')->assertJsonCount(2, 'contacts');
        $this->assertDatabaseCount('integration_calls', 0);
    }

    #[Test]
    public function it_resolves_phone_formats_and_excludes_sensitive_values_from_an_unscoped_key(): void
    {
        [$user, $vault, $contact] = $this->fixture();
        $this->value($contact, FieldTypeEnum::Phone, '+1 (416) 555-0123');
        $this->value($contact, FieldTypeEnum::Email, 'private@example.com', sensitive: true);
        $url = "/api/v1/vaults/{$vault->uuid}/contacts/resolve";
        $this->withToken($user->createToken('Resolver')->plainTextToken);

        $this->postJson($url, ['type' => 'phone', 'value' => '4165550123'])
            ->assertUnprocessable()->assertJsonValidationErrors('value');
        $this->postJson($url, ['type' => 'phone', 'value' => '4165550123', 'country' => 'CA'])
            ->assertOk()->assertJsonPath('contacts.0.id', $contact->uuid);
        $this->postJson($url, ['type' => 'phone', 'value' => '+14165550123', 'country' => 'GB'])
            ->assertUnprocessable()->assertJsonValidationErrors('value');
        $this->postJson($url, ['type' => 'email', 'value' => 'private@example.com'])
            ->assertOk()->assertExactJson(['status' => 'not_found', 'contacts' => []]);

        $this->app['auth']->forgetGuards();
        $this->withToken($user->createToken('Trusted resolver', ['sensitive-fields'])->plainTextToken)
            ->postJson($url, ['type' => 'email', 'value' => 'private@example.com'])
            ->assertOk()->assertJsonPath('contacts.0.id', $contact->uuid);
        $this->assertDatabaseCount('integration_calls', 0);
    }

    #[Test]
    public function it_denies_other_vaults_and_updates_keys_with_source_edits_and_backfill(): void
    {
        [$user, $vault, $contact] = $this->fixture();
        $value = $this->value($contact, FieldTypeEnum::Email, 'old@example.com');
        $value->update(['value_string' => 'new@example.com']);
        DB::table('field_values')->where('id', $value->id)->update(['resolution_key' => null]);
        $backfill = require database_path('migrations/2026_12_14_000005_backfill_contact_resolution_keys.php');
        $backfill->up();
        $backfill->up();

        $url = "/api/v1/vaults/{$vault->uuid}/contacts/resolve";
        $this->withToken($user->createToken('Resolver')->plainTextToken);
        $this->postJson($url, ['type' => 'email', 'value' => 'old@example.com'])->assertJsonPath('status', 'not_found');
        $this->postJson($url, ['type' => 'email', 'value' => 'new@example.com'])->assertJsonPath('status', 'matched');
        $value->update(['is_detached' => true]);
        $this->postJson($url, ['type' => 'email', 'value' => 'new@example.com'])->assertJsonPath('status', 'not_found');

        $foreign = Vault::factory()->create();
        $this->postJson("/api/v1/vaults/{$foreign->uuid}/contacts/resolve", ['type' => 'email', 'value' => 'new@example.com'])
            ->assertNotFound();
        $this->assertDatabaseCount('integration_calls', 0);
    }

    #[Test]
    public function it_finds_repeater_children_with_an_indexed_vault_lookup(): void
    {
        [$user, $vault, $contact] = $this->fixture();
        $parent = Field::factory()->repeater()->create(['account_id' => $user->account_id]);
        $child = Field::factory()->create([
            'account_id' => $user->account_id,
            'type' => FieldTypeEnum::Email,
            'parent_field_id' => $parent->id,
        ]);
        $row = FieldValueRow::factory()->create([
            'valuable_id' => $contact->id,
            'field_id' => $parent->id,
        ]);
        FieldValue::factory()->create([
            'valuable_id' => $contact->id,
            'field_id' => $child->id,
            'field_value_row_id' => $row->id,
            'value_string' => 'repeater@example.com',
        ]);
        $token = $user->createToken('Resolver')->plainTextToken;

        DB::enableQueryLog();

        try {
            $this->withToken($token)
                ->postJson("/api/v1/vaults/{$vault->uuid}/contacts/resolve", ['type' => 'email', 'value' => 'repeater@example.com'])
                ->assertOk()->assertJsonPath('contacts.0.id', $contact->uuid);

            $query = collect(DB::getQueryLog())->first(fn (array $query): bool => str_contains($query['query'], 'resolution_key'));
        } finally {
            DB::disableQueryLog();
            DB::flushQueryLog();
        }

        $this->assertNotNull($query);
        $this->assertNotContains('repeater@example.com', $query['bindings']);

        if (DB::getDriverName() === 'sqlite') {
            $plan = DB::select('EXPLAIN QUERY PLAN '.$query['query'], $query['bindings']);
            $this->assertStringContainsString('field_values_vault_resolution_index', implode(' ', array_column($plan, 'detail')));
        }
    }

    #[Test]
    public function it_uses_the_current_owner_after_bulk_moves_without_reinterpreting_local_numbers(): void
    {
        [$user, $vault, $contact] = $this->fixture();
        $recipient = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);
        $email = $this->value($contact, FieldTypeEnum::Email, 'moving@example.com');
        $local = $this->value($contact, FieldTypeEnum::Phone, '4165550123');
        $this->assertNull($local->resolution_key);
        FieldValue::query()->whereKey($email->id)->update(['valuable_id' => $recipient->id]);

        $this->withToken($user->createToken('Resolver')->plainTextToken);
        $url = "/api/v1/vaults/{$vault->uuid}/contacts/resolve";

        $this->postJson($url, ['type' => 'email', 'value' => 'moving@example.com'])
            ->assertOk()->assertJsonPath('contacts.0.id', $recipient->uuid);
        $this->postJson($url, ['type' => 'phone', 'value' => '4165550123', 'country' => 'CA'])
            ->assertOk()->assertJsonPath('status', 'not_found');

        FieldValue::query()->whereKey($email->id)->update(['valuable_id' => $contact->id]);
        $this->postJson($url, ['type' => 'email', 'value' => 'moving@example.com'])
            ->assertOk()->assertJsonPath('contacts.0.id', $contact->uuid);
    }

    /** @return array{User, Vault, Contact} */
    private function fixture(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);

        return [$user, $vault, $contact];
    }

    private function value(Contact $contact, FieldTypeEnum $type, string $value, bool $sensitive = false): FieldValue
    {
        $field = Field::factory()->create(['account_id' => $contact->account_id, 'type' => $type, 'is_sensitive' => $sensitive]);

        return FieldValue::factory()->create([
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'value_string' => $value,
        ]);
    }
}
