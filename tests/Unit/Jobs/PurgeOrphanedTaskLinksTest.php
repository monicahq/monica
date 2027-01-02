<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Jobs\PurgeOrphanedTaskLinks;
use App\Models\Contact;
use App\Models\KnowledgeNote;
use App\Models\Possession;
use App\Models\Task;
use App\Models\TaskLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PurgeOrphanedTaskLinksTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_removes_the_links_whose_record_is_gone_for_good(): void
    {
        $present = TaskLink::factory()->create();
        $trashed = TaskLink::factory()->create();
        $erased = TaskLink::factory()->create();
        Contact::query()->findOrFail($trashed->linkable_id)->delete();
        Contact::query()->findOrFail($erased->linkable_id)->forceDelete();

        $teapot = Possession::factory()->create();
        $withItsType = TaskLink::factory()->create(['linkable_type' => $teapot->getMorphClass(), 'linkable_id' => $teapot->id]);
        $teapot->possessionType->delete();

        $note = KnowledgeNote::factory()->create();
        $withItsFolder = TaskLink::factory()->create(['linkable_type' => $note->getMorphClass(), 'linkable_id' => $note->id]);
        $note->folder->delete();

        new PurgeOrphanedTaskLinks()->handle();

        $this->assertEqualsCanonicalizing([$present->id, $trashed->id], TaskLink::query()->pluck('id')->all());
        $this->assertSame(5, Task::query()->count());
    }
}
