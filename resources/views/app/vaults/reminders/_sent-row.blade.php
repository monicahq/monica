{{-- One reminder this vault has already sent. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\ReminderRow $row --}}
<div class="flex w-full flex-wrap items-start gap-x-4 gap-y-2.5 border-b border-hairline px-4 py-3.5 last:border-b-0">
  <div class="flex min-w-0 flex-1 items-center gap-2.25">
    @if ($row->recordName() !== null)
      @if ($row->isAboutATask())
        <span class="flex size-6.5 shrink-0 items-center justify-center text-muted"><x-icon name="tasks" :size="18" /></span>
      @else
        <x-contact-avatar :name="$row->recordName()" :url="$row->avatarUrl()" :size="26" />
      @endif

      <div class="flex min-w-0 flex-col">
        @if ($row->recordUrl() === null)
          <span class="truncate text-base font-semibold text-ink">{{ $row->recordName() }}</span>
        @else
          <a
            href="{{ $row->recordUrl() }}"
            data-turbo="true"
            class="truncate text-base font-semibold text-ink no-underline transition-colors duration-(--duration-fast) ease-out hover:text-link"
          >{{ $row->recordName() }}</a>
        @endif

        <span class="flex min-w-0 items-center gap-1.5">
          <x-icon :name="$row->icon()" :size="13" :stroke-width="1.5" class="shrink-0 text-muted" />

          <span class="min-w-0 truncate text-xs text-body">{{ $row->text() }}</span>
        </span>
      </div>
    @else
      <div class="flex min-w-0 flex-col">
        <span class="text-base font-semibold text-muted">{{ __('A deleted contact') }}</span>

        <span class="flex min-w-0 items-center gap-1.5">
          <x-icon :name="$row->icon()" :size="13" :stroke-width="1.5" class="shrink-0 text-muted" />

          <span class="min-w-0 truncate text-xs text-body">{{ $row->text() }}</span>
        </span>
      </div>
    @endif
  </div>

  <div class="flex flex-none flex-wrap items-center gap-1.5">
    @foreach ($row->channels() as $channel)
      <x-badge tone="info">{{ $channel }}</x-badge>
    @endforeach
  </div>

  <x-badge :tone="$row->tone()" class="flex-none">{{ $row->outcome() }}</x-badge>

  <x-tooltip :text="$row->sentExact()" :focusable="true" class="flex-none">
    <time
      datetime="{{ $row->sentIso() }}"
      class="border-b border-dotted border-hairline-strong text-xs whitespace-nowrap text-muted"
    >{{ $row->sentRelative() }}</time>
  </x-tooltip>
</div>
