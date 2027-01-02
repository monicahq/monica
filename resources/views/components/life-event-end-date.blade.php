{{-- The optional end date of a life event: the button adding it, then the day, how many days that makes, and Remove. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $id
  @var string $value  The day the form opens on, empty for a single day.
  @var string|array<int, string>|null $error
--}}
@props([
  'id',
  'value' => '',
  'error' => null,
])

<div data-end-date {{ $attributes }}>
  <input type="hidden" name="ended_on" value="{{ $value }}" x-bind:value="hasEndDate ? endDate : ''" />

  <x-button.ghost type="button" size="small" data-add-end-date x-show="offersEndDate && ! hasEndDate" x-cloak x-on:click="addEndDate($el)">
    <x-icon name="plus" :size="14" />
    {{ __('Add an end date') }}
  </x-button.ghost>

  <div x-show="hasEndDate" x-cloak @if ($error) x-init="$nextTick(() => focusEndDate($el))" @endif class="flex flex-col gap-1.5">
    <div class="flex flex-wrap items-baseline gap-x-2">
      <x-label :for="$id" :value="__('End date')" />

      <output for="{{ $id }}" aria-live="polite" class="text-[13px] text-muted" x-text="dayCountLabel()"></output>
    </div>

    <div class="flex flex-wrap items-center gap-2">
      <div class="w-60 max-w-full">
        <x-input type="date" :id="$id" name="" x-model="endDate" x-effect="clearRemovedEndDate($el)" :aria-invalid="$error ? 'true' : null" :aria-describedby="$error ? $id.'-error' : null" />
      </div>

      <x-help
        :label="__('Help about the end date')"
        :title="__('Events that span several days')"
        guide="life-events.record#record-something-that-lasted-several-days"
      >
        <p>{{ __('Use an end date for events that last more than a day, such as a vacation, a family visit or a business trip.') }}</p>
        <p class="mt-2">{{ __('If you took part, Monica updates your last interaction with the people involved as the event progresses.') }}</p>
      </x-help>

      <x-button.ghost type="button" size="small" x-on:click="removeEndDate($el)" aria-label="{{ __('Remove the end date') }}">{{ __('Remove') }}</x-button.ghost>
    </div>

    <x-error :id="$id.'-error'" :messages="$error" />
  </div>
</div>
