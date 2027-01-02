<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\RestoreTrashItem;
use App\Enums\TrashItemKindEnum;
use App\Exceptions\CannotRestoreFromTheTrash;
use App\Helpers\VaultTrash;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TrashRestorationController extends Controller
{
    public function update(Request $request, string $vault, string $kind, string $item): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $kind = TrashItemKindEnum::from($kind);

        new VaultTrash(vault: $vault, reachesSensitiveFields: $request->user()->reachesSensitiveFields())->find($kind, $item);

        $restoration = new RestoreTrashItem(
            user: $request->user(),
            vault: $vault,
            kind: $kind,
            uuid: $item,
        );

        try {
            $restored = $restoration->execute();
        } catch (CannotRestoreFromTheTrash $e) {
            throw ValidationException::withMessages(['item' => $e->getMessage()]);
        }

        return response()->json([
            'data' => [
                'type' => 'trash_item',
                'id' => $restored->uuid(),
                'attributes' => [
                    'kind' => $restored->kind->value,
                    'title' => $restored->title(),
                    'restored_with' => array_map(
                        fn (string $kind, int $count): array => ['kind' => $kind, 'count' => $count],
                        array_keys($restoration->broughtBack()),
                        array_values($restoration->broughtBack()),
                    ),
                ],
            ],
        ]);
    }
}
