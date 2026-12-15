<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Requests;

use App\Models\Testimonial;
use Illuminate\Validation\Rules\File;

final class TestimonialRules
{
    /** @return array<string, list<string|File>> */
    public static function submission(): array
    {
        return [
            'display_name' => ['required', 'string', 'max:'.Testimonial::MAXIMUM_NAME_LENGTH],
            'body' => ['required', 'string', 'max:'.Testimonial::MAXIMUM_BODY_LENGTH],
            'website' => ['nullable', 'string', 'url:http,https', 'max:2048'],
            'photo' => ['nullable', File::types(['jpg', 'jpeg', 'png', 'webp'])->max(Testimonial::MAXIMUM_PHOTO_SIZE_IN_KILOBYTES)],
            'consent' => ['accepted'],
        ];
    }

    /** @return array<string, list<string|File>> */
    public static function revision(): array
    {
        return [
            ...self::submission(),
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }
}
