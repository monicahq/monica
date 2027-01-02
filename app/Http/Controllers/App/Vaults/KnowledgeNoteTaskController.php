<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\ToggleKnowledgeNoteTask;
use App\Http\Controllers\Controller;
use App\Models\KnowledgeNote;
use App\Models\Vault;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KnowledgeNoteTaskController extends Controller
{
    public function update(Request $request, Vault $vault, KnowledgeNote $knowledgeNote): RedirectResponse
    {
        $request->validate([
            'task' => ['required', 'integer', 'min:1'],
            'body_hash' => ['required', 'string'],
        ]);

        new ToggleKnowledgeNoteTask(
            user: $request->user(),
            note: $knowledgeNote,
            task: $request->integer('task'),
            bodyHash: $request->string('body_hash')->toString(),
        )->execute();

        return redirect()->route('knowledge.notes.show', [$vault, $knowledgeNote])->withFragment("task-{$request->integer('task')}");
    }
}
