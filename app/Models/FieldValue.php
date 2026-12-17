<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Enums\CalendarSystemEnum;
use App\Helpers\CalendarDate;
use App\Helpers\ContactIdentifierNormalizer;
use Carbon\CarbonImmutable;
use Database\Factories\FieldValueFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Collection;
use Override;

/**
 * Class FieldValue
 *
 * What somebody actually typed. One row per field per record, or per field per
 * repeater row. It is the largest table in the product by a wide margin, and
 * the one every screen reads from.
 *
 * Two decisions shape it. The first is typed columns instead of a single json
 * blob: a blob is smaller to write and cannot be filtered on, and structured
 * filtering on any custom field with no configuration is what the product
 * promises. The second is the detached state: when a field is removed from a
 * structure its values are not destroyed, they are set aside, explained, and
 * restorable.
 *
 * @property int $id
 * @property int $account_id
 * @property int $vault_id
 * @property string $valuable_type
 * @property int $valuable_id
 * @property int $field_id
 * @property string $field_key
 * @property int|null $field_value_row_id
 * @property string|null $resolution_key
 * @property string|null $value_string
 * @property string|null $value_text
 * @property string|null $value_number
 * @property bool|null $value_boolean
 * @property CarbonImmutable|null $value_date
 * @property CarbonImmutable|null $value_datetime
 * @property array<array-key, mixed>|null $value_json
 * @property string|null $value_folded
 * @property array<string, string>|null $value_parts_folded
 * @property string|null $label_wording
 * @property int|null $value_list_item_id
 * @property array<array-key, mixed>|null $value_list_item_ids
 * @property int|null $value_file_id
 * @property int|null $related_contact_id
 * @property int|null $related_entity_id
 * @property bool $year_is_unknown
 * @property bool $month_is_unknown
 * @property CalendarSystemEnum $calendar_system
 * @property int|null $calendar_year
 * @property int|null $calendar_month
 * @property int|null $calendar_day
 * @property bool $calendar_is_leap_month
 * @property bool $is_detached
 * @property CarbonImmutable|null $detached_at
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Account $account
 * @property-read Vault $vault
 * @property-read Contact|Entity|LifeEvent $valuable
 * @property-read Field $field
 * @property-read FieldValueRow|null $row
 * @property-read ValueListItem|null $valueListItem
 * @property-read File|null $file
 * @property-read Contact|null $relatedContact
 * @property-read Entity|null $relatedEntity
 * @property-read Reminder|null $reminder
 */
#[Fillable([
    'account_id',
    'vault_id',
    'valuable_type',
    'valuable_id',
    'field_id',
    'field_key',
    'field_value_row_id',
    'value_string',
    'value_text',
    'value_number',
    'value_boolean',
    'value_date',
    'value_datetime',
    'value_json',
    'value_list_item_id',
    'value_list_item_ids',
    'label_wording',
    'value_file_id',
    'related_contact_id',
    'related_entity_id',
    'year_is_unknown',
    'month_is_unknown',
    'calendar_system',
    'calendar_year',
    'calendar_month',
    'calendar_day',
    'calendar_is_leap_month',
    'is_detached',
    'detached_at',
])]
class FieldValue extends Model
{
    /** @use HasFactory<FieldValueFactory> */
    use HasFactory;

    protected $attributes = [
        'calendar_system' => 'gregorian',
        'calendar_is_leap_month' => false,
    ];

    /**
     * The record a value belongs to, touched whenever the value is saved or
     * removed. A card's version is read from the record's `updated_at`, so a
     * value that moved without moving its record would hand a device a card
     * it already believes it has.
     *
     * @var array<int, string>
     */
    protected $touches = ['valuable'];

    /**
     * The year a date that comes round again is stored under when nobody knows
     * the real one. A birthday whose year is unknown is a normal case rather
     * than an error, and the column still has to hold a date, so it holds this
     * one. It is never rendered and never used to compute an age. It is a leap
     * year, so the twenty-ninth of February survives being stored.
     */
    public const int PLACEHOLDER_YEAR = 1904;

    /**
     * The parts an address is written in, in the order a card carries them in
     * its ADR property. Every address holds all seven in `value_json`, an empty
     * string standing for a part nobody filled in, whoever wrote it.
     *
     * @var list<string>
     */
    public const array ADDRESS_PARTS = ['po_box', 'extended', 'street', 'city', 'region', 'postal_code', 'country'];

    /**
     * The largest number `value_number` holds, in either direction. The column
     * is `decimal(20, 6)`, which leaves fourteen digits before the point, and a
     * number past it is refused by the database rather than stored.
     */
    public const int LARGEST_NUMBER = 99999999999999;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'value_boolean' => 'boolean',
            'value_date' => 'date',
            'value_datetime' => 'datetime',
            'value_json' => 'array',
            'value_parts_folded' => 'array',
            'value_list_item_ids' => 'array',
            'year_is_unknown' => 'boolean',
            'month_is_unknown' => 'boolean',
            'calendar_system' => CalendarSystemEnum::class,
            'calendar_year' => 'integer',
            'calendar_month' => 'integer',
            'calendar_day' => 'integer',
            'calendar_is_leap_month' => 'boolean',
            'is_detached' => 'boolean',
            'detached_at' => 'datetime',
        ];
    }

    /**
     * Keep a lower case copy of the text and of each address part beside the value. SQLite lowers
     * the case of unaccented Latin letters only, so a smart list comparing `Élodie` with `élodie`
     * reads these columns rather than asking the database to lower the case itself.
     */
    #[Override]
    protected static function booted(): void
    {
        self::saving(function (self $value): void {
            if (! $value->isDirty(['value_string', 'field_id', 'valuable_type'])) {
                return;
            }

            if ($value->valuable_type !== (new Contact)->getMorphClass() || $value->value_string === null) {
                if ($value->resolution_key !== null) {
                    $value->resolution_key = null;
                }

                return;
            }

            $type = $value->isDirty('field_id') && $value->exists
                ? $value->field()->firstOrFail()->type
                : $value->field->type;

            $value->resolution_key = ContactIdentifierNormalizer::storedKey($type->value, $value->value_string);
        });

        static::saving(function (self $value): void {
            $text = $value->value_string ?? $value->value_text;

            $value->value_folded = $text === null ? null : mb_strtolower($text);
            $value->value_parts_folded = self::foldedParts($value->value_json);
        });
    }

    /**
     * @param  array<array-key, mixed>|null  $parts
     * @return array<string, string>|null
     */
    private static function foldedParts(?array $parts): ?array
    {
        if ($parts === null) {
            return null;
        }

        $folded = [];

        foreach ($parts as $part => $text) {
            if (is_string($text)) {
                $folded[(string) $part] = mb_strtolower($text);
            }
        }

        return $folded === [] ? null : $folded;
    }

    /**
     * Touch the record, unless the caller has set it aside with
     * `Model::withoutTouchingOn()`. Laravel would still load the record and
     * fire its `saved` event, so a section of eight values would rebuild the
     * record eight times. The caller then touches the record once itself.
     */
    #[Override]
    public function touchOwners(): void
    {
        if (self::isIgnoringTouch(Relation::getMorphedModel($this->valuable_type) ?? $this->valuable_type)) {
            return;
        }

        parent::touchOwners();
    }

    /**
     * Get the account the value belongs to.
     *
     * @return BelongsTo<Account, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * Get the vault the value belongs to. It is carried on the row rather than
     * reached through the record, so filtering never needs a join.
     *
     * @return BelongsTo<Vault, $this>
     */
    public function vault(): BelongsTo
    {
        return $this->belongsTo(Vault::class);
    }

    /**
     * Get the record the value was written on, which is a contact or an entity.
     *
     * @return MorphTo<Model, $this>
     */
    public function valuable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the field the value was entered for.
     *
     * @return BelongsTo<Field, $this>
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    /**
     * Get the repetition the value sits in, which is null when the field is not
     * inside a repeater.
     *
     * @return BelongsTo<FieldValueRow, $this>
     */
    public function row(): BelongsTo
    {
        return $this->belongsTo(FieldValueRow::class, 'field_value_row_id');
    }

    /**
     * Get the chosen item, which only a single choice field has.
     *
     * @return BelongsTo<ValueListItem, $this>
     */
    public function valueListItem(): BelongsTo
    {
        return $this->belongsTo(ValueListItem::class, 'value_list_item_id');
    }

    /**
     * Get the attached file, which only a file, image or avatar field has.
     *
     * @return BelongsTo<File, $this>
     */
    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class, 'value_file_id');
    }

    /**
     * Get the contact a relation field points at.
     *
     * @return BelongsTo<Contact, $this>
     */
    public function relatedContact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'related_contact_id');
    }

    /**
     * Get the entity a relation field points at.
     *
     * @return BelongsTo<Entity, $this>
     */
    public function relatedEntity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'related_entity_id');
    }

    /**
     * Get the reminder rule reading this value, when somebody asked for one.
     * There is at most one, because the box beside a date either holds a rule or
     * holds none.
     *
     * @return HasOne<Reminder, $this>
     */
    public function reminder(): HasOne
    {
        return $this->hasOne(Reminder::class);
    }

    /**
     * Scope the query to the values a page renders. A detached one is kept and
     * explained on a screen of its own rather than shown among the rest.
     *
     * @param  Builder<$this>  $query
     */
    public function scopeAttached(Builder $query): void
    {
        $query->where('is_detached', false);
    }

    /**
     * Load the items each multiple choice value holds, in the order of their
     * list, into its `chosenItems` relation. A page of values otherwise asks
     * for the items of each value on its own, which is one query per value;
     * this is one query whatever the number of values.
     *
     * @param  Collection<array-key, FieldValue>  $values
     */
    public static function loadChosenItems(Collection $values): void
    {
        $itemIds = $values
            ->flatMap(fn (FieldValue $value): array => $value->value_list_item_ids ?? [])
            ->map(intval(...))
            ->unique()
            ->values();

        $items = $itemIds->isEmpty()
            ? new EloquentCollection
            : ValueListItem::query()
                ->whereIn('id', $itemIds)
                ->orderBy('position')
                ->get();

        foreach ($values as $value) {
            $held = array_map(intval(...), $value->value_list_item_ids ?? []);

            $value->setRelation('chosenItems', $items->whereIn('id', $held)->values());
        }
    }

    /**
     * Whether the value holds a date at all, whatever its calendar: a value in
     * another calendar without a year has no Gregorian equivalent to store, so
     * `value_date` alone cannot answer.
     */
    public function holdsADate(): bool
    {
        if ($this->calendar_system === CalendarSystemEnum::Gregorian) {
            return $this->value_date !== null;
        }

        return $this->calendar_year !== null || ($this->calendar_month !== null && $this->calendar_day !== null);
    }

    /**
     * The date as it is written in its own calendar. A Gregorian value is read
     * from `value_date`, with the year and the month left out when unknown.
     */
    public function calendarDate(): ?CalendarDate
    {
        if (! $this->holdsADate()) {
            return null;
        }

        if ($this->calendar_system !== CalendarSystemEnum::Gregorian) {
            return new CalendarDate(
                calendar: $this->calendar_system,
                year: $this->calendar_year,
                month: $this->calendar_month,
                day: $this->calendar_day,
                isLeapMonth: $this->calendar_is_leap_month,
            );
        }

        return new CalendarDate(
            calendar: CalendarSystemEnum::Gregorian,
            year: $this->year_is_unknown ? null : $this->value_date->year,
            month: $this->month_is_unknown ? null : $this->value_date->month,
            day: $this->month_is_unknown ? null : $this->value_date->day,
        );
    }

    /**
     * Get whatever was written, read out of the one column the type of the
     * field points at. A relation reads out of whichever of the two targets it
     * points at, since its type alone does not say.
     *
     * @return Attribute<mixed, never>
     */
    protected function value(): Attribute
    {
        return Attribute::make(
            get: function (): mixed {
                if ($this->field->type->isRelation()) {
                    return $this->related_contact_id ?? $this->related_entity_id;
                }

                $column = $this->field->type->valueColumn();

                return $column === null ? null : $this->$column;
            },
        );
    }
}
