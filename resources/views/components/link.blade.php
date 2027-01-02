{{-- An inline link, underlined the way the rest of the running text is. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var bool $turbo --}}
@props([
  'turbo' => true,
])

@php
  $drivenByTurbo = $turbo && ! $attributes->has('data-turbo') && $attributes->whereStartsWith('x-target')->isEmpty();
@endphp

<a @if ($drivenByTurbo) data-turbo="true" @endif {{
  $attributes->class([
    'inline font-medium text-link underline underline-offset-2',
    'decoration-hairline-strong transition-colors duration-(--duration-fast)',
    'rounded-xs hover:decoration-ink active:decoration-ink active:decoration-2 focus-ring',
  ])
}}>{{ $slot }}</a>
