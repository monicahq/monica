{{-- The small word in capitals that names what sits under it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var string $tone --}}
@props([
  'tone' => 'soft',
])

@php
  $colour = match ($tone) {
      'muted' => 'text-muted',
      'inherit' => '',
      default => 'text-muted-soft',
  };
@endphp

<span {{ $attributes->class(['text-2xs font-medium tracking-caption uppercase', $colour]) }}>{{ $slot }}</span>
