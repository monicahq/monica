<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Enums\TaskLinkKindEnum;
use App\Models\Account;
use App\Models\KnowledgeList;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TaskLinkKindEnumTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function an_account_without_groups_is_not_offered_to_link_one(): void
    {
        $account = Account::factory()->create();

        $this->assertSame(TaskLinkKindEnum::cases(), TaskLinkKindEnum::availableFor($account));

        $account->features()->deactivate('groups');
        Feature::flushCache();

        $this->assertSame(
            ['contact', 'entity', 'life_event', 'possession', 'note', 'list'],
            array_column(TaskLinkKindEnum::availableFor($account), 'value'),
        );
    }

    #[Test]
    public function it_finds_the_kind_of_a_stored_record(): void
    {
        $this->assertSame(TaskLinkKindEnum::List, TaskLinkKindEnum::fromMorphClass(new KnowledgeList()->getMorphClass()));
        $this->assertNull(TaskLinkKindEnum::fromMorphClass(Location::class));
    }
}
