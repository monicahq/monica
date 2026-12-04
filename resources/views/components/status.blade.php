{{-- The short confirmation shown after something went right. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var string|null $message --}}
@props([
  'message' => null,
])

<div role="status" {{ $attributes->class(['rounded-lg border border-hairline bg-canvas px-4 py-3 text-sm text-ink', 'hidden' => ! $message]) }}>
  {{ $message }}
</div>
