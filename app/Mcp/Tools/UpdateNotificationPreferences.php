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

#[Description('Change how the account is notified. keep_in_touch_digest sets the Keep in touch email: off, daily, or weekly on Mondays, sent at the hour of the daily summary and only when somebody needs attention. The change is written to the account log.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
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
            'quiet_hours_are_enabled' => $schema->boolean()->description('Whether nothing is sent during the quiet hours.'),
            'quiet_hours_start' => $schema->string()->description('When the quiet hours start, as HH:MM.'),
            'quiet_hours_end' => $schema->string()->description('When the quiet hours end, as HH:MM.'),
            'delivery_mode' => $schema->string()->enum(NotificationDeliveryModeEnum::values())->description('One notification at a time, or a daily summary.'),
            'digest_time' => $schema->string()->description('The hour of the daily summary, as HH:MM.'),
            'digest_weekdays' => $schema->array()->items($schema->integer())->description('The days the daily summary is sent on, 0 for Sunday to 6 for Saturday. Empty or null sends it every day.'),
            'timezone' => $schema->string()->description('The time zone the hours are read in.'),
            'keep_in_touch_digest' => $schema->string()->enum(KeepInTouchDigestEnum::values())->description('How often the Keep in touch email arrives.'),
        ];
    }
}
