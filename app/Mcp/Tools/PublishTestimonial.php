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

#[Description('For an administrator of the instance: record that an approved testimonial is now on the website. Nothing is published by this call: the website is updated by hand first.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class PublishTestimonial extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.admin.testimonials.publication.create';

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
            'version' => $schema->integer()->description('The version you put on the website, as get-testimonial-for-review gives it.')->required(),
        ];
    }
}
