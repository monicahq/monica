<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\ExportGroupVCard;
use App\Enums\ApiKeyScopeEnum;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GroupVCardController extends Controller
{
    public function show(Request $request, string $vault, string $group): StreamedResponse
    {
        $vault = $request->user()->account->vaults()
            ->addressedBy($vault)
            ->firstOrFail();

        $group = Group::query()
            ->where('vault_id', $vault->id)
            ->where('uuid', $group)
            ->firstOrFail();

        $cards = new ExportGroupVCard(
            user: $request->user(),
            vault: $vault,
            group: $group,
            reachesSensitiveFields: $this->reachesSensitiveFields($request->user()),
        )->execute();

        return response()->streamDownload(
            function () use ($cards): void {
                echo $cards;
            },
            (Str::slug($group->name) ?: $group->uuid).'.vcf',
            ['Content-Type' => 'text/vcard; charset=utf-8'],
        );
    }

    private function reachesSensitiveFields(User $user): bool
    {
        $token = $user->currentAccessToken();

        if (! $token instanceof PersonalAccessToken) {
            return false;
        }

        return in_array(ApiKeyScopeEnum::SensitiveFields->value, $token->abilities ?? [], true);
    }
}
