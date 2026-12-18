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

#[Description('Edit the user\'s testimonial and resubmit it with new consent; any approval is lost. A published version stays online until an admin removes it. No new photo.')]
#[IsReadOnly(false)]
#[IsDestructive(true)]
#[IsOpenWorld(true)]
class ReviseTestimonial extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.testimonial.revisions.create';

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
            'display_name' => $schema->string()->description('Name shown, 100 characters max.')->required(),
            'body' => $schema->string()->description('Plain text, 1,000 characters max.')->required(),
            'website' => $schema->string()->description('An https:// or http:// address; omit for none.'),
            'consent' => $schema->boolean()->description('Must be true: the person agrees to publishing the testimonial, name and website on monicahq.com, revocable any time.')->required(),
            'remove_photo' => $schema->boolean()->description('True to remove the photo.'),
        ];
    }
}
