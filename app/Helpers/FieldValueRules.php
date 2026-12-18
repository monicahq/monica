<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\CalendarSystemEnum;
use App\Enums\FieldTypeEnum;
use App\Enums\RelationTargetEnum;
use App\Enums\ValueListEnum;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Models\Vault;
use App\Rules\RecurringDateValue;
use App\Rules\UploadsAreUnavailable;
use Closure;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class FieldValueRules
{
    /**
     * The rules for the values of the given fields. A relation may only name a
     * record of the vault the values are written in, so the vault is given for
     * the fields that point at one.
     *
     * @param  Collection<int, Field>  $fields
     * @return array<string, array<int, mixed>>
     */
    public static function for(Collection $fields, ?Vault $vault = null): array
    {
        $topLevelIds = $fields
            ->filter(fn (Field $field): bool => $field->parent_field_id === null && $field->type->hasAnInput())
            ->pluck('id')
            ->implode(',');

        $rules = [
            'fields' => ['nullable', "array:{$topLevelIds}"],
            'calendars' => ['nullable', 'array'],
        ];

        $offered = self::itemsOnOffer($fields);

        foreach ($fields as $field) {
            if (! $field->type->hasAnInput()) {
                continue;
            }

            if ($field->type->isRepeater()) {
                $rules = array_merge($rules, self::forRepetitionsOf($field, $offered, $vault));

                continue;
            }

            $rules["fields.{$field->id}"] = self::forOne($field, $offered, vault: $vault);

            if ($field->type === FieldTypeEnum::RecurringDate) {
                $rules["calendars.{$field->id}"] = ['nullable', Rule::enum(CalendarSystemEnum::class)];
            }

            if ($field->type === FieldTypeEnum::Multiselect) {
                $rules["fields.{$field->id}.*"] = self::choiceRule($field, $offered);
                $rules["new_choices.{$field->id}"] = ['array'];
                $rules["new_choices.{$field->id}.*"] = ['nullable', 'string', 'max:255'];
            }

            if ($field->type === FieldTypeEnum::Address) {
                $rules = array_merge($rules, self::forAddressParts($field, "fields.{$field->id}"));
            }

            if (self::offersALabel($field)) {
                $rules["labels.{$field->id}"] = ['nullable', self::choiceRule($field, $offered)];
                $rules["label_wordings.{$field->id}"] = ['nullable', 'string', 'max:255'];
            }
        }

        return $rules;
    }

    /**
     * @param  array<int, list<string>>  $offered
     * @return array<string, array<int, mixed>>
     */
    private static function forRepetitionsOf(Field $field, array $offered, ?Vault $vault): array
    {
        $childIds = $field->children
            ->filter(fn (Field $child): bool => $child->type->hasAnInput() && ! $child->type->isRepeater())
            ->pluck('id')
            ->implode(',');

        $rules = [
            "fields.{$field->id}" => array_filter([
                $field->is_required ? 'required' : 'nullable',
                'array',
                $field->repeat_max === null ? null : "max:{$field->repeat_max}",
            ]),
            "fields.{$field->id}.*" => ['array:id,values,labels,label_wordings,unknown_year,calendars'],
            "fields.{$field->id}.*.id" => ['nullable', 'integer'],
            "fields.{$field->id}.*.values" => ['nullable', "array:{$childIds}"],
            "fields.{$field->id}.*.labels" => ['nullable', 'array'],
            "fields.{$field->id}.*.label_wordings" => ['nullable', 'array'],
            "fields.{$field->id}.*.calendars" => ['nullable', 'array'],
        ];

        foreach ($field->children as $child) {
            if (! $child->type->hasAnInput() || $child->type->isRepeater()) {
                continue;
            }

            $rules["fields.{$field->id}.*.values.{$child->id}"] = self::forOne($child, $offered, required: false, vault: $vault);

            if ($child->type === FieldTypeEnum::RecurringDate) {
                $rules["fields.{$field->id}.*.calendars.{$child->id}"] = ['nullable', Rule::enum(CalendarSystemEnum::class)];
            }

            if ($child->type === FieldTypeEnum::Multiselect) {
                $rules["fields.{$field->id}.*.values.{$child->id}.*"] = self::choiceRule($child, $offered);
            }

            if ($child->type === FieldTypeEnum::Address) {
                $rules = array_merge($rules, self::forAddressParts($child, "fields.{$field->id}.*.values.{$child->id}"));
            }

            if (self::offersALabel($child)) {
                $rules["fields.{$field->id}.*.labels.{$child->id}"] = ['nullable', self::choiceRule($child, $offered)];
                $rules["fields.{$field->id}.*.label_wordings.{$child->id}"] = ['nullable', 'string', 'max:255'];
            }
        }

        return $rules;
    }

    /**
     * @param  array<int, list<string>>  $offered
     * @return array<int, mixed>
     */
    private static function forOne(Field $field, array $offered, ?bool $required = null, ?Vault $vault = null): array
    {
        $required ??= $field->is_required;

        if ($field->type->holdsAFile() && ! FlagState::isOn('file-upload', $vault?->account)) {
            return ['nullable', new UploadsAreUnavailable(required: $required)];
        }

        $rules = [$required ? 'required' : 'nullable'];

        return array_merge($rules, match ($field->type) {
            FieldTypeEnum::Text, FieldTypeEnum::Phone => ['string', 'max:1024'],
            FieldTypeEnum::Textarea => ['string', 'max:65535'],
            FieldTypeEnum::Url => ['string', 'url', 'max:1024'],
            FieldTypeEnum::Email => ['string', 'email', 'max:1024'],
            FieldTypeEnum::Number => self::forNumber($field),
            FieldTypeEnum::Duration => ['integer', 'min:1', 'max:'.Duration::LONGEST_IN_MINUTES],
            FieldTypeEnum::Boolean => ['boolean'],
            FieldTypeEnum::Date => ['date'],
            FieldTypeEnum::RecurringDate => [new RecurringDateValue],
            FieldTypeEnum::Select, FieldTypeEnum::Radio => [self::choiceRule($field, $offered)],
            FieldTypeEnum::Multiselect, FieldTypeEnum::Address => ['array'],
            FieldTypeEnum::File, FieldTypeEnum::Image, FieldTypeEnum::Avatar => self::fileRules($field),
            FieldTypeEnum::Relation => self::relationRules($field, $vault),
            default => [],
        });
    }

    /**
     * The rules of a number, bounded by what the field itself asks for where it
     * does, and by what the column holds where it does not.
     *
     * @return array<int, string>
     */
    public static function forNumber(Field $field): array
    {
        $minimum = -FieldValue::LARGEST_NUMBER;
        $maximum = FieldValue::LARGEST_NUMBER;
        $configuredMinimum = self::numberOption($field, 'min');
        $configuredMaximum = self::numberOption($field, 'max');

        if (! FieldSettingsCatalogue::numberRangeIsInverted($field->options)) {
            if ($configuredMinimum !== null && (float) $configuredMinimum > $minimum) {
                $minimum = $configuredMinimum;
            }

            if ($configuredMaximum !== null && (float) $configuredMaximum < $maximum) {
                $maximum = $configuredMaximum;
            }
        }

        return [
            'numeric',
            'min:'.$minimum,
            'max:'.$maximum,
        ];
    }

    public static function numberOption(Field $field, string $key): ?string
    {
        $value = $field->options[$key] ?? null;

        if ((is_int($value) || is_float($value) || is_string($value)) && is_numeric($value)) {
            return (string) $value;
        }

        return null;
    }

    /**
     * A relation is written as the uuid of the record it names, which has to be
     * in the vault and, for a kind of record, of the kind the field asks for.
     *
     * @return array<int, mixed>
     */
    private static function relationRules(Field $field, ?Vault $vault): array
    {
        if ($vault === null) {
            return ['string'];
        }

        if ($field->relation_target === RelationTargetEnum::Contact) {
            return ['bail', 'string', 'uuid', Rule::exists('contacts', 'uuid')->where('vault_id', $vault->id)->whereNull('deleted_at')];
        }

        $exists = Rule::exists('entities', 'uuid')->where('vault_id', $vault->id)->whereNull('deleted_at');

        return ['bail', 'string', 'uuid', $field->relation_entity_type_id === null ? $exists : $exists->where('entity_type_id', $field->relation_entity_type_id)];
    }

    /** @return array<string, array<int, mixed>> */
    private static function forAddressParts(Field $field, string $prefix): array
    {
        $rules = [];

        foreach (FieldValue::ADDRESS_PARTS as $part) {
            $rules["{$prefix}.{$part}"] = ['nullable', 'string', 'max:255'];
        }

        $countries = ValueList::query()
            ->where('account_id', $field->account_id)
            ->where('key', ValueListEnum::Countries->value)
            ->first();

        $rules["{$prefix}.country_name"] = ['nullable', 'string', 'max:255'];

        $rules["{$prefix}.country"] = [
            'nullable',
            function (string $attribute, mixed $value, Closure $fail) use ($countries): void {
                if ($value === 'keep') {
                    return;
                }

                if (is_string($value) && in_array(mb_strtoupper($value), CountryCodes::known(), true)) {
                    return;
                }

                $offered = $countries instanceof ValueList
                    && filter_var($value, FILTER_VALIDATE_INT) !== false
                    && ValueListItem::query()
                        ->whereKey($value)
                        ->where('value_list_id', $countries->id)
                        ->where('is_active', true)
                        ->exists();

                if (! $offered) {
                    $fail('validation.exists')->translate();
                }
            },
        ];

        return $rules;
    }

    /** @return array<int, mixed> */
    private static function fileRules(Field $field): array
    {
        $rules = ['file', 'max:'.(int) config('monica.max_file_size_in_kilobytes')];

        if ($field->type === FieldTypeEnum::Image || $field->type === FieldTypeEnum::Avatar) {
            $rules[] = 'image';
        }

        $accepted = $field->acceptedMimeTypes();

        if ($accepted !== []) {
            $rules[] = 'mimetypes:'.implode(',', $accepted);
        }

        return $rules;
    }

    private static function offersALabel(Field $field): bool
    {
        return $field->type->usesALabelList() && $field->value_list_id !== null;
    }

    /**
     * @param  Collection<int, Field>  $fields
     * @return array<int, list<string>>
     */
    private static function itemsOnOffer(Collection $fields): array
    {
        $valueListIds = $fields
            ->flatMap(fn (Field $field): array => $field->type->isRepeater() ? [$field, ...$field->children] : [$field])
            ->pluck('value_list_id')
            ->filter()
            ->unique()
            ->values();

        if ($valueListIds->isEmpty()) {
            return [];
        }

        return ValueListItem::query()
            ->withTrashed()
            ->whereIn('value_list_id', $valueListIds)
            ->where('is_active', true)
            ->get(['id', 'value_list_id'])
            ->groupBy('value_list_id')
            ->map(fn (Collection $items): array => $items->map(fn (ValueListItem $item): string => (string) $item->id)->values()->all())
            ->all();
    }

    /** @param  array<int, list<string>>  $offered */
    private static function choiceRule(Field $field, array $offered): Closure
    {
        $ids = $offered[$field->value_list_id] ?? [];

        return function (string $attribute, mixed $value, Closure $fail) use ($ids): void {
            if (! is_scalar($value) || ! in_array((string) $value, $ids, true)) {
                $fail('validation.exists')->translate();
            }
        };
    }
}
