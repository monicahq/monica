{{-- What the mark beside it means, said in full while the pointer rests on it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $text
  @var bool $focusable
  @var string|null $id
--}}
@props([
  'text',
  'focusable' => false,
  'id' => null,
])

@php
  $describesControl = $id !== null;
  $bubbleId = $id ?? 'tooltip-'.\Illuminate\Support\Str::random(8);
@endphp

<span
  x-data="{ shown: false }"
  x-ref="trigger"
  @mouseenter="shown = true"
  @mouseleave="shown = false"
  @focusin="shown = true"
  @focusout="shown = false"
  @keydown.escape.window="shown = false"
  @unless ($focusable || $describesControl) role="img" aria-label="{{ $text }}" @endunless
  {{ $attributes->class(['relative inline-flex items-center']) }}
>
  @if ($describesControl)
    {{ $slot }}
  @elseif ($focusable)
    <button
      type="button"
      @click="shown = true"
      aria-describedby="{{ $bubbleId }}"
      class="inline-flex cursor-default items-center rounded-sm focus-ring"
    >{{ $slot }}</button>
  @else
    {{ $slot }}
  @endif

  <span
    x-show="shown"
    x-cloak
    x-transition.opacity
    x-anchor.fixed.top.offset.6="shown && $refs.trigger"
    @if ($focusable || $describesControl) id="{{ $bubbleId }}" role="tooltip" @else aria-hidden="true" @endif
    class="z-70 w-max max-w-3xs rounded-md bg-primary px-2.5 py-1.5 text-xs text-balance text-on-primary shadow-pop"
  >{{ $text }}</span>
</span>
