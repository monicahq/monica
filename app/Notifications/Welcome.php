<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Notifications;

use App\Contracts\HasEmailType;
use App\Enums\EmailType;
use App\Helpers\SupportAvailability;
use App\Models\User;
use App\Notifications\Messages\MailMessage;
use App\ViewModels\Docs\PortalCatalogue;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Notifications\Notification;
use Override;

class Welcome extends Notification implements HasEmailType, ShouldQueueAfterCommit
{
    use Queueable;

    public bool $deleteWhenMissingModels = true;

    public function __construct()
    {
        $this->onQueue('high');
    }

    /** @return array<int, string> */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        $app = config('app.name');
        $guideLocale = PortalCatalogue::localeForReader();
        $guideUrl = route('docs.portal.index', ['locale' => $guideLocale]);

        $message = new MailMessage()
            ->subject(__('Welcome to :app!', ['app' => $app]))
            ->greeting(__('Hello,'))
            ->line(__('Thank you for taking the time to try :app. We are delighted to have you here! We built :app to help you remember the little details that matter and get back in touch at the right moment.', ['app' => $app]))
            ->line(__('To begin, add somebody who matters to you. Write down a gift idea, a detail from your last conversation or a date to remember. You can also create a reminder to check in on them.'))
            ->line(__('**Make :app your own.** You can personalise your records, choose the sections and fields that are useful to you, and create your own templates. Start with what helps you today, then shape :app as your needs change.', ['app' => $app]))
            ->line($guideLocale === 'en' && ! str_starts_with(app()->getLocale(), 'en')
                ? __('To go further, read the [:app user guide (in English)](:url).', ['app' => $app, 'url' => $guideUrl])
                : __('To go further, read the [:app user guide](:url).', ['app' => $app, 'url' => $guideUrl]));

        if (SupportAvailability::isOffered()) {
            $message->line(__('A question, a problem or an idea to make :app better? We are here to help. [Write to our support team](:url).', [
                'app' => $app,
                'url' => route('support.requests.new'),
            ]));
        }

        return $message
            ->outroLine(__('See you soon,'))
            ->salutation(__('The :app team', ['app' => $app]));
    }

    #[Override]
    public function emailType(): EmailType
    {
        return EmailType::Welcome;
    }
}
