{{-- A record lookup inside a condition. Row keys keep each result target distinct. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
<div x-data="recordPicker({{ $projection }})" class="relative min-w-40">
  <button
    type="button"
    x-cloak
    x-show="hasChosen"
    x-ref="change"
    @click="forget(); $nextTick(() => $refs.search.focus())"
    class="focus-ring flex min-h-8 w-full items-center gap-1.5 rounded-md border border-hairline-strong bg-input px-2 text-sm text-ink"
  >
    <span x-text="chosenName"></span>
    <span class="sr-only">{{ __('Choose another') }}</span>
    <x-icon name="close" :size="14" class="text-muted" />
  </button>

  <div x-show="! hasChosen" x-data="{ openChoices: false }" @click.outside="openChoices = false" @keydown.escape="openChoices = false">
    <x-input
      type="search"
      size="small"
      :placeholder="$placeholder"
      aria-label="{{ $label }}"
      x-bind:aria-controls="listId"
      x-ref="search"
      x-model="query"
      @focus="openChoices = true; open()"
      @input.debounce.400ms="openChoices = true; search()"
      @keydown.enter.prevent="openChoices = true; search()"
      autocomplete="off"
    />

    <div x-show="openChoices" x-cloak class="absolute start-0 top-full z-20 mt-1 w-64 max-w-[calc(100vw-2rem)] rounded-md bg-canvas shadow-pop">
      <div :id="listId" x-merge="update" aria-live="polite" class="dim-when-busy"></div>
    </div>
  </div>
</div>
