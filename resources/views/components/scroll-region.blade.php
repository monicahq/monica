{{-- A wide block that scrolls sideways, reachable by keyboard and named by the heading it sits under. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var string $labelledby
  @var string $role
--}}
@props([
  'labelledby',
  'role' => 'region',
])

<div {{ $attributes->class(['overflow-x-auto focus-ring-inset']) }} tabindex="0" role="{{ $role }}" aria-labelledby="{{ $labelledby }}">
  {{ $slot }}
</div>
