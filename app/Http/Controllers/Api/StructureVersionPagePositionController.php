<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\UpdateStructureVersionPagePosition;
use App\Http\Resources\StructureVersionPageResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StructureVersionPagePositionController extends TemplateScopedController
{
    public function update(Request $request, string $template, string $version, string $page): JsonResponse
    {
        $page = $this->findVersion($this->findTemplate($request, $template), $version)
            ->pages()
            ->where('uuid', $page)
            ->firstOrFail();

        $validated = $request->validate([
            'position' => ['required', 'integer', 'min:1'],
        ]);

        new UpdateStructureVersionPagePosition(
            user: $request->user(),
            page: $page,
            position: (int) $validated['position'],
        )->execute();

        return new StructureVersionPageResource($page->refresh())->response()->setStatusCode(200);
    }
}
