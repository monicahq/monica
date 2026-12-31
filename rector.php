<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use Rector\Config\RectorConfig;
use Rector\PHPUnit\CodeQuality\Rector\ClassMethod\NoSetupWithParentCallOverrideRector;
use Rector\Privatization\Rector\Class_\FinalizeTestCaseClassRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/tests',
    ])
    ->withRules([
        FinalizeTestCaseClassRector::class,
        NoSetupWithParentCallOverrideRector::class,
    ])
    ->withSkip([
        // the base test case keeps the attribute
        NoSetupWithParentCallOverrideRector::class => [
            __DIR__.'/tests/TestCase.php',
        ],
    ]);
