<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Notifications\Messages;

use Illuminate\Notifications\Messages\MailMessage as BaseMailMessage;
use Override;

class MailMessage extends BaseMailMessage
{
    public ?string $panel = null;

    public function panel(string $panel): static
    {
        $this->panel = $panel;

        return $this;
    }

    public function outroLine(string $line): static
    {
        $this->outroLines[] = $this->formatLine($line);

        return $this;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function data(): array
    {
        return array_merge(parent::data(), ['panel' => $this->panel]);
    }
}
