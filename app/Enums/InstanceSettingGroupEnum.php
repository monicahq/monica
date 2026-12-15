<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum InstanceSettingGroupEnum: string implements Translatable
{
    case Instance = 'instance';
    case Accounts = 'accounts';
    case SigningIn = 'signing_in';
    case SingleSignOn = 'single_sign_on';
    case RemindersAndNotifications = 'reminders_and_notifications';
    case Files = 'files';
    case Api = 'api';
    case WhatsNew = 'whats_new';
    case Testimonials = 'testimonials';
    case OutboundServices = 'outbound_services';

    public function label(): string
    {
        return match ($this) {
            self::Instance => 'This instance',
            self::Accounts => 'Accounts',
            self::SigningIn => 'Signing in',
            self::SingleSignOn => 'Signing in with an outside provider',
            self::RemindersAndNotifications => 'Reminders and notifications',
            self::Files => 'Files',
            self::Api => 'API',
            self::WhatsNew => 'What’s new',
            self::Testimonials => 'Testimonials',
            self::OutboundServices => 'Outbound services',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
