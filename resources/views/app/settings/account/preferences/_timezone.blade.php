{{-- Where somebody is, which decides how every time on the screen reads. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Settings\Account\Preferences\TimezonePanel $timezone --}}
<x-page-section :title="__('Time zone')">
  <x-slot:help>
    <x-help
      :label="__('Help about the time zone')"
      :title="__('Does this move my reminders?')"
      guide="account.preferences#time-zone"
    >{{ __('No. Your time zone decides how dates and times are written for you. Each reminder keeps the time zone it was created with, so a birthday set for 9:00 in New York still arrives at 9:00 New York time after you move to London.') }}</x-help>
  </x-slot:help>

  <x-panel id="timezone-panel" :flush="true">
    <x-form
      method="put"
      :action="route('settings.timezone.update')"
      x-target="timezone-panel preview"
      x-data="timezonePicker({{ Js::from($timezone->projection()) }}, {{ Js::from($timezone->zones()) }})"
      x-init="filter()"
      @ajax:before.window="reset()"
      class="contents"
    >
      <div class="flex flex-wrap items-start gap-4 p-4">
        <div class="relative min-w-0 flex-1 basis-72 sm:max-w-96">
          <label class="flex h-9 items-center gap-2 rounded-md border border-hairline bg-input px-2.5 transition-colors duration-(--duration-fast) ease-out focus-within:border-hairline-strong focus-within:ring-[3px] focus-within:ring-focus-ring/45">
            <span class="sr-only">{{ __('Search a city or a country') }}</span>

            <x-icon name="search" :size="14" class="shrink-0 text-muted" />

            <input
              type="search"
              x-ref="field"
              x-model="query"
              @input="filter()"
              @keydown.arrow-down.prevent="step(null, 0)"
              @keydown.enter="if (results.length === 0) $event.preventDefault()"
              @keydown.escape.prevent="clear()"
              placeholder="{{ __('Search a city or a country') }}"
              autocomplete="off"
              class="w-full min-w-0 border-0 bg-transparent p-0 font-sans text-[16px] text-ink placeholder-placeholder focus:outline-none sm:text-sm"
            />

            <button
              type="button"
              x-cloak
              x-show="needle !== ''"
              @click="clear()"
              class="flex size-5 shrink-0 items-center justify-center rounded-sm text-muted transition-colors hover:text-ink"
            >
              <span class="sr-only">{{ __('Clear the search') }}</span>

              <x-icon name="close" :size="12" :stroke-width="1.8" />
            </button>
          </label>

          <p x-cloak x-show="needle === ''" class="mt-1.5 text-xs text-muted">{{ __('Type a city, or a country to see its cities.') }}</p>

          <div
            x-ref="results"
            x-cloak
            x-show="needle !== ''"
            class="absolute inset-x-0 top-full z-10 mt-1.5 flex max-h-72 flex-col overflow-y-auto rounded-md border border-hairline bg-canvas shadow-pop"
          >
            <div class="divide-y divide-hairline-soft">
              <template x-for="zone in results" :key="zone.timezone">
                <button
                  type="submit"
                  name="timezone"
                  :value="zone.timezone"
                  @keydown.arrow-down.prevent="step($event.target, 1)"
                  @keydown.arrow-up.prevent="step($event.target, -1)"
                  @keydown.escape.prevent="clear()"
                  class="flex w-full items-center gap-3 px-3 py-2 text-start transition-colors hover:bg-hover focus-visible:bg-hover focus-ring"
                >
                  <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm text-ink" :class="zone.timezone === current && 'font-semibold'" x-text="zone.name"></span>

                    <span class="block truncate text-xs text-muted" x-text="zone.timezone"></span>
                  </span>

                  <span class="shrink-0 font-mono text-xs text-muted-soft" x-text="zone.offset"></span>

                  <span class="w-12 shrink-0 text-end font-mono text-xs text-body" x-text="zone.clock"></span>

                  <span class="flex size-3.5 shrink-0 text-ink" aria-hidden="true">
                    <x-icon x-show="zone.timezone === current" name="check" :size="14" :stroke-width="1.8" />
                  </span>
                </button>
              </template>
            </div>

            <p x-cloak x-show="results.length === 0" class="px-3 py-2 text-sm text-muted">{{ __('No city by that name. Try the country instead.') }}</p>
          </div>
        </div>

        <div class="ms-auto flex flex-col items-end gap-0.5 text-end">
          <x-caption>{{ __('Your time zone') }}</x-caption>

          <span x-ref="current" class="font-mono text-sm text-ink">{{ $timezone->timezone() }}</span>

          <span class="text-xs text-muted">{{ __(':offset · :clock now', ['offset' => 'UTC' . $timezone->offset(), 'clock' => $timezone->clock()]) }}</span>
        </div>
      </div>

      <div
        @click="point($event)"
        role="presentation"
        class="relative aspect-[1000/394.44] w-full cursor-crosshair border-t border-b border-hairline-soft select-none"
      >
        <x-world-map />

        <input type="hidden" name="latitude" x-ref="latitude" />
        <input type="hidden" name="longitude" x-ref="longitude" />

        <span
          aria-hidden="true"
          style="left: {{ $timezone->band()['left'] }}%; width: {{ $timezone->band()['width'] }}%"
          class="pointer-events-none absolute inset-y-0 bg-map-band"
        ></span>

        <span
          aria-hidden="true"
          style="left: {{ $timezone->marker()['x'] }}%; top: {{ $timezone->marker()['y'] }}%"
          class="pointer-events-none absolute flex size-5 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-map-marker/20"
        >
          <span class="size-2.5 rounded-full border-2 border-map-water bg-map-marker"></span>
        </span>
      </div>

      <div class="flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-hairline bg-card px-4 py-3">
        <p class="min-w-0 flex-1 basis-64 text-sm text-pretty text-body">{{ $timezone->sentence() }}</p>

        @if ($timezone->isGuess())
          <p class="shrink-0 text-xs text-muted-soft">{{ __('This is the nearest city to where you clicked.') }}</p>
        @endif

        <x-error :messages="$errors->get('timezone')" />
        <x-error :messages="$errors->get('latitude')" />

        <p x-cloak x-show="deviceSilent" class="text-xs text-error">{{ __('Your browser did not say where it is. Search for your city instead.') }}</p>

        <x-button.secondary
          size="small"
          name="timezone"
          value=""
          @click.prevent="device($event)"
          class="ms-auto shrink-0"
        >
          <x-slot:icon>
            <x-icon name="place" :size="14" :stroke-width="1.6" class="text-muted" />
          </x-slot:icon>

          {{ __('Use my device') }}
        </x-button.secondary>
      </div>
    </x-form>
  </x-panel>
</x-page-section>
