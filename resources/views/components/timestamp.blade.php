{{-- A moment, machine readable in the markup and spelled out in full on hover. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \Carbon\CarbonInterface $at --}}
@props([
  'at',
])

<time datetime="{{ $at->toIso8601String() }}" title="{{ $at->copy()->setTimezone(auth()->user()->timezone ?? config('app.timezone'))->toDayDateTimeString() }}" {{ $attributes }}>{{ $slot }}</time>
