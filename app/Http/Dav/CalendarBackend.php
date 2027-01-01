<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Dav;

use App\Enums\ContactGroupingEnum;
use App\Enums\FieldTypeEnum;
use App\Models\Contact;
use App\Models\FieldValue;
use App\Models\ReminderOccurrence;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;
use Override;
use Sabre\CalDAV\Backend\BackendInterface;
use Sabre\CalDAV\Backend\SyncSupport;
use Sabre\CalDAV\Plugin as CalDavPlugin;
use Sabre\CalDAV\Xml\Property\SupportedCalendarComponentSet;
use Sabre\DAV\Exception\Forbidden;
use Sabre\DAV\Exception\NotFound;
use Sabre\DAV\PropPatch;

class CalendarBackend implements BackendInterface, SyncSupport
{
    public const string DATES = 'dates';

    public const string REMINDERS = 'reminders';

    public function __construct(
        private readonly User $user,
        private readonly bool $reachesSensitiveFields = false,
    ) {}

    /** @return array<int, array<string, mixed>> */
    #[Override]
    public function getCalendarsForUser($principalUri): array
    {
        return $this->vaults()
            ->flatMap(fn (Vault $vault): array => [
                $this->calendar($vault, self::DATES, $principalUri),
                $this->calendar($vault, self::REMINDERS, $principalUri),
            ])
            ->all();
    }

    /** @param  array<string, mixed>  $properties */
    #[Override]
    public function createCalendar($principalUri, $calendarUri, array $properties): void
    {
        throw new Forbidden('A calendar here is a vault, and a vault is made in the application.');
    }

    #[Override]
    public function updateCalendar($calendarId, PropPatch $propPatch): void
    {
        $propPatch->handleRemaining(fn (): bool => false);
    }

    #[Override]
    public function deleteCalendar($calendarId): void
    {
        throw new Forbidden('A calendar here is a vault, and a vault is deleted in the application.');
    }

    /** @return array<int, array<string, mixed>> */
    #[Override]
    public function getCalendarObjects($calendarId): array
    {
        return array_map(
            fn (array $entry): array => $this->row($entry),
            $this->entriesIn($calendarId),
        );
    }

    /** @return array<string, mixed>|null */
    #[Override]
    public function getCalendarObject($calendarId, $objectUri)
    {
        foreach ($this->entriesIn($calendarId) as $entry) {
            if ($entry['uri'] === $objectUri) {
                return $this->row($entry, withCalendar: true);
            }
        }

        return null;
    }

    /**
     * @param  array<int, string>  $uris
     * @return array<int, array<string, mixed>>
     */
    #[Override]
    public function getMultipleCalendarObjects($calendarId, array $uris): array
    {
        $wanted = array_filter(
            $this->entriesIn($calendarId),
            fn (array $entry): bool => in_array($entry['uri'], $uris, true),
        );

        return array_values(array_map(
            fn (array $entry): array => $this->row($entry, withCalendar: true),
            $wanted,
        ));
    }

    #[Override]
    public function createCalendarObject($calendarId, $objectUri, $calendarData): ?string
    {
        throw new Forbidden('This calendar is read only. A date is corrected on the record it belongs to.');
    }

    #[Override]
    public function updateCalendarObject($calendarId, $objectUri, $calendarData): ?string
    {
        throw new Forbidden('This calendar is read only. A date is corrected on the record it belongs to.');
    }

    #[Override]
    public function deleteCalendarObject($calendarId, $objectUri): void
    {
        throw new Forbidden('This calendar is read only. A reminder is answered in the application.');
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, string>
     */
    #[Override]
    public function calendarQuery($calendarId, array $filters): array
    {
        return array_column($this->entriesIn($calendarId), 'uri');
    }

    #[Override]
    public function getCalendarObjectByUID($principalUri, $uid): ?string
    {
        foreach ($this->getCalendarsForUser($principalUri) as $calendar) {
            foreach ($this->entriesIn($calendar['id']) as $entry) {
                if ($entry['uid'] === $uid) {
                    return $calendar['uri'].'/'.$entry['uri'];
                }
            }
        }

        return null;
    }

    /** @return array{syncToken: string, added: array<int, string>, modified: array<int, string>, deleted: array<int, string>}|null */
    #[Override]
    public function getChangesForCalendar($calendarId, $syncToken, $syncLevel, $limit = null): ?array
    {
        [$vault, $kind] = $this->readTheId($calendarId);

        if ($kind === self::DATES) {
            return $this->changesInDatesSince($vault, $syncToken);
        }

        return $this->changesInReminders($vault, $syncToken);
    }

    /**
     * A deadline leaves the task list once it is answered or cancelled, and a device only drops the
     * task it holds when it is told the deadline is gone. The comparison is inclusive, as it is for
     * the dates, since two changes can share a second.
     *
     * @return array{syncToken: string, added: array<int, string>, modified: array<int, string>, deleted: array<int, string>}
     */
    private function changesInReminders(Vault $vault, ?string $syncToken): array
    {
        $shown = collect($this->reminderEntries($vault))->pluck('uri');

        if ($syncToken === null || $syncToken === '') {
            return [
                'syncToken' => $this->reminderToken($vault),
                'added' => $shown->all(),
                'modified' => [],
                'deleted' => [],
            ];
        }

        $since = CarbonImmutable::createFromTimestamp((int) $syncToken);

        $changed = ReminderOccurrence::query()
            ->where('vault_id', $vault->id)
            ->where('updated_at', '>=', $since)
            ->get(['uuid', 'created_at']);

        $uri = fn (ReminderOccurrence $occurrence): string => "{$occurrence->uuid}.ics";
        $isShown = fn (ReminderOccurrence $occurrence): bool => $shown->contains($uri($occurrence));

        return [
            'syncToken' => $this->reminderToken($vault),
            'added' => $changed->filter($isShown)->filter(fn (ReminderOccurrence $occurrence): bool => $occurrence->created_at >= $since)->map($uri)->values()->all(),
            'modified' => $changed->filter($isShown)->filter(fn (ReminderOccurrence $occurrence): bool => $occurrence->created_at < $since)->map($uri)->values()->all(),
            'deleted' => $changed->reject($isShown)->map($uri)->values()->all(),
        ];
    }

    /** @return array<string, mixed> */
    private function calendar(Vault $vault, string $kind, mixed $principalUri): array
    {
        $token = $kind === self::DATES
            ? $this->datesToken($this->changesInDates($vault)->token())
            : $this->reminderToken($vault);

        return [
            'id' => $vault->id.':'.$kind,
            'uri' => $vault->uuid.'-'.$kind,
            'principaluri' => $principalUri,
            '{DAV:}displayname' => $kind === self::DATES
                ? __(':vault · dates', ['vault' => $vault->name])
                : __(':vault · reminders', ['vault' => $vault->name]),
            '{http://calendarserver.org/ns/}getctag' => $token,
            '{http://sabredav.org/ns}sync-token' => $token,
            '{'.CalDavPlugin::NS_CALDAV.'}supported-calendar-component-set' => new SupportedCalendarComponentSet(
                [$kind === self::DATES ? 'VEVENT' : 'VTODO'],
            ),
            '{'.CalDavPlugin::NS_CALDAV.'}calendar-timezone' => null,
            '{DAV:}resourcetype' => null,
        ];
    }

    /** @return array<int, array{uid: string, uri: string, lastmodified: int|null, component: string, calendar: Closure(): string}> */
    private function entriesIn(mixed $calendarId): array
    {
        [$vault, $kind] = $this->readTheId($calendarId);

        return $kind === self::DATES
            ? $this->dateEntries($vault)
            : $this->reminderEntries($vault);
    }

    /** @return array<int, array{uid: string, uri: string, lastmodified: int|null, component: string, calendar: Closure(): string}> */
    private function dateEntries(Vault $vault): array
    {
        $writer = new ICalendarWriter;
        $entries = [];

        foreach ($this->members($vault) as $contact) {
            foreach ($contact->fieldValues as $value) {
                if (! $this->isARecurringDateADeviceCanShow($value)) {
                    continue;
                }

                foreach ($writer->datesOf($contact, $value) as $uid => $day) {
                    $entries[] = [
                        'uid' => $uid,
                        'uri' => "{$uid}.ics",
                        'lastmodified' => $contact->updated_at?->getTimestamp(),
                        'component' => 'vevent',
                        'calendar' => fn (): string => $writer->recurringDate($contact, $value, $uid, $day),
                    ];
                }
            }
        }

        return $entries;
    }

    private function isARecurringDateADeviceCanShow(FieldValue $value): bool
    {
        if ($value->field->type !== FieldTypeEnum::RecurringDate || $value->month_is_unknown || $value->field->holdsSensitiveValues()) {
            return false;
        }

        if ($value->calendar_system->isGregorian()) {
            return $value->value_date !== null;
        }

        return $value->calendarDate()?->recurs() === true;
    }

    /** @return array<int, array{uid: string, uri: string, lastmodified: int|null, component: string, calendar: Closure(): string}> */
    private function reminderEntries(Vault $vault): array
    {
        $writer = new ICalendarWriter;
        $entries = [];

        $occurrences = ReminderOccurrence::query()
            ->awaitingAnswerInVault($vault, $this->horizon())
            ->unless($this->reachesSensitiveFields, fn (Builder $dates): Builder => $dates->withoutSensitiveValues())
            ->with(['reminder.remindable'])
            ->get();

        foreach ($occurrences as $occurrence) {
            $entries[] = [
                'uid' => $occurrence->uuid,
                'uri' => $occurrence->uuid.'.ics',
                'lastmodified' => $occurrence->updated_at?->getTimestamp(),
                'component' => 'vtodo',
                'calendar' => fn (): string => $writer->reminder($occurrence),
            ];
        }

        return $entries;
    }

    /**
     * @param  array{uid: string, uri: string, lastmodified: int|null, component: string, calendar: Closure(): string}  $entry
     * @return array<string, mixed>
     */
    private function row(array $entry, bool $withCalendar = false): array
    {
        $row = [
            'id' => $entry['uid'],
            'uri' => $entry['uri'],
            'lastmodified' => $entry['lastmodified'],
            'component' => $entry['component'],
        ];

        if (! $withCalendar) {
            $row['etag'] = '"'.hash('sha256', (string) $entry['lastmodified'].$entry['uid'].app()->getLocale()).'"';

            return $row;
        }

        $row['calendardata'] = ($entry['calendar'])();
        $row['etag'] = '"'.hash('sha256', $row['calendardata']).'"';
        $row['size'] = strlen($row['calendardata']);

        return $row;
    }

    /**
     * A date in another calendar is one event per year, and the years shown move on 1 January, when
     * no contact changes. The token is therefore never older than this year, and a device holding
     * one from an earlier year is sent those dates again and told which years left.
     *
     * @return array{syncToken: string, added: array<int, string>, modified: array<int, string>, deleted: array<int, string>}
     */
    private function changesInDatesSince(Vault $vault, ?string $syncToken): array
    {
        $changes = $this->changesInDates($vault)->since($syncToken);
        $changes['syncToken'] = $this->datesToken($changes['syncToken']);
        $thisYear = CarbonImmutable::now()->startOfYear();

        if ($syncToken === null || $syncToken === '' || (int) $syncToken >= $thisYear->getTimestamp()) {
            return $changes;
        }

        $writer = new ICalendarWriter;
        $shownThen = CarbonImmutable::createFromTimestamp((int) $syncToken)->subYear()->startOfYear();
        $shownNoMore = $thisYear->subYear()->subDay();

        foreach ($this->members($vault) as $contact) {
            foreach ($contact->fieldValues as $value) {
                if ($value->calendar_system->isGregorian() || ! $this->isARecurringDateADeviceCanShow($value)) {
                    continue;
                }

                foreach (array_keys($writer->datesOf($contact, $value)) as $uid) {
                    $changes['modified'][] = "{$uid}.ics";
                }

                foreach ($value->calendarDate()?->occurrencesBetween($shownThen, $shownNoMore) ?? [] as $day) {
                    $changes['deleted'][] = "{$writer->occurrenceUid($contact, $value, $day)}.ics";
                }
            }
        }

        $changes['modified'] = array_values(array_diff(array_unique($changes['modified']), $changes['added']));

        return $changes;
    }

    private function datesToken(string $token): string
    {
        return (string) max((int) $token, CarbonImmutable::now()->startOfYear()->getTimestamp());
    }

    private function changesInDates(Vault $vault): CollectionChanges
    {
        $writer = new ICalendarWriter;

        return new CollectionChanges(
            $vault,
            fn (Contact $contact): array => $contact->fieldValues
                ->filter(fn (FieldValue $value): bool => $this->isARecurringDateADeviceCanShow($value))
                ->flatMap(fn (FieldValue $value): array => array_map(fn (string $uid): string => "{$uid}.ics", array_keys($writer->datesOf($contact, $value))))
                ->values()
                ->all(),
            possibleUrisFor: fn (Contact $contact): array => $contact->fieldValues
                ->filter(fn (FieldValue $value): bool => $value->field->type === FieldTypeEnum::RecurringDate)
                ->flatMap(fn (FieldValue $value): array => array_map(fn (string $uid): string => "{$uid}.ics", $writer->uidsInTheWindow($contact, $value)))
                ->values()
                ->all(),
            relations: ['fieldValues.field.parent'],
        );
    }

    private function reminderToken(Vault $vault): string
    {
        $latest = ReminderOccurrence::query()
            ->where('vault_id', $vault->id)
            ->max('updated_at');

        return (string) ($latest === null ? 0 : CarbonImmutable::parse($latest)->getTimestamp());
    }

    private function horizon(): CarbonImmutable
    {
        return CarbonImmutable::now()->addDays((int) config('monica.reminder_generation_window_in_days'));
    }

    /** @return Collection<int, Contact> */
    private function members(Vault $vault): Collection
    {
        $recurringDates = fn (Builder|MorphMany $values): Builder|MorphMany => $values
            ->whereHas('field', fn (Builder $field): Builder => $field->where('type', FieldTypeEnum::RecurringDate));

        return Contact::query()
            ->where('vault_id', $vault->id)
            ->inGrouping(ContactGroupingEnum::Everyone)
            ->whereHas('fieldValues', $recurringDates)
            ->with(['fieldValues' => $recurringDates, 'fieldValues.field.parent'])
            ->get();
    }

    /** @return array{0: Vault, 1: string} */
    private function readTheId(mixed $calendarId): array
    {
        $parts = explode(':', (string) (is_array($calendarId) ? ($calendarId[0] ?? '') : $calendarId));
        $vault = $this->vaults()->firstWhere('id', (int) ($parts[0] ?? 0));

        if ($vault === null || ! in_array($parts[1] ?? '', [self::DATES, self::REMINDERS], true)) {
            throw new NotFound('No calendar of yours lives there.');
        }

        return [$vault, $parts[1]];
    }

    /** @return Collection<int, Vault> */
    private function vaults(): Collection
    {
        return once(fn (): Collection => Vault::query()
            ->where('account_id', $this->user->account_id)
            ->orderBy('name')
            ->get());
    }
}
