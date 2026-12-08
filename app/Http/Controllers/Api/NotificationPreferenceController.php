<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\UpdateKeepInTouchDigest;
use App\Actions\UpdateNotificationPreference;
use App\Enums\KeepInTouchDigestEnum;
use App\Enums\NotificationDeliveryModeEnum;
use App\Exceptions\NotificationPreferenceIsNotValid;
use App\Http\Controllers\Controller;
use App\Models\NotificationPreference;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class NotificationPreferenceController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->shape($this->preference($request))]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'quiet_hours_are_enabled' => ['sometimes', 'required', 'boolean'],
            'quiet_hours_start' => ['nullable', 'string', 'max:5'],
            'quiet_hours_end' => ['nullable', 'string', 'max:5'],
            'delivery_mode' => ['sometimes', 'required', 'string', Rule::enum(NotificationDeliveryModeEnum::class)],
            'digest_time' => ['nullable', 'string', 'max:5'],
            'digest_weekdays' => ['nullable', 'array'],
            'digest_weekdays.*' => ['integer'],
            'timezone' => ['nullable', 'string', 'max:64'],
            'keep_in_touch_digest' => ['sometimes', 'required', Rule::enum(KeepInTouchDigestEnum::class)],
        ]);

        $preference = $this->preference($request);

        try {
            new UpdateNotificationPreference(
                user: $request->user(),
                preference: $preference,
                quietHoursAreEnabled: array_key_exists('quiet_hours_are_enabled', $validated) ? (bool) $validated['quiet_hours_are_enabled'] : $preference->quiet_hours_are_enabled,
                quietHoursStart: array_key_exists('quiet_hours_start', $validated) ? $validated['quiet_hours_start'] : $preference->quiet_hours_start,
                quietHoursEnd: array_key_exists('quiet_hours_end', $validated) ? $validated['quiet_hours_end'] : $preference->quiet_hours_end,
                deliveryMode: isset($validated['delivery_mode']) ? NotificationDeliveryModeEnum::from($validated['delivery_mode']) : $preference->delivery_mode,
                digestTime: array_key_exists('digest_time', $validated) ? $validated['digest_time'] : $preference->digest_time,
                digestWeekdays: array_key_exists('digest_weekdays', $validated) ? $validated['digest_weekdays'] : $preference->digest_weekdays,
                timezone: array_key_exists('timezone', $validated) ? $validated['timezone'] : $preference->timezone,
            )->execute();
        } catch (NotificationPreferenceIsNotValid $e) {
            throw ValidationException::withMessages(['delivery_mode' => $e->getMessage()]);
        }

        if (isset($validated['keep_in_touch_digest'])) {
            new UpdateKeepInTouchDigest(
                user: $request->user(),
                digest: KeepInTouchDigestEnum::from($validated['keep_in_touch_digest']),
            )->execute();
        }

        return response()->json(['data' => $this->shape($preference->refresh())]);
    }

    private function preference(Request $request): NotificationPreference
    {
        return NotificationPreference::query()
            ->where('account_id', $request->user()->account_id)
            ->firstOrFail();
    }

    /** @return array<string, mixed> */
    private function shape(NotificationPreference $preference): array
    {
        return [
            'type' => 'notification_preference',
            'id' => (string) $preference->id,
            'attributes' => [
                'quiet_hours_are_enabled' => $preference->quiet_hours_are_enabled,
                'quiet_hours_start' => $preference->quiet_hours_start,
                'quiet_hours_end' => $preference->quiet_hours_end,
                'delivery_mode' => $preference->delivery_mode->value,
                'digest_time' => $preference->digest_time,
                'digest_weekdays' => $preference->digest_weekdays,
                'timezone' => $preference->timezone,
                'keep_in_touch_digest' => $preference->keep_in_touch_digest->value,
            ],
            'links' => [
                'self' => route('api.v1.notificationPreferences.show'),
            ],
        ];
    }
}
