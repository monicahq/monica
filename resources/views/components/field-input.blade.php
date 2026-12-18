{{-- The control one field of a template is filled in with. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\Models\Field $field
  @var \App\Models\FieldValue|null $value
  @var string|null $formatted
  @var string|array<int, string>|null $error
  @var array<int, array{id: int, fields: array<int, array<string, mixed>>}> $rows
  @var string|null $id
  @var string|null $name
  @var string|null $labelName
  @var string|null $wordingName
  @var string|null $yearName
  @var string|null $calendarName
  @var array<string, mixed>|null $reminder
  @var string|null $reminderName
  @var \Illuminate\Support\ViewErrorBag|null $messages
  @var \App\Models\Vault|null $vault
--}}
@props([
  'field',
  'value' => null,
  'formatted' => null,
  'error' => null,
  'rows' => [],
  'id' => null,
  'name' => null,
  'labelName' => null,
  'wordingName' => null,
  'yearName' => null,
  'calendarName' => null,
  'reminder' => null,
  'reminderName' => null,
  'messages' => null,
  'vault' => null,
])

@php
  use App\Enums\CalendarSystemEnum;
  use App\Enums\FieldTypeEnum;
  use App\Enums\ValueListEnum;
  use App\Helpers\CalendarDate;
  use App\Helpers\Duration;
  use App\Helpers\FieldValueFormatter;
  use App\Helpers\FlagState;
  use App\Models\FieldValue;
  use App\ViewModels\CalendarDateControlViewModel;
  use Carbon\CarbonImmutable;

  $name ??= "fields[{$field->id}]";
  $id ??= "field-{$field->id}";
  $yearName ??= "year_is_unknown[{$field->id}]";
  $calendarName ??= "calendars[{$field->id}]";
  $reminderName ??= "reminders[{$field->id}]";
  $type = $field->type;
  $uploadsAreOn = ! $type->holdsAFile() || FlagState::isOn('file-upload', $vault?->account ?? auth()->user()?->account);

  $items = ($type->usesValueList() || $type->usesALabelList()) && $field->valueList
      ? $field->valueList->items->where('is_active', true)->sortBy('position')->values()
      : collect();

  $labelName ??= "labels[{$field->id}]";
  $wordingName ??= "label_wordings[{$field->id}]";
  $chosenLabel = $type->usesALabelList() ? $value?->value_list_item_id : null;

  $chosen = $value?->value_list_item_id;
  $chosenMany = $value?->value_list_item_ids ?? [];

  $favouriteCountries = [];
  $countryExtras = [];
  $chosenCountry = '';

  if ($type === FieldTypeEnum::Address) {
      $account = $vault?->account ?? $field->account;

      $favourites = $account->countryList?->items
          ->where('is_active', true)
          ->sortBy('position')
          ->values() ?? collect();

      $favouriteCountries = $favourites->map(fn ($item): array => ['value' => (string) $item->id, 'label' => $item->label])->all();

      $storedCountry = mb_trim((string) ($value?->value_json['country'] ?? ''));
      $storedCode = $value?->value_json['country_code'] ?? null;
      $favouriteOfTheCode = $favourites->first(fn ($item): bool => $item->readsAsItsCountry() && $item->countryCode() === $storedCode);
      $keepsItsText = $storedCode === null && $storedCountry !== '';

      $countryExtras = [['value' => '', 'label' => __('Not recorded')]];

      if ($keepsItsText) {
          $countryExtras[] = ['value' => 'keep', 'label' => $storedCountry];
      }

      $chosenCountry = match (true) {
          $favouriteOfTheCode !== null => (string) $favouriteOfTheCode->id,
          $storedCode !== null => $storedCode,
          $keepsItsText => 'keep',
          default => '',
      };
  }

  $errorKey = str_replace(['][', '[', ']'], ['.', '.', ''], $name);

  $dateShown = $value?->value_date?->format('Y-m-d');

  $yearIsUnknown = $value?->value_date !== null && $value->year_is_unknown;

  // A date without its year travels in a recent leap year, so 29 February stays valid and the stored placeholder never reaches the page.
  $leapYear = now()->year - now()->year % 4;

  if ($yearIsUnknown) {
      $dateShown = $leapYear.'-'.$value->value_date->format('m-d');
  }
@endphp

@switch(true)
  @case($type->isRepeater())
    <x-field-repetitions :field="$field" :rows="$rows" :error="$error" :vault="$vault" />
    @break

  @case($type->isRelation() && $vault !== null)
    @php
      $related = $value?->relatedContact ?? $value?->relatedEntity;
    @endphp

    <x-record-picker
      :id="$id"
      :name="$name"
      :url="route('fields.choices.index', ['vault' => $vault, 'field' => $field])"
      :label="$field->label"
      :chosen="$related?->uuid"
      :chosen-name="$related?->name"
      :error="$error"
    />
    @break

  @case($type->holdsAFile() && ! $uploadsAreOn)
    <div class="flex flex-col gap-1.5">
      <p class="text-label text-ink">{{ $field->label }}</p>

      @if ($value?->file !== null)
        <p class="text-xs text-pretty text-muted">
          {{ __('Holding :name.', ['name' => $value->file->original_name]) }}
        </p>
      @endif

      @if ($value?->file !== null || $field->is_required)
        <x-notice tone="quiet">{{ __('Uploads are unavailable on this account for now.') }}</x-notice>
      @endif

      <x-error :id="$error ? $id.'-error' : null" :messages="$error" />
    </div>
    @break

  @case($type->holdsAFile())
    <div class="flex flex-col gap-1.5">
      <x-file-input
        :id="$id"
        :name="$name"
        :label="$field->label"
        :accept="$field->acceptedMimeTypes() === [] ? null : implode(',', $field->acceptedMimeTypes())"
        :help="$field->help_text"
        :error="$error"
      />

      @if ($value?->file !== null)
        <p class="text-xs text-pretty text-muted">
          {{ __('Holding :name. Choosing another replaces it.', ['name' => $value->file->original_name]) }}
        </p>
      @endif
    </div>
    @break

  @case($type === FieldTypeEnum::Textarea)
    <x-textarea
      :id="$id"
      :name="$name"
      :label="$field->label"
      :value="$value?->value_text"
      :placeholder="$field->placeholder"
      :help="$field->help_text"
      :error="$error"
      :required="$field->is_required"
      :optional="! $field->is_required"
    />
    @break

  @case($type === FieldTypeEnum::Boolean)
    @php
      $answered = $field->is_required || $value?->value_boolean !== null;
    @endphp

    <div class="flex flex-col gap-1.5" x-data="{ answered: @js($answered) }">
      <span class="flex items-baseline gap-1.5 text-label text-ink">{{ $field->label }}</span>

      <input type="hidden" name="{{ $name }}" value="0" @disabled(! $answered) x-bind:disabled="! answered" />

      <x-option-row :id="$id" :name="$name" value="1" :checked="(bool) $value?->value_boolean" x-on:change="answered = true">
        {{ $field->help_text ?? __('Yes') }}
      </x-option-row>

      <x-error :id="$error ? $id.'-error' : null" :messages="$error" />
    </div>
    @break

  @case($type === FieldTypeEnum::Radio)
    <fieldset class="flex flex-col gap-2">
      <legend class="text-label text-ink">
        {{ $field->label }}

        @if (! $field->is_required)
          <span class="text-xs font-normal text-muted">{{ __('optional') }}</span>
        @endif
      </legend>

      @if ($field->help_text)
        <p class="text-xs text-muted">{{ $field->help_text }}</p>
      @endif

      <div class="grid gap-2 pt-0.5 sm:grid-cols-2">
        @foreach ($items as $item)
          <x-option-row
            type="radio"
            :id="$id.'-'.$item->id"
            :name="$name"
            :value="$item->id"
            :checked="$chosen === $item->id"
          >
            {{ $item->label }}
          </x-option-row>
        @endforeach

        @if (! $field->is_required)
          <x-option-row
            type="radio"
            :id="$id.'-none'"
            :name="$name"
            value=""
            :checked="$chosen === null"
          >
            {{ __('Not recorded') }}
          </x-option-row>
        @endif
      </div>

      <x-error :id="$error ? $id.'-error' : null" :messages="$error" />
    </fieldset>
    @break

  @case($type === FieldTypeEnum::Select)
    <x-select
      :id="$id"
      :name="$name"
      :label="$field->label"
      :help="$field->help_text"
      :error="$error"
      :required="$field->is_required"
      :optional="! $field->is_required"
    >
      <option value="">{{ __('Not recorded') }}</option>

      @foreach ($items as $item)
        <option value="{{ $item->id }}" @selected($chosen === $item->id)>{{ $item->label }}</option>
      @endforeach
    </x-select>
    @break

  @case($type === FieldTypeEnum::Multiselect)
    @php
      $takesNewChoices = $field->valueList !== null && (auth()->user()?->can('addItem', $field->valueList) ?? false);
      $listed = $field->valueList === null
          ? collect()
          : $field->valueList->items->filter(fn ($item) => $item->is_active || in_array($item->id, $chosenMany))->sortBy('position')->values();
      $addLabel = $field->valueList?->key === ValueListEnum::ContactCategories->value ? __('Add a category') : __('Add a value');
    @endphp

    <fieldset class="flex flex-col gap-2">
      <legend class="text-label text-ink">{{ $field->label }}</legend>

      @if ($field->help_text)
        <p class="text-xs text-muted">{{ $field->help_text }}</p>
      @endif

      <x-multi-select
        :items="$listed"
        :id="$id"
        :name="$name"
        :chosen="$chosenMany"
        :label="$field->label"
        :add-label="$takesNewChoices ? $addLabel : null"
        :new-name="'new_choices['.$field->id.'][]'"
      />

      <x-error :id="$error ? $id.'-error' : null" :messages="$error" />
    </fieldset>
    @break

  @case($type === FieldTypeEnum::RecurringDate)
    @php
      $monthChosen = $yearIsUnknown ? (int) $value->value_date->format('n') : null;
      $dayChosen = $yearIsUnknown ? (int) $value->value_date->format('j') : null;
      $calendarState = new CalendarDateControlViewModel(
          user: auth()->user(),
          date: $value?->calendarDate() ?? new CalendarDate(calendar: CalendarSystemEnum::Gregorian, year: null, month: null, day: null),
      )->toArray();
      $partsDescribedBy = mb_trim(($field->help_text ? $id.'-parts-help' : '').' '.($error ? $id.'-parts-error' : ''));
      $months = collect(range(1, 12))->mapWithKeys(fn (int $month): array => [
          $month => CarbonImmutable::create($leapYear, $month, 1)->locale(app()->getLocale())->isoFormat('MMMM'),
      ]);
    @endphp

    <div
      class="flex flex-col gap-3"
      x-data="dateWithoutYear(@js(['dateId' => $id, 'yearId' => $id.'-year-unknown', 'leapYear' => $leapYear, 'required' => $field->is_required]))"
    >
      <x-field-calendar-date
        :id="$id"
        :name="$name"
        :calendar-name="$calendarName"
        :label="$field->label"
        :date-id="$id"
        :required="$field->is_required"
        :state="$calendarState"
        :calendars="CalendarDateControlViewModel::calendars()"
        :help="$field->help_text"
        :error="$error"
      >
        <div x-show="! yearUnknown" @if ($yearIsUnknown) x-cloak @endif>
          <x-input
            type="date"
            :id="$id"
            :name="$name"
            :label="$field->label"
            :value="$dateShown"
            :help="$field->help_text"
            :error="$error"
            :required="$field->is_required && ! $yearIsUnknown"
            :optional="! $field->is_required"
          />
        </div>

        <fieldset
          x-show="yearUnknown"
          x-bind:disabled="! yearUnknown"
          class="flex flex-col gap-1.5"
          @if (! $yearIsUnknown) x-cloak @endif
          @disabled(! $yearIsUnknown)
        >
          <legend class="text-label text-ink">
            {{ $field->label }}

            @if (! $field->is_required)
              <span class="text-xs font-normal text-muted">{{ __('optional') }}</span>
            @endif
          </legend>

          <div class="flex flex-wrap gap-3">
            <x-select :id="$id.'-month'" name="" :aria-describedby="$partsDescribedBy ?: null" :aria-invalid="$error ? 'true' : null" :label="__('Month')" size="small" x-model="month" x-bind:required="{{ $field->is_required ? 'true' : 'false' }} || day !== ''">
              <option value="">{{ __('Not recorded') }}</option>

              @foreach ($months as $month => $monthName)
                <option value="{{ $month }}" @selected($monthChosen === $month)>{{ $monthName }}</option>
              @endforeach
            </x-select>

            <x-select :id="$id.'-day'" name="" :aria-describedby="$partsDescribedBy ?: null" :aria-invalid="$error ? 'true' : null" :label="__('Day')" size="small" x-model="day" x-bind:required="{{ $field->is_required ? 'true' : 'false' }} || month !== ''">
              <option value="">{{ __('Not recorded') }}</option>

              @for ($day = 1; $day <= 31; $day++)
                <option value="{{ $day }}" @selected($dayChosen === $day) x-bind:disabled="{{ $day }} > daysIn()">{{ $day }}</option>
              @endfor
            </x-select>
          </div>

          @if ($field->help_text)
            <p id="{{ $id }}-parts-help" class="text-xs text-muted">{{ $field->help_text }}</p>
          @endif

          <x-error :id="$error ? $id.'-parts-error' : null" :messages="$error" />
        </fieldset>
      </x-field-calendar-date>

      @if ($reminder !== null)
        <x-field-reminder :field="$field" :reminder="$reminder" :name="$reminderName" :id="$id.'-reminder'" :date-id="$id" :year-id="$id.'-year-unknown'" :messages="$messages">
          <x-slot:beside>
            <x-checkbox :id="$id.'-year-unknown'" :name="$yearName" :checked="(bool) $value?->year_is_unknown">{{ __('I do not know the year') }}</x-checkbox>
          </x-slot:beside>
        </x-field-reminder>
      @else
        <x-checkbox :id="$id.'-year-unknown'" :name="$yearName" :checked="(bool) $value?->year_is_unknown">{{ __('I do not know the year') }}</x-checkbox>
      @endif
    </div>
    @break

  @case($type === FieldTypeEnum::Date)
    <div class="flex flex-col gap-1.5">
      <x-input
        type="date"
        :id="$id"
        :name="$name"
        :label="$field->label"
        :value="$dateShown"
        :help="$field->help_text"
        :error="$error"
        :required="$field->is_required"
        :optional="! $field->is_required"
      />

      @if ($reminder !== null)
        <x-field-reminder :field="$field" :reminder="$reminder" :name="$reminderName" :id="$id.'-reminder'" :date-id="$id" :messages="$messages" />
      @endif
    </div>
    @break

  @case($type === FieldTypeEnum::Address)
    <fieldset class="flex w-full flex-col gap-3">
      <legend class="w-full text-label text-ink">
        {{ $field->label }}

        @if (! $field->is_required)
          <span class="text-xs font-normal text-muted">{{ __('optional') }}</span>
        @endif
      </legend>

      @if ($field->help_text)
        <p class="text-xs text-muted">{{ $field->help_text }}</p>
      @endif

      <x-combo-box
        class="sm:w-40"
        :items="$items"
        :id="$id.'-label'"
        :name="$labelName"
        :wording-name="$wordingName"
        :chosen="$chosenLabel"
        :wording="$value?->label_wording"
      />

      <div class="grid gap-3 sm:grid-cols-2">
        @foreach (FieldValueFormatter::addressPartNames() as $part => $partName)
          <div @class(['sm:col-span-2' => $part === 'street'])>
            @if ($part === 'country')
              <x-code-picker
                :id="$id.'-country'"
                :name="$name.'[country]'"
                :typed-name="$name.'[country_name]'"
                :label="$partName"
                :extras="$countryExtras"
                :favourites="$favouriteCountries"
                :value="$chosenCountry"
                :error="$messages?->get($errorKey.'.country')"
              />
            @else
              <x-input
                :type="$field->is_sensitive ? 'password' : 'text'"
                :id="$id.'-'.$part"
                :name="$name.'['.$part.']'"
                :label="$partName"
                :value="$value?->value_json[$part] ?? ''"
                :error="$messages?->get($errorKey.'.'.$part)"
                :allow-password-manager="! $field->is_sensitive"
              />
            @endif
          </div>
        @endforeach
      </div>

      <x-error :id="$error ? $id.'-error' : null" :messages="$error" />
    </fieldset>
    @break

  @case($type->usesALabelList())
    <fieldset class="flex w-full flex-col gap-1.5">
      <legend class="w-full text-label text-ink">
        {{ $field->label }}

        @if (! $field->is_required)
          <span class="text-xs font-normal text-muted">{{ __('optional') }}</span>
        @endif
      </legend>

      @if ($field->help_text)
        <p class="text-xs text-muted">{{ $field->help_text }}</p>
      @endif

      <div class="flex flex-col gap-2 sm:flex-row sm:items-start">
        <x-combo-box
          class="sm:w-40 sm:shrink-0"
          :items="$items"
          :id="$id.'-label'"
          :name="$labelName"
          :wording-name="$wordingName"
          :chosen="$chosenLabel"
          :wording="$value?->label_wording"
        />

        <div class="sm:grow">
          <x-input
            :type="match ($type) {
                FieldTypeEnum::Email => 'email',
                FieldTypeEnum::Phone => 'tel',
                default => 'text',
            }"
            :id="$id"
            :name="$name"
            :aria-label="$field->label"
            :value="$value?->value_string"
            :placeholder="$field->placeholder"
            :error="$error"
            :required="$field->is_required"
            :allow-password-manager="! $field->is_sensitive"
          />
        </div>
      </div>
    </fieldset>
    @break

  @case($type->hasAnInput() && ! $type->isRelation())
    <x-input
      :type="match ($type) {
          FieldTypeEnum::Number, FieldTypeEnum::Duration => 'number',
          FieldTypeEnum::Url => 'url',
          FieldTypeEnum::Email => 'email',
          FieldTypeEnum::Phone => 'tel',
          default => $field->is_sensitive ? 'password' : 'text',
      }"
      :id="$id"
      :name="$name"
      :label="$field->label"
      :value="match (true) {
          $type === FieldTypeEnum::Number => $value?->value_number,
          $type === FieldTypeEnum::Duration && $value?->value_number !== null => (int) $value->value_number,
          $type === FieldTypeEnum::Duration => null,
          default => $value?->value_string,
      }"
      :min="match ($type) {
          FieldTypeEnum::Duration => 1,
          FieldTypeEnum::Number => -FieldValue::LARGEST_NUMBER,
          default => null,
      }"
      :max="match ($type) {
          FieldTypeEnum::Duration => Duration::LONGEST_IN_MINUTES,
          FieldTypeEnum::Number => FieldValue::LARGEST_NUMBER,
          default => null,
      }"
      :placeholder="$field->placeholder"
      :help="$field->help_text"
      :error="$error"
      :required="$field->is_required"
      :optional="! $field->is_required"
      :allow-password-manager="! $field->is_sensitive"
    />
    @break

  @default
    <div class="flex flex-col gap-1">
      <span class="flex items-baseline gap-1.5 text-label text-ink">{{ $field->label }}</span>

      <p @class(['text-base text-pretty', $formatted ? 'text-ink' : 'text-placeholder'])>
        {{ $formatted ?? __('Not recorded') }}
      </p>

      <p class="text-xs text-muted">{{ __('This kind of field cannot be filled in here yet.') }}</p>
    </div>
@endswitch
