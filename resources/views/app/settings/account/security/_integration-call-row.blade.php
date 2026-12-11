{{-- One request of the integration activity: what was asked, unfolding into what was recorded. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var array<string, mixed> $row --}}
<details class="group border-b border-hairline last:border-b-0">
  <summary class="focus-ring-inset grid cursor-pointer list-none grid-cols-[4.5rem_minmax(0,1fr)] items-center gap-x-3.5 gap-y-2 px-4 py-3 hover:bg-hover sm:grid-cols-[4.5rem_minmax(0,1fr)_auto] [&::-webkit-details-marker]:hidden">
    <x-timestamp :at="$row['startedAt']" class="font-mono text-sm text-ink-soft">{{ $row['time'] }}</x-timestamp>

    <span class="flex min-w-0 flex-col gap-0.5">
      <span class="line-clamp-2 text-sm font-medium text-pretty text-ink">{{ $row['description'] }}</span>
      <span class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
        <span class="font-medium text-body">{{ $row['connection'] }}</span>
        <span aria-hidden="true">·</span>
        <span>{{ $row['protocol'] }}</span>
        <span aria-hidden="true">·</span>
        <span class="font-mono">{{ $row['operationName'] }}</span>

        @if ($row['operation'] !== null)
          <span aria-hidden="true">·</span>
          <span>{{ $row['operation'] }}</span>
        @endif

        @if ($row['vault'] !== null)
          <span aria-hidden="true">·</span>
          <span>{{ $row['vault'] }}</span>
        @endif
      </span>
    </span>

    <span class="col-start-2 flex items-center gap-3 sm:col-start-auto">
      @if ($row['duration'] !== null)
        <span class="font-mono text-xs text-muted">{{ $row['duration'] }}</span>
      @endif

      <x-badge :tone="$row['tone']">{{ $row['result'] }}</x-badge>

      <x-icon name="chevron-down" :size="16" class="text-muted transition-transform duration-(--duration-fast) group-open:rotate-180 motion-reduce:transition-none" />
    </span>
  </summary>

  <div class="flex flex-col gap-4 px-4 pt-1 pb-5 sm:ps-24">
    @if ($row['reason'] !== null)
      <x-notice :tone="$row['tone'] === 'danger' ? 'danger' : 'warning'">{{ $row['reason'] }}</x-notice>
    @endif

    <x-detail-list label-style="caption">
      <x-detail-list.row :label="__('When')">{{ $row['when'] }}</x-detail-list.row>
      <x-detail-list.row :label="__('Connection')">
        {{ $row['connection'] }} ({{ $row['connectionType'] }}@if ($row['client'] !== null), {{ $row['client'] }}@endif)

        @if (! $row['isConnected'])
          <span class="text-muted">{{ __('No longer connected') }}</span>
        @endif
      </x-detail-list.row>
      <x-detail-list.row :label="__('Protocol')">{{ $row['protocol'] }}</x-detail-list.row>
      <x-detail-list.row :label="__('Tool or endpoint')"><span class="font-mono">{{ $row['operationName'] }}</span></x-detail-list.row>

      @if ($row['operation'] !== null)
        <x-detail-list.row :label="__('Operation')">{{ $row['operation'] }}</x-detail-list.row>
      @endif

      <x-detail-list.row :label="__('Result')">{{ $row['result'] }}</x-detail-list.row>

      @if ($row['http'] !== null)
        <x-detail-list.row :label="__('HTTP')"><span class="font-mono">{{ $row['http'] }}</span></x-detail-list.row>
      @endif

      @if ($row['vault'] !== null)
        <x-detail-list.row :label="__('Vault')">{{ $row['vault'] }}</x-detail-list.row>
      @endif

      @if ($row['duration'] !== null)
        <x-detail-list.row :label="__('Took')">{{ $row['duration'] }}</x-detail-list.row>
      @endif

      @if ($row['ipAddress'] !== null)
        <x-detail-list.row :label="__('IP address')"><span class="font-mono">{{ $row['ipAddress'] }}</span></x-detail-list.row>
      @endif

      <x-detail-list.row :label="__('Request identifier')"><span class="font-mono break-all">{{ $row['uuid'] }}</span></x-detail-list.row>
    </x-detail-list>

    <div class="grid gap-3 lg:grid-cols-2">
      <div class="flex min-w-0 flex-col gap-1.5">
        <x-caption id="parameters-{{ $row['uuid'] }}">{{ __('Identifiers named') }}</x-caption>
        <pre role="region" tabindex="0" aria-labelledby="parameters-{{ $row['uuid'] }}" class="focus-ring max-h-56 overflow-auto rounded-md border border-hairline bg-card px-3 py-2.5 font-mono text-xs break-all whitespace-pre-wrap text-ink-soft">{{ $row['parameters'] ?? __('Not recorded') }}</pre>

        @if ($row['parametersTruncated'])
          <p class="text-xs text-muted">{{ __('Truncated: only the beginning was kept.') }}</p>
        @endif
      </div>

      <div class="flex min-w-0 flex-col gap-1.5">
        <x-caption id="changes-{{ $row['uuid'] }}">{{ __('Changes it made') }}</x-caption>

        @if ($row['changes'] === [])
          <p class="text-sm text-muted">{{ __('No change was recorded in your log.') }}</p>
        @else
          <ul aria-labelledby="changes-{{ $row['uuid'] }}" class="flex flex-col gap-1 text-sm text-body">
            @foreach ($row['changes'] as $change)
              <li>{{ $change }}</li>
            @endforeach
          </ul>
        @endif
      </div>
    </div>
  </div>
</details>
