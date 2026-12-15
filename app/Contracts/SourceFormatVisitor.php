<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Contracts;

interface SourceFormatVisitor
{
    public function visitMonica(): void;

    public function visitMonicaFour(): void;

    public function visitVCard(): void;
}
