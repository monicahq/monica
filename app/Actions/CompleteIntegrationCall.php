<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\IntegrationCallResultEnum;
use App\Helpers\IntegrationPayload;
use App\Models\IntegrationCall;
use App\Models\Vault;
use Throwable;

/**
 * Close the entry of a REST request from the status it was answered with. The vault it named is
 * kept only when the request succeeded and the vault is one of the account's, so a refusal never
 * names what belongs to somebody else. The body of the answer is never read.
 */
class CompleteIntegrationCall
{
    public function __construct(
        private readonly IntegrationCall $call,
        private readonly int $status,
        private readonly ?Throwable $failure,
        private readonly ?string $vault,
        private readonly int $durationInMilliseconds,
    ) {}

    public function execute(): IntegrationCall
    {
        $reachedVault = $this->reachedVault();

        $this->call->update([
            'result' => self::result($this->status),
            'http_status' => $this->status,
            'error_message' => IntegrationPayload::refusedFields($this->failure),
            'vault_id' => $reachedVault?->id,
            'vault_name' => $reachedVault?->name,
            'duration_in_milliseconds' => $this->durationInMilliseconds,
        ]);

        return $this->call;
    }

    public static function result(int $status): IntegrationCallResultEnum
    {
        return match (true) {
            $status < 400 => IntegrationCallResultEnum::Succeeded,
            in_array($status, [401, 403, 404, 409, 410, 423, 429], true) => IntegrationCallResultEnum::Refused,
            $status < 500 => IntegrationCallResultEnum::InvalidParameters,
            default => IntegrationCallResultEnum::Error,
        };
    }

    private function reachedVault(): ?Vault
    {
        if ($this->vault === null || $this->status >= 400) {
            return null;
        }

        return Vault::query()->where('account_id', $this->call->account_id)->where('uuid', $this->vault)->first(['id', 'name']);
    }
}
