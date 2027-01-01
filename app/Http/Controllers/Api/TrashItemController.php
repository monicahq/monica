<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\DestroyTrashItem;
use App\Enums\TrashItemKindEnum;
use App\Helpers\VaultTrash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TrashItemController extends Controller
{
    public function destroy(Request $request, string $vault, string $kind, string $item): Response
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $kind = TrashItemKindEnum::from($kind);

        new VaultTrash(vault: $vault, reachesSensitiveFields: $request->user()->reachesSensitiveFields())->find($kind, $item);

        new DestroyTrashItem(
            user: $request->user(),
            vault: $vault,
            kind: $kind,
            uuid: $item,
        )->execute();

        return response()->noContent(204);
    }
}
