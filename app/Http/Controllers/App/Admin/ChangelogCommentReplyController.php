<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Actions\ReplyToChangelogComment;
use App\Http\Controllers\Controller;
use App\Models\ChangelogComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class ChangelogCommentReplyController extends Controller
{
    public function create(Request $request, string $comment): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:20000'],
        ]);

        try {
            new ReplyToChangelogComment(
                administrator: $request->user(),
                comment: ChangelogComment::query()->where('uuid', $comment)->firstOrFail(),
                body: $validated['body'],
            )->execute();
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['body' => $e->getMessage()]);
        }

        return back()->with('status', __('Your reply is sent.'));
    }
}
