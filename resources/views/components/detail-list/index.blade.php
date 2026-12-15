{{-- A run of labelled values, one to a line. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $labelWidth
  @var string $labelStyle
  @var string $layout
--}}
@props([
  'labelWidth' => '140px',
  'labelStyle' => 'plain',
  'layout' => 'columns',
])

<dl {{ $attributes->class(['grid gap-0']) }} style="--detail-label-width: {{ $labelWidth }}">{{ $slot }}</dl>
