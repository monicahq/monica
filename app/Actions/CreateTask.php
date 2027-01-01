<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Helpers\VaultPeople;
use App\Jobs\LogUserAction;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Create a task in a vault, with the people expected to do it and the records it concerns, or
 * nothing at all when one of them is refused. Without anybody named, it is assigned to its author.
 */
class CreateTask
{
    use ChecksTaskText;

    private Task $task;

    /** @var Collection<int, User> */
    private Collection $people;

    private string $cleanTitle;

    private ?string $cleanDescription;

    /**
     * @param  list<int|string>|null  $assignees  ids of the people, the author when null
     * @param  list<array{type: string, id: string}>  $links
     */
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly string $title,
        private readonly ?string $description = null,
        private readonly ?CarbonImmutable $dueDate = null,
        private readonly ?array $assignees = null,
        private readonly array $links = [],
    ) {}

    public function execute(): Task
    {
        $this->validate();

        DB::transaction(function (): void {
            $this->create();
            $this->assign();
            $this->link();
        });

        $this->log();

        return $this->task;
    }

    private function validate(): void
    {
        if ($this->vault->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This vault is in another account.');
        }

        $this->cleanTitle = $this->checkedTitle($this->title);
        $this->cleanDescription = $this->checkedDescription($this->description);
        $this->people = app(VaultPeople::class)->named($this->vault, $this->assignees ?? [$this->user->id]);
    }

    private function create(): void
    {
        $this->task = Task::query()->create([
            'account_id' => $this->vault->account_id,
            'vault_id' => $this->vault->id,
            'title' => $this->cleanTitle,
            'description' => $this->cleanDescription,
            'due_date' => $this->dueDate,
            'created_by_user_id' => $this->user->id,
        ]);
    }

    private function assign(): void
    {
        $this->task->assignments()->createMany($this->people->map(fn (User $person): array => [
            'user_id' => $person->id,
            'assigned_by_user_id' => $this->user->id,
        ]));
    }

    private function link(): void
    {
        foreach ($this->links as $link) {
            new LinkTaskToRecord(user: $this->user, task: $this->task, type: $link['type'], id: $link['id'])->execute();
        }
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TaskCreation,
            vault: $this->vault,
            loggable: $this->task,
        );
    }
}
