<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Admin;

use App\Enums\NumberFormatEnum;
use App\Helpers\AvailableLocales;
use App\Models\Account;
use App\Models\User;
use Carbon\CarbonImmutable;

class OverviewAcquisition
{
    public const array PERIODS = ['7', '30', '90', '12m'];

    public const int BARS_BETWEEN_LABELS = 6;

    public function __construct(
        private readonly User $user,
        private readonly string $period = '30',
    ) {}

    public static function periodFrom(?string $requested): string
    {
        return in_array($requested, self::PERIODS, true) ? $requested : '30';
    }

    public function period(): string
    {
        return $this->period;
    }

    public function drawnByMonth(): bool
    {
        return $this->period === '12m';
    }

    /** @return list<array{value: string, label: string, url: string, selected: bool}> */
    public function options(): array
    {
        $labels = [
            '7' => trans_choice(':count day|:count days', 7),
            '30' => trans_choice(':count day|:count days', 30),
            '90' => trans_choice(':count day|:count days', 90),
            '12m' => trans_choice(':count month|:count months', 12),
        ];

        return array_map(fn (string $value): array => [
            'value' => $value,
            'label' => $labels[$value],
            'url' => route('admin.overview.index', ['period' => $value]),
            'selected' => $value === $this->period,
        ], self::PERIODS);
    }

    public function subtitle(): string
    {
        return $this->drawnByMonth() ? __('New accounts, by month.') : __('New accounts, by day.');
    }

    public function coverage(): string
    {
        if ($this->drawnByMonth()) {
            return trans_choice('in the last :count month|in the last :count months', 12);
        }

        return trans_choice('in the last :count day|in the last :count days', (int) $this->period);
    }

    public function bestCaption(): string
    {
        return $this->drawnByMonth() ? __('Best month') : __('Best day');
    }

    public function newAccounts(): int
    {
        return array_sum(array_column($this->bars(), 'count'));
    }

    public function newAccountsLabel(): string
    {
        return $this->format($this->newAccounts());
    }

    public function bestLabel(): string
    {
        return $this->format($this->best()['count'] ?? 0);
    }

    public function bestWhen(): ?string
    {
        return $this->best()['short'] ?? null;
    }

    /** @return array{phrase: string, when: string} */
    public function readout(): array
    {
        $best = $this->best();

        return [
            'phrase' => $best['phrase'] ?? $this->phrase(0),
            'when' => $best['when'] ?? '',
        ];
    }

    /**
     * One entry per day, or per month for twelve months, oldest first, empty ones included.
     *
     * @return list<array{count: int, best: bool, height: float, phrase: string, when: string, short: string, tick: ?string}>
     */
    public function bars(): array
    {
        return once(function (): array {
            $counts = $this->countsPerBucket();
            $best = $this->bestKey($counts);
            $ceiling = $this->ceilingFor(max($counts));
            $labelled = $this->labelledIndexes(count($counts));

            $bars = [];
            $index = 0;

            foreach ($counts as $key => $count) {
                $moment = $this->drawnByMonth()
                    ? CarbonImmutable::createFromFormat('!Y-m', $key, $this->user->timezone)
                    : CarbonImmutable::createFromFormat('!Y-m-d', $key, $this->user->timezone);
                $moment = $moment->locale(app()->getLocale());

                $bars[] = [
                    'count' => $count,
                    'best' => $key === $best,
                    'height' => round($count / $ceiling * 100, 2),
                    'phrase' => $this->phrase($count),
                    'when' => $this->drawnByMonth() ? $moment->isoFormat('MMMM YYYY') : $this->writeDate($moment),
                    'short' => $this->drawnByMonth() ? $moment->isoFormat('MMM YYYY') : $moment->isoFormat('MMM D'),
                    'tick' => in_array($index, $labelled, true)
                        ? ($this->drawnByMonth() ? $moment->isoFormat('MMM') : $moment->isoFormat('MMM D'))
                        : null,
                ];

                $index++;
            }

            return $bars;
        });
    }

    public function ceiling(): int
    {
        return $this->ceilingFor(max(array_column($this->bars(), 'count')));
    }

    /** @return list<int> */
    public function guides(): array
    {
        return range(0, $this->ceiling(), $this->step(max(array_column($this->bars(), 'count'))));
    }

    /** @return array{phrase: string, when: string, short: string}|null */
    private function best(): ?array
    {
        foreach ($this->bars() as $bar) {
            if ($bar['best']) {
                return $bar;
            }
        }

        return null;
    }

    /** @return array<string, int> */
    private function countsPerBucket(): array
    {
        $today = CarbonImmutable::now($this->user->timezone)->startOfDay();
        $first = $this->drawnByMonth()
            ? $today->startOfMonth()->subMonths(11)
            : $today->subDays((int) $this->period - 1);

        $counts = [];
        $cursor = $first;

        while ($cursor <= $today) {
            $counts[$this->key($cursor)] = 0;
            $cursor = $this->drawnByMonth() ? $cursor->addMonth() : $cursor->addDay();
        }

        $createdAt = Account::query()
            ->where('created_at', '>=', $first->setTimezone(config('app.timezone')))
            ->pluck('created_at');

        foreach ($createdAt as $moment) {
            $key = $this->key(CarbonImmutable::instance($moment)->setTimezone($this->user->timezone));

            if (isset($counts[$key])) {
                $counts[$key]++;
            }
        }

        return $counts;
    }

    /** @param  array<string, int>  $counts */
    private function bestKey(array $counts): ?string
    {
        $busiest = max($counts);

        if ($busiest === 0) {
            return null;
        }

        return array_key_last(array_filter($counts, fn (int $count): bool => $count === $busiest));
    }

    private function key(CarbonImmutable $moment): string
    {
        return $moment->format($this->drawnByMonth() ? 'Y-m' : 'Y-m-d');
    }

    private function phrase(int $count): string
    {
        return trans_choice(':count new account|:count new accounts', $count, ['count' => $this->format($count)]);
    }

    private function ceilingFor(int $busiest): int
    {
        $step = $this->step($busiest);

        return max(4, $step * (int) ceil($busiest / $step));
    }

    private function step(int $busiest): int
    {
        if ($busiest === 0) {
            return 1;
        }

        $rough = $busiest / 4;
        $magnitude = 10 ** floor(log10($rough));

        foreach ([1, 2, 5, 10] as $multiple) {
            if ($multiple * $magnitude >= $rough) {
                return max(1, (int) ($multiple * $magnitude));
            }
        }

        return max(1, (int) ceil($rough));
    }

    /** @return list<int> */
    private function labelledIndexes(int $bars): array
    {
        $last = $bars - 1;
        $step = max(1, (int) ceil($bars / self::BARS_BETWEEN_LABELS));
        $indexes = [];

        for ($index = 0; $index < $last; $index += $step) {
            if ($last - $index > $step / 2) {
                $indexes[] = $index;
            }
        }

        $indexes[] = $last;

        return $indexes;
    }

    private function writeDate(CarbonImmutable $date): string
    {
        return $this->user->date_format?->format($date)
            ?? $date->translatedFormat((string) AvailableLocales::details(app()->getLocale())['date_format']);
    }

    private function format(int $number): string
    {
        $format = $this->user->number_format
            ?? NumberFormatEnum::tryFrom((string) AvailableLocales::details(app()->getLocale())['number_format'])
            ?? NumberFormatEnum::CommaAndDot;

        return $format->format($number, 0);
    }
}
