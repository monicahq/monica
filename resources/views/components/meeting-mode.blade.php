{{-- The question "We met in person", with its three answers, which a form asks only when somebody else was there. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $typeId  The Alpine expression naming the chosen type.
  @var array<string, string> $labels
  @var string|null $error
--}}
@props([
  'typeId',
  'labels',
  'error' => null,
])

@php
  $choice = 'flex h-7.5 cursor-pointer items-center rounded-md border border-hairline px-3 text-[13px] font-medium text-body hover:bg-hover has-checked:border-ink has-checked:bg-card has-checked:text-ink has-focus-visible:ring-[3px] has-focus-visible:ring-focus-ring/45';
@endphp

<div x-show="meetingEligible() || meetingNote !== ''" x-cloak {{ $attributes }}>
  <input type="hidden" name="is_in_person" x-bind:value="meetingMode" x-bind:disabled="! meetingEligible() || ! meetingTouched" />

  <fieldset class="flex flex-col gap-2" aria-describedby="meeting-mode-note" x-show="meetingEligible()">
    <legend class="flex items-center gap-1.5 text-[13px] font-medium text-ink">
      {{ __('We met in person') }}

      <x-help
        :label="__('Help about “We met in person”')"
        :title="__('What does “We met in person” change?')"
        guide="customise.life-event-types#in-person"
      >{{ __('Last seen on a contact page shows the latest life event you answered Yes to. Unspecified is not the same as No: it means you did not say.') }}</x-help>
    </legend>

    <div class="flex flex-wrap gap-2">
      @foreach ($labels as $value => $label)
        <label class="{{ $choice }}">
          <input
            type="radio"
            name="meeting-mode-choice"
            form="meeting-mode-choice"
            value="{{ $value }}"
            class="sr-only"
            x-model="meetingMode"
            x-on:click="meetingTouched = true"
          />
          {{ $label }}
        </label>
      @endforeach
    </div>

    <button
      type="button"
      class="focus-ring w-fit text-start text-[13px] text-link underline"
      x-show="showsMeetingSuggestion({{ $typeId }})"
      x-on:click="chooseMeetingMode(suggestedMeetingMode({{ $typeId }}))"
    >
      <span x-text="meetingCopy.suggest.replace(':answer', meetingCopy.labels[suggestedMeetingMode({{ $typeId }})])"></span>
    </button>

    <x-error id="meeting-mode-error" :messages="$error" />
  </fieldset>

  <p class="text-xs text-muted" x-show="meetingNote !== ''" x-text="meetingNote" aria-hidden="true"></p>
</div>

<p id="meeting-mode-note" class="sr-only" role="status" aria-live="polite" x-text="meetingNote"></p>
