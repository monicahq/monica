{{-- The head of a table of people: the box choosing everybody on the page, and the columns that sort. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var list<array{label: string, url: string|null, ariaSort: string|null}> $headings
--}}
@props([
  'headings',
])
<thead>
  <tr class="border-b border-hairline">
    <th scope="col" class="w-11 py-3 ps-4">
      <x-selection-checkbox
        :label="__('Select everybody on this page')"
        data-select-all
        ::checked="allChecked"
        x-effect="$el.indeterminate = someChecked"
        @change="toggleAll()"
      />
    </th>

    @foreach ($headings as $heading)
      <th scope="col" @if ($heading['ariaSort'] !== null) aria-sort="{{ $heading['ariaSort'] }}" @endif class="px-4 py-3 text-xs font-medium whitespace-nowrap first:ps-4">
        @if ($heading['url'] !== null)
          <a
            href="{{ $heading['url'] }}"
            x-target.push="contacts"
            @class([
              '-mx-1.5 inline-flex items-center gap-1 rounded-xs px-1.5 py-0.5 no-underline focus-ring-inset',
              'text-ink' => $heading['ariaSort'] !== null,
              'text-muted hover:text-ink' => $heading['ariaSort'] === null,
            ])
          >
            {{ $heading['label'] }}

            @if ($heading['ariaSort'] !== null)
              <x-icon :name="$heading['ariaSort'] === 'ascending' ? 'chevron-down' : 'chevron-up'" :size="14" :stroke-width="1.4" />
            @endif
          </a>
        @else
          <span class="text-muted">{{ $heading['label'] }}</span>
        @endif
      </th>
    @endforeach
  </tr>
</thead>
