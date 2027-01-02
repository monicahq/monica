{{-- The primary button: near black, one per region. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string|null $href
  @var string $type
  @var string $size
  @var string $variant
  @var string $tone
  @var bool $dimWhenDisabled
--}}
@props([
  'href',
  'type' => 'submit',
  'size' => 'default',
  'variant' => 'primary',
  'tone' => 'default',
  'dimWhenDisabled' => true,
])

@php
  $base = 'inline-flex cursor-pointer items-center justify-center gap-2 border '
    .'font-sans font-medium no-underline '
    .'transition duration-(--duration-fast) ease-out active:pressed-overlay working-state '
    .'disabled:pointer-events-none disabled:cursor-default disabled:shadow-none '
    .'aria-disabled:pointer-events-none aria-disabled:cursor-default aria-disabled:shadow-none aria-disabled:focus-visible:opacity-100 '
    .($dimWhenDisabled ? 'disabled:opacity-50 aria-disabled:opacity-50' : '');

  $danger = $tone === 'danger';

  $fill = match ($variant) {
    'secondary', 'bar' => 'border-hairline-strong bg-canvas shadow-control '
      .'hover:bg-hover hover:border-muted-soft focus-visible:border-focus '
      .'focus-ring '.($danger ? 'text-error' : 'text-ink'),
    'ghost' => 'border-transparent hover:bg-hover focus-ring '.($danger ? 'text-error' : 'text-body hover:text-ink'),
    'inverted' => 'border-transparent text-on-admin-bar-muted hover:bg-on-admin-bar/10 hover:text-on-admin-bar focus-ring-on-admin-bar',
    'danger' => 'border-transparent bg-error text-error-text hover:bg-error-hover focus-ring',
    default => 'border-transparent bg-action-primary text-action-primary-text hover:bg-action-primary-hover focus-ring',
  };

  $dimensions = match ($size) {
    'small' => 'h-8 rounded-md px-3 text-sm whitespace-nowrap',
    'top-bar' => 'h-8 w-8 rounded-md px-0 text-sm whitespace-nowrap topbar-labels:w-auto topbar-labels:px-3',
    'floating' => 'min-h-12 rounded-full px-5 py-2.5 text-center text-base focus-visible:ring-offset-2 focus-visible:ring-offset-canvas',
    default => 'h-9 rounded-md px-3.75 text-base whitespace-nowrap',
  };

  $classes = [$base, $fill, $dimensions];
@endphp

@isset($href)
  <a href="{{ $href }}" @if (! $attributes->has('data-turbo') && $attributes->whereStartsWith('x-target')->isEmpty()) data-turbo="true" @endif {{ $attributes->class($classes) }}>
    @isset($icon)
      <span class="shrink-0">{{ $icon }}</span>
    @endisset

    {{ $slot }}
  </a>
@else
  <button type="{{ $type }}" {{ $attributes->class($classes) }}>
    @isset($icon)
      <span class="shrink-0">{{ $icon }}</span>
    @endisset

    {{ $slot }}
  </button>
@endif
