{{-- The full screen view of a set of images, opened from the triggers in its slot by show(index). --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var list<array{url: string, description: string, width: int, height: int, srcset?: string|null}> $images
  @var string $id  the prefix of every id the dialog writes
  @var string $title  what the dialog is named after, read before the position
  @var list<string> $positions  where each image sits, shown and announced as it changes
  @var string $previousLabel
  @var string $nextLabel
  @var bool $captioned  whether each description is also printed under its image
  @var \Illuminate\View\ComponentSlot $slot  the triggers, each calling show(index)
--}}
@props([
  'images',
  'id',
  'title',
  'positions',
  'previousLabel',
  'nextLabel',
  'captioned' => true,
])

@php
  $count = count($images);
@endphp

<div
  x-data="{
    open: false,
    index: 0,
    seen: [],
    count: {{ $count }},
    positions: @js($positions),
    descriptions: @js(array_column($images, 'description')),
    announcement: '',
    show(index) { this.index = index; this.see(index); this.announcement = ''; this.open = true },
    move(step) {
      this.index = (this.index + step + this.count) % this.count;
      this.see(this.index);
      this.announcement = `${this.positions[this.index]}. ${this.descriptions[this.index]}`;
    },
    see(index) { if (! this.seen.includes(index)) this.seen.push(index) },
  }"
  {{ $attributes }}
>
  {{ $slot }}

  <template x-teleport="body">
    <div
      x-cloak
      x-show="open"
      x-trap.noscroll.inert="open"
      x-transition:enter="transition-opacity duration-(--duration-standard)"
      x-transition:enter-start="opacity-0"
      x-transition:leave="transition-opacity duration-(--duration-standard)"
      x-transition:leave-end="opacity-0"
      @click="if (! $event.target.closest('button, img')) open = false"
      @keydown.escape.window="open = false"
      @keydown.left.window="open && move(document.documentElement.dir === 'rtl' ? 1 : -1)"
      @keydown.right.window="open && move(document.documentElement.dir === 'rtl' ? -1 : 1)"
      role="dialog"
      aria-modal="true"
      aria-labelledby="{{ $id }}-title {{ $id }}-position"
      class="fixed inset-0 z-70 grid grid-rows-[auto_minmax(0,1fr)_auto] bg-scrim-strong print:hidden"
    >
      <div class="flex items-center justify-between gap-4 px-4 py-3">
        <p class="text-sm font-medium text-on-scrim">
          <span id="{{ $id }}-title" class="sr-only">{{ $title }}</span>
          <span id="{{ $id }}-position" x-text="positions[index]">{{ $positions[0] ?? '' }}</span>
        </p>

        <x-button variant="inverted" size="small" type="button" @click="open = false">
          <x-slot:icon><x-icon name="close" :size="16" /></x-slot:icon>
          {{ __('Close') }}
        </x-button>
      </div>

      <div class="relative flex min-h-0 items-center justify-center px-4 sm:px-18">
        @foreach ($images as $index => $image)
          <img
            x-show="index === {{ $index }}"
            x-bind:src="seen.includes({{ $index }}) ? @js($image['url']) : null"
            @if (($image['srcset'] ?? null) !== null) x-bind:srcset="seen.includes({{ $index }}) ? @js($image['srcset']) : null" @endif
            alt="{{ $image['description'] }}"
            width="{{ $image['width'] }}"
            height="{{ $image['height'] }}"
            decoding="async"
            class="h-auto max-h-full w-auto max-w-full rounded-lg bg-canvas object-contain shadow-pop"
          />
        @endforeach

        @if ($count > 1)
          <button type="button" @click="move(-1)" aria-label="{{ $previousLabel }}" class="focus-ring-on-scrim absolute top-1/2 start-4 flex size-9 -translate-y-1/2 cursor-pointer items-center justify-center rounded-md text-on-scrim transition-colors duration-(--duration-fast) hover:bg-on-scrim/10">
            <x-icon name="chevron-left" :size="18" />
          </button>

          <button type="button" @click="move(1)" aria-label="{{ $nextLabel }}" class="focus-ring-on-scrim absolute top-1/2 end-4 flex size-9 -translate-y-1/2 cursor-pointer items-center justify-center rounded-md text-on-scrim transition-colors duration-(--duration-fast) hover:bg-on-scrim/10">
            <x-icon name="chevron-right" :size="18" />
          </button>
        @endif
      </div>

      @if ($captioned)
        @foreach ($images as $index => $image)
          <p x-show="index === {{ $index }}" aria-hidden="true" class="cursor-default px-6 pt-4 pb-6 text-center text-base text-pretty text-on-scrim-muted">{{ $image['description'] }}</p>
        @endforeach
      @else
        <div class="pb-6"></div>
      @endif

      <p class="sr-only" aria-live="polite" x-text="announcement"></p>
    </div>
  </template>
</div>
