<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\FilterMatchEnum;
use App\Exceptions\FilterTimedOut;
use App\Models\Contact;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Narrows the contacts of a vault to those a definition admits. A group is a nested where, a
 * condition an exists, so a contact appears once however many of its values match. A condition
 * still being written is left out, and its group is read as if it were not there. The caller
 * checks that the definition is not on hold before asking.
 */
class FilterQuery
{
    public function __construct(
        private readonly FilterDefinition $definition,
    ) {}

    /** @return Builder<Contact> */
    public function contacts(): Builder
    {
        $query = Contact::query()
            ->where('contacts.vault_id', $this->definition->scope->vault->id)
            ->where('contacts.is_archived', false);

        $this->constrain($query);

        return $query;
    }

    /** @param  Builder<Contact>  $query */
    public function constrain(Builder $query): void
    {
        $templates = $this->definition->scope->templateUuids;

        if ($templates !== null) {
            $query->whereIn('contacts.structure_version_id', $this->definition->scope->structureVersionIds());
        }

        if ($this->isEvaluable($this->definition->root)) {
            $query->where(fn (Builder $query) => $this->applyGroup($query, $this->definition->root));
        }
    }

    /**
     * Run a query on the contacts under the configured time limit, refusing as a whole when it
     * is reached. SQLite has no such limit; the caps of a definition bound it there.
     *
     * @template TResult
     *
     * @param  Closure(): TResult  $work
     * @return TResult
     */
    public static function withinTimeLimit(Closure $work): mixed
    {
        $seconds = max(1, (int) config('monica.smart_list_query_timeout_in_seconds'));
        $driver = DB::connection()->getDriverName();

        try {
            return match ($driver) {
                'pgsql' => DB::transaction(function () use ($work, $seconds): mixed {
                    DB::statement("set local statement_timeout = '{$seconds}s'");

                    return $work();
                }),
                'mysql', 'mariadb' => self::withSessionLimit($driver, $seconds, $work),
                default => $work(),
            };
        } catch (QueryException $exception) {
            if (self::isTimeout($exception)) {
                throw new FilterTimedOut($exception->getMessage(), 0, $exception);
            }

            throw $exception;
        }
    }

    /** @param  Builder<Contact>  $query */
    private function applyGroup(Builder $query, FilterGroup $group): void
    {
        foreach ($group->nodes as $node) {
            if (! $this->isEvaluable($node)) {
                continue;
            }

            $constraint = $node instanceof FilterGroup
                ? fn (Builder $query) => $this->applyGroup($query, $node)
                : fn (Builder $query) => $this->definition->criterion($node->criterion)?->apply($query, $node, $this->definition->scope);

            $group->match === FilterMatchEnum::Any
                ? $query->orWhere($constraint)
                : $query->where($constraint);
        }
    }

    private function isEvaluable(FilterGroup|FilterCondition $node): bool
    {
        if ($this->definition->hasIssueAt($node->path)) {
            return false;
        }

        if ($node instanceof FilterCondition) {
            return true;
        }

        foreach ($node->nodes as $child) {
            if ($this->isEvaluable($child)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @template TResult
     *
     * @param  Closure(): TResult  $work
     * @return TResult
     */
    private static function withSessionLimit(string $driver, int $seconds, Closure $work): mixed
    {
        $statement = $driver === 'mariadb' ? 'set session max_statement_time = %s' : 'set session max_execution_time = %s';
        $limit = $driver === 'mariadb' ? (string) $seconds : (string) ($seconds * 1000);

        DB::statement(sprintf($statement, $limit));

        try {
            return $work();
        } finally {
            DB::statement(sprintf($statement, '0'));
        }
    }

    private static function isTimeout(QueryException $exception): bool
    {
        $code = (string) ($exception->errorInfo[1] ?? '');
        $state = (string) ($exception->errorInfo[0] ?? '');

        return in_array($code, ['3024', '1969'], true) || $state === '57014';
    }
}
