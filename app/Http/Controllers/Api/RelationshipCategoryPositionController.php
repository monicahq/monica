<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\UpdateRelationshipCategoryPosition;
use App\Http\Controllers\Controller;
use App\Http\Resources\RelationshipCategoryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RelationshipCategoryPositionController extends Controller
{
    public function update(Request $request, string $relationshipCategory): JsonResponse
    {
        $relationshipCategory = $request->user()->account->relationshipCategories()
            ->where('uuid', $relationshipCategory)
            ->firstOrFail();

        $request->validate([
            'position' => ['required', 'integer', 'min:1'],
        ]);

        new UpdateRelationshipCategoryPosition(
            user: $request->user(),
            relationshipCategory: $relationshipCategory,
            position: $request->integer('position'),
        )->execute();

        return new RelationshipCategoryResource($relationshipCategory->refresh()->loadCount('types'))->response()->setStatusCode(200);
    }
}
