<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Enums\FieldTypeEnum;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\File;
use App\Models\SectionVersion;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactGravatarControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_answers_the_gravatar_of_the_first_address_that_has_one(): void
    {
        $this->fakeGravatar(['jim@athlead.com' => 'jim-face']);

        [$user, $vault, $jim] = $this->contactOf(usesGravatar: true);
        $this->address($jim, 'jim@dundermifflin.com', position: 1);
        $this->address($jim, 'jim@athlead.com', position: 2);

        $response = $this->actingAs($user)->get(route('contacts.gravatar.show', ['vault' => $vault, 'contact' => $jim]));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/jpeg');
        $this->assertSame('jim-face', $response->getContent());
        $this->assertStringContainsString('private', (string) $response->headers->get('Cache-Control'));
    }

    #[Test]
    public function it_answers_not_found_and_asks_nothing_when_the_setting_is_off(): void
    {
        $this->fakeGravatar(['jim@dundermifflin.com' => 'jim-face']);

        [$user, $vault, $jim] = $this->contactOf(usesGravatar: false);
        $this->address($jim, 'jim@dundermifflin.com');

        $this->actingAs($user)
            ->get(route('contacts.gravatar.show', ['vault' => $vault, 'contact' => $jim]))
            ->assertNotFound();

        Http::assertNothingSent();
    }

    #[Test]
    public function it_answers_not_found_and_asks_nothing_when_the_contact_has_a_photo(): void
    {
        $this->fakeGravatar(['michael@dundermifflin.com' => 'michael-face']);

        [$user, $vault, $michael] = $this->contactOf(usesGravatar: true);
        $photo = File::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $michael->update(['avatar_file_id' => $photo->id]);
        $this->address($michael, 'michael@dundermifflin.com');

        $this->actingAs($user)
            ->get(route('contacts.gravatar.show', ['vault' => $vault, 'contact' => $michael]))
            ->assertNotFound();

        Http::assertNothingSent();
    }

    #[Test]
    public function it_answers_not_found_when_no_address_has_a_gravatar(): void
    {
        $this->fakeGravatar([]);

        [$user, $vault, $dwight] = $this->contactOf(usesGravatar: true);
        $this->address($dwight, 'dwight@schrutefarms.com');

        $this->actingAs($user)
            ->get(route('contacts.gravatar.show', ['vault' => $vault, 'contact' => $dwight]))
            ->assertNotFound();
    }

    #[Test]
    public function it_never_sends_a_sensitive_or_detached_address(): void
    {
        $this->fakeGravatar(['angela@private.com' => 'angela-face', 'angela@old.com' => 'old-face']);

        [$user, $vault, $angela] = $this->contactOf(usesGravatar: true);
        $this->address($angela, 'angela@private.com', sensitive: true);
        $this->address($angela, 'angela@old.com', detached: true);

        $this->actingAs($user)
            ->get(route('contacts.gravatar.show', ['vault' => $vault, 'contact' => $angela]))
            ->assertNotFound();

        Http::assertNothingSent();
    }

    #[Test]
    public function it_never_sends_an_address_held_in_a_sensitive_repeater(): void
    {
        $this->fakeGravatar(['angela@private.com' => 'angela-face']);

        [$user, $vault, $angela] = $this->contactOf(usesGravatar: true);
        $this->address($angela, 'angela@private.com');
        $repeater = Field::factory()->repeater()->sensitive()->create(['account_id' => $angela->account_id]);
        Field::query()->whereKeyNot($repeater->id)->update(['parent_field_id' => $repeater->id]);

        $this->actingAs($user)
            ->get(route('contacts.gravatar.show', ['vault' => $vault, 'contact' => $angela]))
            ->assertNotFound();

        Http::assertNothingSent();
    }

    #[Test]
    public function it_answers_not_found_for_a_contact_reached_through_the_wrong_vault(): void
    {
        $this->fakeGravatar(['jim@dundermifflin.com' => 'jim-face']);

        [$user, , $jim] = $this->contactOf(usesGravatar: true);
        $elsewhere = Vault::factory()->create(['account_id' => $user->account_id]);
        $this->address($jim, 'jim@dundermifflin.com');

        $this->actingAs($user)
            ->get(route('contacts.gravatar.show', ['vault' => $elsewhere, 'contact' => $jim]))
            ->assertNotFound();
    }

    /** @param array<string, string> $pictures */
    private function fakeGravatar(array $pictures): void
    {
        $fakes = [];

        foreach ($pictures as $email => $body) {
            $fakes['gravatar.com/avatar/'.hash('sha256', $email).'*'] = Http::response($body, 200, ['Content-Type' => 'image/jpeg']);
        }

        Http::fake([...$fakes, 'gravatar.com/*' => Http::response('', 404)]);
    }

    /** @return array{0: User, 1: Vault, 2: Contact} */
    private function contactOf(bool $usesGravatar): array
    {
        $user = User::factory()->create(['uses_gravatar' => $usesGravatar]);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id]);

        return [$user, $vault, $contact];
    }

    private function address(Contact $contact, string $email, int $position = 1, bool $sensitive = false, bool $detached = false): void
    {
        $field = Field::factory()->create([
            'account_id' => $contact->account_id,
            'section_version_id' => SectionVersion::factory()->create(['account_id' => $contact->account_id])->id,
            'type' => FieldTypeEnum::Email,
            'position' => $position,
            'is_sensitive' => $sensitive,
        ]);

        FieldValue::factory()->create([
            'valuable_type' => Contact::class,
            'valuable_id' => $contact->id,
            'field_id' => $field->id,
            'field_key' => $field->key,
            'value_string' => $email,
            'is_detached' => $detached,
            'detached_at' => $detached ? now() : null,
        ]);
    }
}
