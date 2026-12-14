<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Exceptions\TestimonialIsRefused;
use App\Models\Testimonial;

/**
 * The words of a testimonial once they are cleaned of markup and found to fit: the display name,
 * the text and the website. Submitting and editing both go through here, so the two cannot
 * disagree about what a testimonial may hold.
 */
class TestimonialContent
{
    private function __construct(
        public readonly string $displayName,
        public readonly string $body,
        public readonly ?string $website,
    ) {}

    public static function from(string $displayName, string $body, ?string $website): self
    {
        $content = new self(
            displayName: TextSanitizer::plainText($displayName),
            body: TextSanitizer::plainText($body),
            website: TextSanitizer::nullablePlainText($website),
        );

        $content->validate();

        return $content;
    }

    private function validate(): void
    {
        if ($this->displayName === '' || mb_strlen($this->displayName) > Testimonial::MAXIMUM_NAME_LENGTH) {
            throw new TestimonialIsRefused(__('The display name is required and must not be longer than :maximum characters.', ['maximum' => Testimonial::MAXIMUM_NAME_LENGTH]));
        }

        if ($this->body === '' || mb_strlen($this->body) > Testimonial::MAXIMUM_BODY_LENGTH) {
            throw new TestimonialIsRefused(__('The testimonial is required and must not be longer than :maximum characters.', ['maximum' => Testimonial::MAXIMUM_BODY_LENGTH]));
        }

        if ($this->website !== null && ! $this->isWebAddress($this->website)) {
            throw new TestimonialIsRefused(__('The website must start with https:// or http://.'));
        }
    }

    private function isWebAddress(string $website): bool
    {
        $scheme = parse_url($website, PHP_URL_SCHEME);
        $host = parse_url($website, PHP_URL_HOST);

        return in_array($scheme, ['http', 'https'], true)
            && is_string($host)
            && $host !== ''
            && mb_strlen($website) <= 2048
            && filter_var($website, FILTER_VALIDATE_URL) !== false;
    }
}
