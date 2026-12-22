<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Actions\CreateLifeEvent;
use App\Enums\FieldTypeEnum;
use App\Enums\LifeEventSourceEnum;
use App\Models\Contact;
use App\Models\Field;
use App\Models\File;
use App\Models\Group;
use App\Models\LifeEvent;
use App\Models\LifeEventType;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LifeEventFileContentControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_streams_the_file_a_field_of_the_life_event_holds(): void
    {
        [$user, $vault, $jim, $party] = $this->office();
        $lifeEvent = $this->recorded($user, $vault, $jim, $party);
        $file = File::query()->sole();

        Sanctum::actingAs($user);

        $response = $this->get("/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}/files/{$file->uuid}/content");

        $response->assertOk();
        $this->assertStringStartsWith($file->mime_type, (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('invitation.txt', (string) $response->headers->get('Content-Disposition'));
        $this->assertSame('Casino night at Dunder Mifflin', $response->streamedContent());
    }

    #[Test]
    public function it_streams_the_file_of_a_life_event_recorded_on_a_group(): void
    {
        [$user, $vault, $jim, $party] = $this->office();
        $group = Group::factory()->create(['vault_id' => $vault->id, 'name' => 'Party planning committee']);
        $lifeEvent = $this->recorded($user, $vault, $jim, $party, $group);
        $file = File::query()->sole();

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}/files/{$file->uuid}/content")->assertOk();
    }

    #[Test]
    public function it_returns_not_found_for_a_file_another_life_event_holds(): void
    {
        [$user, $vault, $jim, $party] = $this->office();
        $this->recorded($user, $vault, $jim, $party);
        $file = File::query()->sole();
        $other = LifeEvent::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$vault->uuid}/life-events/{$other->uuid}/files/{$file->uuid}/content")->assertNotFound();
    }

    #[Test]
    public function it_returns_not_found_when_the_bytes_are_gone(): void
    {
        [$user, $vault, $jim, $party] = $this->office();
        $lifeEvent = $this->recorded($user, $vault, $jim, $party);
        $file = File::query()->sole();
        Storage::disk('local')->delete($file->path);

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}/files/{$file->uuid}/content")->assertNotFound();
    }

    #[Test]
    public function it_withholds_the_file_of_a_sensitive_field_from_a_key_without_the_scope(): void
    {
        [$user, $vault, $jim, $party] = $this->office();
        Field::query()->update(['is_sensitive' => true]);
        $lifeEvent = $this->recorded($user, $vault, $jim, $party);
        $file = File::query()->sole();
        $url = "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}/files/{$file->uuid}/content";

        $this->withToken($user->createToken('Plain')->plainTextToken)->get($url)->assertNotFound();
    }

    #[Test]
    public function it_withholds_a_file_held_in_a_sensitive_repeater_from_a_key_without_the_scope(): void
    {
        [$user, $vault, $jim, $party] = $this->office();
        $lifeEvent = $this->recorded($user, $vault, $jim, $party);
        $repeater = Field::factory()->repeater()->sensitive()->create(['account_id' => $user->account_id]);
        Field::query()->whereKeyNot($repeater->id)->update(['parent_field_id' => $repeater->id]);
        $file = File::query()->sole();
        $url = "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}/files/{$file->uuid}/content";

        $this->withToken($user->createToken('Plain')->plainTextToken)->get($url)->assertNotFound();
    }

    #[Test]
    public function it_returns_not_found_for_a_life_event_reached_through_another_vault(): void
    {
        [$user, $vault, $jim, $party] = $this->office();
        $lifeEvent = $this->recorded($user, $vault, $jim, $party);
        $file = File::query()->sole();
        $otherVault = Vault::factory()->create(['account_id' => $user->account_id]);

        Sanctum::actingAs($user);

        $this->get("/api/v1/vaults/{$otherVault->uuid}/life-events/{$lifeEvent->uuid}/files/{$file->uuid}/content")->assertNotFound();
    }

    #[Test]
    public function it_returns_not_found_for_a_life_event_of_another_account(): void
    {
        [$user, $vault, $jim, $party] = $this->office();
        $lifeEvent = $this->recorded($user, $vault, $jim, $party);
        $file = File::query()->sole();

        Sanctum::actingAs(User::factory()->create());

        $this->get("/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}/files/{$file->uuid}/content")->assertNotFound();
    }

    /** @return array{0: User, 1: Vault, 2: Contact, 3: LifeEventType} */
    private function office(): array
    {
        Queue::fake();
        Storage::fake('local');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Jim']);

        return [$user, $vault, $jim, $this->lifeEventTypeAsking($user, 'Party', ['Invitation' => FieldTypeEnum::File])];
    }

    private function recorded(User $user, Vault $vault, Contact $contact, LifeEventType $type, ?Group $group = null): LifeEvent
    {
        $invitation = $type->structure->publishedVersion->inputFields()->firstOrFail();

        return new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $contact,
            lifeEventType: $type,
            happenedOn: CarbonImmutable::parse('2026-10-09'),
            values: [$invitation->id => UploadedFile::fake()->createWithContent('invitation.txt', 'Casino night at Dunder Mifflin')],
            createdFrom: ! $group instanceof Group ? LifeEventSourceEnum::Contact : LifeEventSourceEnum::Group,
            group: $group,
        )->execute();
    }
}
