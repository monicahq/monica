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
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Dav\Structure;
use Tests\TestCase;

final class GroupVCardControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_answers_with_the_card_of_the_group_and_of_its_members(): void
    {
        Queue::fake();

        [$user, $vault, $group] = $this->finerThingsClubWithASecret();

        $response = $this->withToken($user->createToken('Pam’s script')->plainTextToken)
            ->get("/api/v1/vaults/{$vault->uuid}/groups/{$group->uuid}/vcard");

        $response->assertOk();
        $response->assertHeader('content-type', 'text/vcard; charset=utf-8');
        $response->assertDownload('finer-things-club.vcf');
        $this->assertStringContainsString('KIND:group', $response->streamedContent());
        $this->assertStringContainsString('N:Beesly;Pam;;;', $response->streamedContent());
    }

    #[Test]
    public function it_hands_a_sensitive_value_of_a_member_to_a_key_minted_to_reach_it(): void
    {
        Queue::fake();

        [$user, $vault, $group] = $this->finerThingsClubWithASecret();

        $cards = $this->withToken($user->createToken('Pam’s script', ['sensitive-fields'])->plainTextToken)
            ->get("/api/v1/vaults/{$vault->uuid}/groups/{$group->uuid}/vcard")
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('+15705551212', $cards);
    }

    #[Test]
    public function it_keeps_a_sensitive_value_of_a_member_from_a_key_that_was_not_minted_to_reach_it(): void
    {
        Queue::fake();

        [$user, $vault, $group] = $this->finerThingsClubWithASecret();

        $cards = $this->withToken($user->createToken('Pam’s script', ['*'])->plainTextToken)
            ->get("/api/v1/vaults/{$vault->uuid}/groups/{$group->uuid}/vcard")
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('N:Beesly;Pam;;;', $cards);
        $this->assertStringNotContainsString('+15705551212', $cards);
    }

    #[Test]
    public function it_hands_over_exactly_what_the_interface_downloads(): void
    {
        Queue::fake();
        $this->freezeTime();

        [$user, $vault, $group] = $this->finerThingsClubWithASecret();

        $throughTheApi = $this->withToken($user->createToken('Pam’s script', ['sensitive-fields'])->plainTextToken)
            ->get("/api/v1/vaults/{$vault->uuid}/groups/{$group->uuid}/vcard")
            ->streamedContent();

        $throughTheScreen = $this->actingAs($user, 'web')
            ->get(route('groups.vcard.show', ['vault' => $vault, 'group' => $group]))
            ->streamedContent();

        $this->assertSame($throughTheScreen, $throughTheApi);
    }

    #[Test]
    public function it_returns_not_found_for_a_group_reached_through_the_wrong_vault_of_the_same_account(): void
    {
        [$user, , $group] = $this->finerThingsClubWithASecret();
        $otherVault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->withToken($user->createToken('Pam’s script')->plainTextToken)
            ->get("/api/v1/vaults/{$otherVault->uuid}/groups/{$group->uuid}/vcard")
            ->assertNotFound();
    }

    #[Test]
    public function it_returns_not_found_for_a_group_of_another_account(): void
    {
        [, $vault, $group] = $this->finerThingsClubWithASecret();
        $stranger = User::factory()->create();

        $this->withToken($stranger->createToken('Jan’s script')->plainTextToken)
            ->get("/api/v1/vaults/{$vault->uuid}/groups/{$group->uuid}/vcard")
            ->assertNotFound();
    }

    #[Test]
    public function it_returns_not_found_while_the_export_is_off(): void
    {
        [$user, $vault, $group] = $this->finerThingsClubWithASecret();

        $user->account->features()->deactivate('vcard-export');
        Feature::flushCache();

        $this->withToken($user->createToken('Pam’s script')->plainTextToken)
            ->get("/api/v1/vaults/{$vault->uuid}/groups/{$group->uuid}/vcard")
            ->assertNotFound();
    }

    /** @return array{0: User, 1: Vault, 2: Group} */
    private function finerThingsClubWithASecret(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $version = Structure::asTheDefaultOf($user, $vault, [
            ['type' => FieldTypeEnum::Phone, 'label' => 'Private line', 'is_sensitive' => true],
        ]);
        $pam = Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'structure_version_id' => $version->id,
            'first_name' => 'Pam',
            'last_name' => 'Beesly',
        ]);

        $field = $version->sectionVersions()->with('fields')->get()
            ->flatMap(fn ($section) => $section->fields)
            ->values()
            ->first();

        FieldValue::factory()->create([
            'value_string' => '+15705551212',
            'valuable_type' => $pam->getMorphClass(),
            'valuable_id' => $pam->id,
            'account_id' => $pam->account_id,
            'vault_id' => $pam->vault_id,
            'field_id' => $field instanceof Field ? $field->id : null,
            'field_key' => $field instanceof Field ? $field->key : null,
        ]);

        $group = Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club']);
        GroupMember::factory()->create(['group_id' => $group->id, 'contact_id' => $pam->id]);

        return [$user, $vault, $group];
    }
}
