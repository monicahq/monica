<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\KeepInTouchLaneEnum;
use App\Enums\KeepInTouchStatusEnum;
use App\Helpers\KeepInTouchSchedule;
use App\Models\Contact;
use App\Models\User;
use Carbon\CarbonImmutable;

/**
 * One person on the Keep in touch board: who they are, when you were last in touch, and where their
 * rhythm stands.
 */
class KeepInTouchCard
{
    public function __construct(
        private readonly Contact $contact,
        private readonly User $user,
    ) {}

    public function id(): int
    {
        return $this->contact->id;
    }

    public function name(): string
    {
        return $this->contact->name;
    }

    public function lane(): KeepInTouchLaneEnum
    {
        return KeepInTouchLaneEnum::fromRhythm($this->contact->rhythm);
    }

    public function url(): string
    {
        return route('contacts.show', ['vault' => $this->contact->vault, 'contact' => $this->contact]);
    }

    public function moveUrl(): string
    {
        return route('contacts.keepInTouch.update', ['vault' => $this->contact->vault, 'contact' => $this->contact]);
    }

    public function avatarUrl(): ?string
    {
        if ($this->contact->avatar === null) {
            return null;
        }

        return route('files.variants.show', ['vault' => $this->contact->vault, 'file' => $this->contact->avatar, 'size' => Contact::AVATAR_THUMBNAIL_PIXELS]);
    }

    /**
     * When you were last in touch, said as a span of time, and for a number of days of one's own,
     * that number first.
     */
    public function since(): string
    {
        $since = $this->sinceLastInTouch();
        $rhythm = $this->contact->rhythm;

        if ($rhythm === null || $this->lane() !== KeepInTouchLaneEnum::Days) {
            return $since;
        }

        return __(':frequency · :since', ['frequency' => $rhythm->frequency->wording($rhythm->interval_count), 'since' => $since]);
    }

    /**
     * Where the rhythm stands, as the badge of the card shows it, or nothing without a rhythm.
     *
     * @return array{tone: string, label: string}|null
     */
    public function badge(): ?array
    {
        $row = $this->row();

        if ($row === null) {
            return null;
        }

        $schedule = $row->schedule();

        return match ($schedule->status()) {
            KeepInTouchStatusEnum::Overdue => ['tone' => 'warning', 'label' => __('Overdue by :span', ['span' => KeepInTouchRow::span($schedule->overdueDays())])],
            KeepInTouchStatusEnum::DueToday => ['tone' => 'neutral', 'label' => __('Due today')],
            KeepInTouchStatusEnum::Snoozed => ['tone' => 'info', 'label' => __('Snoozed until :date', ['date' => $row->day($schedule->effectiveOn())])],
            default => ['tone' => 'info', 'label' => __('Next in :span', ['span' => KeepInTouchRow::span($schedule->daysUntil())])],
        };
    }

    /**
     * What a move to this person's current lane leaves them with, said once the move is made.
     */
    public function movedSentence(): string
    {
        $rhythm = $this->contact->rhythm;
        $badge = $this->badge();

        if ($rhythm === null || $badge === null) {
            return __(':name moved to :lane.', ['name' => $this->name(), 'lane' => __(KeepInTouchLaneEnum::Undecided->label())]);
        }

        return __(':name: :frequency. :standing.', [
            'name' => $this->name(),
            'frequency' => $rhythm->frequency->wording($rhythm->interval_count),
            'standing' => $badge['label'],
        ]);
    }

    /**
     * What the dialog says before this person's rhythm is removed, or nothing without a rhythm.
     */
    public function removalWarning(): ?string
    {
        $rhythm = $this->contact->rhythm;

        if ($rhythm === null) {
            return null;
        }

        return __('Today you keep in touch with :name at the rhythm “:frequency”. Monica stops suggesting a moment to reconnect. Last in touch and the life events you share stay as they are.', [
            'name' => $this->name(),
            'frequency' => $rhythm->frequency->wording($rhythm->interval_count),
        ]);
    }

    private function sinceLastInTouch(): string
    {
        $lastInTouch = $this->contact->last_interaction_at;

        if ($lastInTouch === null) {
            return __('Never in touch');
        }

        $today = CarbonImmutable::parse(CarbonImmutable::now($this->user->timezone)->toDateString(), 'UTC');
        $day = CarbonImmutable::parse($lastInTouch->toDateString(), 'UTC');
        $days = max(0, (int) $day->diffInDays($today));

        if ($days === 0) {
            return __('In touch today');
        }

        return __('Last in touch :span ago', ['span' => KeepInTouchRow::span($days)]);
    }

    private function row(): ?KeepInTouchRow
    {
        $rhythm = $this->contact->rhythm;

        if ($rhythm === null) {
            return null;
        }

        return once(fn (): KeepInTouchRow => new KeepInTouchRow(schedule: KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->user), user: $this->user));
    }
}
