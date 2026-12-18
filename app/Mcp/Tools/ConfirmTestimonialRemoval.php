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

#[Description('For an administrator of the instance: confirm that a withdrawn testimonial is off the website, which deletes its text, its history and its photo for good.')]
#[IsReadOnly(false)]
#[IsDestructive(true)]
#[IsOpenWorld(false)]
class ConfirmTestimonialRemoval extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.admin.testimonials.destroy';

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

        $answer = $this->answerThroughApi($request, $testimonial->uuid);

        if ($answer->isError()) {
            return $answer;
        }

        return Response::text(__('The testimonial was deleted.'));
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'testimonial' => $schema->string()->description('The id of the testimonial, as list-testimonial-queue gives it.')->required(),
        ];
    }
}
