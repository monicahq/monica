<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\GettingStarted;

use App\Enums\GettingStartedSectionEnum;
use App\Enums\GettingStartedStepEnum;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Support\Collection;

class GettingStartedGuideViewModel
{
    public function __construct(
        private readonly User $user,
        private readonly ?Vault $vault = null,
    ) {}

    public function isShown(): bool
    {
        return $this->user->shows_getting_started_guide;
    }

    /** Null until the user chooses, and then the width of the screen decides. */
    public function isMinimized(): ?bool
    {
        return $this->user->is_getting_started_guide_minimized;
    }

    public function display(): string
    {
        return match ($this->isMinimized()) {
            null => 'unset',
            true => 'minimized',
            false => 'expanded',
        };
    }

    /** @return list<array{key: string, title: string, steps: list<array{label: string, url: string, isCompleted: bool}>}> */
    public function sections(): array
    {
        $completed = $this->completedSteps();

        return array_map(fn (GettingStartedSectionEnum $section): array => [
            'key' => $section->value,
            'title' => __($section->label()),
            'steps' => array_values(array_map(
                fn (GettingStartedStepEnum $step): array => [
                    'label' => __($step->label()),
                    'url' => route('gettingStarted.steps.show', array_filter(['step' => $step, 'vault' => $this->vault])),
                    'isCompleted' => $completed->contains($step),
                ],
                array_filter(GettingStartedStepEnum::cases(), fn (GettingStartedStepEnum $step): bool => $step->section() === $section),
            )),
        ], GettingStartedSectionEnum::cases());
    }

    public function completedCount(): int
    {
        return $this->completedSteps()->count();
    }

    public function stepCount(): int
    {
        return count(GettingStartedStepEnum::cases());
    }

    public function percent(): int
    {
        return intdiv($this->completedCount() * 100, $this->stepCount());
    }

    public function progressLabel(): string
    {
        return trans_choice(':count of :total completed|:count of :total completed', $this->completedCount(), ['total' => $this->stepCount()]);
    }

    public function isCompleted(): bool
    {
        return $this->completedCount() === $this->stepCount();
    }

    /** @return Collection<int, GettingStartedStepEnum> */
    private function completedSteps(): Collection
    {
        return $this->user->gettingStartedCompletions->toBase()->pluck('step');
    }
}
