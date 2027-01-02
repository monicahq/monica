<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\MakeSectionVersionEditable;
use App\Actions\UpdateFieldPosition;
use App\Exceptions\PublishedVersionIsFrozen;
use App\Http\Resources\FieldResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class FieldPositionController extends TemplateScopedController
{
    public function update(Request $request, string $template, string $version, string $section, string $field): JsonResponse
    {
        $row = $this->findRow($request, $template, $version, $section);
        $key = $row->sectionVersion->fields()->whereKey($field)->firstOrFail()->key;

        $validated = $request->validate([
            'position' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $sectionVersion = new MakeSectionVersionEditable(user: $request->user(), row: $row)->execute();
            $field = $sectionVersion->fields()->where('key', $key)->firstOrFail();

            new UpdateFieldPosition(
                user: $request->user(),
                field: $field,
                position: (int) $validated['position'],
            )->execute();
        } catch (PublishedVersionIsFrozen $e) {
            throw ValidationException::withMessages(['version' => $e->getMessage()]);
        }

        return new FieldResource($field->refresh()->loadMissing('valueList.items'))->response()->setStatusCode(200);
    }
}
