{{-- A recurring date written in the Gregorian calendar, the slot, or in another one picked under it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $id
  @var string $name
  @var string $calendarName
  @var string $label
  @var string $dateId
  @var bool $required
  @var array<string, mixed> $state
  @var list<array{value: string, label: string}> $calendars
  @var ?string $help
  @var string|array<int, string>|null $error
--}}
@props([
  'id',
  'name',
  'calendarName',
  'label',
  'dateId',
  'required' => false,
  'state',
  'calendars',
  'help' => null,
  'error' => null,
])

@php
  $isGregorian = $state['calendar'] === 'gregorian';
  $describedBy = trim(($help ? $id.'-calendar-help' : '').' '.($error ? $id.'-calendar-error' : ''));
@endphp

<div
  class="flex flex-col gap-3"
  x-data="calendarDate(@js(['url' => route('calendarDateControl.show'), 'dateId' => $dateId, 'state' => $state, 'words' => ['failed' => __('This date could not be worked out. Check it, or try again.')]]))"
>
  <input type="hidden" name="{{ $calendarName }}" x-bind:value="calendar" value="{{ $state['calendar'] }}" />

  <fieldset
    role="presentation"
    class="flex flex-col gap-3"
    x-show="calendar === 'gregorian'"
    x-bind:disabled="calendar !== 'gregorian'"
    @if (! $isGregorian) x-cloak disabled @endif
  >
    {{ $slot }}
  </fieldset>

  <fieldset
    class="flex flex-col gap-1.5"
    x-show="calendar !== 'gregorian'"
    x-bind:disabled="calendar === 'gregorian'"
    @if ($isGregorian) x-cloak disabled @endif
  >
    <legend class="text-label text-ink">
      {{ $label }}

      @if (! $required)
        <span class="text-xs font-normal text-muted">{{ __('optional') }}</span>
      @endif
    </legend>

    <div class="flex flex-wrap gap-3">
      <div class="w-28">
        <x-input
          :id="$id.'-calendar-year'"
          :name="$name.'[year]'"
          :label="__('Year')"
          :value="$state['year']"
          size="small"
          inputmode="numeric"
          x-model="calendarYear"
          x-bind:disabled="yearUnknown"
          x-bind:required="! yearUnknown && ({{ $required ? 'true' : 'false' }} || calendarMonth !== '' || calendarDay !== '')"
          x-bind:aria-invalid="(refusal || {{ $error ? 'true' : 'false' }}) ? 'true' : null"
          x-bind:aria-describedby="(refusal ? '{{ trim($describedBy.' '.$id.'-calendar-next') }}' : '{{ $describedBy }}') || null"
          @input="typeYear()"
        />
      </div>

      <x-select :id="$id.'-calendar-month'" name="" :label="__('Month')" size="small" :aria-describedby="$describedBy !== '' ? $describedBy : null" :aria-invalid="$error ? 'true' : null" x-model="calendarMonth" @change="refresh()" x-bind:required="{{ $required ? 'true' : 'false' }} || calendarDay !== ''">
        <option value="">{{ __('Not recorded') }}</option>

        <template x-for="month in months" :key="month.value">
          <option x-bind:value="month.value" x-text="month.label" x-bind:selected="month.value === calendarMonth"></option>
        </template>
      </x-select>

      <input type="hidden" name="{{ $name }}[month]" x-bind:value="calendarMonth.replace('L', '')" value="{{ $state['month'] }}" />
      <input type="hidden" name="{{ $name }}[is_leap_month]" x-bind:value="calendarMonth.endsWith('L') ? '1' : '0'" value="{{ $state['isLeapMonth'] ? '1' : '0' }}" />

      <x-select :id="$id.'-calendar-day'" :name="$name.'[day]'" :label="__('Day')" size="small" :aria-describedby="$describedBy !== '' ? $describedBy : null" :aria-invalid="$error ? 'true' : null" x-model="calendarDay" @change="refresh()" x-bind:required="{{ $required ? 'true' : 'false' }} || calendarMonth !== ''">
        <option value="">{{ __('Not recorded') }}</option>

        @for ($day = 1; $day <= 31; $day++)
          <option value="{{ $day }}" @selected($state['day'] === $day) x-bind:disabled="{{ $day }} > daysInMonth">{{ $day }}</option>
        @endfor
      </x-select>
    </div>

    <p id="{{ $id }}-calendar-next" class="text-xs text-muted" aria-live="polite">
      <span x-show="refusal" x-text="refusal" class="text-error"></span>
      <span x-show="! refusal" x-text="next ?? ''">{{ $state['next'] }}</span>
    </p>

    @if ($help)
      <p id="{{ $id }}-calendar-help" class="text-xs text-muted">{{ $help }}</p>
    @endif

    <x-error :id="$error ? $id.'-calendar-error' : null" :messages="$error" />
  </fieldset>

  <div class="flex flex-col gap-1.5" role="group" aria-label="{{ $label }}">
    <button
      type="button"
      x-ref="calendarToggle"
      aria-controls="{{ $id }}-calendar-choice"
      aria-expanded="{{ $isGregorian ? 'false' : 'true' }}"
      x-bind:aria-expanded="picking ? 'true' : 'false'"
      @click="toggle()"
      class="w-fit cursor-pointer text-xs text-muted underline decoration-hairline-strong underline-offset-2 hover:text-ink hover:decoration-ink focus-ring"
    >{{ __('Use another calendar') }}</button>

    <div id="{{ $id }}-calendar-choice" class="flex items-end gap-2" x-show="picking" @if ($isGregorian) x-cloak @endif>
      <x-select :id="$id.'-calendar'" name="" :label="__('Calendar')" size="small" x-ref="calendarChoice" x-bind:value="calendar" @change="choose($event.target.value)">
        @foreach ($calendars as $calendar)
          <option value="{{ $calendar['value'] }}" @selected($calendar['value'] === $state['calendar'])>{{ $calendar['label'] }}</option>
        @endforeach
      </x-select>

      <x-help
        :label="__('Help about the calendar of a date')"
        :title="__('Which calendar should I choose?')"
        guide="dates.other-calendars#choose-a-calendar"
      >{{ __('Choose the calendar the date is celebrated in: Monica works out the Gregorian day it falls on each year. A Hebrew or Islamic day starts at sunset, the evening before. Families who wait for the new moon can be a day apart from the calculated Islamic calendars.') }}</x-help>
    </div>
  </div>
</div>
