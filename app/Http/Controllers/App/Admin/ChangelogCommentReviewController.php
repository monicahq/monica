<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Actions\ReviewChangelogComment;
use App\Http\Controllers\Controller;
use App\Models\ChangelogComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChangelogCommentReviewController extends Controller
{
    public function create(Request $request, string $comment): RedirectResponse
    {
        new ReviewChangelogComment(
            administrator: $request->user(),
            comment: ChangelogComment::query()->where('uuid', $comment)->firstOrFail(),
        )->execute();

        return back()->with('status', __('The comment is reviewed.'));
    }
}
