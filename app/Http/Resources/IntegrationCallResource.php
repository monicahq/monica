<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Enums\IntegrationConnectionTypeEnum;
use App\Models\IntegrationCall;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;
use Override;

/** @mixin IntegrationCall */
class IntegrationCallResource extends JsonResource
{
    /**
     * @param  array{api_key: list<string>, oauth_connection: list<string>, oauth_client: list<string>}  $active
     */
    public function __construct(
        IntegrationCall $resource,
        private readonly array $active,
    ) {
        parent::__construct($resource);
    }

    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $attributes = [
            'protocol' => $this->protocol->value,
            'started_at_in_milliseconds' => (int) $this->started_at->getTimestampMs(),
            'duration_in_milliseconds' => $this->duration_in_milliseconds,
            'connection' => [
                'type' => $this->connection_type->value,
                'id' => $this->connection_id,
                'name' => $this->connection_name,
                'connected' => $this->isConnected(),
                'client' => $this->client_id === null ? null : [
                    'id' => $this->client_id,
                    'name' => $this->client_name,
                ],
            ],
            'operation_name' => $this->operation_name,
            'operation' => $this->operation?->value,
            'result' => $this->result->value,
            'http' => $this->http_method === null ? null : [
                'method' => $this->http_method,
                'status' => $this->http_status,
            ],
            'error' => $this->error_code === null && $this->error_message === null ? null : [
                'code' => $this->error_code,
                'fields' => $this->error_message === null ? [] : explode(', ', $this->error_message),
            ],
            'vault' => $this->vault_id === null && $this->vault_name === null ? null : [
                'id' => $this->vault?->uuid,
                'name' => $this->vault_name,
            ],
            'subject' => $this->subject_type === null ? null : [
                'type' => Str::snake(class_basename($this->subject_type)),
                'label' => $this->subject_label,
            ],
            'parameters' => $this->parameters,
            'parameters_truncated' => $this->parameters_truncated,
            'external_request_id' => $this->external_request_id,
            'ip_address' => $this->ip_address,
        ];

        if ($this->relationLoaded('logs')) {
            $attributes['logs'] = $this->logs->map(fn (Log $log): array => [
                'id' => (string) $log->id,
                'action' => $log->action,
                'created_at' => $log->created_at->timestamp,
            ])->all();
        }

        return [
            'type' => 'integration_call',
            'id' => $this->uuid,
            'attributes' => $attributes,
            'links' => [
                'self' => route('api.v1.integrationCalls.show', $this->uuid),
            ],
        ];
    }

    private function isConnected(): bool
    {
        return match (true) {
            $this->connection_type === IntegrationConnectionTypeEnum::ApiKey => in_array($this->connection_id, $this->active['api_key'], true),
            $this->connection_id !== null => in_array($this->connection_id, $this->active['oauth_connection'], true),
            default => in_array($this->client_id, $this->active['oauth_client'], true),
        };
    }
}
