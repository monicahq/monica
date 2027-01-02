<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\ActivateEntityType;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\EntityType;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ActivateEntityTypeTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_allows_records_of_a_kind_to_be_created_again(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $entityType = EntityType::factory()->inactive()->create([
            'account_id' => $user->account_id,
            'name_plural' => 'Wine bottles',
        ]);

        $activated = new ActivateEntityType(user: $user, entityType: $entityType)->execute();

        $this->assertInstanceOf(EntityType::class, $activated);
        $this->assertTrue($entityType->refresh()->is_active);

        Queue::assertPushedOn('low', LogUserAction::class, function (LogUserAction $job): bool {
            return $job->action === UserActionEnum::EntityTypeActivated
                && $job->parameters === ['name' => 'Wine bottles'];
        });
    }

    #[Test]
    public function it_refuses_a_type_in_another_account(): void
    {
        Queue::fake();

        $michael = User::factory()->create();
        $dwight = User::factory()->create();
        $entityType = EntityType::factory()->inactive()->create(['account_id' => $dwight->account_id]);

        $this->expectException(ModelNotFoundException::class);

        try {
            new ActivateEntityType(user: $michael, entityType: $entityType)->execute();
        } finally {
            $this->assertFalse($entityType->refresh()->is_active);
        }
    }
}
