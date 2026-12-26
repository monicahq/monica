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
use App\Models\File;
use App\Models\GroupFile;
use App\Models\StructureVersionSection;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Dav\Structure;
use Tests\TestCase;

final class ContactFileContentControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_streams_the_file_a_field_of_the_contact_holds(): void
    {
        Storage::fake('local');
        [$user, $vault, $dwight, $fields] = $this->dwight();
        $ledger = $this->fileIn($fields['ledger'], $dwight, 'beet-ledger.pdf', 'application/pdf');
        Storage::disk('local')->put($ledger->path, 'Beets sold: 1,042');

        Sanctum::actingAs($user);

        $response = $this->get("/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/files/{$ledger->uuid}/content");

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('private', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('attachment', (string) $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('beet-ledger.pdf', (string) $response->headers->get('Content-Disposition'));
        $this->assertSame('Beets sold: 1,042', $response->streamedContent());
    }

    #[Test]
    public function it_streams_a_file_held_inside_a_row(): void
    {
        Storage::fake('local');
        [$user, $vault, $dwight, $fields] = $this->dwight();
        $row = FieldValueRow::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['receipts']->id, 'position' => 1]);
        $receipt = File::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'mime_type' => 'image/png']);
        FieldValue::factory()->create(['valuable_id' => $dwight->id, 'field_id' => $fields['receipt']->id, 'field_value_row_id' => $row->id, 'value_file_id' => $receipt->id]);
        Storage::disk('local')->put($receipt->path, 'png');

        Sanctum::actingAs($user);

        $response = $this->get("/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/files/{$receipt->uuid}/content");

        $response->assertOk();
        $this->assertStringContainsString('inline', (string) $response->headers->get('Content-Disposition'));
    }

    #[Test]
    public function it_returns_not_found_when_the_bytes_are_gone(): void
    {
        Storage::fake('local');
        [$user, $vault, $dwight, $fields] = $this->dwight();
        $ledger = $this->fileIn($fields['ledger'], $dwight);

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/files/{$ledger->uuid}/content")->assertNotFound();
    }

    #[Test]
    public function it_returns_not_found_for_a_file_another_contact_holds(): void
    {
        Storage::fake('local');
        [$user, $vault, $dwight, $fields] = $this->dwight();
        $mose = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'structure_version_id' => $dwight->structure_version_id]);
        $ledger = $this->fileIn($fields['ledger'], $mose);
        Storage::disk('local')->put($ledger->path, 'Mose');

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/files/{$ledger->uuid}/content")->assertNotFound();
    }

    #[Test]
    public function it_returns_not_found_for_a_file_kept_with_a_group(): void
    {
        Storage::fake('local');
        [$user, $vault, $dwight] = $this->dwight();
        $attachment = GroupFile::factory()->create();
        Storage::disk('local')->put($attachment->file->path, 'Finer things');

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/files/{$attachment->file->uuid}/content")->assertNotFound();
    }

    #[Test]
    public function it_returns_not_found_for_a_file_no_longer_attached(): void
    {
        Storage::fake('local');
        [$user, $vault, $dwight, $fields] = $this->dwight();
        $ledger = $this->fileIn($fields['ledger'], $dwight);
        FieldValue::query()->where('value_file_id', $ledger->id)->update(['is_detached' => true, 'detached_at' => now()]);
        Storage::disk('local')->put($ledger->path, 'Old');

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/files/{$ledger->uuid}/content")->assertNotFound();
    }

    #[Test]
    public function it_withholds_the_file_of_a_sensitive_field_from_a_key_without_the_scope(): void
    {
        Storage::fake('local');
        [$user, $vault, $dwight, $fields] = $this->dwight();
        $diary = $this->fileIn($fields['diary'], $dwight);
        Storage::disk('local')->put($diary->path, 'Dear diary');
        $url = "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/files/{$diary->uuid}/content";

        $this->withToken($user->createToken('Plain')->plainTextToken)->get($url)->assertNotFound();
    }

    #[Test]
    public function it_withholds_a_file_held_in_a_sensitive_repeater_from_a_key_without_the_scope(): void
    {
        Storage::fake('local');
        [$user, $vault, $dwight, $fields] = $this->dwight();
        Field::query()->whereKey($fields['receipts']->id)->update(['is_sensitive' => true]);
        $receipt = $this->fileIn($fields['receipt'], $dwight);
        Storage::disk('local')->put($receipt->path, 'png');
        $url = "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/files/{$receipt->uuid}/content";

        $this->withToken($user->createToken('Plain')->plainTextToken)->get($url)->assertNotFound();
        $this->app['auth']->forgetGuards();
        $this->withToken($user->createToken('Trusted', ['sensitive-fields'])->plainTextToken)->get($url)->assertOk();
    }

    #[Test]
    public function it_hands_the_file_of_a_sensitive_field_to_a_key_holding_the_scope(): void
    {
        Storage::fake('local');
        [$user, $vault, $dwight, $fields] = $this->dwight();
        $diary = $this->fileIn($fields['diary'], $dwight);
        Storage::disk('local')->put($diary->path, 'Dear diary');
        $url = "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/files/{$diary->uuid}/content";

        $this->withToken($user->createToken('Scoped', ['sensitive-fields'])->plainTextToken)->get($url)->assertOk();
    }

    #[Test]
    public function it_returns_not_found_for_a_contact_reached_through_another_vault(): void
    {
        Storage::fake('local');
        [$user, , $dwight, $fields] = $this->dwight();
        $ledger = $this->fileIn($fields['ledger'], $dwight);
        Storage::disk('local')->put($ledger->path, 'Beets');
        $otherVault = Vault::factory()->create(['account_id' => $user->account_id]);

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$otherVault->uuid}/contacts/{$dwight->uuid}/files/{$ledger->uuid}/content")->assertNotFound();
    }

    #[Test]
    public function it_returns_not_found_for_a_contact_of_another_account(): void
    {
        Storage::fake('local');
        [, $vault, $dwight, $fields] = $this->dwight();
        $ledger = $this->fileIn($fields['ledger'], $dwight);
        Storage::disk('local')->put($ledger->path, 'Beets');

        Sanctum::actingAs(User::factory()->create());

        $this->get("/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/files/{$ledger->uuid}/content")->assertNotFound();
    }

    #[Test]
    public function it_asks_who_is_calling(): void
    {
        [, $vault, $dwight, $fields] = $this->dwight();
        $ledger = $this->fileIn($fields['ledger'], $dwight);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$dwight->uuid}/files/{$ledger->uuid}/content")->assertUnauthorized();
    }

    private function fileIn(Field $field, Contact $contact, string $name = 'beet-ledger.pdf', string $type = 'application/pdf'): File
    {
        $file = File::factory()->create(['account_id' => $contact->account_id, 'vault_id' => $contact->vault_id, 'original_name' => $name, 'mime_type' => $type]);
        FieldValue::factory()->create(['valuable_id' => $contact->id, 'field_id' => $field->id, 'value_file_id' => $file->id]);

        return $file;
    }

    /** @return array{0: User, 1: Vault, 2: Contact, 3: array<string, Field>} */
    private function dwight(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = Structure::withFields($user, [
            ['type' => FieldTypeEnum::File, 'label' => 'Beet ledger'],
            ['type' => FieldTypeEnum::File, 'label' => 'Diary', 'is_sensitive' => true],
            ['type' => FieldTypeEnum::Repeater, 'label' => 'Receipts'],
        ]);
        $section = StructureVersionSection::query()->where('structure_version_id', $version->id)->sole();
        [$ledger, $diary, $receipts] = $section->sectionVersion->fields->sortBy('position')->values()->all();
        $receipt = Field::factory()->create(['account_id' => $user->account_id, 'section_version_id' => $section->section_version_id, 'parent_field_id' => $receipts->id, 'type' => FieldTypeEnum::Image, 'label' => 'Receipt']);
        $receipts->update(['is_repeatable' => true]);

        $dwight = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'structure_version_id' => $version->id]);

        return [$user, $vault, $dwight, ['ledger' => $ledger, 'diary' => $diary, 'receipts' => $receipts, 'receipt' => $receipt]];
    }
}
