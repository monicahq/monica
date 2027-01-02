<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DestroySmartList;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DestroySmartListTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_deletes_the_list_and_leaves_its_people_alone(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $first = SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club', 'position' => 1]);
        $second = SmartList::factory()->create(['vault_id' => $vault->id, 'position' => 2]);
        $pam = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'is_favourite' => true]);

        new DestroySmartList(user: $user, smartList: $first)->execute();

        $this->assertModelMissing($first);
        $this->assertModelExists($pam);
        $this->assertSame(1, $second->refresh()->position);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::SmartListDeletion
                && $job->parameters === ['name' => 'Finer things club'],
        );
    }

    #[Test]
    public function it_refuses_a_list_of_another_account(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new DestroySmartList(user: User::factory()->create(), smartList: SmartList::factory()->create())->execute();
    }
}
