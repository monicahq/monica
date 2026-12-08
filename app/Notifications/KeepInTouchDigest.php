<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Notifications;

use App\Contracts\HasEmailType;
use App\Enums\EmailType;
use App\Enums\KeepInTouchDigestEnum;
use App\Models\User;
use App\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Override;

class KeepInTouchDigest extends Notification implements HasEmailType
{
    /**
     * @param  list<array{name: string, url: string, people: list<array{name: string, url: string, lastInTouch: string}>}>  $vaults
     */
    public function __construct(
        public readonly KeepInTouchDigestEnum $frequency,
        public readonly int $count,
        public readonly array $vaults,
    ) {}

    /** @return array<int, string> */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        $weekly = $this->frequency === KeepInTouchDigestEnum::Weekly;

        $message = new MailMessage()
            ->subject($weekly
                ? trans_choice('Your week: :count person you might want to reconnect with|Your week: :count people you might want to reconnect with', $this->count)
                : trans_choice(':count person you might want to reconnect with today|:count people you might want to reconnect with today', $this->count))
            ->greeting($weekly
                ? __('People you might want to reconnect with this week')
                : trans_choice('It’s been a while with :count person|It’s been a while with :count people', $this->count))
            ->line($weekly
                ? __('It’s been a while with a few people. A message, a coffee or a call is enough.')
                : __('Here is who you might want to reconnect with today.'));

        foreach ($this->vaults as $vault) {
            $message->line("**{$vault['name']}**");

            foreach ($vault['people'] as $person) {
                $message->line("[{$person['name']}]({$person['url']}) · {$person['lastInTouch']}");
            }

            if (count($this->vaults) > 1) {
                $message->line(__('[Open Keep in touch in :vault](:url)', ['vault' => $vault['name'], 'url' => $vault['url']]));
            }
        }

        if (count($this->vaults) === 1) {
            $message->action(__('Open Keep in touch'), $this->vaults[0]['url']);
        }

        return $message
            ->outroLine($weekly
                ? __('You get this email every Monday, only when someone needs attention.')
                : __('You get this email every day, only when someone needs attention.'))
            ->outroLine(__('[Change this in your Last in touch settings](:url).', ['url' => route('settings.lastInTouch.index')]));
    }

    #[Override]
    public function emailType(): EmailType
    {
        return EmailType::KeepInTouchDigest;
    }
}
