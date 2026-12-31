<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Requests;

use App\Helpers\Duration;
use App\Helpers\FieldValueRules;
use App\Helpers\MeetingMode;
use App\Models\Contact;
use App\Models\Field;
use App\Models\LifeEvent;
use App\Models\LifeEventType;
use App\Models\StructureVersion;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Override;

class SaveLifeEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $rules = [
            'life_event_type_id' => ['required', 'integer'],
            'happened_on' => ['required', 'date'],
            'happened_at_time' => ['nullable', 'date_format:H:i'],
            'participants' => ['nullable', 'array'],
            'participants.*' => ['integer', 'distinct'],
            'title' => ['nullable', 'string', 'max:255'],
            'narrative' => ['nullable', 'string', 'max:65535'],
            'location' => ['nullable', 'string', 'max:255'],
            'duration_in_minutes' => ['nullable', 'integer', 'min:1', 'max:'.Duration::LONGEST_IN_MINUTES],
            'user_was_there' => ['nullable', 'boolean'],
            'is_in_person' => ['nullable', Rule::in(['yes', 'no', 'unspecified'])],
        ];

        if (! $this->route('lifeEvent') instanceof LifeEvent) {
            return $rules;
        }

        return [
            ...$rules,
            'kept_files' => ['nullable', 'array'],
            'kept_files.*' => ['integer'],
        ];
    }

    /** Whether the form asked the question at all, so that leaving it out keeps what is saved or takes the type's suggestion. */
    public function answersInPerson(): bool
    {
        return $this->has('is_in_person');
    }

    public function inPerson(): ?bool
    {
        return MeetingMode::answer($this->validated('is_in_person'));
    }

    public function lifeEventType(): LifeEventType
    {
        return LifeEventType::query()
            ->where('account_id', $this->user()->account_id)
            ->findOrFail($this->validated('life_event_type_id'));
    }

    /**
     * What was written in the fields of the life event type, with what is not known of each date and
     * the calendar it is written in.
     *
     * @return array{values: array<int, mixed>, yearIsUnknown: array<int, bool>, monthIsUnknown: array<int, bool>, calendars: array<int, mixed>}
     */
    public function fieldInput(?StructureVersion $version): array
    {
        $fields = $version?->inputFields() ?? new Collection;

        try {
            $validated = $this->validate(
                [
                    'year_is_unknown' => ['array'],
                    'month_is_unknown' => ['array'],
                    ...FieldValueRules::for($fields, $this->vault()),
                ],
                [],
                $fields->mapWithKeys(fn (Field $field): array => ["fields.{$field->id}" => mb_strtolower($field->label)])->all(),
            );
        } catch (ValidationException $e) {
            throw $e->redirectTo($this->getRedirectUrl());
        }

        return [
            'values' => $validated['fields'] ?? [],
            'yearIsUnknown' => $validated['year_is_unknown'] ?? [],
            'monthIsUnknown' => $validated['month_is_unknown'] ?? [],
            'calendars' => $validated['calendars'] ?? [],
        ];
    }

    /** @return Collection<int, Contact> */
    public function participants(Contact $contact): Collection
    {
        $ids = array_values(array_diff($this->validated('participants') ?? [], [$contact->id]));

        return Contact::query()
            ->where('vault_id', $this->vault()->id)
            ->findOrFail($ids)
            ->sortBy(fn (Contact $participant): int|false => array_search($participant->id, $ids, true))
            ->values();
    }

    #[Override]
    protected function getRedirectUrl(): string
    {
        $lifeEvent = $this->route('lifeEvent');

        if (! $lifeEvent instanceof LifeEvent) {
            return parent::getRedirectUrl();
        }

        return route('contacts.lifeEvents.edit', [
            'vault' => $this->route('vault'),
            'contact' => $this->route('contact'),
            'lifeEvent' => $lifeEvent,
        ]);
    }

    private function vault(): Vault
    {
        /** @var Vault */
        return $this->route('vault');
    }
}
