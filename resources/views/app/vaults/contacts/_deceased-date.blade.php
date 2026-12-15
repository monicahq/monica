{{-- The day, month and year of a death, any of which may be left empty, and what the date reads as. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\Vaults\ContactDeceasedBlock $deceased
  @var string $prefix
--}}
<fieldset
  class="flex flex-col gap-2"
  aria-describedby="{{ $prefix }}-date-help {{ $prefix }}-date-status{{ $errors->has('date') ? ' '.$prefix.'-date-error' : '' }}"
  x-bind:aria-invalid="error !== null || @js($errors->has('date'))"
>
  <legend class="text-sm font-semibold text-ink">{{ __('Date of death') }}</legend>

  <p id="{{ $prefix }}-date-help" class="text-sm text-muted">{{ __('Optional. Leave any part empty if you don’t know it.') }}</p>

  <div class="grid gap-2.5 min-[380px]:grid-cols-[5rem_minmax(0,1fr)_6rem]">
    <x-select :id="$prefix.'-day'" name="day" :label="__('Day')" x-model="day" :error="$errors->get('day')" size="small">
      <option value="">{{ __('Day') }}</option>
      @foreach (range(1, 31) as $day)
        <option value="{{ $day }}">{{ $day }}</option>
      @endforeach
    </x-select>

    <x-select :id="$prefix.'-month'" name="month" :label="__('Month')" x-model="month" :error="$errors->get('month')" size="small">
      <option value="">{{ __('Month') }}</option>
      @foreach ($deceased->months() as $month)
        <option value="{{ $month['value'] }}">{{ $month['label'] }}</option>
      @endforeach
    </x-select>

    <x-input :id="$prefix.'-year'" name="year" :label="__('Year')" inputmode="numeric" maxlength="4" x-model="year" :error="$errors->get('year')" size="small" />
  </div>

  <p id="{{ $prefix }}-date-status" role="status" class="text-sm">
    <span x-show="error !== null" x-text="error" class="text-error"></span>
    <span x-show="error === null" x-text="preview" class="text-muted"></span>
  </p>

  <x-error :id="$prefix.'-date-error'" :messages="$errors->get('date')" role="alert" />
</fieldset>
