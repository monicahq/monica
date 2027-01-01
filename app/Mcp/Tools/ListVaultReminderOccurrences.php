<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Helpers\ReminderDates;
use App\Helpers\VaultReminderDates;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description("List a vault's reminder dates in a window (overdue, today, upcoming), for every contact, group and record. Empty means nothing in the window, not no reminders. kind=birthdays adds birthdays without a reminder, with the age reached.")]
#[IsReadOnly]
#[IsDestructive(false)]
#[IsOpenWorld(false)]
class ListVaultReminderOccurrences extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.reminderOccurrences';

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'vault' => ['required', 'string'],
        ]);

        $vault = $this->vault($request, $validated['vault']);

        return $this->answerThroughApi($request, $vault->uuid);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'vault' => $schema->string()->description('From list-vaults.')->required(),
            'category' => $schema->string()->enum(ReminderDates::categories())->description('overdue, today and upcoming if left out.'),
            'kind' => $schema->string()->enum(VaultReminderDates::kinds())->description('all if left out, or birthdays only.'),
            'days' => $schema->integer()->description('Days ahead for upcoming, 1 to 365, 7 if left out.'),
            'page' => $schema->integer(),
            'per_page' => $schema->integer(),
        ];
    }
}
