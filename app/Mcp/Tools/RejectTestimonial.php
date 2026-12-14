<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('For an administrator of the instance: reject a testimonial that waits for review, with a reason its author reads. The author is emailed and may edit and send it again. The version read must still be the current one.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class RejectTestimonial extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.admin.testimonials.rejection.create';

    public function shouldRegister(Request $request): bool
    {
        return $this->administersInstance($request);
    }

    public function handle(Request $request): Response
    {
        if (! $this->administersInstance($request)) {
            throw $this->doesNotExist(__('That testimonial does not exist.'));
        }

        $validated = $request->validate([
            'testimonial' => ['required', 'string'],
        ]);

        $testimonial = $this->testimonial($validated['testimonial']);

        return $this->answerThroughApi($request, $testimonial->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'testimonial' => $schema->string()->description('The id of the testimonial, as list-testimonial-queue gives it.')->required(),
            'version' => $schema->integer()->description('The version of the testimonial that was read, as get-testimonial-for-review gives it.')->required(),
            'reason' => $schema->string()->description('Why it is not approved, 1,000 characters at most.')->required(),
        ];
    }
}
