<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Enums\DateFormatEnum;
use App\Enums\DatePrecisionEnum;
use App\Enums\LifeEventSourceEnum;
use App\Helpers\AvailableLocales;
use App\Models\Concerns\GoesToTheTrashWithItsOwner;
use App\Models\Concerns\HasUuids;
use App\Models\Concerns\ResolvesModelInVault;
use App\Models\Concerns\SearchesRecords;
use Carbon\CarbonImmutable;
use Closure;
use Database\Factories\LifeEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;

/**
 * Something that happened, on a date, possibly with people. It is the unit both halves of the
 * product share: noting a lunch with Pam on Tuesday fills the Tuesday journal and Pam's history at
 * once.
 *
 * Despite the name it is not only a milestone. A call, a meal and a visit are life events exactly as
 * a marriage, a move and a new job are, and nothing about the type makes one count more than another.
 *
 * The concept is fixed; its type is the configurable part. The type gives the custom fields, through
 * the structure it owns, and a life event names the version of that structure it was recorded
 * against, so its values keep the shape they were entered in when the type changes later.
 *
 * Participation is the only thing that puts a life event on a contact's timeline. Naming somebody in
 * the narrative does not.
 *
 * A life event recorded on a group page belongs to that group as well, which is what puts it in the
 * group's shared history. Its participants are still the people who were there.
 *
 * It also records whether the user was there. Being told about an argument between two contacts is
 * not seeing them, so a life event counts towards their Last in touch only when the user was there
 * and its type updates Last in touch.
 *
 * `is_in_person` is the one answer to "did we meet in person?" for the whole life event: true, false,
 * or null when nobody said. It is copied from the type's suggestion when the life event is recorded and
 * never follows the type afterwards. Only the user's own presence with somebody else makes it a question.
 *
 * @property int $id
 * @property string $uuid
 * @property int $account_id
 * @property int $vault_id
 * @property int $life_event_type_id
 * @property int $structure_version_id
 * @property int|null $group_id
 * @property CarbonImmutable $happened_on
 * @property CarbonImmutable|null $ended_on
 * @property DatePrecisionEnum $date_precision
 * @property string|null $happened_at_time
 * @property int|null $duration_in_minutes
 * @property string|null $timezone
 * @property string|null $title
 * @property string|null $narrative
 * @property string|null $location
 * @property string|null $latitude
 * @property string|null $longitude
 * @property bool $is_shareable
 * @property bool $narrative_is_shareable
 * @property LifeEventSourceEnum $created_from
 * @property int|null $created_by_user_id
 * @property int $participant_count
 * @property bool $user_was_there
 * @property bool|null $is_in_person
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property CarbonImmutable|null $deleted_at
 * @property string|null $deleted_with_type
 * @property int|null $deleted_with_id
 * @property-read string $name
 * @property-read Account $account
 * @property-read Vault $vault
 * @property-read LifeEventType $lifeEventType
 * @property-read StructureVersion $structureVersion
 * @property-read Group|null $group
 * @property-read User|null $createdBy
 * @property-read Collection<int, LifeEventParticipant> $participants
 * @property-read Collection<int, FieldValue> $fieldValues
 * @property-read Collection<int, FieldValueRow> $fieldValueRows
 */
#[RouteKey('uuid')]
#[Fillable([
    'account_id',
    'vault_id',
    'life_event_type_id',
    'structure_version_id',
    'group_id',
    'happened_on',
    'ended_on',
    'date_precision',
    'happened_at_time',
    'duration_in_minutes',
    'timezone',
    'title',
    'narrative',
    'location',
    'latitude',
    'longitude',
    'is_shareable',
    'narrative_is_shareable',
    'created_from',
    'created_by_user_id',
    'participant_count',
    'user_was_there',
    'is_in_person',
])]
#[Hidden([
    'search_name',
    'search_body',
    'search_sensitive_body',
    'search_linked_names',
])]
class LifeEvent extends Model
{
    use GoesToTheTrashWithItsOwner;

    /** @use HasFactory<LifeEventFactory> */
    use HasFactory;

    use HasUuids;
    use ResolvesModelInVault;
    use SearchesRecords;
    use SoftDeletes;

    /** Where it comes in its day, for the order: the end of the day when the time or the day itself is not known. */
    private const string TIME_IN_ITS_DAY = "coalesce(case when life_events.date_precision = 'day' then life_events.happened_at_time end, '23:59:59')";

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'happened_on' => 'date',
            'ended_on' => 'date',
            'date_precision' => DatePrecisionEnum::class,
            'created_from' => LifeEventSourceEnum::class,
            'is_shareable' => 'boolean',
            'narrative_is_shareable' => 'boolean',
            'user_was_there' => 'boolean',
            'is_in_person' => 'boolean',
        ];
    }

    /**
     * Get the account the life event belongs to.
     *
     * @return BelongsTo<Account, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * Get the vault it lives in.
     *
     * @return BelongsTo<Vault, $this>
     */
    public function vault(): BelongsTo
    {
        return $this->belongsTo(Vault::class);
    }

    /**
     * Get the group it was recorded on, when it was recorded on one. Only the group page sets it, and
     * a later edit never changes it.
     *
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class)->withTrashed();
    }

    /**
     * Get its nature. A type deleted since still names the life events recorded as it.
     *
     * @return BelongsTo<LifeEventType, $this>
     */
    public function lifeEventType(): BelongsTo
    {
        return $this->belongsTo(LifeEventType::class)->withTrashed();
    }

    /**
     * Get the version of its type's structure it was recorded against.
     *
     * @return BelongsTo<StructureVersion, $this>
     */
    public function structureVersion(): BelongsTo
    {
        return $this->belongsTo(StructureVersion::class);
    }

    /**
     * Get the user who wrote it down, which never means that Me took part.
     *
     * @return BelongsTo<User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * Scope the query to the life events recorded as in person, remote or unspecified.
     *
     * @param  Builder<$this>  $query
     */
    public function scopeMetInPerson(Builder $query, string $mode): void
    {
        match ($mode) {
            'true' => $query->where('is_in_person', true),
            'false' => $query->where('is_in_person', false),
            default => $query->whereNull('is_in_person'),
        };
    }

    /**
     * Get the time of day it happened. Null as well when a time is stored but the day is not known, as
     * an import can leave it: 19:00 some day in June says nothing.
     */
    public function timeOfDay(): ?CarbonImmutable
    {
        return $this->happened_at_time === null || $this->date_precision !== DatePrecisionEnum::Day
            ? null
            : CarbonImmutable::parse($this->happened_at_time);
    }

    /**
     * Order the query from the most recent to the oldest. One without a time of day closes its day, on every
     * database: they do not agree on where a null comes.
     *
     * @param  Builder<$this>  $query
     */
    public function scopeNewestFirst(Builder $query): void
    {
        $query
            ->orderByDesc('life_events.happened_on')
            ->orderByRaw(self::TIME_IN_ITS_DAY.' desc')
            ->orderByDesc('life_events.id');
    }

    /**
     * Order the query from the nearest to the furthest, the exact reverse of newest first.
     *
     * @param  Builder<$this>  $query
     */
    public function scopeOldestFirst(Builder $query): void
    {
        $query
            ->orderBy('life_events.happened_on')
            ->orderByRaw(self::TIME_IN_ITS_DAY)
            ->orderBy('life_events.id');
    }

    /**
     * Get who was there, in the order they are listed.
     *
     * @return HasMany<LifeEventParticipant, $this>
     */
    public function participants(): HasMany
    {
        return $this->hasMany(LifeEventParticipant::class)->orderBy('position');
    }

    /**
     * Get the values of the custom fields its type asks for.
     *
     * @return MorphMany<FieldValue, $this>
     */
    public function fieldValues(): MorphMany
    {
        return $this->morphMany(FieldValue::class, 'valuable');
    }

    /**
     * Get the repetitions of every repeater among those fields.
     *
     * @return MorphMany<FieldValueRow, $this>
     */
    public function fieldValueRows(): MorphMany
    {
        return $this->morphMany(FieldValueRow::class, 'valuable');
    }

    /**
     * The type, the full date in the reader's format and the first names of everybody who was
     * there, for the sentence that says whose timeline the life event is on.
     *
     * @return array{type: string, date: string, names: string}
     */
    public function confirmationParts(User $reader): array
    {
        $names = $this->participants()
            ->with('participant')
            ->get()
            ->map(fn (LifeEventParticipant $participant): mixed => $participant->participant)
            ->filter(fn (mixed $person): bool => $person instanceof Contact)
            ->map(fn (Contact $person): string => $person->first_name ?? $person->name)
            ->values();

        $format = $reader->date_format->value ?? (string) AvailableLocales::details(app()->getLocale())['date_format'];

        return [
            'type' => $this->lifeEventType->name,
            'date' => DateFormatEnum::write($this->happened_on, $format),
            'names' => $names->count() > 1
                ? __(':names and :last', ['names' => $names->slice(0, -1)->implode(__(', ')), 'last' => $names->last()])
                : (string) $names->first(),
        ];
    }

    /**
     * The name the life event is found and listed under.
     */
    #[Override]
    public function searchableName(): string
    {
        return $this->name;
    }

    /**
     * Who was there, and the group it was recorded on unless that group is in the trash, each read
     * as the line a result shows: with Jan Levinson, in Scranton branch.
     *
     * @return list<array{name: string, label: string}>
     */
    #[Override]
    public function searchableLinkedNames(): array
    {
        $linked = [];

        foreach ($this->participants as $participation) {
            if ($participation->participant === null) {
                continue;
            }

            $participant = $participation->participant;
            $name = $participant->name;
            $linked[] = ['name' => $participant instanceof Contact ? $participant->searchableName() : $name, 'label' => __('With :name', ['name' => $name])];
        }

        if ($this->group !== null && ! $this->group->trashed()) {
            $linked[] = ['name' => $this->group->name, 'label' => __('In :group', ['group' => $this->group->name])];
        }

        return $linked;
    }

    /**
     * What happened and where, written on the life event itself rather than in a field.
     *
     * @return list<string>
     */
    public function searchableOwnText(): array
    {
        return array_values(array_filter([$this->narrative, $this->location], fn (?string $text): bool => $text !== null && mb_trim($text) !== ''));
    }

    /**
     * The type that names an untitled life event, the group it was recorded on, and who took part,
     * with every name a contact among them is found under.
     *
     * @return array<int|string, string|Closure>
     */
    public function searchableRelations(): array
    {
        return [
            'lifeEventType',
            'group',
            'participants.participant' => fn (MorphTo $participant): MorphTo => $participant->morphWith([Contact::class => ['nameRepresentations']]),
        ];
    }

    /**
     * Get what the life event is called: its title, or the name of its type when it has none.
     *
     * @return Attribute<string, never>
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->title ?? $this->lifeEventType->name,
        );
    }
}
