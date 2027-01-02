<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Helpers\TextSanitizer;
use App\Models\KnowledgeNote;
use Illuminate\Validation\ValidationException;

trait ChecksTaskText
{
    private function checkedTitle(string $title): string
    {
        $title = TextSanitizer::plainText($title);

        if ($title === '') {
            throw ValidationException::withMessages(['title' => __('Give the task a title.')]);
        }

        if (mb_strlen($title) > 255) {
            throw ValidationException::withMessages(['title' => __('Keep the title under 255 characters.')]);
        }

        return $title;
    }

    private function checkedDescription(?string $description): ?string
    {
        if (mb_strlen($description ?? '') > KnowledgeNote::MAX_BODY_LENGTH) {
            throw ValidationException::withMessages(['description' => __('Keep the text under 200,000 characters.')]);
        }

        return blank($description) ? null : $description;
    }
}
