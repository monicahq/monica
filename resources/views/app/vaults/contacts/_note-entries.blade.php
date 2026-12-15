{{-- The notes of one field, each folded after two paragraphs. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var array<int, array{id: int, shownHtml: string, hiddenHtml: string, addedLine: string}> $entries --}}
@php
  $prose = 'max-w-[68ch] break-words text-pretty text-[14.5px]/[1.7] text-ink [&>*+*]:mt-3 [&_strong]:font-semibold [&_code]:rounded-xs [&_code]:border [&_code]:border-hairline [&_code]:bg-card [&_code]:px-1.25 [&_code]:py-px [&_code]:font-mono [&_code]:text-xs [&_a]:underline [&_a]:decoration-hairline-strong [&_a]:underline-offset-3 [&_a:hover]:decoration-ink [&_ul]:list-disc [&_ul]:ps-5 [&_ol]:list-decimal [&_ol]:ps-5 [&_li+li]:mt-1 [&_blockquote]:border-s-2 [&_blockquote]:border-hairline-strong [&_blockquote]:ps-4 [&_pre]:overflow-x-auto [&_pre]:rounded-lg [&_pre]:border [&_pre]:border-hairline [&_pre]:bg-sunken [&_pre]:px-4 [&_pre]:py-3 [&_pre_code]:border-0 [&_pre_code]:bg-transparent [&_pre_code]:p-0 [&_:is(h1,h2,h3,h4,h5,h6)]:font-semibold [&_:is(h1,h2,h3,h4,h5,h6)]:text-ink [&_table]:block [&_table]:overflow-x-auto [&_th]:border [&_th]:border-hairline [&_th]:px-2 [&_th]:py-1 [&_th]:text-start [&_th]:font-semibold [&_td]:border [&_td]:border-hairline [&_td]:px-2 [&_td]:py-1 [&_hr]:border-hairline';
@endphp

@foreach ($entries as $entry)
  <div
    class="flex flex-col gap-3 border-t border-hairline-soft pt-5 first:border-t-0 first:pt-0 [&:not(:last-child)]:pb-5"
    @if ($entry['hiddenHtml'] !== '') x-data="{ expanded: false }" @endif
  >
    <div class="{{ $prose }}">{!! $entry['shownHtml'] !!}</div>

    @if ($entry['hiddenHtml'] !== '')
      <div id="note-{{ $entry['id'] }}-rest" x-show="expanded" class="{{ $prose }}">{!! $entry['hiddenHtml'] !!}</div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-2 max-xs:flex-col-reverse max-xs:items-stretch max-xs:gap-3">
      <span class="text-xs text-muted">{{ $entry['addedLine'] }}</span>

      @if ($entry['hiddenHtml'] !== '')
        <button
          type="button"
          x-cloak
          @click="expanded = ! expanded"
          :aria-expanded="expanded.toString()"
          aria-controls="note-{{ $entry['id'] }}-rest"
          x-text="expanded ? @js(__('Show less')) : @js(__('Read more'))"
          class="focus-ring cursor-pointer rounded-sm text-sm font-medium text-ink underline decoration-hairline-strong underline-offset-2 hover:decoration-ink max-xs:min-h-11 max-xs:rounded-md max-xs:border max-xs:border-hairline-strong max-xs:bg-canvas max-xs:no-underline max-xs:shadow-control"
        >{{ __('Read more') }}</button>
      @endif
    </div>
  </div>
@endforeach
