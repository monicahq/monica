<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\DateFormatEnum;
use App\Enums\NumberFormatEnum;
use App\Enums\TimeFormatEnum;
use App\Helpers\AvailableLocales;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Change the preferences of the account holder, as the Preferences screen does.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateMyPreferences extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.me.preferences.update';

    public function handle(Request $request): Response
    {
        return $this->answerThroughApi($request);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'locale' => $schema->string()->enum(AvailableLocales::codes())->description('Interface language.'),
            'time_format' => $schema->string()->enum(array_column(TimeFormatEnum::cases(), 'value'))->description('24 or 12 hour clock.'),
            'date_format' => $schema->string()->nullable()->enum(array_column(DateFormatEnum::cases(), 'value'))->description('Date order. Null follows the language.'),
            'number_format' => $schema->string()->nullable()->enum(array_column(NumberFormatEnum::cases(), 'value'))->description('Number separators. Null follows the language.'),
            'uses_readable_addresses' => $schema->boolean()->description('Links name the vault and contact instead of ids.'),
            'uses_gravatar' => $schema->boolean()->description('Show a Gravatar for contacts without a photo; Gravatar gets only a hash.'),
        ];
    }
}
