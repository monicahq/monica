{{-- One line of the menu a <x-button.split> opens: a glyph, then what it does. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $href
  @var string $icon
--}}
@props([
  'href',
  'icon',
])

@php
  $drivenByTurbo = ! $attributes->has('data-turbo') && $attributes->whereStartsWith('x-target')->isEmpty();
@endphp

<a
  href="{{ $href }}"
  role="menuitem"
  @if ($drivenByTurbo) data-turbo="true" @endif
  {{ $attributes->class(['flex items-center gap-2.5 rounded-sm px-2.5 py-2.25 text-base text-ink no-underline transition-colors duration-(--duration-fast) ease-out hover:bg-hover active:pressed-overlay focus-ring-inset']) }}
>
  <x-icon :name="$icon" :size="16" :stroke-width="1.6" class="text-muted" />

  <span class="min-w-0 flex-1 truncate">{{ $slot }}</span>
</a>
