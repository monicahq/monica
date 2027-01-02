<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Mcp\Tools;

use App\Mcp\Servers\MonicaServer;
use App\Mcp\Tools\CreateKnowledgeNote;
use App\Mcp\Tools\CreateLocation;
use App\Mcp\Tools\CreatePossessionMaintenanceRecord;
use App\Mcp\Tools\GetEntity;
use App\Mcp\Tools\GetLocation;
use App\Mcp\Tools\GetMe;
use App\Mcp\Tools\ListLogs;
use App\Mcp\Tools\SearchRecords;
use App\Mcp\Tools\UpdateLocation;
use App\Mcp\Tools\UpdateValueList;
use App\Mcp\Tools\UpdateValueListItem;
use App\Models\Entity;
use App\Models\KnowledgeNote;
use App\Models\Location;
use App\Models\Log;
use App\Models\Possession;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Mcp\Servers\ServerWithFixtureTools;
use Tests\Fixtures\Mcp\Tools\DeleteLocationAnsweringRaw;
use Tests\TestCase;

final class MirrorsAnApiCapabilityTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_passes_the_input_on_to_the_endpoint(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $warehouse = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Warehouse']);

        MonicaServer::actingAs($user)->tool(UpdateLocation::class, [
            'location' => $warehouse->uuid,
            'name' => 'Annex',
        ])->assertOk()->assertHasNoErrors();

        $this->assertDatabaseHas('locations', ['id' => $warehouse->id, 'name' => 'Annex']);
    }

    #[Test]
    public function it_returns_a_single_record_without_the_data_wrapper(): void
    {
        $user = User::factory()->create();
        $warehouse = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Warehouse']);

        MonicaServer::actingAs($user)->tool(GetLocation::class, ['location' => $warehouse->uuid])
            ->assertOk()
            ->assertSee('"name":"Warehouse"')
            ->assertDontSee('"data":');
    }

    #[Test]
    public function it_answers_the_body_of_an_endpoint_that_returns_a_resource(): void
    {
        $user = User::factory()->create(['first_name' => 'Oscar', 'uses_gravatar' => true]);

        MonicaServer::actingAs($user)->tool(GetMe::class)
            ->assertOk()
            ->assertSee('"first_name":"Oscar"')
            ->assertSee('"uses_gravatar":true')
            ->assertDontSee('"data":');
    }

    #[Test]
    public function it_relays_a_refusal_of_the_endpoint_word_for_word(): void
    {
        $user = User::factory()->create();
        $warehouse = Location::factory()->create(['account_id' => $user->account_id]);

        MonicaServer::actingAs($user)->tool(UpdateLocation::class, [
            'location' => $warehouse->uuid,
            'name' => str_repeat('a', 256),
        ])->assertHasErrors([__('validation.max.string', ['attribute' => 'name', 'max' => 255])]);
    }

    #[Test]
    public function it_comes_back_empty_when_the_endpoint_answers_without_a_body(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $warehouse = Location::factory()->create(['account_id' => $user->account_id]);

        ServerWithFixtureTools::actingAs($user)->tool(DeleteLocationAnsweringRaw::class, ['location' => $warehouse->uuid])
            ->assertOk()
            ->assertHasNoErrors();

        $this->assertModelMissing($warehouse);
    }

    #[Test]
    public function it_reports_a_record_of_another_account_as_not_existing(): void
    {
        $user = User::factory()->create();
        $elsewhere = Location::factory()->create();

        MonicaServer::actingAs($user)->tool(GetLocation::class, ['location' => $elsewhere->uuid])
            ->assertHasErrors([__('That location does not exist.')]);
    }

    #[Test]
    public function it_reports_a_value_list_of_another_account_or_of_one_field_as_not_existing(): void
    {
        $user = User::factory()->create();
        $elsewhere = ValueList::factory()->create();
        $beets = ValueList::factory()->create(['account_id' => $user->account_id, 'is_shared' => false]);

        foreach ([$elsewhere, $beets] as $list) {
            MonicaServer::actingAs($user)->tool(UpdateValueList::class, ['value_list' => $list->id, 'name' => 'Paper suppliers'])
                ->assertHasErrors([__('That value list does not exist.')]);
        }
    }

    #[Test]
    public function it_reports_a_value_of_another_list_as_not_existing(): void
    {
        $user = User::factory()->create();
        $suppliers = ValueList::factory()->create(['account_id' => $user->account_id]);
        $departments = ValueList::factory()->create(['account_id' => $user->account_id]);
        $sales = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $departments->id]);

        MonicaServer::actingAs($user)->tool(UpdateValueListItem::class, ['value_list' => $suppliers->id, 'value_list_item' => $sales->id, 'label' => 'Staples'])
            ->assertHasErrors([__('That value does not exist.')]);
    }

    #[Test]
    public function it_reports_a_record_of_another_vault_as_not_existing(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $stamford = Vault::factory()->create(['account_id' => $user->account_id]);
        $elsewhere = Entity::factory()->create(['vault_id' => $stamford->id]);

        MonicaServer::actingAs($user)->tool(GetEntity::class, ['vault' => $vault->uuid, 'entity' => $elsewhere->uuid])
            ->assertHasErrors([__('That record does not exist.')]);
    }

    #[Test]
    public function it_answers_the_page_that_was_asked_for(): void
    {
        $user = User::factory()->create();
        Log::factory()->count(3)->create(['account_id' => $user->account_id, 'user_id' => $user->id]);

        MonicaServer::actingAs($user)->tool(ListLogs::class, ['page' => 2, 'per_page' => 2])
            ->assertOk()
            ->assertSee('"page":2');
    }

    #[Test]
    public function it_reports_a_record_named_in_the_body_that_does_not_exist(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $possession = Possession::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        MonicaServer::actingAs($user)->tool(CreatePossessionMaintenanceRecord::class, [
            'vault' => $vault->uuid,
            'possession' => $possession->uuid,
            'maintenance_type' => 'servicing',
            'title' => 'New toner for the Dunder Mifflin copier',
            'performed_on' => now()->toDateString(),
            'condition_before_id' => (string) Str::uuid(),
        ])->assertHasErrors([__('That record does not exist.')]);
    }

    #[Test]
    public function it_reports_an_error_the_endpoint_answers_without_throwing(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        MonicaServer::actingAs($user)->tool(SearchRecords::class, ['vault' => $vault->uuid, 'query' => 'Schrute'])
            ->assertHasErrors();
    }

    #[Test]
    public function it_reads_blank_values_as_the_api_does(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        MonicaServer::actingAs($user)->tool(CreateLocation::class, [
            'name' => 'Warehouse',
            'parent_id' => '',
            'address' => '   ',
        ])->assertOk()->assertHasNoErrors();

        $this->assertDatabaseHas('locations', [
            'account_id' => $user->account_id,
            'parent_id' => null,
            'name' => 'Warehouse',
            'address' => null,
        ]);
    }

    #[Test]
    public function it_passes_the_text_of_a_note_on_as_written(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        MonicaServer::actingAs($user)->tool(CreateKnowledgeNote::class, [
            'vault' => $vault->uuid,
            'title' => 'Dundies',
            'body' => "    Best dressed\n",
        ])->assertOk()->assertHasNoErrors();

        $this->assertEquals("    Best dressed\n", KnowledgeNote::query()->sole()->body);
    }
}
