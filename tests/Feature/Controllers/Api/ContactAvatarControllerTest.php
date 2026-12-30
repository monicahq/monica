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
use App\Models\File;
use App\Models\SectionVersion;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Laravel\Pennant\Feature;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactAvatarControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_puts_a_picture_on_a_contact(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);

        Sanctum::actingAs($user);

        $response = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar", [
            'avatar' => UploadedFile::fake()->image('pam.jpg', 400, 400),
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.attributes.avatar.id', $contact->refresh()->avatar->uuid);
        $this->assertNotNull($contact->refresh()->avatar_file_id);
        $this->assertDatabaseHas('files', ['id' => $contact->refresh()->avatar_file_id, 'vault_id' => $vault->id]);
    }

    #[Test]
    public function it_refuses_a_file_that_is_not_a_picture(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);

        Sanctum::actingAs($user);

        $response = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar", [
            'avatar' => UploadedFile::fake()->create('dundies.pdf', 10, 'application/pdf'),
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['avatar']);
        $this->assertNull($contact->refresh()->avatar_file_id);
    }

    #[Test]
    public function it_refuses_a_picture_wider_than_the_limit(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);

        Sanctum::actingAs($user);

        $response = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar", [
            'avatar' => UploadedFile::fake()->image('dundies.png', 8193, 1),
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['avatar']);
        $this->assertNull($contact->refresh()->avatar_file_id);
    }

    #[Test]
    public function it_refuses_a_picture_that_would_take_the_account_past_its_storage(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $user->account->update([
            'storage_limit_in_bytes' => 1024,
            'storage_used_in_bytes' => 1024,
        ]);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);

        Sanctum::actingAs($user);

        $response = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar", [
            'avatar' => UploadedFile::fake()->image('pam.jpg', 400, 400),
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['avatar']);
        $this->assertNull($contact->refresh()->avatar_file_id);
    }

    #[Test]
    public function it_takes_a_picture_off_and_draws_the_initials_again(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);
        $colour = $contact->avatar_colour;

        Sanctum::actingAs($user);

        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar", [
            'avatar' => UploadedFile::fake()->image('pam.jpg', 400, 400),
        ])->assertOk();

        $response = $this->json('DELETE', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar");

        $response->assertOk();
        $response->assertJsonPath('data.attributes.avatar', null);
        $response->assertJsonPath('data.attributes.avatar_colour', $colour);
        $this->assertNull($contact->refresh()->avatar_file_id);
    }

    #[Test]
    public function it_refuses_an_upload_but_still_takes_the_picture_off_while_file_upload_is_off(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);

        Sanctum::actingAs($user);

        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar", [
            'avatar' => UploadedFile::fake()->image('pam.jpg', 400, 400),
        ])->assertOk();

        $user->account->features()->deactivate('file-upload');
        Feature::flushCache();

        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar", [
            'avatar' => UploadedFile::fake()->image('jim.jpg', 400, 400),
        ])->assertNotFound();

        $this->json('DELETE', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar")->assertOk();

        $this->assertNull($contact->refresh()->avatar_file_id);
    }

    #[Test]
    public function it_returns_not_found_for_a_contact_of_another_account(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create();
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $vault->account_id]);

        Sanctum::actingAs($user);

        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar", [
            'avatar' => UploadedFile::fake()->image('pam.jpg', 400, 400),
        ])->assertNotFound();
        $this->json('DELETE', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar")->assertNotFound();
        $this->assertNull($contact->refresh()->avatar_file_id);
    }

    #[Test]
    public function it_returns_not_found_for_a_contact_reached_through_the_wrong_vault_of_the_same_account(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $other = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);

        Sanctum::actingAs($user);

        $this->json('POST', "/api/v1/vaults/{$other->uuid}/contacts/{$contact->uuid}/avatar", [
            'avatar' => UploadedFile::fake()->image('pam.jpg', 400, 400),
        ])->assertNotFound();
        $this->assertNull($contact->refresh()->avatar_file_id);
    }

    #[Test]
    public function it_serves_the_thumbnail_of_the_avatar_to_a_token(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = $this->contactWithAvatar($user, $vault);

        Sanctum::actingAs($user);

        $response = $this->get("/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar");

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/webp');
        $response->assertHeader('X-Avatar-Source', 'photo');
        $this->assertSame('thumbnail of Pam', $response->streamedContent());
    }

    #[Test]
    public function it_draws_the_initials_of_a_contact_without_a_photo_and_asks_gravatar_nothing_while_it_is_off(): void
    {
        Http::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Dwight', 'last_name' => 'Schrute', 'avatar_colour' => '#22c55e']);
        $this->emailOf($contact, 'dwight@schrutefarms.com');

        Sanctum::actingAs($user);

        $response = $this->get("/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar");

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/svg+xml');
        $response->assertHeader('X-Avatar-Source', 'initials');
        $this->assertStringContainsString('>DS</text>', (string) $response->getContent());
        $this->assertStringContainsString('#22c55e', (string) $response->getContent());
        Http::assertNothingSent();
    }

    #[Test]
    public function it_answers_the_gravatar_of_a_contact_without_a_photo_when_the_setting_is_on(): void
    {
        Http::fake([
            'gravatar.com/avatar/'.hash('sha256', 'jim@dundermifflin.com').'*' => Http::response('jim-face', 200, ['Content-Type' => 'image/jpeg']),
        ]);

        $user = User::factory()->create(['uses_gravatar' => true]);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Jim']);
        $this->emailOf($contact, 'jim@dundermifflin.com');

        Sanctum::actingAs($user);

        $response = $this->get("/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar");

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/jpeg');
        $response->assertHeader('X-Avatar-Source', 'gravatar');
        $this->assertSame('jim-face', $response->getContent());
    }

    #[Test]
    public function it_draws_the_initials_when_gravatar_cannot_be_reached(): void
    {
        Http::fake(['gravatar.com/*' => Http::failedConnection()]);

        $user = User::factory()->create(['uses_gravatar' => true]);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id]);
        $this->emailOf($contact, 'jim@dundermifflin.com');

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar")
            ->assertOk()
            ->assertHeader('X-Avatar-Source', 'initials');
    }

    #[Test]
    public function it_escapes_the_initials_it_draws(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => '<script>', 'last_name' => '&']);

        Sanctum::actingAs($user);

        $body = (string) $this->get("/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar")->getContent();

        $this->assertStringNotContainsString('<script', $body);
        $this->assertStringContainsString('&lt;&amp;', $body);
    }

    #[Test]
    public function it_draws_the_initials_when_the_photo_is_missing_from_the_disk(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = $this->contactWithAvatar($user, $vault);
        Storage::disk('local')->delete($contact->avatar->variantPath(Contact::AVATAR_THUMBNAIL_PIXELS));

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar")
            ->assertOk()
            ->assertHeader('X-Avatar-Source', 'initials');
    }

    #[Test]
    public function it_answers_not_found_for_an_avatar_reached_through_another_vault(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $elsewhere = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = $this->contactWithAvatar($user, $vault);

        Sanctum::actingAs($user);

        $this->getJson("/api/v1/vaults/{$elsewhere->uuid}/contacts/{$contact->uuid}/avatar")->assertNotFound();
    }

    #[Test]
    public function it_answers_not_found_for_the_avatar_of_another_account(): void
    {
        Storage::fake('local');

        $stranger = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $stranger->account_id]);
        $contact = $this->contactWithAvatar($stranger, $vault);

        Sanctum::actingAs(User::factory()->create());

        $this->getJson("/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar")->assertNotFound();
    }

    private function emailOf(Contact $contact, string $email): void
    {
        $field = Field::factory()->create([
            'account_id' => $contact->account_id,
            'section_version_id' => SectionVersion::factory()->create(['account_id' => $contact->account_id])->id,
            'type' => FieldTypeEnum::Email,
        ]);

        FieldValue::factory()->create([
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'field_key' => $field->key,
            'value_string' => $email,
        ]);
    }

    private function contactWithAvatar(User $user, Vault $vault): Contact
    {
        $file = File::factory()->image()->used()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'mime_type' => 'image/webp',
            'variants' => [['suffix' => '-96', 'pixels' => Contact::AVATAR_THUMBNAIL_PIXELS]],
        ]);
        Storage::disk('local')->put($file->path, 'Pam at full size');
        Storage::disk('local')->put("{$file->path}-96", 'thumbnail of Pam');

        return Contact::factory()->create([
            'vault_id' => $vault->id,
            'first_name' => 'Pam',
            'avatar_file_id' => $file->id,
        ]);
    }

    #[Test]
    public function it_refuses_a_picture_too_large_to_process_in_the_memory_left(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);
        $limit = (string) ini_get('memory_limit');

        Sanctum::actingAs($user);

        ini_set('memory_limit', (string) (memory_get_usage(true) + 64 * 1024 * 1024));

        try {
            $response = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/avatar", [
                'avatar' => UploadedFile::fake()->createWithContent('meredith.jpg', "\xFF\xD8\xFF\xC0\x00\x11\x08".pack('n', 8000).pack('n', 8000)."\x03\x01\x22\x00\x02\x11\x01\x03\x11\x01\xFF\xD9"),
            ]);
        } finally {
            ini_set('memory_limit', $limit);
        }

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['avatar' => 'This photo has too many pixels to be processed. Try a smaller one.']);
        $this->assertNull($contact->refresh()->avatar_file_id);
    }
}
