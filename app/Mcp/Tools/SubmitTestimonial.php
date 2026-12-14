<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Helpers\TestimonialAvailability;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Share a testimonial about Monica. The administrators read it before anything is published, and nothing is published without the agreement given here. A photo cannot be sent from here. Each user has one testimonial at a time.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(true)]
class SubmitTestimonial extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.testimonial.create';

    public function shouldRegister(Request $request): bool
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return false;
        }

        return TestimonialAvailability::isOffered() || Testimonial::query()->where('user_id', $user->id)->exists();
    }

    public function handle(Request $request): Response
    {
        return $this->answerThroughApi($request);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'display_name' => $schema->string()->description('The name shown with the testimonial, 100 characters at most. It can differ from the account name.')->required(),
            'body' => $schema->string()->description('The testimonial, in plain text, 1,000 characters at most.')->required(),
            'website' => $schema->string()->description('An address starting with https:// or http://. Leave it out to show none.'),
            'consent' => $schema->boolean()->description('Must be true: the person agrees that the testimonial, the display name and the website may be published on monicahq.com, and can withdraw it at any time.')->required(),
        ];
    }
}
