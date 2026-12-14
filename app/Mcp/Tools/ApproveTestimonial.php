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

#[Description('For an administrator of the instance: approve a testimonial that waits for review. Approving does not publish it. The author is emailed. The version read must still be the current one.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class ApproveTestimonial extends Tool
{
    use HandlesTestimonialReview;

    protected string $mirrors = 'api.v1.admin.testimonials.approval.create';

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'testimonial' => $schema->string()->description('The id of the testimonial, as list-testimonial-queue gives it.')->required(),
            'version' => $schema->integer()->description('The version of the testimonial that was read, as get-testimonial-for-review gives it.')->required(),
        ];
    }
}
