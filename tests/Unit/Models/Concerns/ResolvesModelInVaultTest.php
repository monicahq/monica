<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models\Concerns;

use App\Models\Entity;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ResolvesModelInVaultTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function a_model_naming_one_column_resolves_by_it(): void
    {
        $user = User::factory()->create();
        $entity = $this->entityOf($user);

        $this->actingAs($user);

        $this->assertTrue($entity->is(new Entity()->resolveRouteBinding($entity->uuid)));
    }

    #[Test]
    public function it_still_accepts_the_primary_key_as_a_second_spelling(): void
    {
        $user = User::factory()->create();
        $entity = $this->entityOf($user);

        $this->actingAs($user);

        $this->assertTrue($entity->is(new Entity()->resolveRouteBinding((string) $entity->id)));
    }

    #[Test]
    public function it_still_honours_a_column_the_route_names_outright(): void
    {
        $user = User::factory()->create();
        $entity = $this->entityOf($user);

        $this->actingAs($user);

        $this->assertTrue($entity->is(new Entity()->resolveRouteBinding($entity->uuid, 'uuid')));
    }

    #[Test]
    public function it_never_puts_a_value_that_does_not_read_as_a_uuid_to_the_uuid_column(): void
    {
        $user = User::factory()->create();
        $this->entityOf($user);
        $queries = [];
        DB::listen(function (QueryExecuted $query) use (&$queries): void {
            $queries[] = $query->sql;
        });

        $this->actingAs($user);

        $this->assertNull(new Entity()->resolveRouteBinding('dwight-schrute'));
        $this->assertSame([], array_filter($queries, fn (string $sql): bool => str_contains($sql, 'uuid')));
    }

    #[Test]
    public function it_still_refuses_a_record_of_another_account(): void
    {
        $user = User::factory()->create();
        $entity = Entity::factory()->create();

        $this->actingAs($user);

        $this->assertNotSame($user->account_id, $entity->account_id);
        $this->assertNull(new Entity()->resolveRouteBinding($entity->uuid));
    }

    private function entityOf(User $user): Entity
    {
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return Entity::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
        ]);
    }

    #[Test]
    public function it_refuses_a_record_reached_through_another_vault_of_the_same_account(): void
    {
        $user = User::factory()->create();
        $entity = $this->entityOf($user);
        $otherVault = Vault::factory()->create(['account_id' => $user->account_id]);

        Route::middleware('web')->get('test/{vault}/{entity}', fn (Vault $vault, Entity $entity): string => $entity->uuid);

        $this->actingAs($user)->get("test/{$entity->vault->uuid}/{$entity->uuid}")->assertOk();
        $this->actingAs($user)->get("test/{$otherVault->uuid}/{$entity->uuid}")->assertNotFound();
    }
}
