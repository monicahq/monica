<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * Keeps a key without the sensitive fields scope from writing a sensitive field. It is asked before
 * anything is compared with what the vault holds, so the answer never says whether a value exists.
 */
trait RefusesSensitiveFields
{
    /** @param  Collection<int, Field>  $fields */
    private function refuseSensitiveFields(Request $request, Collection $fields): void
    {
        $sent = $request->all();

        foreach ($this->fieldIdsOutOfReach($request, $fields) as $id) {
            foreach (['fields', 'new_choices', 'reminders'] as $input) {
                if (is_array($sent[$input] ?? null) && array_key_exists($id, $sent[$input])) {
                    throw ValidationException::withMessages(["{$input}.{$id}" => __('This field is sensitive, so changing it needs an API key with the sensitive fields scope.')]);
                }
            }
        }
    }

    /**
     * A repeater holding a sensitive field is out of reach as a whole: saving it replaces its
     * repetitions, and the key cannot send back the values it was never shown.
     *
     * @param  Collection<int, Field>  $fields
     * @return list<int>
     */
    private function fieldIdsOutOfReach(Request $request, Collection $fields): array
    {
        if ($request->user()->reachesSensitiveFields()) {
            return [];
        }

        return $fields
            ->filter(fn (Field $field): bool => $field->is_sensitive || ($field->type->isRepeater() && $field->children->contains('is_sensitive', true)))
            ->pluck('id')
            ->values()
            ->all();
    }
}
