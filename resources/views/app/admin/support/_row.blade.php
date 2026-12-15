{{-- One request in the administrators' list: what it is about, who asked, and when it was opened. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var array{uuid: string, url: string, reference: string, subject: string, categoryLabel: string, lastLine: string, hasDraft: bool, name: string, access: string, age: string} $row --}}
<a
  href="{{ $row['url'] }}"
  data-turbo="true"
  class="flex flex-col gap-3 border-b border-hairline-soft px-4 py-3 no-underline last:border-b-0 hover:bg-hover focus-ring-inset sm:grid sm:grid-cols-[minmax(0,1fr)_13rem_7rem] sm:items-center sm:gap-4"
>
  <span class="flex min-w-0 flex-col gap-0.5">
    <span class="flex min-w-0 flex-wrap items-center gap-2">
      <span class="min-w-0 truncate text-sm font-semibold text-ink">{{ $row['subject'] }}</span>
      <span class="shrink-0 font-mono text-xs text-muted">{{ $row['reference'] }}</span>
      <x-badge tone="neutral" class="shrink-0">{{ $row['categoryLabel'] }}</x-badge>
      @if ($row['hasDraft'])
        <x-badge tone="warning" class="shrink-0">{{ __('Draft reply') }}</x-badge>
      @endif
    </span>
    <span class="truncate text-sm text-muted">{{ $row['lastLine'] }}</span>
  </span>

  <span class="flex min-w-0 items-center gap-2.5">
    <x-avatar-initials :name="$row['name']" :size="28" />
    <span class="flex min-w-0 flex-col">
      <span class="truncate text-sm font-medium text-ink">{{ $row['name'] }}</span>
      <span class="truncate text-xs text-muted">{{ $row['access'] }}</span>
    </span>
  </span>

  <span class="text-sm text-body sm:text-end">{{ $row['age'] }}</span>
</a>
