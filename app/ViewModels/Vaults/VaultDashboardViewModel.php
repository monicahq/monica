<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\ContactGroupingEnum;
use App\Enums\DashboardSectionEnum;
use App\Enums\DateFormatEnum;
use App\Helpers\AvailableLocales;
use App\Helpers\LocaleCollation;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/** @phpstan-type DashboardSection array{key: string, label: string, people: list<array{name: string, avatarUrl: string|null, url: string|null, line: string|null, isUrgent: bool}>, emptyLine: string, viewAllUrl: string|null, isExpanded: bool, toggleUrl: string, isWarning: bool} */
class VaultDashboardViewModel
{
    private const int PEOPLE_SHOWN = 5;

    private ?VaultDashboardAttention $attention = null;

    private ?VaultDashboardKeepInTouch $keepInTouch = null;

    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly bool $opensLifeEventPanel = false,
        private readonly ?int $lifeEventJustAddedId = null,
        private readonly ?string $timelineSlice = null,
        private readonly ?string $timelineContact = null,
        private readonly ?string $timelineType = null,
        private readonly int $timelinePage = 1,
    ) {}

    public function vault(): Vault
    {
        return $this->vault;
    }

    public function user(): User
    {
        return $this->user;
    }

    public function title(): string
    {
        return $this->vault->name;
    }

    public function vaultsUrl(): string
    {
        return route('vaults.index');
    }

    public function newContactUrl(): string
    {
        return route('contacts.new', $this->vault);
    }

    /**
     * What the free offer allows, said only when the account is at it. The control stays on the
     * screen and says why, rather than disappearing and leaving nothing to understand.
     */
    public function ceilingMessage(): ?string
    {
        $response = $this->user->inspect('create', Contact::class);

        return $response->denied() ? (string) $response->message() : null;
    }

    public function allContactsUrl(): string
    {
        return route('contacts.index', $this->vault);
    }

    private function attention(): VaultDashboardAttention
    {
        return $this->attention ??= new VaultDashboardAttention(user: $this->user, vault: $this->vault);
    }

    private function keepInTouch(): VaultDashboardKeepInTouch
    {
        return $this->keepInTouch ??= new VaultDashboardKeepInTouch(user: $this->user, vault: $this->vault);
    }

    /** @return list<DashboardSection> */
    public function sections(): array
    {
        $sections = [];

        foreach (DashboardSectionEnum::cases() as $section) {
            $data = $this->section($section);

            if ($data !== null) {
                $sections[] = $data;
            }
        }

        return $sections;
    }

    /** @return DashboardSection|null */
    public function section(DashboardSectionEnum $section): ?array
    {
        $expanded = in_array($section, $this->user->expandedDashboardSections(), true);

        if ($section === DashboardSectionEnum::KeepInTouch && ! $this->keepInTouch()->isOffered($expanded)) {
            return null;
        }

        [$emptyLine, $viewAllUrl] = match ($section) {
            DashboardSectionEnum::Attention => [
                __('Dates you asked to be reminded of appear here a week before they are due.'),
                $this->attention()->remindersUrl(),
            ],
            DashboardSectionEnum::KeepInTouch => [
                __('Nobody is waiting for you to reconnect. Monica will show people here when it is time.'),
                route('vaults.keepInTouch.index', $this->vault),
            ],
            DashboardSectionEnum::Favourites => [
                __('Mark somebody as a favourite on their page and they stay here, one step away.'),
                route('contacts.index', ['vault' => $this->vault, 'filter' => ContactGroupingEnum::Favourites->value]),
            ],
            DashboardSectionEnum::RecentlyViewed => [
                __('The people you look up appear here, the latest first.'),
                null,
            ],
        };

        return [
            'key' => $section->value,
            'label' => __($section->label()),
            'people' => $expanded ? match ($section) {
                DashboardSectionEnum::Attention => $this->attention()->people(self::PEOPLE_SHOWN),
                DashboardSectionEnum::KeepInTouch => $this->keepInTouch()->people(self::PEOPLE_SHOWN),
                DashboardSectionEnum::Favourites => $this->favourites(),
                DashboardSectionEnum::RecentlyViewed => $this->recentlyViewed(),
            } : [],
            'emptyLine' => $emptyLine,
            'viewAllUrl' => $viewAllUrl,
            'isExpanded' => $expanded,
            'toggleUrl' => route('vaults.dashboard.sections.update', ['vault' => $this->vault, 'section' => $section->value]),
            'isWarning' => $section === DashboardSectionEnum::Attention,
        ];
    }

    /**
     * The panel that writes down a life event, for the signed in person unless
     * somebody else is chosen. A vault without its Me contact offers none.
     */
    public function lifeEventForm(): ?LifeEventFormBlock
    {
        $me = $this->meContact();

        if (! $me instanceof Contact) {
            return null;
        }

        return once(fn (): LifeEventFormBlock => new LifeEventFormBlock(
            user: $this->user,
            vault: $this->vault,
            contact: $me,
            isAskedFor: $this->opensLifeEventPanel,
            choosesSubject: true,
        ));
    }

    public function timeline(): DashboardTimelineBlock
    {
        return once(fn (): DashboardTimelineBlock => new DashboardTimelineBlock(
            user: $this->user,
            vault: $this->vault,
            slice: $this->timelineSlice,
            contact: $this->timelineContact,
            type: $this->timelineType,
            page: $this->timelinePage,
            justAddedId: $this->lifeEventJustAddedId,
        ));
    }

    private function meContact(): ?Contact
    {
        return once(fn (): ?Contact => $this->vault
            ->contacts()
            ->where('is_me', true)
            ->first());
    }

    /** @return list<array{name: string, avatarUrl: string|null, url: string|null, line: string|null, isUrgent: bool}> */
    private function favourites(): array
    {
        return $this->vault
            ->contacts()
            ->listed()
            ->where('is_favourite', true)
            ->get()
            ->sortBy(fn (Contact $contact): string => LocaleCollation::sortKey($contact->name), SORT_STRING)
            ->take(self::PEOPLE_SHOWN)
            ->load('avatar')
            ->map(fn (Contact $contact): array => [...$this->person($contact), 'line' => null, 'isUrgent' => false])
            ->values()
            ->all();
    }

    /** @return list<array{name: string, avatarUrl: string|null, url: string|null, line: string|null, isUrgent: bool}> */
    private function recentlyViewed(): array
    {
        return $this->vault
            ->contacts()
            ->listed()
            ->whereNotNull('last_consulted_at')
            ->with('avatar')
            ->orderByDesc('last_consulted_at')
            ->limit(self::PEOPLE_SHOWN)
            ->get()
            ->map(fn (Contact $contact): array => [
                ...$this->person($contact),
                'line' => $this->day($contact->last_consulted_at),
                'isUrgent' => false,
            ])
            ->values()
            ->all();
    }

    /** @return array{name: string, avatarUrl: string|null, url: string} */
    private function person(Contact $contact): array
    {
        return [
            'name' => $contact->name,
            'avatarUrl' => $contact->avatar === null
                ? null
                : route('files.variants.show', ['vault' => $this->vault, 'file' => $contact->avatar, 'size' => Contact::AVATAR_THUMBNAIL_PIXELS]),
            'url' => route('contacts.show', ['vault' => $this->vault, 'contact' => $contact]),
        ];
    }

    private function day(CarbonImmutable $moment): string
    {
        $day = $moment->setTimezone($this->user->timezone)->startOfDay();
        $daysAgo = (int) $day->diffInDays($this->today(), false);

        return match ($daysAgo) {
            0 => __('Today'),
            1 => __('Yesterday'),
            default => $this->write($day),
        };
    }

    private function write(CarbonInterface $day): string
    {
        $format = $this->user->date_format->value
            ?? (string) AvailableLocales::details(app()->getLocale())['date_format'];

        if ($day->year === $this->today()->year) {
            $format = mb_trim((string) preg_replace('#[/.\-\s]*Y[/.\-\s]*#', ' ', $format));
        }

        return DateFormatEnum::write($day, $format);
    }

    private function today(): CarbonImmutable
    {
        return CarbonImmutable::now($this->user->timezone)->startOfDay();
    }
}
