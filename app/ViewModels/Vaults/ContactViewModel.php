<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Actions\ChangeContactTemplate;
use App\Actions\SetFieldValues;
use App\Enums\DateFormatEnum;
use App\Enums\DatePrecisionEnum;
use App\Enums\DefaultFieldEnum;
use App\Enums\FieldTypeEnum;
use App\Enums\KeepInTouchDigestEnum;
use App\Enums\RhythmFrequencyEnum;
use App\Enums\VaultColourEnum;
use App\Enums\VersionStatusEnum;
use App\Helpers\AvailableLocales;
use App\Helpers\Birthday;
use App\Helpers\ContactAvatar;
use App\Helpers\FieldValueFormatter;
use App\Helpers\FlagState;
use App\Helpers\KeepInTouchSchedule;
use App\Models\Contact;
use App\Models\ContactMerge;
use App\Models\ContactRhythm;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\LifeEvent;
use App\Models\NotificationPreference;
use App\Models\RecordSnapshot;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Section;
use App\Models\StructureVersion;
use App\Models\StructureVersionPage;
use App\Models\StructureVersionSection;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Settings\Account\Templates\FieldCatalogueViewModel;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use stdClass;

class ContactViewModel
{
    public const string PAGE_OVERVIEW = 'overview';

    public const string PAGE_RELATIONSHIPS = 'relationships';

    public const string PAGE_VERSION_HISTORY = 'version-history';

    private const int HEADER_FACTS = 3;

    /** @var array<int, ContactFieldRowsViewModel> */
    private array $fieldRows = [];

    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly Contact $contact,
        private readonly ?string $selectedPageKey = null,
        private readonly ?StructureVersionSection $editingSection = null,
        private readonly int $timelinePage = 1,
        private readonly ?int $lifeEventJustAddedId = null,
        private readonly ?LifeEvent $editingLifeEvent = null,
        private readonly ?int $lifeEventEditedId = null,
        private readonly ?string $deletedLifeEventUuid = null,
        private readonly ?string $deletedLifeEventLine = null,
        private readonly bool $opensLifeEventPanel = false,
        private readonly bool $opensReminderForm = false,
        private readonly bool $rhythmJustSnoozed = false,
    ) {}

    /** @return Collection<int, FieldValue> */
    private function values(): Collection
    {
        return once(function (): Collection {
            $fields = $this->visibleFields()->keyBy('id');

            return $this->contact->fieldValues()
                ->attached()
                ->whereNull('field_value_row_id')
                ->whereIn('field_id', $fields->keys())
                ->with(['valueListItem', 'file.vault', 'relatedContact.vault', 'relatedEntity.vault', 'relatedEntity.entityType'])
                ->get()
                ->each(fn (FieldValue $value) => $value->setRelation('field', $fields->get($value->field_id)))
                ->keyBy('field_id');
        });
    }

    private function valueOf(Field $field): ?string
    {
        $value = $this->values()->get($field->id);

        return $value === null ? null : $this->formatter()->format($value);
    }

    private function formatter(): FieldValueFormatter
    {
        return once(fn (): FieldValueFormatter => new FieldValueFormatter($this->user));
    }

    public function user(): User
    {
        return $this->user;
    }

    public function vault(): Vault
    {
        return $this->vault;
    }

    public function contact(): Contact
    {
        return $this->contact;
    }

    public function title(): string
    {
        return $this->contact->name;
    }

    public function isFavourite(): bool
    {
        return $this->contact->is_favourite;
    }

    public function isArchived(): bool
    {
        return $this->contact->is_archived;
    }

    public function isMe(): bool
    {
        return $this->contact->is_me;
    }

    public function isPartial(): bool
    {
        return $this->contact->is_partial;
    }

    /** @return array{title: string, body: string, url: string, confirmTitle: string, confirmBody: string, refusal: string|null}|null */
    public function promotion(): ?array
    {
        if (! $this->contact->is_partial) {
            return null;
        }

        $name = $this->contact->name;
        $limit = $this->user->account->contactLimit();
        $answer = $this->user->inspect('create', Contact::class);

        return [
            'title' => __(':name is a partial contact', ['name' => $name]),
            'body' => __(':name stays off the list of people. Make :name a full contact to list them with everybody else.', ['name' => $name]),
            'url' => route('contacts.partial.update', ['vault' => $this->vault, 'contact' => $this->contact]),
            'confirmTitle' => __('Make :name a full contact?', ['name' => $name]),
            'confirmBody' => $limit === null
                ? __(':name will appear on the list of people, and everything written about them stays where it is.', ['name' => $name])
                : trans_choice(':name will appear on the list of people and count towards the free plan, which holds :count contact.|:name will appear on the list of people and count towards the free plan, which holds :count contacts.', $limit, ['name' => $name]),
            'refusal' => $answer->allowed() ? null : $answer->message(),
        ];
    }

    public function peopleUrl(): string
    {
        return route('contacts.index', $this->vault);
    }

    public function avatarUrl(): ?string
    {
        return ContactAvatar::webUrl($this->contact, $this->vault, size: null);
    }

    public function editUrl(): string
    {
        return route('contacts.edit', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function setAsideUrl(): string
    {
        return route('contacts.setAside.index', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function favouriteUrl(): string
    {
        return route('contacts.favourite.update', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function favouriteLabel(): string
    {
        return $this->isFavourite()
            ? __('Remove :name from favourites', ['name' => $this->contact->name])
            : __('Add :name to favourites', ['name' => $this->contact->name]);
    }

    public function shareLinksUrl(): string
    {
        return route('contacts.shareLinks.index', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function mergeUrl(): string
    {
        return route('contacts.merge.new', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function vCardUrl(): ?string
    {
        if (! FlagState::isOn('vcard-export', $this->user->account)) {
            return null;
        }

        return route('contacts.vcard.show', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function markdownUrl(): string
    {
        return route('contacts.markdown.show', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function versionHistoryUrl(): string
    {
        return $this->urlTo(self::PAGE_VERSION_HISTORY);
    }

    public function undoableMerge(): ?ContactMerge
    {
        return once(function (): ?ContactMerge {
            $latest = ContactMerge::query()
                ->where('kept_contact_id', $this->contact->id)
                ->whereNull('undone_at')
                ->latest('id')
                ->first();

            return $latest?->mergedContact === null ? null : $latest;
        });
    }

    public function undoMergeUrl(): ?string
    {
        $merge = $this->undoableMerge();

        return $merge === null ? null : route('vaults.merges.destroy', [
            'vault' => $this->vault,
            'contactMerge' => $merge,
        ]);
    }

    public function undoMergeLine(): string
    {
        return __('Absorbed :name into this record.', ['name' => $this->undoableMerge()?->mergedContact->name]);
    }

    public function shareLine(): string
    {
        $live = once(fn (): int => $this->contact
            ->shareLinks()
            ->whereNull('revoked_at')
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->count());

        if ($live === 0) {
            return __('Share');
        }

        return trans_choice('{1}Shared by one link|Shared by :count links', $live);
    }

    public function templateUrl(): string
    {
        return route('settings.templateBuilder.index', $this->contact->structureVersion->structure->owner);
    }

    /** @return array{number: int, title: string, body: string, label: string, applyUrl: string}|null */
    public function templateUpdate(): ?array
    {
        return once(function (): ?array {
            $current = $this->contact->structureVersion;
            $structure = $current->structure;
            $published = $structure->published_version_id === $current->id ? $current : $structure->publishedVersion;

            if ($published === null || $published->version_number <= $current->version_number) {
                return null;
            }

            $note = $published->change_note;

            return [
                'number' => $published->version_number,
                'title' => __('Version :number of the :template template is ready', [
                    'number' => $published->version_number,
                    'template' => $current->structure->owner->name,
                ]),
                'body' => trim(($note === null ? '' : "{$note} ").__('Nothing changes here until you apply it. Applying it changes which sections and fields :name shows. Everything already written down stays.', [
                    'name' => $this->contact->first_name ?? $this->contact->name,
                ])),
                'label' => __('Apply version :number', ['number' => $published->version_number]),
                'applyUrl' => route('contacts.templateVersion.update', [
                    'vault' => $this->vault,
                    'contact' => $this->contact,
                ]),
            ];
        });
    }

    /**
     * @return array<int, array{key: string, label: string, icon: string, count: int|null, url: string, isSelected: bool}>
     */
    public function pages(): array
    {
        $selected = $this->selectedPage();

        $tabs = [[
            'key' => self::PAGE_OVERVIEW,
            'label' => __('Overview'),
            'icon' => 'people',
            'count' => null,
            'url' => $this->urlTo(null),
            'isSelected' => $this->onOverview(),
        ]];

        foreach ($this->contact->structureVersion->pages as $page) {
            $fields = $this->fieldsOn($page);

            $tabs[] = [
                'key' => $page->key,
                'label' => $page->label,
                'icon' => 'file',
                'count' => $fields === 0 ? null : $fields,
                'url' => $this->urlTo($page->key),
                'isSelected' => $page->is($selected),
            ];
        }

        $tabs[] = [
            'key' => self::PAGE_RELATIONSHIPS,
            'label' => __('Relationships'),
            'icon' => 'relationship',
            'count' => $this->relationships()->total() === 0 ? null : $this->relationships()->total(),
            'url' => $this->urlTo(self::PAGE_RELATIONSHIPS),
            'isSelected' => $this->onRelationships(),
        ];

        return $tabs;
    }

    public function selectedPage(): ?StructureVersionPage
    {
        return once(function (): ?StructureVersionPage {
            if (in_array($this->selectedPageKey, [null, self::PAGE_OVERVIEW, self::PAGE_RELATIONSHIPS, self::PAGE_VERSION_HISTORY], true)) {
                return null;
            }

            return $this->contact->structureVersion->pages->firstWhere('key', $this->selectedPageKey);
        });
    }

    public function onOverview(): bool
    {
        return $this->selectedPage() === null && ! $this->onVersionHistory() && ! $this->onRelationships();
    }

    public function onRelationships(): bool
    {
        return $this->selectedPageKey === self::PAGE_RELATIONSHIPS;
    }

    public function onVersionHistory(): bool
    {
        return $this->selectedPageKey === self::PAGE_VERSION_HISTORY;
    }

    /** @return array<int, array{date: string, ago: string, title: string, isCurrent: bool, span: string, revert: array{url: string, versionId: int, template: string|null, title: string, confirm: string, cancel: string, body: string}|null, refusal: string|null, spaceBelow: int}> */
    public function versionHistory(): array
    {
        $chain = $this->versionChain();
        $last = count($chain) - 1;

        $entries = [];

        foreach ($chain as $index => $leg) {
            $version = $leg['version'];
            $until = $chain[$index + 1]['from'] ?? null;
            $isCurrent = $index === $last;
            $title = __(':template, version :number', [
                'template' => $version->structure->owner->name,
                'number' => $version->version_number,
            ]);

            $entries[] = [
                'date' => $leg['from']->isoFormat('LL'),
                'ago' => $leg['from']->diffForHumans(),
                'title' => $title,
                'isCurrent' => $isCurrent,
                'span' => $this->spanOf($leg['from'], $until, $isCurrent),
                'revert' => $this->revertTo($version, $title, $isCurrent),
                'refusal' => $this->whyNoRevertTo($version, $isCurrent),
                'spaceBelow' => $index === 0 ? 0 : $this->spaceFor(from: $chain[$index - 1]['from'], until: $leg['from']),
            ];
        }

        return array_reverse($entries);
    }

    /** @return array<int, array{version: StructureVersion, from: CarbonImmutable}> */
    private function versionChain(): array
    {
        return once(function (): array {
            $stamps = RecordSnapshot::query()
                ->where('snapshotable_type', $this->contact->getMorphClass())
                ->where('snapshotable_id', $this->contact->id)
                ->with('structureVersion.structure.owner')
                ->orderBy('created_at')
                ->orderBy('id')
                ->get()
                ->values()
                ->all();

            $versions = array_map(fn (RecordSnapshot $stamp): StructureVersion => $stamp->structureVersion, $stamps);
            $versions[] = $this->contact->structureVersion;

            $chain = [['version' => $versions[0], 'from' => $this->contact->created_at]];

            foreach ($stamps as $index => $stamp) {
                if ($versions[$index + 1]->is($versions[$index])) {
                    continue;
                }

                $chain[] = [
                    'version' => $versions[$index + 1],
                    'from' => $stamp->created_at,
                ];
            }

            return $chain;
        });
    }

    private function spanOf(CarbonImmutable $from, ?CarbonImmutable $until, bool $isCurrent): string
    {
        $duration = $from->diffForHumans(other: $until ?? now(), syntax: CarbonInterface::DIFF_ABSOLUTE);

        return $isCurrent
            ? __('In use for :duration, and counting.', ['duration' => $duration])
            : __('In use for :duration.', ['duration' => $duration]);
    }

    private function spaceFor(CarbonImmutable $from, CarbonImmutable $until): int
    {
        return (int) min(96, 20 + round($from->diffInDays($until) / 2));
    }

    private function canRevertTo(StructureVersion $version, bool $isCurrent): bool
    {
        if ($isCurrent) {
            return false;
        }

        if ($version->status !== VersionStatusEnum::Published) {
            return false;
        }

        if ($this->isSameTemplate($version)) {
            return true;
        }

        $owner = $version->structure->owner;

        if (! $owner instanceof Template) {
            return false;
        }

        return ChangeContactTemplate::refusal($owner, $version) === null;
    }

    private function isSameTemplate(StructureVersion $version): bool
    {
        return $version->structure_id === $this->contact->structureVersion->structure_id;
    }

    /** @return array{url: string, versionId: int, template: string|null, title: string, confirm: string, cancel: string, body: string}|null */
    private function revertTo(StructureVersion $version, string $title, bool $isCurrent): ?array
    {
        if (! $this->canRevertTo($version, $isCurrent)) {
            return null;
        }

        $isSameTemplate = $this->isSameTemplate($version);

        return [
            'url' => $isSameTemplate
                ? route('contacts.templateVersion.update', ['vault' => $this->vault, 'contact' => $this->contact])
                : route('contacts.template.update', ['vault' => $this->vault, 'contact' => $this->contact]),
            'versionId' => $version->id,
            'template' => $isSameTemplate ? null : $version->structure->owner->uuid,
            'title' => __('Revert to :version?', ['version' => $title]),
            'confirm' => __('Revert'),
            'cancel' => __('Stay on version :number', ['number' => $this->contact->structureVersion->version_number]),
            'body' => $isSameTemplate
                ? __('This contact will show the sections and fields of version :number again. Answers in fields that version does not have are hidden, not deleted, and come back when you move to a version that has them. This is recorded in the version history.', [
                    'number' => $version->version_number,
                ])
                : __('This contact will show the sections and fields of :template, version :number, again. Answers in fields that version does not have are hidden, not deleted, and come back when you move to a version that has them. This is recorded in the version history.', [
                    'template' => $version->structure->owner->name,
                    'number' => $version->version_number,
                ]),
        ];
    }

    private function whyNoRevertTo(StructureVersion $version, bool $isCurrent): ?string
    {
        if ($isCurrent || $this->canRevertTo($version, $isCurrent)) {
            return null;
        }

        if ($version->status !== VersionStatusEnum::Published) {
            return __('This version has been retired, so nothing can be put back on it.');
        }

        $owner = $version->structure->owner;

        if (! $owner instanceof Template) {
            return __('This template was deleted, so nothing can be put back on it.');
        }

        return ChangeContactTemplate::refusal($owner, $version);
    }

    public function setAsideLine(): ?string
    {
        $count = $this->setAsideCount();

        if ($count === 0) {
            return null;
        }

        return trans_choice('{1}One value written under another version is hidden.|:count values written under other versions are hidden.', $count);
    }

    public function setAsideCount(): int
    {
        return once(fn (): int => $this->contact->fieldValues()->where('is_detached', true)->count());
    }

    /** @return Collection<int, StructureVersionSection> */
    private function selectedSections(): Collection
    {
        return once(function (): Collection {
            $page = $this->selectedPage();

            return $page === null ? collect() : $this->contact->structureVersion->assembly()
                ->where('structure_version_page_id', $page->id)
                ->get();
        });
    }

    /** @return array<int, array<string, mixed>> */
    public function sections(): array
    {
        return once(fn (): array => $this->selectedSections()
            ->map(fn (StructureVersionSection $row): array => $this->blockFor($row))
            ->all());
    }

    /**
     * Whether the panels an Alpine Ajax request targets can be drawn without the rest of the
     * page. A target the panels view does not know falls back to the whole page, because Alpine
     * Ajax removes a target the response does not carry.
     *
     * @param  list<string>  $targets
     */
    public function drawsTargetsAlone(array $targets): bool
    {
        if ($targets === []) {
            return false;
        }

        $drawable = ['notifications', 'contact-favourite', 'contact-facts'];

        if ($this->onOverview()) {
            $drawable = [...$drawable, 'contact-keep-in-touch', 'contact-rhythm-button', 'contact-timeline', 'contact-timeline-rows', 'contact-timeline-pagination', 'contact-reminder-panel'];
        }

        $drawable = [...$drawable, ...array_column($this->sections(), 'regionId')];

        return array_diff($targets, $drawable) === [];
    }

    /** @return array<string, mixed> */
    private function blockFor(StructureVersionSection $row): array
    {
        $fields = $this->fieldsIn($row);
        $isEditing = $this->editingSection !== null && $this->editingSection->is($row);

        return [
            'id' => $row->id,
            'regionId' => "section-{$row->id}",
            'name' => $this->nameOf($row),
            'icon' => $this->glyphOf($row),
            'tint' => VaultColourEnum::tintFor($row->sectionVersion->section->colour),
            'fields' => $fields,
            'isEditing' => $isEditing,
            'fingerprint' => $isEditing ? SetFieldValues::fingerprint($this->contact, $row) : null,
            'isEditable' => collect($fields)->contains(fn (array $field): bool => $field['isEditable']),
            'holdsAFile' => collect($fields)->contains(fn (array $field): bool => $this->asksForAFile($field['field'])),
            'editUrl' => route('contacts.sections.edit', [
                'vault' => $this->vault,
                'contact' => $this->contact,
                'structureVersionSection' => $row,
            ]),
            'saveUrl' => route('contacts.sections.update', [
                'vault' => $this->vault,
                'contact' => $this->contact,
                'structureVersionSection' => $row,
            ]),
            'saveLine' => __('Saving writes :section only.', ['section' => mb_strtolower($this->nameOf($row))]),
        ];
    }

    private function asksForAFile(Field $field): bool
    {
        if ($field->type->holdsAFile()) {
            return true;
        }

        return $field->type->isRepeater()
            && $field->children->contains(fn (Field $child): bool => $child->type->holdsAFile());
    }

    private function glyphOf(StructureVersionSection $row): string
    {
        $icon = $row->sectionVersion->section->icon;

        return in_array($icon, Section::ICONS, true) ? $icon : Section::DEFAULT_ICON;
    }

    private function nameOf(StructureVersionSection $row): string
    {
        return $row->title_override ?? $row->sectionVersion->section->name;
    }

    public function pageUrl(): string
    {
        return $this->urlTo($this->selectedPage()?->key);
    }

    public function emptyPageLine(): string
    {
        return __('This page has no sections yet. What it asks about :name is decided on the template.', [
            'name' => $this->contact->first_name ?? $this->contact->name,
        ]);
    }

    /** @return array{age: string|null, upcoming: string|null}|null */
    public function birthdayLine(): ?array
    {
        return once(function (): ?array {
            $value = $this->contact->birthday;

            if ($value === null) {
                return null;
            }

            if ($this->contact->is_deceased) {
                return null;
            }

            $birthday = new Birthday(value: $value, today: CarbonImmutable::now($this->user->timezone)->startOfDay());
            $age = $birthday->age();
            $upcoming = $birthday->isUpcoming() ? $this->upcomingLine($birthday, $age) : null;

            if ($upcoming !== null && $age !== null && $birthday->daysUntilNext() === 0) {
                $age = null;
            }

            $ageLine = $age === null ? null : trans_choice(':count year old|:count years old', $age);

            if ($ageLine === null && $upcoming === null) {
                return null;
            }

            return ['age' => $ageLine, 'upcoming' => $upcoming];
        });
    }

    private function upcomingLine(Birthday $birthday, ?int $age): ?string
    {
        $next = $birthday->next();
        $days = $birthday->daysUntilNext();

        if ($next === null || $days === null) {
            return null;
        }

        $calendar = $this->contact->birthday->calendar_system;
        $turns = match (true) {
            ! $calendar->isGregorian() => $birthday->yearsTurnedOnNext(),
            $age === null => null,
            default => $days === 0 ? $age : $age + 1,
        };

        if ($turns === null) {
            return match ($days) {
                0 => __('Birthday today'),
                1 => __('Birthday tomorrow'),
                default => trans_choice('Birthday in :count day, on :weekday :date|Birthday in :count days, on :weekday :date', $days, $this->birthdayWords($next)),
            };
        }

        if (! $calendar->isGregorian()) {
            $years = __($calendar->yearsName());

            return match ($days) {
                0 => trans_choice('Turns :count in :years today|Turns :count in :years today', $turns, ['years' => $years]),
                1 => trans_choice('Turns :count in :years tomorrow|Turns :count in :years tomorrow', $turns, ['years' => $years]),
                default => trans_choice('Turns :age in :years, in :count day, on :weekday :date|Turns :age in :years, in :count days, on :weekday :date', $days, [...$this->birthdayWords($next), 'age' => $turns, 'years' => $years]),
            };
        }

        return match ($days) {
            0 => trans_choice('Turns :count today|Turns :count today', $turns),
            1 => trans_choice('Turns :count tomorrow|Turns :count tomorrow', $turns),
            default => trans_choice('Turns :age in :count day, on :weekday :date|Turns :age in :count days, on :weekday :date', $days, [...$this->birthdayWords($next), 'age' => $turns]),
        };
    }

    /** @return array{weekday: string, date: string} */
    private function birthdayWords(CarbonImmutable $next): array
    {
        $next = $next->locale(app()->getLocale());
        $dateFormat = $this->user->date_format->value ?? (string) AvailableLocales::details(app()->getLocale())['date_format'];

        return [
            'weekday' => $next->isoFormat('dddd'),
            'date' => $next->isoFormat(str_starts_with($dateFormat, 'm') ? 'MMMM D' : 'D MMMM'),
        ];
    }

    /**
     * The rhythm the user keeps with this person, worked out for today, when Keep in touch is on and
     * still applies to them.
     */
    public function keepInTouch(): ?KeepInTouchRow
    {
        return once(function (): ?KeepInTouchRow {
            $rhythm = $this->contact->rhythm;

            if ($rhythm === null || $this->keepInTouchRefusal() !== null) {
                return null;
            }

            return new KeepInTouchRow(schedule: KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->user), user: $this->user);
        });
    }

    /**
     * Why Keep in touch cannot be offered for this person, in the policy's words, or null.
     */
    public function keepInTouchRefusal(): ?string
    {
        return once(function (): ?string {
            $response = $this->user->inspect('keepInTouch', $this->contact);

            return $response->allowed() ? null : (string) $response->message();
        });
    }

    /**
     * The choices of the rhythm dialog, each with the moment it would suggest, worked out from Last
     * in touch or from today, the way the rhythm will once it is saved.
     *
     * @return list<array{value: string, label: string, next: string|null, checked: bool}>
     */
    public function rhythmChoices(): array
    {
        $current = $this->contact->rhythm->frequency ?? RhythmFrequencyEnum::Monthly;
        $startedOn = $this->contact->rhythm?->started_on->toDateString()
            ?? CarbonImmutable::now($this->user->timezone)->toDateString();

        return array_map(function (RhythmFrequencyEnum $frequency) use ($current, $startedOn): array {
            $next = null;

            if ($frequency !== RhythmFrequencyEnum::Days) {
                [$count, $unit] = $frequency->interval();
                $preview = new KeepInTouchSchedule(
                    rhythm: new ContactRhythm(['interval_count' => $count, 'interval_unit' => $unit, 'started_on' => $startedOn]),
                    lastInTouchOn: $this->contact->last_interaction_at,
                    today: CarbonImmutable::now($this->user->timezone),
                );
                $next = $this->writeDay($preview->nextOn());
            }

            return [
                'value' => $frequency->value,
                'label' => __($frequency->label()),
                'next' => $next,
                'checked' => $frequency === $current,
            ];
        }, RhythmFrequencyEnum::cases());
    }

    public function rhythmDays(): ?int
    {
        $rhythm = $this->contact->rhythm;

        return $rhythm !== null && $rhythm->frequency === RhythmFrequencyEnum::Days ? $rhythm->interval_count : null;
    }

    /**
     * The day a number of days is counted from in the dialog, for the preview drawn in the browser:
     * Last in touch, else the day the rhythm started, else today.
     */
    public function rhythmFrom(): string
    {
        return $this->contact->last_interaction_at?->toDateString()
            ?? $this->contact->rhythm?->started_on->toDateString()
            ?? CarbonImmutable::now($this->user->timezone)->toDateString();
    }

    public function lastInTouchLine(): string
    {
        $last = $this->contact->last_interaction_at;

        return $last === null ? __('Not yet') : $this->writeDay(CarbonImmutable::parse($last->toDateString()));
    }

    public function digestIncludesContact(): bool
    {
        return NotificationPreference::query()
            ->where('account_id', $this->user->account_id)
            ->where('keep_in_touch_digest', '!=', KeepInTouchDigestEnum::Off->value)
            ->exists();
    }

    public function rhythmUrl(): string
    {
        return route('contacts.rhythm.update', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function snoozeUrl(): string
    {
        return route('contacts.rhythm.snooze.update', ['vault' => $this->vault, 'contact' => $this->contact]);
    }

    public function rhythmJustSnoozed(): bool
    {
        return $this->rhythmJustSnoozed && $this->keepInTouch()?->snoozedUntil() !== null;
    }

    /**
     * Last seen: when the user last met this person in person, worded no more precisely than it is known.
     *
     * @return array{icon: string, label: string, value: string, reminder: null, joinsPrevious: true}
     */
    private function lastSeenFact(): array
    {
        $contact = $this->contact;
        $lifeEvent = $contact->last_seen_life_event_id === null ? null : $contact->lastSeenLifeEvent;
        $from = $lifeEvent === null ? null : $contact->last_seen_from;

        $value = match ($lifeEvent === null ? null : $contact->lastSeenPrecision()) {
            DatePrecisionEnum::Day => $from?->isToday() || $from?->isFuture() ? __('today') : $from?->diffForHumans(),
            DatePrecisionEnum::Month => $from?->translatedFormat('F Y'),
            DatePrecisionEnum::Year => (string) $from?->year,
            DatePrecisionEnum::Decade => (intdiv((int) $from?->year, 10) * 10).'–'.(intdiv((int) $from?->year, 10) * 10 + 9),
            default => $lifeEvent === null ? __('No recorded meeting') : __('Meeting recorded, date unknown'),
        };

        return [
            'icon' => 'people',
            'label' => __('Last seen'),
            'value' => (string) $value,
            'reminder' => null,
            'joinsPrevious' => true,
        ];
    }

    private function writeDay(CarbonInterface $day): string
    {
        $format = $this->user->date_format->value
            ?? (string) AvailableLocales::details(app()->getLocale())['date_format'];

        return DateFormatEnum::write($day, $format);
    }

    /** @return array<int, array{icon: string, label: string, value: string, reminder: string|null, url?: string, joinsPrevious?: bool}> */
    public function headerFacts(): array
    {
        $facts = $this->highlightedFields()
            ->take(self::HEADER_FACTS)
            ->values()
            ->map(fn (Field $field): array => [
                'icon' => 'file',
                'label' => $field->label,
                'value' => $this->valueOf($field) ?? __('Not recorded'),
                'reminder' => $this->reminderMarkOn($field),
            ])
            ->all();

        if ($this->contact->is_deceased) {
            array_unshift($facts, [
                'icon' => 'calendar',
                'label' => __('Died'),
                'value' => $this->deceased()->diedLine(),
                'reminder' => null,
            ]);
            $birthday = $this->contact->birthday;

            array_unshift($facts, [
                'icon' => 'calendar',
                'label' => __('Date of birth'),
                'value' => ($birthday === null ? null : $this->formatter()->format($birthday)) ?? __('Date unknown'),
                'reminder' => null,
            ]);
        }

        $facts[] = [
            'icon' => 'timeline',
            'label' => __('Last in touch'),
            'value' => $this->contact->last_interaction_at?->isFuture() ? __('today') : ($this->contact->last_interaction_at?->diffForHumans() ?? __('never')),
            'reminder' => null,
        ];

        if (! $this->contact->is_me) {
            $facts[] = $this->lastSeenFact();
        }

        $awaiting = $this->awaitingAnswer();

        $facts[] = [
            'icon' => 'reminder',
            'label' => __('Reminders'),
            'value' => $awaiting === 0
                ? __('none waiting')
                : trans_choice(':count awaiting an answer|:count awaiting an answer', $awaiting),
            'reminder' => null,
            'url' => route('contacts.reminders.index', ['vault' => $this->vault, 'contact' => $this->contact]),
        ];

        $facts[] = [
            'icon' => 'layers',
            'label' => __('Template'),
            'value' => $this->contact->structureVersion->structure->owner->name,
            'reminder' => null,
            'url' => $this->templateUrl(),
        ];

        return $facts;
    }

    /**
     * Count fields and locate highlights without loading every tab’s sections and choice lists.
     * Keep the same ordering as StructureVersion::assembly() and SectionVersion::fields().
     *
     * @return Collection<int, stdClass>
     */
    private function fieldIndex(): Collection
    {
        return once(fn (): Collection => Field::query()
            ->join('structure_version_sections as slots', 'slots.section_version_id', '=', 'fields.section_version_id')
            ->where('slots.structure_version_id', $this->contact->structure_version_id)
            ->whereNull('fields.parent_field_id')
            ->orderBy('slots.structure_version_page_id')
            ->orderBy('slots.position')
            ->orderBy('fields.position')
            ->toBase()
            ->get(['fields.id', 'fields.type', 'fields.is_highlighted', 'slots.structure_version_page_id'])
            ->filter(fn (stdClass $row): bool => FieldTypeEnum::from($row->type)->storesValue()));
    }

    /** @return Collection<int, Field> */
    private function visibleFields(): Collection
    {
        return once(function (): Collection {
            $fields = $this->selectedSections()
                ->flatMap(fn (StructureVersionSection $row): Collection => $this->storedFields($row->sectionVersion->fields))
                ->keyBy('id');
            $ids = $this->fieldIndex()
                ->filter(fn (stdClass $row): bool => $row->is_highlighted || $fields->has($row->id))
                ->pluck('id');
            $missing = $ids->diff($fields->keys());
            if ($missing->isNotEmpty()) {
                $fields = $fields->union(Field::query()->findMany($missing)->keyBy('id'));
            }

            return $ids->map(fn (int $id): ?Field => $fields->get($id))->filter();
        });
    }

    /** @return Collection<int, Field> */
    private function highlightedFields(): Collection
    {
        return once(fn (): Collection => $this->visibleFields()
            ->filter(fn (Field $field): bool => $field->is_highlighted
                && (! $this->contact->is_deceased || $field->key !== DefaultFieldEnum::Birthday->value))
            ->values());
    }

    /** @return array<int, array{icon: string, label: string, value: string|null, reminder: string|null}> */
    public function facts(): array
    {
        $facts = [['icon' => 'file', 'label' => __('Nickname'), 'value' => $this->contact->nickname, 'reminder' => null]];

        foreach ($this->highlightedFields()->skip(self::HEADER_FACTS) as $field) {
            $facts[] = [
                'icon' => 'info',
                'label' => $field->label,
                'value' => $this->valueOf($field),
                'reminder' => $this->reminderMarkOn($field),
            ];
        }

        return $facts;
    }

    /** @return array<int, array<string, mixed>> */
    private function fieldsIn(StructureVersionSection $row): array
    {
        return $this->storedFields($row->sectionVersion->fields)
            ->map(fn (Field $field): array => [
                'id' => $field->id,
                'label' => $field->label,
                'help' => $field->help_text,
                'typeLabel' => FieldCatalogueViewModel::labelFor($field->type),
                'value' => $this->valueOf($field),
                'field' => $field,
                'rawValue' => $this->values()->get($field->id),
                'isEditable' => $field->type->hasAnInput(),
                'rows' => $this->repetitionsOf($field),
                'rowsMore' => $this->editingSection?->is($row) !== true && $field->type->isRepeater() ? $this->fieldRows($field)->more() : null,
                'notes' => $this->notesOf($field, $row),
                'reminder' => $this->reminderFor($field),
                'reminderMark' => $this->reminderMarkOn($field),
            ])
            ->values()
            ->all();
    }

    /** @return array{showsLabel: bool, entries: array<int, array{id: int, shownHtml: string, hiddenHtml: string, addedLine: string}>}|null */
    private function notesOf(Field $field, StructureVersionSection $row): ?array
    {
        if (! $this->fieldRows($field)->readsAsNotes()) {
            return null;
        }

        return [
            'showsLabel' => $field->label !== $this->nameOf($row),
            'entries' => $this->fieldRows($field)->noteEntries(),
        ];
    }

    private function fieldRows(Field $field): ContactFieldRowsViewModel
    {
        return $this->fieldRows[$field->id] ??= new ContactFieldRowsViewModel(
            user: $this->user,
            vault: $this->vault,
            contact: $this->contact,
            field: $field,
            total: $this->rowCounts()[$field->id] ?? 0,
            preloadedRows: $this->firstPages()->get($field->id, new EloquentCollection),
        );
    }

    /** @return Collection<int|string, EloquentCollection<int, FieldValueRow>> */
    private function firstPages(): Collection
    {
        return once(function (): Collection {
            $ranked = $this->contact
                ->fieldValueRows()
                ->select('*')
                ->selectRaw('row_number() over (partition by field_id order by position, id) as position_rank')
                ->selectRaw('row_number() over (partition by field_id order by created_at desc, id desc) as recency_rank')
                ->getQuery();

            return FieldValueRow::query()
                ->fromSub($ranked, 'field_value_rows')
                ->where(fn ($query) => $query
                    ->where('position_rank', '<=', ContactFieldRowsViewModel::PER_PAGE)
                    ->orWhere('recency_rank', '<=', ContactFieldRowsViewModel::PER_PAGE))
                ->with(['values' => fn ($query) => $query->attached()->with(['field', 'valueListItem', 'file.vault', 'relatedContact.vault', 'relatedEntity.vault', 'relatedEntity.entityType'])])
                ->get()
                ->groupBy('field_id')
                ->toBase();
        });
    }

    /** @return array<int, int> */
    private function rowCounts(): array
    {
        return once(fn (): array => $this->contact
            ->fieldValueRows()
            ->toBase()
            ->groupBy('field_id')
            ->selectRaw('field_id, count(*) as total')
            ->pluck('total', 'field_id')
            ->map(fn (mixed $total): int => (int) $total)
            ->all());
    }

    private function reminderFor(Field $field): ?FieldReminderBlock
    {
        if (! $field->type->canDriveAReminder()) {
            return null;
        }

        return new FieldReminderBlock(
            user: $this->user,
            record: $this->contact,
            field: $field,
            reminder: $this->reminders()->get($field->id),
        );
    }

    private function reminderMarkOn(Field $field): ?string
    {
        if (! $field->type->canDriveAReminder()) {
            return null;
        }

        return new FieldReminderBlock(
            user: $this->user,
            record: $this->contact,
            field: $field,
            reminder: $this->reminders()->get($field->id),
        )->mark();
    }

    private function awaitingAnswer(): int
    {
        return ReminderOccurrence::query()
            ->whereIn('reminder_id', $this->contact->reminders()->active()->select('id'))
            ->active()
            ->where('local_date', '<', CarbonImmutable::now($this->user->timezone)->addDay()->toDateString())
            ->count();
    }

    /** @return Collection<int, Reminder> */
    private function reminders(): Collection
    {
        return once(fn (): Collection => $this->contact
            ->reminders()
            ->whereNotNull('field_id')
            ->orderBy('is_active')
            ->orderBy('id')
            ->get()
            ->keyBy('field_id')
            ->toBase());
    }

    /** @return Collection<int|string, EloquentCollection<int, FieldValueRow>> */
    private function repetitions(): Collection
    {
        return once(fn (): Collection => $this->contact
            ->fieldValueRows()
            ->with(['values' => fn ($query) => $query->attached()->with(['field', 'valueListItem', 'file.vault', 'relatedContact.vault', 'relatedEntity.vault', 'relatedEntity.entityType'])])
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->groupBy('field_id')
            ->toBase());
    }

    /** @return array<int, array{id: int, fields: array<int, array<string, mixed>>}> */
    private function repetitionsOf(Field $field): array
    {
        if (! $field->type->isRepeater()) {
            return [];
        }

        if ($this->editingSection === null) {
            return $this->fieldRows($field)->shapedRows();
        }

        return $this->repetitions()
            ->get($field->id, collect())
            ->map(fn (FieldValueRow $row): array => $this->fieldRows($field)->shapeRow($row))
            ->values()
            ->all();
    }

    private function fieldsOn(StructureVersionPage $page): int
    {
        return $this->fieldIndex()->where('structure_version_page_id', $page->id)->count();
    }

    /**
     * @param  Collection<int, Field>  $fields
     * @return Collection<int, Field>
     */
    private function storedFields(Collection $fields): Collection
    {
        return $fields
            ->whereNull('parent_field_id')
            ->filter(fn (Field $field): bool => $field->type->storesValue());
    }

    public function addRelationshipUrl(): string
    {
        return route('contacts.relationships.new', [
            'vault' => $this->vault,
            'contact' => $this->contact,
        ]);
    }

    public function immediateFamily(): ImmediateFamilyBlock
    {
        return once(fn (): ImmediateFamilyBlock => new ImmediateFamilyBlock(
            vault: $this->vault,
            contact: $this->contact,
            today: CarbonImmutable::now($this->user->timezone)->startOfDay(),
        ));
    }

    /**
     * The groups the contact belongs to, or null while groups are not released to the account.
     */
    public function groups(): ?ContactGroupsBlock
    {
        if (! FlagState::isOn('groups', $this->user->account)) {
            return null;
        }

        return once(fn (): ContactGroupsBlock => new ContactGroupsBlock(
            user: $this->user,
            vault: $this->vault,
            contact: $this->contact,
        ));
    }

    /**
     * The possessions the contact has had or lent, or null when there is none.
     */
    public function loans(): ?ContactLoansBlock
    {
        $block = once(fn (): ContactLoansBlock => new ContactLoansBlock(
            user: $this->user,
            contact: $this->contact,
        ));

        return $block->isEmpty() ? null : $block;
    }

    /**
     * The profiles that name the contact, such as an animal they look after, or null when none does.
     */
    public function profiles(): ?ContactProfilesBlock
    {
        $block = once(fn (): ContactProfilesBlock => new ContactProfilesBlock(contact: $this->contact));

        return $block->isEmpty() ? null : $block;
    }

    public function deceased(): ContactDeceasedBlock
    {
        return once(fn (): ContactDeceasedBlock => new ContactDeceasedBlock(
            user: $this->user,
            vault: $this->vault,
            contact: $this->contact,
        ));
    }

    public function deadlines(): ContactDeadlinesBlock
    {
        return once(fn (): ContactDeadlinesBlock => new ContactDeadlinesBlock(
            user: $this->user,
            vault: $this->vault,
            contact: $this->contact,
            isAskedFor: $this->opensReminderForm,
        ));
    }

    public function timeline(): ContactTimelineBlock
    {
        return once(fn (): ContactTimelineBlock => new ContactTimelineBlock(
            user: $this->user,
            vault: $this->vault,
            contact: $this->contact,
            page: max(1, $this->timelinePage),
            justAddedId: $this->lifeEventJustAddedId,
            editingId: $this->editingLifeEvent?->id,
            editedId: $this->lifeEventEditedId,
            groups: $this->groups(),
        ));
    }

    public function lifeEventForm(): LifeEventFormBlock
    {
        return once(fn (): LifeEventFormBlock => new LifeEventFormBlock(
            user: $this->user,
            vault: $this->vault,
            contact: $this->contact,
            lifeEvent: $this->editingLifeEvent,
            isAskedFor: $this->opensLifeEventPanel,
        ));
    }

    /**
     * The life event deleted a moment ago, with the way to take it back. It is
     * offered once: after a reload the flash is gone, and so is the offer.
     *
     * @return array{line: string, restoreUrl: string}|null
     */
    public function deletedLifeEvent(): ?array
    {
        if ($this->deletedLifeEventUuid === null || $this->deletedLifeEventLine === null) {
            return null;
        }

        return [
            'line' => $this->deletedLifeEventLine,
            'restoreUrl' => route('contacts.lifeEventRestoration.update', [
                'vault' => $this->vault,
                'contact' => $this->contact,
                'lifeEventUuid' => $this->deletedLifeEventUuid,
            ]),
        ];
    }

    public function relationships(): RelationshipsBlock
    {
        return once(fn (): RelationshipsBlock => new RelationshipsBlock(
            vault: $this->vault,
            contact: $this->contact,
            today: CarbonImmutable::now($this->user->timezone)->startOfDay(),
        ));
    }

    public function familyTree(): FamilyTreeBlock
    {
        return once(fn (): FamilyTreeBlock => new FamilyTreeBlock(
            vault: $this->vault,
            contact: $this->contact,
        ));
    }

    private function urlTo(?string $pageKey): string
    {
        return route('contacts.show', array_filter([
            'vault' => $this->vault,
            'contact' => $this->contact,
            'page' => $pageKey,
        ]));
    }
}
