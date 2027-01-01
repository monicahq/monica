{{-- The getting started guide unfolded: its progress and the steps of both sections. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\GettingStarted\GettingStartedGuideViewModel $viewModel --}}
@props([
  'viewModel',
])

<div {{ $attributes->class(['flex max-h-[min(32rem,calc(100dvh-10rem))] flex-col overflow-hidden rounded-lg border border-hairline bg-canvas shadow-pop']) }}>
  <div class="flex items-center gap-1.5 px-4 pt-3.5">
    <p aria-hidden="true" class="me-auto text-card-title text-ink">{{ __('Getting started') }}</p>

    <x-form
      method="put"
      :action="route('gettingStarted.update')"
      x-target="getting-started"
      x-on:submit="next = '[data-getting-started-expand]'"
    >
      <input type="hidden" name="is_minimized" value="1" />
      <x-icon-button type="submit" icon="chevron-down" align="right" :label="__('Minimise the guide')" data-getting-started-minimize />
    </x-form>

    <x-form
      method="delete"
      :action="route('gettingStarted.destroy')"
      x-target="getting-started"
      x-on:submit="next = 'page'"
    >
      <x-icon-button type="submit" icon="close" align="right" :label="__('Hide the guide')" />
    </x-form>
  </div>

  <div class="flex flex-col gap-2 border-b border-hairline px-4 pt-2 pb-3.5">
    <p aria-hidden="true" class="text-sm tabular-nums text-body">{{ $viewModel->progressLabel() }}</p>

    <div
      role="progressbar"
      aria-label="{{ __('Progress of the guide') }}"
      aria-valuemin="0"
      aria-valuemax="{{ $viewModel->stepCount() }}"
      aria-valuenow="{{ $viewModel->completedCount() }}"
      aria-valuetext="{{ $viewModel->progressLabel() }}"
      class="h-1 overflow-hidden rounded-full bg-hairline"
    >
      <div class="h-full bg-success" style="width: {{ $viewModel->percent() }}%"></div>
    </div>
  </div>

  <div class="flex flex-col gap-3 overflow-y-auto overscroll-contain px-2 py-3">
    @if ($viewModel->isCompleted())
      <div class="flex items-center justify-between gap-3 px-2">
        <p class="text-base font-semibold text-ink">{{ __('You’re all set!') }}</p>

        <x-form
          method="delete"
          :action="route('gettingStarted.destroy')"
          x-target="getting-started"
          x-on:submit="next = 'page'"
        >
          <x-button size="small">{{ __('Close the guide') }}</x-button>
        </x-form>
      </div>
    @endif

    @foreach ($viewModel->sections() as $section)
      <div class="flex flex-col gap-0.5">
        <h3 id="getting-started-{{ $section['key'] }}" class="px-2 pb-1 text-xs font-semibold text-muted">{{ $section['title'] }}</h3>

        <ul aria-labelledby="getting-started-{{ $section['key'] }}" class="flex flex-col">
          @foreach ($section['steps'] as $step)
            <li>
              @if ($step['isCompleted'])
                <span class="flex items-center gap-2.5 px-2 py-1.5 text-sm text-muted">
                  <x-icon name="check-circle" :size="16" :stroke-width="1.6" class="shrink-0 text-success" />
                  <span>{{ $step['label'] }} <span class="sr-only">({{ __('completed') }})</span></span>
                </span>
              @else
                <a href="{{ $step['url'] }}" data-turbo="true" class="focus-ring-inset flex items-center gap-2.5 rounded-md px-2 py-1.5 text-sm font-medium text-ink no-underline hover:bg-hover">
                  <span aria-hidden="true" class="mx-px size-3.5 shrink-0 rounded-full border-[1.5px] border-hairline-strong"></span>
                  <span class="me-auto">{{ $step['label'] }}</span>
                  <x-icon name="arrow-right" :size="14" :stroke-width="1.6" class="shrink-0 text-muted" />
                </a>
              @endif
            </li>
          @endforeach
        </ul>
      </div>
    @endforeach
  </div>
</div>
