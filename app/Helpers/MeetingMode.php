<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

/**
 * What the forms show of the answer to "did we meet in person?": yes, no, or unspecified, which is
 * not the same as no, and the words around the question.
 */
class MeetingMode
{
    public static function key(?bool $answer): string
    {
        return match ($answer) {
            true => 'yes',
            false => 'no',
            null => 'unspecified',
        };
    }

    public static function answer(mixed $key): ?bool
    {
        return match ($key) {
            'yes' => true,
            'no' => false,
            default => null,
        };
    }

    /** @return array<string, string> */
    public static function labels(): array
    {
        return [
            'yes' => __('Yes, in person'),
            'no' => __('No, remotely'),
            'unspecified' => __('Not specified'),
        ];
    }

    /**
     * What the panel and the group composer need to run the question.
     *
     * @param  array<int, string>  $suggestions  what each type suggests, by type id
     * @return array<string, mixed>
     */
    public static function projection(bool $editing, ?bool $saved, array $suggestions, ?int $typeId): array
    {
        $sent = old('is_in_person');
        $sent = is_string($sent) ? $sent : null;

        return [
            'mode' => $sent ?? ($editing ? self::key($saved) : ($suggestions[$typeId] ?? 'unspecified')),
            'touched' => $editing || $sent !== null,
            'saved' => self::key($saved),
            'editing' => $editing,
            'suggestions' => (object) $suggestions,
            'copy' => [
                'asked' => __('You can say whether you met in person.'),
                'gone' => __('You were not there with somebody else, so the question no longer applies.'),
                'clears' => __('You were not there with somebody else, so the saved answer is cleared when you save.'),
                'suggest' => __('Use the suggestion for this type: :answer'),
                'labels' => self::labels(),
            ],
        ];
    }
}
