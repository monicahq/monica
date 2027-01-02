<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\ContactAvatar;
use App\Models\Contact;
use App\Models\File;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactAvatarTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_points_at_the_uploaded_photo_even_when_gravatar_is_on(): void
    {
        $user = User::factory()->create(['uses_gravatar' => true]);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $photo = File::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $michael = Contact::factory()->create(['vault_id' => $vault->id, 'avatar_file_id' => $photo->id]);

        $this->assertSame(
            route('files.variants.show', ['vault' => $vault, 'file' => $photo, 'size' => Contact::AVATAR_THUMBNAIL_PIXELS]),
            ContactAvatar::webUrl($michael, $vault),
        );

        $this->assertSame(
            route('files.show', ['vault' => $vault, 'file' => $photo]),
            ContactAvatar::webUrl($michael, $vault, size: null),
        );
    }

    #[Test]
    public function it_points_at_the_gravatar_only_when_the_owner_turned_it_on(): void
    {
        $pam = User::factory()->create(['uses_gravatar' => true]);
        $pamsVault = Vault::factory()->create(['account_id' => $pam->account_id]);
        $jim = Contact::factory()->create(['vault_id' => $pamsVault->id]);

        $oscar = User::factory()->create();
        $oscarsVault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $kevin = Contact::factory()->create(['vault_id' => $oscarsVault->id]);

        $this->actingAs($pam);
        $this->assertSame(
            route('contacts.gravatar.show', ['vault' => $pamsVault, 'contact' => $jim]),
            ContactAvatar::webUrl($jim, $pamsVault),
        );

        $this->assertFalse($pamsVault->relationLoaded('account'));
        $this->assertNull(ContactAvatar::webUrl($kevin, $oscarsVault));
    }
}
