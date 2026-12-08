{{-- A row of tabs sitting on a rule that runs the whole width, or a column of them beside what they show. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var string $orientation --}}
@props([
  'orientation' => 'horizontal',
])

@php
  $layout = match ($orientation) {
      'vertical' => 'flex flex-col gap-px',
      default => 'flex items-end gap-0.5 overflow-x-auto [scrollbar-width:none] shadow-[inset_0_-1px_0_var(--color-hairline)]',
  };
@endphp

<div role="tablist" @if ($orientation === 'vertical') aria-orientation="vertical" @endif {{ $attributes->class([$layout]) }}>
  {{ $slot }}
</div>
