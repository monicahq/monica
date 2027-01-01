<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateDefaultLifeEventCategories;
use App\Enums\LifeEventCategoryEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\LifeEventCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CreateDefaultLifeEventCategoriesTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_gives_the_account_the_eight_supplied_categories(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $categories = new CreateDefaultLifeEventCategories(user: $user)->execute();

        $this->assertCount(8, $categories);
        $this->assertInstanceOf(LifeEventCategory::class, $categories[0]);
        $this->assertEquals(8, LifeEventCategory::query()->where('account_id', $user->account_id)->count());

        Queue::assertPushedOn('low', LogUserAction::class, function (LogUserAction $job): bool {
            return $job->action === UserActionEnum::LifeEventCategoriesSeeded;
        });
    }

    #[Test]
    public function it_files_them_in_the_order_the_product_gives_them(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        new CreateDefaultLifeEventCategories(user: $user)->execute();

        $keys = LifeEventCategory::query()
            ->where('account_id', $user->account_id)
            ->orderBy('position')
            ->pluck('key')
            ->all();

        $this->assertEquals(array_map(fn (LifeEventCategoryEnum $case): string => $case->value, LifeEventCategoryEnum::cases()), $keys);
        $this->assertEquals('other', $keys[7]);
    }

    #[Test]
    public function it_marks_every_one_as_supplied_and_leaves_the_wording_to_the_translator(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        new CreateDefaultLifeEventCategories(user: $user)->execute();

        $this->assertDatabaseHas('life_event_categories', [
            'account_id' => $user->account_id,
            'key' => 'relationships_and_family',
            'name' => null,
            'is_system' => true,
            'is_active' => true,
            'position' => 1,
        ]);
    }

    #[Test]
    public function it_writes_nothing_when_the_account_already_has_them(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        new CreateDefaultLifeEventCategories(user: $user)->execute();
        new CreateDefaultLifeEventCategories(user: $user)->execute();

        $this->assertEquals(8, LifeEventCategory::query()->where('account_id', $user->account_id)->count());
    }
}
