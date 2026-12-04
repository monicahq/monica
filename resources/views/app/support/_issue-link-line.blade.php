{{-- The quiet line in a support thread saying when issues on GitHub were linked to the request. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var array{label: string, when: string} $line --}}
<li class="flex justify-center">
  <span class="inline-flex items-center gap-2 rounded-full border border-identity-1/22 bg-identity-1/9 px-3.5 py-1.5 text-xs text-ink">
    <x-icon name="link" :size="14" class="text-identity-1" />
    {{ $line['label'] }}
    <span class="text-body">· {{ $line['when'] }}</span>
  </span>
</li>
