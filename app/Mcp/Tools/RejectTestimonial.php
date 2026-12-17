<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Admin: reject a pending testimonial with a reason. Emails the author, who may revise it. version must be current.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class RejectTestimonial extends Tool
{
    use HandlesTestimonialReview;

    protected string $mirrors = 'api.v1.admin.testimonials.rejection.create';

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'testimonial' => $schema->string()->description('The id from list-testimonial-queue.')->required(),
            'version' => $schema->integer()->description('Version read, from get-testimonial-for-review.')->required(),
            'reason' => $schema->string()->description('Shown to the author, 1,000 characters max.')->required(),
        ];
    }
}
