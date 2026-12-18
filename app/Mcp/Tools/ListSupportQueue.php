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

#[Description('Admin: list every account\'s support requests, oldest first, with counts per view.')]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class ListSupportQueue extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.admin.supportRequests';

    public function shouldRegister(Request $request): bool
    {
        return $this->administersSupport($request);
    }

    public function handle(Request $request): Response
    {
        if (! $this->administersSupport($request)) {
            throw $this->doesNotExist(__('That support request does not exist.'));
        }

        return $this->answerThroughApi($request);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        $default = (int) config('monica.api_default_items_per_page');
        $maximum = (int) config('monica.api_maximum_items_per_page');

        return [
            'view' => $schema->string()->enum(['to_handle', 'waiting_on_user', 'solved', 'all'])->description('to_handle if left out.'),
            'q' => $schema->string()->description('Subject, message, user name or email, or request number.'),
            'category' => $schema->string()->enum(['feature', 'billing', 'email', 'question', 'technical'])->description('Filter by category.'),
            'user' => $schema->integer()->description('Filter by user id.'),
            'age' => $schema->string()->enum(['day', 'week', 'old'])->description('Opened within a day, 1 to 7 days ago, or earlier.'),
            'linked' => $schema->string()->enum(['yes', 'no'])->description('Linked to a GitHub issue or not.'),
            'page' => $schema->integer()->description('From 1.'),
            'per_page' => $schema->integer()->description("Default {$default}, max {$maximum}."),
        ];
    }
}
