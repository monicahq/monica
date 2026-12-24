<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\PublishStructureVersion;
use App\Exceptions\CannotPublishAnEmptyPage;
use App\Exceptions\PublishedVersionIsFrozen;
use App\Http\Controllers\Controller;
use App\Http\Resources\StructureVersionResource;
use App\Models\StructureVersion;
use App\Models\Template;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class StructureVersionPublicationController extends Controller
{
    public function update(Request $request, string $template, string $version): JsonResponse
    {
        $template = $this->findTemplate($request, $template);
        $version = $this->findVersion($template, $version);

        $validated = $request->validate([
            'change_note' => ['nullable', 'string', 'max:65535'],
        ]);

        try {
            new PublishStructureVersion(
                user: $request->user(),
                structureVersion: $version,
                changeNote: $validated['change_note'] ?? null,
                reachesSensitiveFields: $request->user()->reachesSensitiveFields(),
            )->execute();
        } catch (InvalidArgumentException $e) {
            throw ValidationException::withMessages(['change_note' => $e->getMessage()]);
        } catch (AuthorizationException|PublishedVersionIsFrozen|CannotPublishAnEmptyPage $e) {
            throw ValidationException::withMessages(['version' => $e->getMessage()]);
        }

        return new StructureVersionResource($version->refresh()->load(['structure.owner', 'previousVersion']))
            ->response()
            ->setStatusCode(200);
    }

    private function findTemplate(Request $request, string $uuid): Template
    {
        return $request->user()->account->templates()
            ->where('uuid', $uuid)
            ->firstOrFail();
    }

    private function findVersion(Template $template, string $versionNumber): StructureVersion
    {
        return $template->versions()
            ->where('version_number', $versionNumber)
            ->firstOrFail();
    }
}
