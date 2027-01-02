<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Templates;

use App\Actions\UpdateStructureVersionSectionPosition;
use App\Exceptions\PublishedVersionIsFrozen;
use App\Http\Controllers\Controller;
use App\Models\StructureVersionSection;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TemplateSectionPositionController extends Controller
{
    public function update(Request $request, Template $template, StructureVersionSection $structureVersionSection): RedirectResponse
    {
        abort_unless($structureVersionSection->isReachableThrough($request->user(), $template), 404);

        $validated = $request->validate([
            'position' => ['required', 'integer', 'min:1'],
            'direction' => ['nullable', 'in:up,down'],
        ]);

        try {
            new UpdateStructureVersionSectionPosition(
                user: $request->user(),
                row: $structureVersionSection,
                position: (int) $validated['position'],
            )->execute();
        } catch (PublishedVersionIsFrozen) {
            return redirect()->route('settings.templateBuilder.index', $template)
                ->with('error', __('This version has been published and cannot be changed.'));
        }

        return redirect()->route('settings.templateBuilder.index', [
            'template' => $template,
            'page' => $structureVersionSection->structureVersionPage->key,
        ])
            ->with('status', __('“:name” is moved to position :position.', ['name' => $structureVersionSection->title_override ?? $structureVersionSection->sectionVersion->section->name, 'position' => $validated['position']]))
            ->with('moved', ['section', $structureVersionSection->id, $validated['direction'] ?? null]);
    }
}
