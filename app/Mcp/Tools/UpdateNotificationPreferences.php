<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use App\Enums\KeepInTouchDigestEnum;
use App\Enums\NotificationDeliveryModeEnum;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Change how the account is notified. The weekly Keep in touch email goes on Mondays at the summary hour, only when somebody needs attention.')]
#[IsReadOnly(false)]
#[IsDestructive]
#[IsOpenWorld(false)]
class UpdateNotificationPreferences extends Tool
{
    use MirrorsAnApiCapability;

    protected string $mirrors = 'api.v1.notificationPreferences.update';

    public function handle(Request $request): Response
    {
        return $this->answerThroughApi($request);
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'quiet_hours_are_enabled' => $schema->boolean()->description('Whether nothing is sent in quiet hours.'),
            'quiet_hours_start' => $schema->string()->description('HH:MM.'),
            'quiet_hours_end' => $schema->string()->description('HH:MM.'),
            'delivery_mode' => $schema->string()->enum(NotificationDeliveryModeEnum::values())->description('One at a time or a daily summary.'),
            'digest_time' => $schema->string()->description('Summary hour, HH:MM.'),
            'digest_weekdays' => $schema->array()->nullable()->items($schema->integer())->description('Summary days, 0 Sunday to 6 Saturday. Empty or null: every day.'),
            'timezone' => $schema->string()->description('Time zone of these hours.'),
            'keep_in_touch_digest' => $schema->string()->enum(KeepInTouchDigestEnum::values())->description('Keep in touch email frequency.'),
        ];
    }
}
