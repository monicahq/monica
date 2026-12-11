<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum IntegrationConnectionTypeEnum: string implements Translatable
{
    case ApiKey = 'api_key';
    case OauthClient = 'oauth_client';

    public function label(): string
    {
        return match ($this) {
            self::ApiKey => 'API key',
            self::OauthClient => 'Connected app',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
