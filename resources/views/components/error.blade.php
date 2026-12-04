{{-- The validation messages of a field. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var string|array<int, string>|null $messages --}}
@props([
  'messages',
])

@if ($messages)
  <ul {{ $attributes->class(['space-y-1']) }}>
    @foreach ((array) $messages as $message)
      <li class="flex items-start gap-1.5 text-xs text-error">
        <x-icon name="info" :size="14" :stroke-width="1.6" class="mt-px" />
        {{ $message }}
      </li>
    @endforeach
  </ul>
@endif
