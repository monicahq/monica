<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\TaskLinkKindEnum;
use App\Enums\TaskStatusEnum;
use App\Models\Account;
use App\Models\Contact;
use App\Models\KnowledgeNote;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

/**
 * The tasks of a vault somebody asked for. Every filter combines with every other, and a day is read
 * in the time zone of whoever asks. A record named by a filter and out of reach is not found.
 */
class TaskFilters
{
    public const array SORTS = ['due_date', 'created_at', 'updated_at', 'completed_at', 'title'];

    /** @param  array<string, mixed>  $filters  what {@see rules()} let through */
    public function __construct(
        private readonly User $reader,
        private readonly Vault $vault,
        private readonly array $filters,
    ) {}

    /** @return array<string, array<int, mixed>> */
    public static function rules(Account $account): array
    {
        // An address carries the words true and false, which the boolean rule refuses.
        $yesOrNo = function (string $attribute, mixed $value, Closure $fail): void {
            if (filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) === null) {
                $fail('validation.boolean')->translate();
            }
        };

        $person = ['nullable', 'regex:/^(me|[1-9][0-9]{0,17})$/'];
        $day = ['nullable', 'date_format:Y-m-d'];

        return [
            'status' => ['nullable', Rule::enum(TaskStatusEnum::class)],
            'overdue' => ['nullable', $yesOrNo],
            'blocked' => ['nullable', $yesOrNo],
            'unassigned' => ['nullable', $yesOrNo],
            'has_due_date' => ['nullable', $yesOrNo],
            'link_type' => ['nullable', 'required_with:link_id', Rule::in(array_column(TaskLinkKindEnum::availableFor($account), 'value'))],
            'link_id' => ['nullable', 'uuid'],
            'contact' => ['nullable', 'string'],
            'note' => ['nullable', 'uuid'],
            'assignee' => $person,
            'created_by' => $person,
            'completed_by' => $person,
            'due_on' => $day,
            'due_before' => $day,
            'due_after' => $day,
            'completed_before' => $day,
            'completed_after' => $day,
            'reminder' => ['nullable', 'uuid'],
            'related_to' => ['nullable', 'uuid'],
            'search' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', Rule::in([...self::SORTS, ...array_map(fn (string $sort): string => "-{$sort}", self::SORTS)])],
        ];
    }

    /** @return Builder<Task> */
    public function query(): Builder
    {
        $query = Task::query()->where('vault_id', $this->vault->id)->readableBy($this->reader);

        $this->byState($query);
        $this->byPeople($query);
        $this->byDay($query);
        $this->byRecord($query);
        $this->bySearch($query);
        $this->sort($query);

        return $query;
    }

    /** @param  Builder<Task>  $query */
    private function byState(Builder $query): void
    {
        $query
            ->when($this->given('status'), fn (Builder $query, string $status): Builder => $query->where('status', $status))
            ->when($this->yesOrNo('has_due_date'), fn (Builder $query, string $wanted): Builder => $wanted === 'yes' ? $query->whereNotNull('due_date') : $query->whereNull('due_date'))
            ->when($this->yesOrNo('blocked'), fn (Builder $query, string $wanted): Builder => $wanted === 'yes' ? $query->blocked($this->reader) : $query->whereNot(fn (Builder $query): Builder => $query->blocked($this->reader)))
            ->when($this->yesOrNo('overdue'), function (Builder $query, string $wanted): Builder {
                $today = CarbonImmutable::parse(CarbonImmutable::now($this->reader->timezone)->toDateString());

                return $wanted === 'yes'
                    ? $query->where('status', TaskStatusEnum::Pending)->where('due_date', '<', $today)
                    : $query->where(fn (Builder $query): Builder => $query
                        ->where('status', '!=', TaskStatusEnum::Pending)
                        ->orWhereNull('due_date')
                        ->orWhere('due_date', '>=', $today));
            });
    }

    /** @param  Builder<Task>  $query */
    private function byPeople(Builder $query): void
    {
        $query
            ->when($this->yesOrNo('unassigned'), fn (Builder $query, string $wanted): Builder => $wanted === 'yes' ? $query->whereDoesntHave('assignments') : $query->whereHas('assignments'))
            ->when($this->given('assignee'), fn (Builder $query, string $person): Builder => $query->whereHas('assignments', fn (Builder $assignments): Builder => $assignments->where('user_id', $this->personId($person))))
            ->when($this->given('created_by'), fn (Builder $query, string $person): Builder => $query->where('created_by_user_id', $this->personId($person)))
            ->when($this->given('completed_by'), fn (Builder $query, string $person): Builder => $query->where('completed_by_user_id', $this->personId($person)));
    }

    /** @param  Builder<Task>  $query */
    private function byDay(Builder $query): void
    {
        $query
            ->when($this->given('due_on'), fn (Builder $query, string $day): Builder => $query->where('due_date', CarbonImmutable::parse($day)))
            ->when($this->given('due_before'), fn (Builder $query, string $day): Builder => $query->where('due_date', '<', CarbonImmutable::parse($day)))
            ->when($this->given('due_after'), fn (Builder $query, string $day): Builder => $query->where('due_date', '>', CarbonImmutable::parse($day)))
            ->when($this->given('completed_before'), fn (Builder $query, string $day): Builder => $query->where('completed_at', '<', $this->startOf($day)))
            ->when($this->given('completed_after'), fn (Builder $query, string $day): Builder => $query->where('completed_at', '>=', $this->startOf($day, daysLater: 1)));
    }

    /** @param  Builder<Task>  $query */
    private function byRecord(Builder $query): void
    {
        if ($type = $this->given('link_type')) {
            $kind = TaskLinkKindEnum::from($type);
            $id = $this->given('link_id');

            $query->whereHas('links', fn (Builder $links): Builder => $links->whereHasMorph(
                'linkable',
                [$kind->model()],
                fn (Builder $record): Builder => $record->when($id, fn (Builder $record): Builder => $record->where('uuid', $id)),
            ));
        }

        if ($address = $this->given('contact')) {
            $this->linkedTo($query, TaskLinkKindEnum::Contact, Contact::query()->where('vault_id', $this->vault->id)->addressedBy($address)->firstOrFail()->id);
        }

        if ($uuid = $this->given('note')) {
            $this->linkedTo($query, TaskLinkKindEnum::Note, KnowledgeNote::query()->where('vault_id', $this->vault->id)->where('uuid', $uuid)->firstOrFail()->id);
        }

        if ($uuid = $this->given('reminder')) {
            $reminderId = Reminder::withTrashed()
                ->where('vault_id', $this->vault->id)
                ->unless($this->reader->reachesSensitiveFields(), fn (Builder $query): Builder => $query->withoutSensitiveValues())
                ->where('uuid', $uuid)
                ->firstOrFail()
                ->id;

            $query->whereHas('generation', fn (Builder $generation): Builder => $generation->where('reminder_id', $reminderId));
        }

        if ($uuid = $this->given('related_to')) {
            $taskId = Task::query()->where('vault_id', $this->vault->id)->readableBy($this->reader)->where('uuid', $uuid)->firstOrFail()->id;

            $query->where(fn (Builder $query): Builder => $query
                ->whereHas('outgoingRelationships', fn (Builder $relationships): Builder => $relationships->where('related_task_id', $taskId))
                ->orWhereHas('incomingRelationships', fn (Builder $relationships): Builder => $relationships->where('task_id', $taskId)));
        }
    }

    /** @param  Builder<Task>  $query */
    private function linkedTo(Builder $query, TaskLinkKindEnum $kind, int $recordId): void
    {
        $query->whereHas('links', fn (Builder $links): Builder => $links
            ->where('linkable_type', $kind->morphClass())
            ->where('linkable_id', $recordId));
    }

    /** @param  Builder<Task>  $query */
    private function bySearch(Builder $query): void
    {
        $words = preg_split('/\s+/u', $this->given('search') ?? '', flags: PREG_SPLIT_NO_EMPTY) ?: [];

        foreach ($words as $word) {
            $query->where(fn (Builder $query): Builder => $query
                ->whereLike('title', "%{$word}%")
                ->orWhereLike('description', "%{$word}%"));
        }
    }

    /** @param  Builder<Task>  $query */
    private function sort(Builder $query): void
    {
        $sort = $this->given('sort') ?? 'due_date';
        $column = ltrim($sort, '-');
        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';

        $query
            ->when(in_array($column, ['due_date', 'completed_at'], true), fn (Builder $query): Builder => $query->orderByRaw("{$column} is null"))
            ->orderBy($column, $direction)
            ->orderBy('id', $direction);
    }

    private function given(string $filter): ?string
    {
        $value = $this->filters[$filter] ?? null;

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        return $value === null || $value === '' ? null : (string) $value;
    }

    /** @return 'yes'|'no'|null */
    private function yesOrNo(string $filter): ?string
    {
        $value = $this->given($filter);

        if ($value === null) {
            return null;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN) ? 'yes' : 'no';
    }

    private function personId(string $person): int
    {
        return $person === 'me' ? $this->reader->id : (int) $person;
    }

    private function startOf(string $day, int $daysLater = 0): CarbonImmutable
    {
        return CarbonImmutable::parse($day, $this->reader->timezone)->addDays($daysLater)->utc();
    }
}
