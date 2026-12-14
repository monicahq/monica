<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Actions\MarkContactAsDeceased;
use App\Actions\RemoveContactDeceasedStatus;
use App\Enums\DatePrecisionEnum;
use App\Enums\ReminderSourceEnum;
use App\Helpers\DeathDate;
use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\LifeEventType;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use stdClass;

/**
 * What the contact page says about a death: the badge beside the name, and the three dialogs that
 * mark a contact as deceased, change the date and remove the status.
 */
class ContactDeceasedBlock
{
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly Contact $contact,
    ) {}

    public function isDeceased(): bool
    {
        return $this->contact->is_deceased;
    }

    public function name(): string
    {
        return $this->contact->name;
    }

    public function refusal(): ?string
    {
        if ($this->contact->is_deceased) {
            return null;
        }

        $response = $this->user->inspect('markAsDeceased', $this->contact);

        return $response->denied() ? $response->message() : null;
    }

    public function url(): string
    {
        return route('contacts.deceased.create', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function lifeEventsUrl(): string
    {
        return route('contacts.deceased.lifeEvents', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function updateUrl(): string
    {
        return route('contacts.deceased.update', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function destroyUrl(): string
    {
        return route('contacts.deceased.destroy', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function date(): DeathDate
    {
        return DeathDate::of($this->contact);
    }

    public function badge(): ?string
    {
        if (! $this->contact->is_deceased) {
            return null;
        }

        $date = $this->date();
        $birthday = $this->contact->birthday;
        $parts = [__('Deceased')];
        $years = $date->years($birthday);
        $age = $date->ageAt($birthday);

        if ($years !== null) {
            $parts[] = $years;
        } elseif (($words = $date->words($this->user)) !== null) {
            $parts[] = __('Died :date', ['date' => $words]);
        }

        if ($age !== null) {
            $parts[] = trans_choice('Aged :count|Aged :count', $age);
        }

        return implode(' · ', $parts);
    }

    public function diedLine(): string
    {
        return $this->date()->words($this->user) ?? __('Date unknown');
    }

    /** @return list<array{uuid: string, title: string, kind: string, detail: string, suspendsByDefault: bool}> */
    public function reminders(): array
    {
        return MarkContactAsDeceased::activeRemindersOf($this->contact)
            ->map(fn (Reminder $reminder): array => [
                'uuid' => $reminder->uuid,
                'title' => $reminder->name,
                'kind' => $this->kind($reminder),
                'detail' => $reminder->cadence->wording($reminder->frequency_interval),
                'suspendsByDefault' => MarkContactAsDeceased::suspendsByDefault($reminder),
            ])
            ->values()
            ->all();
    }

    /** @return list<array{uuid: string, title: string, detail: string}> */
    public function restorable(): array
    {
        return RemoveContactDeceasedStatus::suspendedByTheDeathOf($this->contact)
            ->map(fn (Reminder $reminder): array => [
                'uuid' => $reminder->uuid,
                'title' => $reminder->name,
                'detail' => $reminder->cadence->wording($reminder->frequency_interval),
            ])
            ->all();
    }

    public function rhythmLine(): ?string
    {
        $rhythm = $this->contact->rhythm;

        if ($rhythm === null) {
            return null;
        }

        return __('Keep in touch is paused. The “:frequency” setting is kept and comes back if you remove this status.', [
            'frequency' => $rhythm->frequency->wording($rhythm->interval_count),
        ]);
    }

    public function hasActiveRemembrance(): bool
    {
        return $this->contact->ownedRemembranceReminder()?->is_active === true;
    }

    /** @return list<array{uuid: string, name: string}> */
    public function lifeEventTypes(): array
    {
        return once(fn (): array => LifeEventType::query()
            ->where('account_id', $this->user->account_id)
            ->where('is_active', true)
            ->orderBy('position')
            ->toBase()
            ->get(['uuid', 'name', 'name_translation_key'])
            ->map(fn (stdClass $type): array => [
                'uuid' => $type->uuid,
                'name' => $type->name ?? __((string) $type->name_translation_key),
            ])
            ->all());
    }

    /** @return list<array{uuid: string, name: string}> */
    public function lifeEvents(): array
    {
        return $this->contact->lifeEvents()
            ->where('life_events.vault_id', $this->vault->id)
            ->with('lifeEventType')
            ->latest('life_events.happened_on')
            ->get(['life_events.uuid', 'life_events.title', 'life_events.happened_on', 'life_events.date_precision', 'life_events.life_event_type_id'])
            ->map(fn (LifeEvent $event): array => [
                'uuid' => $event->uuid,
                'name' => implode(' · ', array_filter([
                    $event->title ?? $event->lifeEventType->name,
                    $event->date_precision === DatePrecisionEnum::Unknown
                        ? __('Date unknown')
                        : new GroupPeriod($this->user)->date($event->happened_on, $event->date_precision),
                ])),
            ])
            ->all();
    }

    /** @return list<array{value: int, label: string}> */
    public function months(): array
    {
        return array_map(
            fn (int $month): array => ['value' => $month, 'label' => CarbonImmutable::create(2024, $month)->locale(app()->getLocale())->translatedFormat('F')],
            range(1, 12),
        );
    }

    /**
     * @return array{name: string, birth: array{day: int|null, month: int|null, year: int|null}, months: list<string>, today: string, current: array{day: int|null, month: int|null, year: int|null}}
     */
    public function state(): array
    {
        $birthday = $this->contact->birthday;
        $born = $birthday?->value_date;
        $date = $this->date();

        return [
            'name' => $this->contact->name,
            'birth' => [
                'day' => $born === null || $birthday->month_is_unknown ? null : $born->day,
                'month' => $born === null || $birthday->month_is_unknown ? null : $born->month,
                'year' => $born === null || $birthday->year_is_unknown ? null : $born->year,
            ],
            'months' => array_column($this->months(), 'label'),
            'today' => CarbonImmutable::now($this->user->timezone)->toDateString(),
            'current' => ['day' => $date->day, 'month' => $date->month, 'year' => $date->year],
        ];
    }

    private function kind(Reminder $reminder): string
    {
        if (MarkContactAsDeceased::suspendsByDefault($reminder)) {
            return __('Birthday');
        }

        return $reminder->source === ReminderSourceEnum::Manual ? __('Manual') : __('Custom date');
    }
}
