{{-- The picker for the language of the interface. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var array<int, array{code: string, label: string, region: string, flag: string}> $locales
  @var string $current
--}}
@props([
  'locales',
  'current',
])

@php
  $flag = 'inline-block h-3.5 w-5 shrink-0 rounded-sm bg-cover inset-ring inset-ring-hairline-strong';
  $selected = collect($locales)->firstWhere('code', $current) ?? $locales[0];
@endphp

<div
  x-data="{ open: false }"
  @focusout="if (! $el.contains($event.relatedTarget)) open = false"
  {{ $attributes->class(['relative']) }}
>
  <button
    type="button"
    x-ref="trigger"
    @click="open = ! open"
    @click.outside="open = false"
    @keydown.escape.window="open = false"
    aria-controls="language-picker-panel"
    :aria-expanded="open ? 'true' : 'false'"
    :class="open ? 'border-focus' : 'border-hairline-strong'"
    class="focus-ring flex cursor-pointer items-center gap-2 rounded-md border bg-canvas px-3 py-2 text-sm text-ink transition-colors"
  >
    <span class="sr-only">{{ __('Interface language') }}</span>
    <span class="{{ $flag }}" style="background: {{ $selected['flag'] }};" aria-hidden="true"></span>
    <span>{{ $selected['label'] }}</span>

    <svg width="11" height="11" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="text-muted" aria-hidden="true">
      <path d="M4.5 6.6 8 3.1l3.5 3.5"></path>
      <path d="M4.5 9.4 8 12.9l3.5-3.5"></path>
    </svg>
  </button>

  <div
    id="language-picker-panel"
    x-cloak
    x-show="open"
    x-transition:enter="transition ease-out duration-(--duration-standard)"
    x-transition:enter-start="opacity-0"
    x-transition:leave="transition ease-out duration-(--duration-fast)"
    x-transition:leave-end="opacity-0"
    x-anchor.fixed.top-end.offset.6="$refs.trigger"
    class="z-70 w-64 max-w-[calc(100vw-3rem)] overflow-hidden rounded-lg border border-hairline bg-canvas shadow-pop"
  >
    <div class="px-3 pt-2.5 pb-1.5 uppercase text-xs tracking-widest text-muted-soft">
      {{ __('Interface language') }}
    </div>

    <div class="max-h-72 overflow-y-auto overscroll-contain">
      <x-form method="put" :action="route('auth.locale.update')">
        @foreach ($locales as $locale)
          <button
            type="submit"
            name="locale"
            value="{{ $locale['code'] }}"
            @if ($locale['code'] === $current) aria-current="true" @endif
            class="focus-ring-inset flex w-full cursor-pointer items-center gap-2.5 px-3 py-2 text-start transition-colors hover:bg-hover {{ $locale['code'] === $current ? 'bg-card' : '' }}"
          >
            <span class="{{ $flag }}" style="background: {{ $locale['flag'] }};" aria-hidden="true"></span>
            <span class="flex-1 text-sm text-ink {{ $locale['code'] === $current ? 'font-medium' : '' }}">{{ $locale['label'] }}</span>
            <span class="text-xs text-muted-soft">{{ $locale['region'] }}</span>

            <span class="flex w-3.5 items-center justify-center text-ink {{ $locale['code'] === $current ? '' : 'opacity-0' }}">
              <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true">
                <path d="M2.2 6.3 4.7 8.8 9.8 3.4"></path>
              </svg>
            </span>
          </button>
        @endforeach
      </x-form>
    </div>

    <div class="border-t border-hairline-soft px-3 py-2 text-xs text-muted">
      {{ __('Translations are community-maintained.') }}
    </div>
  </div>
</div>
