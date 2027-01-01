<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\Account;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ReadableAddressPreferenceTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function with_the_preference_on_every_address_the_product_builds_names_the_record(): void
    {
        [$user, $vault, $contact] = $this->account(readable: true);

        $this->assertSame(
            "/vaults/{$vault->slug}/contacts/{$contact->slug}",
            parse_url(route('contacts.show', ['vault' => $vault, 'contact' => $contact]), PHP_URL_PATH),
        );

        $this->actingAs($user)->get(route('contacts.index', ['vault' => $vault, 'filter' => 'all']))
            ->assertStatus(200)
            ->assertSee("/vaults/{$vault->slug}/contacts/{$contact->slug}", escape: false);
    }

    #[Test]
    public function with_the_preference_off_every_address_the_product_builds_carries_the_identifier(): void
    {
        [$user, $vault, $contact] = $this->account(readable: false);

        $this->assertSame(
            "/vaults/{$vault->uuid}/contacts/{$contact->uuid}",
            parse_url(route('contacts.show', ['vault' => $vault, 'contact' => $contact]), PHP_URL_PATH),
        );

        $this->actingAs($user)->get(route('contacts.index', ['vault' => $vault, 'filter' => 'all']))
            ->assertStatus(200)
            ->assertSee("/vaults/{$vault->uuid}/contacts/{$contact->uuid}", escape: false)
            ->assertDontSee("/vaults/{$vault->slug}/contacts/{$contact->slug}", escape: false);
    }

    #[Test]
    public function an_address_saved_while_it_was_on_still_answers_once_it_is_off(): void
    {
        [$user, $vault, $contact] = $this->account(readable: false);

        $this->actingAs($user)->get(url("/vaults/{$vault->slug}/contacts/{$contact->slug}"))->assertStatus(200);
        $this->actingAs($user)->get(url("/vaults/{$vault->uuid}/contacts/{$contact->uuid}"))->assertStatus(200);
    }

    /** @return array{0: User, 1: Vault, 2: Contact} */
    private function account(bool $readable): array
    {
        $user = User::factory()->create(['uses_readable_addresses' => $readable]);
        $vault = Vault::factory()->create(['account_id' => $user->account_id, 'name' => 'Dunder Mifflin']);
        $contact = Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'first_name' => 'Jim',
            'last_name' => 'Halpert',
        ]);

        Account::forgetAddressPreferences();

        return [$user, $vault, $contact];
    }
}
