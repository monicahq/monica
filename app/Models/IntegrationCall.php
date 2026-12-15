<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Enums\IntegrationCallResultEnum;
use App\Enums\IntegrationConnectionTypeEnum;
use App\Enums\IntegrationOperationEnum;
use App\Enums\IntegrationProtocolEnum;
use App\Models\Concerns\HasUuids;
use Carbon\CarbonImmutable;
use Database\Factories\IntegrationCallFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

/**
 * One request an API key, a connected app or an assistant made to Monica: a tool called on the MCP
 * server, or a request to the REST API.
 *
 * It is a record of access, kept apart from the journal on purpose. The journal says what changed;
 * this says who asked for what and what happened, including the reads, the refusals and the
 * failures, which the journal never sees. A request that changed something is pointed at by the
 * journal entries it caused.
 *
 * The row is written before the work runs, with the result `interrupted`, and closed once with the
 * real result. A request that never returned therefore stays interrupted, and can never pass for a
 * success. An MCP result is read from what the tool raised or answered, never from the HTTP status,
 * which is 200 for a failed tool call as much as for a good one. A REST result is read from the
 * status.
 *
 * The connection, the vault and the record are copied by name when the request is made, so the
 * history still reads after a key is revoked or an app is disconnected. The vault and the record
 * are only ever ones found inside the account. Their names are erased when the vault is deleted or
 * the record is permanently deleted, so the history never keeps what the person removed.
 *
 * It is an audit trail, not a copy of the data. No request or response body is kept: only the
 * identifiers and paging the allowlist of IntegrationPayload names, and the names of the fields a
 * validation refused. An OAuth request names its connection, which survives token renewals, and
 * the client beside it; an entry written before connections were followed names the client alone.
 *
 * Nothing edits or deletes a row except the erasures above and age: past
 * `monica.integration_call_retention_in_days` it is pruned by the daily `model:prune`, and the
 * journal entries pointing at it lose the link and stay.
 *
 * @property int $id
 * @property string $uuid
 * @property int $account_id
 * @property int $user_id
 * @property IntegrationProtocolEnum $protocol
 * @property IntegrationConnectionTypeEnum $connection_type
 * @property string|null $connection_id
 * @property string $connection_name
 * @property string|null $client_id
 * @property string|null $client_name
 * @property string $operation_name
 * @property IntegrationOperationEnum|null $operation
 * @property int|null $vault_id
 * @property string|null $vault_name
 * @property string|null $subject_type
 * @property int|null $subject_id
 * @property string|null $subject_label
 * @property IntegrationCallResultEnum $result
 * @property string|null $http_method
 * @property int|null $http_status
 * @property int|null $error_code
 * @property string|null $error_message
 * @property string|null $parameters
 * @property bool $parameters_truncated
 * @property string|null $response
 * @property bool $response_truncated
 * @property string|null $external_request_id
 * @property string|null $ip_address
 * @property CarbonImmutable $started_at
 * @property int|null $duration_in_milliseconds
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Account $account
 * @property-read User $user
 * @property-read Vault|null $vault
 */
#[RouteKey('uuid')]
#[Fillable([
    'account_id',
    'user_id',
    'protocol',
    'connection_type',
    'connection_id',
    'connection_name',
    'client_id',
    'client_name',
    'operation_name',
    'operation',
    'vault_id',
    'vault_name',
    'subject_type',
    'subject_id',
    'subject_label',
    'result',
    'http_method',
    'http_status',
    'error_code',
    'error_message',
    'parameters',
    'parameters_truncated',
    'response',
    'response_truncated',
    'external_request_id',
    'ip_address',
    'started_at',
    'duration_in_milliseconds',
])]
class IntegrationCall extends Model
{
    /**
     * The periods the history can be narrowed to, in days back from now. All
     * is the whole retention, so it sets no bound.
     *
     * @var array<string, int|null>
     */
    public const array PERIODS = [
        'day' => 1,
        'week' => 7,
        'month' => 30,
        'all' => null,
    ];

    /** @use HasFactory<IntegrationCallFactory> */
    use HasFactory;

    use HasUuids;
    use MassPrunable;

    /**
     * Two requests made in the same second are told apart and kept in order by
     * their milliseconds, which the default format would drop.
     *
     * @var string
     */
    protected $dateFormat = 'Y-m-d H:i:s.v';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'protocol' => IntegrationProtocolEnum::class,
            'connection_type' => IntegrationConnectionTypeEnum::class,
            'operation' => IntegrationOperationEnum::class,
            'result' => IntegrationCallResultEnum::class,
            'subject_id' => 'integer',
            'http_status' => 'integer',
            'error_code' => 'integer',
            'parameters_truncated' => 'boolean',
            'response_truncated' => 'boolean',
            'started_at' => 'immutable_datetime',
            'duration_in_milliseconds' => 'integer',
        ];
    }

    /**
     * Get the account the request was made on.
     *
     * @return BelongsTo<Account, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * Get the user whose connection made the request.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the vault the request reached, while it still exists.
     *
     * @return BelongsTo<Vault, $this>
     */
    public function vault(): BelongsTo
    {
        return $this->belongsTo(Vault::class);
    }

    /**
     * Get the journal entries the request caused.
     *
     * @return HasMany<Log, $this>
     */
    public function logs(): HasMany
    {
        return $this->hasMany(Log::class);
    }

    /**
     * Only the requests matching what somebody narrowed the history to, each filter left out when
     * it is null. A period counts back from now in days. A connection is written as a kind and an
     * id joined by a colon: `api_key:{id}` for a key, `oauth_connection:{id}` for one app, and
     * `oauth_client:{client id}` for every entry of a client, the earlier ones naming no connection
     * included. A request is one entry by its uuid, which is how a log entry points at its request.
     *
     * @param  Builder<$this>  $query
     * @param  array{period?: ?string, protocol?: ?string, connection?: ?string, operation?: ?string, result?: ?string, operation_name?: ?string, request?: ?string}  $filters
     */
    public function scopeMatching(Builder $query, array $filters): void
    {
        $days = self::PERIODS[$filters['period'] ?? 'all'] ?? null;

        if ($days !== null) {
            $query->where('started_at', '>=', now()->subDays($days));
        }

        if (($filters['protocol'] ?? null) !== null) {
            $query->where('protocol', $filters['protocol']);
        }

        if (($filters['connection'] ?? null) !== null) {
            [$kind, $id] = explode(':', $filters['connection'], 2) + [1 => ''];

            match ($kind) {
                'api_key' => $query->where('connection_type', IntegrationConnectionTypeEnum::ApiKey)->where('connection_id', $id),
                'oauth_connection' => $query->where('connection_type', IntegrationConnectionTypeEnum::OauthClient)->where('connection_id', $id),
                'oauth_client' => $query->where('connection_type', IntegrationConnectionTypeEnum::OauthClient)->where('client_id', $id),
                default => $query->whereRaw('1 = 0'),
            };
        }

        if (($filters['operation'] ?? null) !== null) {
            $query->where('operation', $filters['operation']);
        }

        if (($filters['result'] ?? null) !== null) {
            $query->where('result', $filters['result']);
        }

        if (($filters['operation_name'] ?? null) !== null) {
            $query->where('operation_name', $filters['operation_name']);
        }

        if (($filters['request'] ?? null) !== null) {
            $query->where('uuid', $filters['request']);
        }
    }

    /**
     * The requests old enough to be removed under the retention policy.
     *
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        return static::query()->where(
            'started_at',
            '<',
            now()->subDays(max(1, (int) config('monica.integration_call_retention_in_days'))),
        );
    }
}
