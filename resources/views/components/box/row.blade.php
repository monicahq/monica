{{-- One row of a list drawn inside a <x-box>. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var string $padding --}}
@props([
  'padding' => 'px-3 py-3',
])

<div {{ $attributes->class(['border-b border-hairline-soft transition-colors duration-150 first:rounded-t-lg last:rounded-b-lg last:border-b-0 hover:bg-hover', $padding]) }}>
  {{ $slot }}
</div>
