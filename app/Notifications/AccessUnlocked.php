<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Notifications;

use App\Contracts\HasEmailType;
use App\Enums\AccessKindEnum;
use App\Enums\EmailType;
use App\Helpers\SupportAvailability;
use App\Models\User;
use App\Notifications\Messages\MailMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Notifications\Notification;
use Override;

class AccessUnlocked extends Notification implements HasEmailType, ShouldQueueAfterCommit
{
    use Queueable;

    public function __construct(
        public readonly AccessKindEnum $kind,
        public readonly bool $restored = false,
    ) {
        $this->onQueue('high');
    }

    /** @return array<int, string> */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        if ($this->restored) {
            return new MailMessage()
                ->subject(__('Your :app account now has full access', ['app' => config('app.name')]))
                ->greeting(__('Full access is yours'))
                ->line($this->what())
                ->line(__('Nothing is capped any more: as many vaults and as many contacts as you need.'))
                ->action(__('See your billing'), route('settings.billing.index'))
                ->outroLine($this->whatComesNext())
                ->panel(__('The receipt for this payment comes from Stripe, who took it. Every invoice is on your billing screen too.'));
        }

        $app = config('app.name');

        $message = new MailMessage()
            ->subject(__('Thank you for supporting :app!', ['app' => $app]))
            ->greeting(__('Hello,'))
            ->line(__('Thank you for choosing to pay for :app. Your support helps us keep the project alive and keep improving the application for everyone who uses it.', ['app' => $app]))
            ->line(__(':app was born from a simple idea: a place to keep the little details that matter and to remember to check in on the people we love. We are happy you chose :app for that.', ['app' => $app]))
            ->line($this->what())
            ->line(__('Nothing is capped any more: as many vaults and as many contacts as you need.'))
            ->action(__('See your billing'), route('settings.billing.index'))
            ->outroLine($this->whatComesNext())
            ->panel(__('The receipt for this payment comes from Stripe, who took it. Every invoice is on your billing screen too.'));

        if (SupportAvailability::isOffered()) {
            $message->outroLine(__('If you have a question about your account or need a hand with the application, we are here. [Write to our support team](:url).', [
                'url' => route('support.requests.new'),
            ]));
        }

        return $message
            ->outroLine(__('Thank you for being part of the journey,'))
            ->salutation(__('The :app team', ['app' => $app]));
    }

    private function what(): string
    {
        return match ($this->kind) {
            AccessKindEnum::Lifetime => __('Your payment went through, and full access is yours for good. There is nothing further to pay and nothing to renew.'),
            AccessKindEnum::Subscription => __('Your subscription has started, and full access is yours for as long as it runs.'),
            AccessKindEnum::Granted => __('We have opened full access on your account.'),
        };
    }

    private function whatComesNext(): string
    {
        return match ($this->kind) {
            AccessKindEnum::Lifetime => __('Keep this email: it is the record of the day you bought it.'),
            AccessKindEnum::Subscription => __('Your billing screen says when it next renews, and stopping it is one click away.'),
            AccessKindEnum::Granted => __('There is nothing to pay and nothing to renew.'),
        };
    }

    #[Override]
    public function emailType(): EmailType
    {
        return EmailType::AccessUnlocked;
    }
}
