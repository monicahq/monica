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

#[Description('Change the preferences of the account holder, with the rules of the Preferences screen: the language, the time, date and number formats, whether links carry names, and whether a contact without a photo is drawn with their Gravatar. A date or number format sent as null follows the language again. The change is written to the account log.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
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
            'locale' => $schema->string()->enum(AvailableLocales::codes())->description('The language Monica is shown in.'),
            'time_format' => $schema->string()->enum(array_column(TimeFormatEnum::cases(), 'value'))->description('24 for a 24-hour clock, 12 for a 12-hour clock.'),
            'date_format' => $schema->string()->enum(array_column(DateFormatEnum::cases(), 'value'))->description('The order dates are written in. Null follows the language.'),
            'number_format' => $schema->string()->enum(array_column(NumberFormatEnum::cases(), 'value'))->description('The separators numbers are written with. Null follows the language.'),
            'uses_readable_addresses' => $schema->boolean()->description('Whether links name the vault and the contact they open, rather than carry their identifiers.'),
            'uses_gravatar' => $schema->boolean()->description('Whether a contact without a photo is drawn with the Gravatar of one of their email addresses. Monica fetches it itself; Gravatar receives only a hash of the address.'),
        ];
    }
}
