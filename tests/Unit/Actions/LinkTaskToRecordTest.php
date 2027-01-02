<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\LinkTaskToRecord;
use App\Enums\TaskLinkKindEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\Group;
use App\Models\KnowledgeFolder;
use App\Models\KnowledgeList;
use App\Models\KnowledgeNote;
use App\Models\LifeEvent;
use App\Models\Possession;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LinkTaskToRecordTest extends TestCase
{
    use RefreshDatabase;

    /** @return iterable<string, array{0: TaskLinkKindEnum}> */
    public static function kinds(): iterable
    {
        foreach (TaskLinkKindEnum::cases() as $kind) {
            yield $kind->value => [$kind];
        }
    }

    #[Test]
    #[DataProvider('kinds')]
    public function it_links_a_record_of_every_kind(TaskLinkKindEnum $kind): void
    {
        Queue::fake();

        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);
        $record = $this->record($kind, $vault);

        $link = new LinkTaskToRecord(user: $oscar, task: $task, type: $kind->value, id: $record->getAttribute('uuid'))->execute();

        $this->assertDatabaseHas('task_links', [
            'id' => $link->id,
            'task_id' => $task->id,
            'linkable_type' => $record->getMorphClass(),
            'linkable_id' => $record->getKey(),
            'created_by_user_id' => $oscar->id,
        ]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::TaskLinkCreation
                && $job->parameters === null
                && $job->isAbout($task),
        );
    }

    #[Test]
    #[DataProvider('kinds')]
    public function a_record_of_another_vault_does_not_exist(TaskLinkKindEnum $kind): void
    {
        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $record = $this->record($kind, Vault::factory()->create(['account_id' => $oscar->account_id]));

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('That record does not exist.');

        new LinkTaskToRecord(user: $oscar, task: Task::factory()->create(['vault_id' => $vault->id]), type: $kind->value, id: $record->getAttribute('uuid'))->execute();
    }

    #[Test]
    public function a_record_in_the_trash_does_not_exist(): void
    {
        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $record = $this->record(TaskLinkKindEnum::Contact, $vault);
        $record->delete();

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('That record does not exist.');

        new LinkTaskToRecord(user: $oscar, task: Task::factory()->create(['vault_id' => $vault->id]), type: 'contact', id: $record->getAttribute('uuid'))->execute();
    }

    #[Test]
    public function the_same_record_is_linked_once(): void
    {
        Queue::fake();

        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);
        $record = $this->record(TaskLinkKindEnum::Contact, $vault);
        new LinkTaskToRecord(user: $oscar, task: $task, type: 'contact', id: $record->getAttribute('uuid'))->execute();

        try {
            new LinkTaskToRecord(user: $oscar, task: $task, type: 'contact', id: $record->getAttribute('uuid'))->execute();
            $this->fail('The record is already linked.');
        } catch (ValidationException $e) {
            $this->assertSame(['id' => ['This task is already linked to that record.']], $e->errors());
            $this->assertSame(1, $task->links()->count());
        }
    }

    #[Test]
    public function a_kind_the_account_does_not_have_is_refused(): void
    {
        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id]);
        $group = $this->record(TaskLinkKindEnum::Group, $vault);
        $oscar->account->features()->deactivate('groups');
        Feature::flushCache();

        foreach ([['location', 'x'], ['group', $group->getAttribute('uuid')]] as [$type, $id]) {
            try {
                new LinkTaskToRecord(user: $oscar, task: $task, type: $type, id: $id)->execute();
                $this->fail("{$type} cannot be linked.");
            } catch (ValidationException $e) {
                $this->assertSame(['type' => ['A task cannot be linked to this kind of record.']], $e->errors());
            }
        }
    }

    #[Test]
    public function a_task_of_another_account_is_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new LinkTaskToRecord(user: User::factory()->create(), task: Task::factory()->create(), type: 'contact', id: 'x')->execute();
    }

    private function record(TaskLinkKindEnum $kind, Vault $vault): Model
    {
        $inVault = ['account_id' => $vault->account_id, 'vault_id' => $vault->id];
        $folder = fn (): array => ['knowledge_folder_id' => KnowledgeFolder::factory()->create(['vault_id' => $vault->id])->id];

        return match ($kind) {
            TaskLinkKindEnum::Contact => Contact::factory()->create($inVault),
            TaskLinkKindEnum::Entity => Entity::factory()->create($inVault),
            TaskLinkKindEnum::Group => Group::factory()->create($inVault),
            TaskLinkKindEnum::LifeEvent => LifeEvent::factory()->create($inVault),
            TaskLinkKindEnum::Possession => Possession::factory()->create($inVault),
            TaskLinkKindEnum::Note => KnowledgeNote::factory()->create($folder()),
            TaskLinkKindEnum::List => KnowledgeList::factory()->create($folder()),
        };
    }
}
