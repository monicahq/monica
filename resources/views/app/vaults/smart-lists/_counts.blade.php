{{-- How many people each smart list holds, swapped into the column beside the screen once counted. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\SmartListCountsViewModel $viewModel --}}
<div>
  @foreach ($viewModel->counts() as $count)
    <span id="smart-list-count-{{ $count['id'] }}" class="ms-auto flex shrink-0 text-xs text-muted">
      @if ($count['warning'] !== null)
        <x-icon name="warning" :size="14" :label="$count['warning']" />
      @else
        {{ $count['count'] }}
      @endif
    </span>
  @endforeach
</div>
