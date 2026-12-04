<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum AgentFeedbackKindEnum: string implements Translatable
{
    case Bug = 'bug';
    case MissingTool = 'missing_tool';
    case UnclearDescription = 'unclear_description';
    case Improvement = 'improvement';

    public function label(): string
    {
        return match ($this) {
            self::Bug => 'Bug',
            self::MissingTool => 'Missing tool',
            self::UnclearDescription => 'Unclear description',
            self::Improvement => 'Improvement',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
