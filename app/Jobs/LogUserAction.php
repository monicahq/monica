<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use App\Enums\LogSourceEnum;
use App\Enums\UserActionEnum;
use App\Models\Account;
use App\Models\Log;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Str;

/**
 * Write down that something happened. Every action that changes state dispatches this, and the
 * address, the subject, the interface it came through and the external request behind it are read
 * in the constructor, since the queue has no request behind it and half of what is worth recording
 * is a deletion.
 */
class LogUserAction implements ShouldQueueAfterCommit
{
    use Queueable;

    private ?string $ipAddress;

    public LogSourceEnum $source;

    public ?string $sourceDetail;

    public ?int $integrationCallId;

    private ?string $eventId = null;

    public ?string $loggableType = null;

    public int|string|null $loggableId = null;

    /**
     * @param  array<string, mixed>|null  $parameters
     * @param  array<string, mixed>|null  $changes
     */
    public function __construct(
        public Account $account,
        public ?User $user,
        public UserActionEnum $action,
        public ?Vault $vault = null,
        public ?array $parameters = null,
        ?Model $loggable = null,
        public ?array $changes = null,
        ?LogSourceEnum $source = null,
        ?string $sourceDetail = null,
        ?string $ipAddress = null,
    ) {
        $this->onQueue('low');

        $this->eventId = (string) Str::uuid();
        $this->ipAddress = $ipAddress ?? request()->ip();
        $this->source = $source ?? request()->attributes->get('log_source', LogSourceEnum::Web);
        $this->sourceDetail = $sourceDetail ?? request()->attributes->get('log_source_detail');
        $this->integrationCallId = request()->attributes->get('integration_call')?->id;

        if ($loggable instanceof Model) {
            $this->loggableType = $loggable->getMorphClass();
            $this->loggableId = $loggable->getKey();
        }
    }

    public function isAbout(Model $model): bool
    {
        return $this->loggableType === $model->getMorphClass()
            && $this->loggableId === $model->getKey();
    }

    public function handle(): void
    {
        $eventId = $this->eventId ??= (string) Str::uuid();

        Log::query()->firstOrCreate(
            ['event_id' => $eventId],
            [
                'account_id' => $this->account->id,
                'vault_id' => $this->vault?->id,
                'user_id' => $this->user?->id,
                'user_email' => $this->user->email ?? Log::SYSTEM,
                'action' => $this->action->value,
                'parameters' => $this->parameters,
                'loggable_type' => $this->loggableType,
                'loggable_id' => $this->loggableId,
                'changes' => $this->changes,
                'source' => $this->source,
                'source_detail' => $this->sourceDetail,
                'integration_call_id' => $this->integrationCallId,
                'ip_address' => $this->ipAddress,
            ],
        );
    }
}
