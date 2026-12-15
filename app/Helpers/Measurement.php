<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\MeasurementEnum;
use BackedEnum;
use Illuminate\Support\Facades\DB;
use Throwable;

use function Sentry\traceMetrics;

class Measurement
{
    private static bool $faking = false;

    /** @var list<array{measurement: MeasurementEnum, attributes: array<string, string>}> */
    private static array $counted = [];

    /**
     * Count one occurrence in Sentry, once the surrounding transaction commits. Without a Sentry
     * address nothing is counted, and a failure of Sentry never reaches the caller.
     *
     * @param  array<string, BackedEnum|string>  $attributes
     */
    public static function count(MeasurementEnum $measurement, array $attributes = []): void
    {
        if (blank(config('sentry.dsn'))) {
            return;
        }

        $attributes = array_map(
            fn (BackedEnum|string $value): string => $value instanceof BackedEnum ? (string) $value->value : $value,
            $attributes,
        );

        DB::afterCommit(function () use ($measurement, $attributes): void {
            if (self::$faking) {
                self::$counted[] = ['measurement' => $measurement, 'attributes' => $attributes];

                return;
            }

            try {
                traceMetrics()->count($measurement->value, 1, $attributes);
            } catch (Throwable) {
                // A measurement is never worth failing what it observes.
            }
        });
    }

    /** Collect the counts instead of sending them, and forget the ones collected so far. */
    public static function fake(bool $faking = true): void
    {
        self::$faking = $faking;
        self::$counted = [];
    }

    /** @return list<array{measurement: MeasurementEnum, attributes: array<string, string>}> */
    public static function counted(?MeasurementEnum $measurement = null): array
    {
        if ($measurement === null) {
            return self::$counted;
        }

        return array_values(array_filter(
            self::$counted,
            fn (array $count): bool => $count['measurement'] === $measurement,
        ));
    }
}
