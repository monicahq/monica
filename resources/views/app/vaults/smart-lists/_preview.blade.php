{{-- Who the conditions being written gather, or why nobody can be shown yet. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\SmartListBuilderViewModel $viewModel --}}
@php
  $state = $viewModel->previewState();
@endphp
<div id="smart-list-preview" x-init="$dispatch('smart-list-issues', @js(['issues' => $viewModel->issues(), 'summary' => $viewModel->previewSummary(), 'reach' => $viewModel->reachLine()]))" class="dim-when-busy">
  <x-panel flush>
    <div class="flex flex-col items-start gap-1.5 border-b border-hairline px-4 py-3.5">
      <div class="flex w-full items-center justify-between gap-3">
        <h2 class="text-card-title text-ink">{{ __('Preview') }}</h2>

        @if ($viewModel->countBadge() !== null)
          <x-badge class="tabular-nums">{{ $viewModel->countBadge() }}</x-badge>
        @endif
      </div>

      @if ($state === 'people')
        <p class="text-sm text-pretty text-body">{{ $viewModel->countLine() }}</p>
      @endif

      @if ($viewModel->incompleteLine() !== null && $state !== 'on-hold')
        <p class="text-sm text-pretty text-muted">{{ $viewModel->incompleteLine() }}</p>
      @endif
    </div>

    @if ($state === 'on-hold')
      <div class="p-4">
        <x-notice tone="warning" icon="warning" :title="__('Results are on hold')">
          @foreach ($viewModel->onHoldReasons() as $reason)
            <p>{{ $reason }}</p>
          @endforeach
        </x-notice>
      </div>
    @elseif ($state === 'timed-out')
      <div class="p-4">
        <x-notice tone="warning" icon="warning">{{ __('These conditions took too long to compute. Try fewer, or narrower, conditions.') }}</x-notice>
      </div>
    @elseif ($state === 'nobody' || $state === 'no-condition')
      <div class="pt-2">
        <div aria-hidden="true" class="flex flex-col">
          @foreach ([['w-[62%]', 'w-[40%]', 'opacity-90'], ['w-[48%]', 'w-[52%]', 'opacity-60'], ['w-[56%]', 'w-[34%]', 'opacity-35']] as [$titleWidth, $detailWidth, $fade])
            <div class="flex items-center gap-3 px-4 py-2.5 {{ $fade }}">
              <span class="size-7.5 shrink-0 rounded-full border border-dashed border-hairline-strong"></span>

              <span class="flex flex-1 flex-col gap-1.5">
                <span class="h-2 rounded-xs bg-hover {{ $titleWidth }}"></span>
                <span class="h-1.5 rounded-xs bg-hairline-soft {{ $detailWidth }}"></span>
              </span>
            </div>
          @endforeach
        </div>

        <div class="flex flex-col items-center gap-2.5 px-6 pt-3 pb-6 text-center">
          <span class="flex size-12 -rotate-4 items-center justify-center rounded-lg border border-hairline bg-card text-body" aria-hidden="true">
            <x-icon name="search" :size="22" :stroke-width="1.5" />
          </span>

          @if ($state === 'nobody')
            <p class="mt-1 text-sm font-semibold text-ink">{{ __('Nobody matches yet') }}</p>
            <p class="max-w-[34ch] text-sm text-pretty text-muted">{{ __('Everyone who meets the conditions shows up here as you change them, before anything is saved.') }}</p>
          @else
            <p class="mt-1 text-sm font-semibold text-ink">{{ __('No conditions yet') }}</p>
            <p class="max-w-[34ch] text-sm text-pretty text-muted">{{ __('Add a condition to see who belongs.') }}</p>
          @endif
        </div>
      </div>
    @elseif ($state === 'people')
      <ul role="list" class="max-h-130 overflow-y-auto">
        @foreach ($viewModel->previewPeople() as $person)
          <li class="border-b border-hairline-soft last:border-b-0">
            <a href="{{ $person['url'] }}" data-turbo="true" class="flex w-full items-center gap-3 px-4 py-2.5 no-underline transition-colors duration-(--duration-fast) ease-out hover:bg-hover focus-ring-inset">
              <span class="flex size-7.5 shrink-0 items-center justify-center rounded-full border border-hairline bg-card text-[11px] font-semibold text-ink-soft" aria-hidden="true">{{ $person['initials'] }}</span>

              <span class="flex min-w-0 flex-col">
                <span class="text-base leading-[1.35] font-semibold text-ink" dir="auto">{{ $person['name'] }}</span>
                <span class="text-xs text-muted">{{ $person['details'] }}</span>
              </span>
            </a>
          </li>
        @endforeach
      </ul>

      @if ($viewModel->morePeopleLine() !== null)
        <p class="border-t border-hairline bg-card px-4 py-3 text-center text-sm text-muted">{{ $viewModel->morePeopleLine() }}</p>
      @endif
    @endif
  </x-panel>
</div>
