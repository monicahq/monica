{{-- A control that is a glyph and nothing else, with the words it stands for. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $label
  @var string $icon
  @var string|null $href
  @var string $type
  @var string $align
--}}
@props([
  'label',
  'icon',
  'href' => null,
  'type' => 'button',
  'align' => 'center',
])

@php
  $classes = [
    'relative flex size-7.5 flex-none cursor-pointer items-center justify-center rounded-md border border-hairline bg-canvas text-muted no-underline',
    'transition-colors duration-(--duration-fast) ease-out hover:border-hairline-strong hover:text-ink',
    'focus-ring',
  ];

  $hover = [
    'x-data' => '{ shown: false }',
    'x-ref' => 'trigger',
    '@mouseenter' => 'shown = true',
    '@mouseleave' => 'shown = false',
    '@focus' => 'shown = true',
    '@blur' => 'shown = false',
    '@keydown.escape' => 'shown = false',
    'aria-label' => $label,
  ];
@endphp

@isset($href)
  <a href="{{ $href }}" @if (! $attributes->has('data-turbo') && $attributes->whereStartsWith('x-target')->isEmpty()) data-turbo="true" @endif {{ $attributes->merge($hover)->class($classes) }}>
@else
  <button type="{{ $type }}" {{ $attributes->merge($hover)->class($classes) }}>
@endisset

  <x-icon :name="$icon" :size="15" :stroke-width="1.6" />

  {{-- Anchored to the viewport, so a panel that clips its edges cannot swallow the bubble. --}}
  <span
    x-show="shown"
    x-cloak
    x-transition.opacity
    x-anchor.fixed.{{ $align === 'right' ? 'top-end' : 'top' }}.offset.6="$refs.trigger"
    aria-hidden="true"
    class="pointer-events-none z-70 w-max max-w-3xs rounded-md bg-primary px-2.5 py-1.5 text-xs text-balance text-on-primary shadow-pop"
  >{{ $label }}</span>

@isset($href)
  </a>
@else
  </button>
@endisset
