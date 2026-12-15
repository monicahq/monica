<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Settings\Account\Security;

use App\Enums\IntegrationCallResultEnum;
use App\Enums\IntegrationConnectionTypeEnum;
use App\Enums\IntegrationOperationEnum;
use App\Enums\IntegrationProtocolEnum;
use App\Enums\TimeFormatEnum;
use App\Helpers\AvailableLocales;
use App\Helpers\FlagState;
use App\Helpers\IntegrationConnection;
use App\Helpers\PageSize;
use App\Models\IntegrationCall;
use App\Models\Log;
use App\Models\OAuthConnection;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Pagination\LengthAwarePaginator;

class IntegrationCallsViewModel
{
    public const int PER_PAGE = 20;

    /**
     * @param  array{period?: ?string, protocol?: ?string, connection?: ?string, operation?: ?string, result?: ?string, operation_name?: ?string, request?: ?string}  $filters
     */
    public function __construct(
        private readonly User $user,
        private readonly int|string $size = self::PER_PAGE,
        private readonly array $filters = [],
    ) {}

    public function user(): User
    {
        return $this->user;
    }

    /** @return LengthAwarePaginator<int, IntegrationCall> */
    public function entries(): LengthAwarePaginator
    {
        return once(fn (): LengthAwarePaginator => PageSize::paginate(
            $this->user->account->integrationCalls()
                ->with('logs')
                ->matching($this->filters)
                ->latest('started_at')
                ->latest('id'),
            $this->size,
        ));
    }

    public function hasAnyCall(): bool
    {
        return once(fn (): bool => $this->user->account->integrationCalls()->exists());
    }

    public function isFiltered(): bool
    {
        return array_filter($this->filters, fn (?string $value): bool => $value !== null) !== [];
    }

    /** @return array{period: ?string, protocol: ?string, connection: ?string, operation: ?string, result: ?string, operation_name: ?string, request: ?string} */
    public function filters(): array
    {
        return [
            'period' => $this->filters['period'] ?? null,
            'protocol' => $this->filters['protocol'] ?? null,
            'connection' => $this->filters['connection'] ?? null,
            'operation' => $this->filters['operation'] ?? null,
            'result' => $this->filters['result'] ?? null,
            'operation_name' => $this->filters['operation_name'] ?? null,
            'request' => $this->filters['request'] ?? null,
        ];
    }

    /** @return array<string, string> */
    public function periodChoices(): array
    {
        return [
            'day' => __('Last 24 hours'),
            'week' => __('Last 7 days'),
            'month' => __('Last 30 days'),
            'all' => __('Whole history'),
        ];
    }

    /** @return array<string, string> */
    public function protocolChoices(): array
    {
        $choices = [IntegrationProtocolEnum::Rest->value => __(IntegrationProtocolEnum::Rest->label())];

        if (FlagState::isOn('mcp-server', $this->user->account)) {
            $choices[IntegrationProtocolEnum::Mcp->value] = __(IntegrationProtocolEnum::Mcp->label());
        }

        return $choices;
    }

    /**
     * The connections the account has requests from, and the one the screen was opened on even
     * before it made any, so the list always says what it is narrowed to.
     *
     * @return array<string, string>
     */
    public function connectionChoices(): array
    {
        $choices = $this->user->account->integrationCalls()
            ->latest('started_at')
            ->get(['connection_type', 'connection_id', 'connection_name', 'client_id'])
            ->unique(fn (IntegrationCall $call): string => $this->connectionKey($call))
            ->mapWithKeys(fn (IntegrationCall $call): array => [
                $this->connectionKey($call) => $this->isConnected($call)
                    ? $this->connectionName($call)
                    : __(':name (no longer connected)', ['name' => $this->connectionName($call)]),
            ])
            ->all();

        $chosen = $this->filters['connection'] ?? null;

        if ($chosen !== null && ! array_key_exists($chosen, $choices)) {
            $choices[$chosen] = $this->currentConnectionName($chosen);
        }

        asort($choices);

        return $choices;
    }

    /** @return array<string, string> */
    public function operationChoices(): array
    {
        return collect(IntegrationOperationEnum::cases())
            ->mapWithKeys(fn (IntegrationOperationEnum $operation): array => [$operation->value => __($operation->label())])
            ->all();
    }

    /** @return array<string, string> */
    public function resultChoices(): array
    {
        return collect(IntegrationCallResultEnum::cases())
            ->mapWithKeys(fn (IntegrationCallResultEnum $result): array => [$result->value => __($result->label())])
            ->all();
    }

    /** @return list<string> */
    public function operationNameChoices(): array
    {
        return $this->user->account->integrationCalls()
            ->when(! FlagState::isOn('mcp-server', $this->user->account), fn ($query) => $query->where('protocol', IntegrationProtocolEnum::Rest))
            ->distinct()
            ->orderBy('operation_name')
            ->pluck('operation_name')
            ->all();
    }

    /**
     * @return list<array{label: string, count: string, rows: list<array<string, mixed>>}>
     */
    public function days(): array
    {
        $days = [];

        foreach ($this->entries()->items() as $call) {
            $startedAt = $call->started_at->setTimezone($this->user->timezone);
            $days[$startedAt->toDateString()][] = $this->row($call, $startedAt);
        }

        $grouped = [];

        foreach ($days as $date => $rows) {
            $grouped[] = [
                'label' => $this->dayLabel(CarbonImmutable::parse($date, $this->user->timezone)),
                'count' => trans_choice(':count request|:count requests', count($rows)),
                'rows' => $rows,
            ];
        }

        return $grouped;
    }

    public function size(): int|string
    {
        return $this->size;
    }

    public function defaultSize(): int
    {
        return self::PER_PAGE;
    }

    public function retention(): string
    {
        $days = max(1, (int) config('monica.integration_call_retention_in_days'));

        return trans_choice('Requests are kept for :count day, then removed for good.|Requests are kept for :count days, then removed for good.', $days);
    }

    public function description(IntegrationCall $call): string
    {
        $succeeded = $call->result === IntegrationCallResultEnum::Succeeded;
        $subject = $call->subject_label ?? ($call->subject_type === null ? null : __('a deleted record'));

        if ($call->operation === null) {
            return $call->protocol === IntegrationProtocolEnum::Mcp ? __('Asked for a tool that does not exist') : __('Sent a request');
        }

        if ($subject === null) {
            return match ($call->operation) {
                IntegrationOperationEnum::Read => $succeeded ? __('Read data') : __('Tried to read data'),
                IntegrationOperationEnum::Create => $succeeded ? __('Created a record') : __('Tried to create a record'),
                IntegrationOperationEnum::Update => $succeeded ? __('Changed a record') : __('Tried to change a record'),
                IntegrationOperationEnum::Delete => $succeeded ? __('Deleted a record') : __('Tried to delete a record'),
            };
        }

        return match ($call->operation) {
            IntegrationOperationEnum::Read => $succeeded ? __('Read :subject', ['subject' => $subject]) : __('Tried to read :subject', ['subject' => $subject]),
            IntegrationOperationEnum::Create => $succeeded ? __('Added to :subject', ['subject' => $subject]) : __('Tried to add to :subject', ['subject' => $subject]),
            IntegrationOperationEnum::Update => $succeeded ? __('Changed :subject', ['subject' => $subject]) : __('Tried to change :subject', ['subject' => $subject]),
            IntegrationOperationEnum::Delete => $succeeded ? __('Deleted :subject', ['subject' => $subject]) : __('Tried to delete :subject', ['subject' => $subject]),
        };
    }

    public function reason(IntegrationCall $call): ?string
    {
        if ($call->error_message !== null && $call->result === IntegrationCallResultEnum::InvalidParameters) {
            return __('These fields were refused: :fields', ['fields' => $call->error_message]);
        }

        return match ($call->result) {
            IntegrationCallResultEnum::Succeeded => null,
            IntegrationCallResultEnum::Refused => __('Monica refused the request.'),
            IntegrationCallResultEnum::InvalidParameters => __('The request was not valid.'),
            IntegrationCallResultEnum::Error => __('Something went wrong on Monica’s side.'),
            IntegrationCallResultEnum::Interrupted => __('The request never finished.'),
        };
    }

    /** @return array<string, mixed> */
    private function row(IntegrationCall $call, CarbonImmutable $startedAt): array
    {
        return [
            'uuid' => $call->uuid,
            'startedAt' => $startedAt,
            'time' => $this->user->time_format->format($startedAt),
            'when' => __(':date at :time (:timezone)', [
                'date' => $this->writeDate($startedAt),
                'time' => $startedAt->format($this->user->time_format === TimeFormatEnum::TwelveHour ? 'g:i:s.v A' : 'H:i:s.v'),
                'timezone' => $this->user->timezone,
            ]),
            'description' => $this->description($call),
            'connection' => $this->connectionName($call),
            'connectionType' => __($call->connection_type->label()),
            'client' => $call->client_name !== null && $call->client_name !== $call->connection_name ? $call->client_name : null,
            'isConnected' => $this->isConnected($call),
            'protocol' => __($call->protocol->label()),
            'operationName' => $call->operation_name,
            'operation' => $call->operation === null ? null : __($call->operation->label()),
            'http' => $call->http_method === null ? null : trim("{$call->http_method} {$call->http_status}"),
            'vault' => $call->vault_name ?? ($call->vault_id === null ? null : __('A deleted vault')),
            'duration' => $call->duration_in_milliseconds === null ? null : trans_choice('[0,*]:count ms', $call->duration_in_milliseconds),
            'result' => __($call->result->label()),
            'tone' => $call->result->tone(),
            'reason' => $this->reason($call),
            'ipAddress' => $call->ip_address,
            'parameters' => $this->readable($call->parameters),
            'parametersTruncated' => $call->parameters_truncated,
            'changes' => $call->logs->map(fn (Log $log): string => $log->description)->all(),
        ];
    }

    private function connectionKey(IntegrationCall $call): string
    {
        return match (true) {
            $call->connection_type === IntegrationConnectionTypeEnum::ApiKey => "api_key:{$call->connection_id}",
            $call->connection_id !== null => "oauth_connection:{$call->connection_id}",
            default => "oauth_client:{$call->client_id}",
        };
    }

    private function currentConnectionName(string $connection): string
    {
        [$kind, $id] = explode(':', $connection, 2);

        $name = match ($kind) {
            'api_key' => $this->user->tokens()->whereKey($id)->value('name'),
            'oauth_connection' => OAuthConnection::query()->with('client')->where('user_id', $this->user->id)->find($id)?->name,
            default => OAuthConnection::query()->with('client')->where('user_id', $this->user->id)->where('client_id', $id)->first()?->client->name,
        };

        return is_string($name) ? $name : $connection;
    }

    private function connectionName(IntegrationCall $call): string
    {
        return $call->connection_name !== '' ? $call->connection_name : __($call->connection_type->label());
    }

    private function isConnected(IntegrationCall $call): bool
    {
        $active = once(fn (): array => IntegrationConnection::activeFor($this->user));

        [$kind, $id] = explode(':', $this->connectionKey($call), 2);

        return in_array($id, $active[$kind], true);
    }

    private function dayLabel(CarbonImmutable $day): string
    {
        $today = CarbonImmutable::now($this->user->timezone)->startOfDay();

        if ($day->equalTo($today)) {
            return __('Today');
        }

        if ($day->equalTo($today->subDay())) {
            return __('Yesterday');
        }

        return $this->writeDate($day);
    }

    private function writeDate(CarbonImmutable $date): string
    {
        return $this->user->date_format?->format($date)
            ?? $date->locale(app()->getLocale())->translatedFormat((string) AvailableLocales::details(app()->getLocale())['date_format']);
    }

    private function readable(?string $json): ?string
    {
        $decoded = $json === null ? null : json_decode($json, true);

        if (! is_array($decoded)) {
            return $json;
        }

        return (string) json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
