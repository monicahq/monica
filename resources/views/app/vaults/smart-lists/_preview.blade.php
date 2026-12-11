{{-- Who the conditions being written gather, or why nobody can be shown yet. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\SmartListBuilderViewModel $viewModel --}}
@php
  $state = $viewModel->previewState();
@endphp
<div id="smart-list-preview" x-init="$dispatch('smart-list-issues', @js(['issues' => $viewModel->issues(), 'summary' => $viewModel->previewSummary()]))" class="flex flex-col gap-3 dim-when-busy">
  @if ($state === 'on-hold')
    <x-notice tone="warning" icon="warning" :title="__('Results are on hold')">
      @foreach ($viewModel->onHoldReasons() as $reason)
        <p>{{ $reason }}</p>
      @endforeach
    </x-notice>
  @elseif ($state === 'no-condition')
    <p class="text-sm text-muted">{{ __('Add a condition to see who belongs.') }}</p>
  @elseif ($state === 'timed-out')
    <x-notice tone="warning" icon="warning">{{ __('These conditions took too long to compute. Try fewer, or narrower, conditions.') }}</x-notice>
  @else
    <p class="text-base text-ink">{{ $viewModel->countLine() }}</p>
  @endif

  @if ($viewModel->incompleteLine() !== null && $state !== 'on-hold')
    <p class="text-sm text-muted">{{ $viewModel->incompleteLine() }}</p>
  @endif

  @if ($state === 'people')
    <ul role="list" class="flex flex-col divide-y divide-hairline rounded-md border border-hairline">
      @foreach ($viewModel->previewPeople() as $person)
        <li class="px-3 py-2">
          <a href="{{ $person['url'] }}" data-turbo="true" class="text-base text-ink no-underline focus-ring" dir="auto">{{ $person['name'] }}</a>
        </li>
      @endforeach
    </ul>

    @if ($viewModel->morePeopleLine() !== null)
      <p class="text-sm text-muted">{{ $viewModel->morePeopleLine() }}</p>
    @endif
  @endif
</div>
