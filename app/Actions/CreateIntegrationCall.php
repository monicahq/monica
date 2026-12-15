<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\IntegrationCallResultEnum;
use App\Enums\IntegrationOperationEnum;
use App\Enums\IntegrationProtocolEnum;
use App\Helpers\IntegrationConnection;
use App\Helpers\IntegrationPayload;
use App\Models\IntegrationCall;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;

/**
 * Open the entry of the integration activity for a REST request about to run, as interrupted until
 * it is completed. The entry is the record of the request itself, so nothing is written to the
 * account log.
 */
class CreateIntegrationCall
{
    public function __construct(
        private readonly User $user,
        private readonly IntegrationConnection $connection,
        private readonly Route $route,
        private readonly Request $request,
    ) {}

    public function execute(): IntegrationCall
    {
        $parameters = IntegrationPayload::fromRoute($this->route, $this->request);

        return IntegrationCall::query()->create([
            'account_id' => $this->user->account_id,
            'user_id' => $this->user->id,
            'protocol' => IntegrationProtocolEnum::Rest,
            'connection_type' => $this->connection->type,
            'connection_id' => $this->connection->id,
            'connection_name' => $this->connection->name,
            'client_id' => $this->connection->clientId,
            'client_name' => $this->connection->clientName,
            'operation_name' => (string) $this->route->getName(),
            'operation' => IntegrationOperationEnum::forRoute($this->route),
            'result' => IntegrationCallResultEnum::Interrupted,
            'http_method' => $this->request->getMethod(),
            'parameters' => $parameters['text'],
            'parameters_truncated' => $parameters['truncated'],
            'ip_address' => $this->request->ip(),
            'started_at' => now(),
        ]);
    }
}
