<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdateContactListView;
use App\Enums\ContactGroupingEnum;
use App\Enums\ContactSortEnum;
use App\Enums\SortDirectionEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateContactListViewTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_remembers_how_somebody_was_looking_at_the_people(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $returned = new UpdateContactListView(
            user: $user,
            grouping: ContactGroupingEnum::Favourites,
            sort: ContactSortEnum::LastSpoke,
            direction: SortDirectionEnum::Descending,
        )->execute();

        $this->assertInstanceOf(User::class, $returned);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'contact_list_grouping' => 'favourites',
            'contact_list_sort' => 'last-spoke',
            'contact_list_direction' => 'desc',
        ]);

        Queue::assertNothingPushed();
    }

    #[Test]
    public function it_writes_nothing_when_the_three_choices_already_match(): void
    {
        $user = User::factory()->create([
            'contact_list_grouping' => 'names-only',
            'contact_list_sort' => 'added',
            'contact_list_direction' => 'asc',
        ]);

        $savedAt = $user->updated_at;

        $this->travelTo(now()->addMinute());

        new UpdateContactListView(
            user: $user,
            grouping: ContactGroupingEnum::NamesOnly,
            sort: ContactSortEnum::Added,
            direction: SortDirectionEnum::Ascending,
        )->execute();

        $this->assertEquals($savedAt, $user->refresh()->updated_at);
    }
}
