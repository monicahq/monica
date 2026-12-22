<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Actions\UpdateContactAvatar;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactAvatarControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_puts_a_picture_on_a_contact(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id]);

        $response = $this->actingAs($user)->post(
            route('contacts.avatar.update', ['vault' => $vault, 'contact' => $contact]),
            ['avatar' => UploadedFile::fake()->image('michael.jpg', 400, 400)],
        );

        $response->assertRedirect(route('contacts.edit', ['vault' => $vault, 'contact' => $contact]));
        $response->assertSessionHas('status');

        $contact->refresh();

        $this->assertTrue($contact->hasAvatar());

        Storage::disk('local')->assertExists((string) $contact->avatar?->path);
    }

    #[Test]
    public function it_takes_the_picture_off_a_contact(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id]);

        new UpdateContactAvatar(
            user: $user,
            vault: $vault,
            contact: $contact,
            upload: UploadedFile::fake()->image('pam.jpg', 400, 400),
        )->execute();

        $response = $this->actingAs($user)->delete(
            route('contacts.avatar.destroy', ['vault' => $vault, 'contact' => $contact]),
        );

        $response->assertRedirect(route('contacts.edit', ['vault' => $vault, 'contact' => $contact]));
        $response->assertSessionHas('status');

        $this->assertFalse($contact->refresh()->hasAvatar());
    }

    #[Test]
    public function it_refuses_something_that_is_not_an_image(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id]);

        $response = $this->actingAs($user)->post(
            route('contacts.avatar.update', ['vault' => $vault, 'contact' => $contact]),
            ['avatar' => UploadedFile::fake()->create('dundies.pdf', 10, 'application/pdf')],
        );

        $response->assertInvalid('avatar');

        $this->assertFalse($contact->refresh()->hasAvatar());
    }

    #[Test]
    public function it_refuses_a_picture_taller_than_the_limit(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id]);

        $response = $this->actingAs($user)->post(
            route('contacts.avatar.update', ['vault' => $vault, 'contact' => $contact]),
            ['avatar' => UploadedFile::fake()->image('dundies.png', 1, 8193)],
        );

        $response->assertInvalid('avatar');

        $this->assertFalse($contact->refresh()->hasAvatar());
    }

    #[Test]
    public function it_refuses_a_picture_that_would_take_the_account_past_its_storage(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $user->account->update([
            'storage_limit_in_bytes' => 1024,
            'storage_used_in_bytes' => 1024,
        ]);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);

        $response = $this->actingAs($user)->post(
            route('contacts.avatar.update', ['vault' => $vault, 'contact' => $contact]),
            ['avatar' => UploadedFile::fake()->image('pam.jpg', 400, 400)],
        );

        $response->assertInvalid('avatar');

        $this->assertFalse($contact->refresh()->hasAvatar());
    }

    #[Test]
    public function it_refuses_a_picture_too_large_to_process_in_the_memory_left(): void
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);
        $limit = (string) ini_get('memory_limit');

        ini_set('memory_limit', (string) (memory_get_usage(true) + 64 * 1024 * 1024));

        try {
            $response = $this->actingAs($user)->post(
                route('contacts.avatar.update', ['vault' => $vault, 'contact' => $contact]),
                ['avatar' => UploadedFile::fake()->createWithContent('meredith.jpg', "\xFF\xD8\xFF\xC0\x00\x11\x08".pack('n', 8000).pack('n', 8000)."\x03\x01\x22\x00\x02\x11\x01\x03\x11\x01\xFF\xD9")],
            );
        } finally {
            ini_set('memory_limit', $limit);
        }

        $response->assertInvalid(['avatar' => 'This photo has too many pixels to be processed. Try a smaller one.']);

        $this->assertFalse($contact->refresh()->hasAvatar());
    }
}
