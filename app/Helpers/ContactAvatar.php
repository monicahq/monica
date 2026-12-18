<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\FieldTypeEnum;
use App\Models\Contact;
use App\Models\FieldValue;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ContactAvatar
{
    public static function webUrl(Contact $contact, Vault $vault, ?int $size = Contact::AVATAR_THUMBNAIL_PIXELS): ?string
    {
        if ($contact->avatar !== null) {
            return $size === null
                ? route('files.show', ['vault' => $vault, 'file' => $contact->avatar])
                : route('files.variants.show', ['vault' => $vault, 'file' => $contact->avatar, 'size' => $size]);
        }

        if (! self::usesGravatar($vault)) {
            return null;
        }

        return route('contacts.gravatar.show', ['vault' => $vault, 'contact' => $contact]);
    }

    /** @return array{body: string, type: string}|null */
    public static function gravatar(Contact $contact, Vault $vault): ?array
    {
        if ($contact->avatar_file_id !== null || ! self::usesGravatar($vault)) {
            return null;
        }

        foreach (self::emailAddresses($contact) as $email) {
            $picture = Gravatar::picture($email);

            if ($picture !== null) {
                return $picture;
            }
        }

        return null;
    }

    private static function usesGravatar(Vault $vault): bool
    {
        // Each account has one user. A public link can belong to someone else.
        $user = Auth::hasUser() ? Auth::user() : null;

        if ($user !== null && $user->account_id === $vault->account_id) {
            return $user->uses_gravatar;
        }

        return $vault->account->user?->uses_gravatar === true;
    }

    /** @return list<string> */
    private static function emailAddresses(Contact $contact): array
    {
        return $contact->fieldValues()
            ->where('is_detached', false)
            ->whereNotNull('value_string')
            ->whereHas('field', fn (Builder $query): Builder => $query
                ->where('type', FieldTypeEnum::Email)
                ->where('is_sensitive', false))
            ->with(['field', 'row'])
            ->get()
            ->sortBy([
                fn (FieldValue $a, FieldValue $b): int => $a->field->position <=> $b->field->position,
                fn (FieldValue $a, FieldValue $b): int => ($a->row->position ?? 0) <=> ($b->row->position ?? 0),
                fn (FieldValue $a, FieldValue $b): int => $a->id <=> $b->id,
            ])
            ->map(fn (FieldValue $value): string => (string) $value->value_string)
            ->values()
            ->all();
    }
}
