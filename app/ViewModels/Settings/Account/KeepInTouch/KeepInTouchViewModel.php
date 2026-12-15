<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Settings\Account\KeepInTouch;

use App\Enums\KeepInTouchDigestEnum;
use App\Models\NotificationPreference;
use App\Models\User;
use Carbon\CarbonImmutable;

class KeepInTouchViewModel
{
    public function __construct(
        private readonly User $user,
    ) {}

    public function user(): User
    {
        return $this->user;
    }

    public function digest(): KeepInTouchDigestEnum
    {
        return NotificationPreference::query()
            ->where('account_id', $this->user->account_id)
            ->first()
            ->keep_in_touch_digest ?? KeepInTouchDigestEnum::Off;
    }

    /** @return list<array{value: string, label: string, hint: string, suggested: bool, checked: bool}> */
    public function choices(): array
    {
        $current = $this->digest();

        return array_map(fn (KeepInTouchDigestEnum $digest): array => [
            'value' => $digest->value,
            'label' => __($digest->label()),
            'hint' => match ($digest) {
                KeepInTouchDigestEnum::Off => __('No email. Suggestions stay in the app.'),
                KeepInTouchDigestEnum::Daily => __('Every day, only when someone needs attention.'),
                KeepInTouchDigestEnum::Weekly => __('Every Monday, one short email.'),
            },
            'suggested' => $digest === KeepInTouchDigestEnum::Weekly,
            'checked' => $digest === $current,
        ], KeepInTouchDigestEnum::cases());
    }

    /**
     * The words of the sample email for each choice that sends one, which the preview switches between
     * as the choice changes, without asking the server.
     *
     * @return array<string, array{frequency: string, when: string, subject: string, title: string, intro: string, footer: string}>
     */
    public function previews(): array
    {
        $sample = 3;
        $hour = $this->hour();

        return [
            KeepInTouchDigestEnum::Daily->value => [
                'frequency' => __(KeepInTouchDigestEnum::Daily->label()),
                'when' => __('Every day at :hour', ['hour' => $hour]),
                'subject' => trans_choice(':count person you might want to reconnect with today|:count people you might want to reconnect with today', $sample),
                'title' => trans_choice('It’s been a while with :count person|It’s been a while with :count people', $sample),
                'intro' => __('Here is who you might want to reconnect with today.'),
                'footer' => __('You get this email every day, only when someone needs attention.'),
            ],
            KeepInTouchDigestEnum::Weekly->value => [
                'frequency' => __(KeepInTouchDigestEnum::Weekly->label()),
                'when' => __('Monday at :hour', ['hour' => $hour]),
                'subject' => trans_choice('Your week: :count person you might want to reconnect with|Your week: :count people you might want to reconnect with', $sample),
                'title' => __('People you might want to reconnect with this week'),
                'intro' => __('It’s been a while with a few people. A message, a coffee or a call is enough.'),
                'footer' => __('You get this email every Monday, only when someone needs attention.'),
            ],
        ];
    }

    /**
     * Sample people for the preview, grouped by vault as the email groups them. They are not anybody
     * in the account: the preview shows the shape of the email, not its content.
     *
     * @return list<array{vault: string, people: list<array{0: string, 1: string}>}>
     */
    public function samples(): array
    {
        $today = CarbonImmutable::now($this->user->timezone)->startOfDay();
        $line = fn (int $weeks): string => __('Last in touch :date · :since', [
            'date' => $today->subWeeks($weeks)->locale(app()->getLocale())->translatedFormat('j F'),
            'since' => __(':span ago', ['span' => trans_choice(':count week|:count weeks', $weeks)]),
        ]);

        return [
            ['vault' => __('Personal'), 'people' => [['Camille Roy', $line(9)], ['Julien Martin', $line(17)]]],
            ['vault' => __('Family'), 'people' => [['Sophie Tremblay', $line(5)]]],
        ];
    }

    /**
     * The hour the email arrives at, which is the hour of the other summaries.
     */
    public function hour(): string
    {
        $preference = NotificationPreference::query()->where('account_id', $this->user->account_id)->first();

        return $preference?->digest_time === null
            ? NotificationPreference::DEFAULT_DIGEST_TIME
            : mb_substr($preference->digest_time, 0, 5);
    }
}
