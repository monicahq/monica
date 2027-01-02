{{-- The getting started guide, in the corner of every signed-in screen until the user hides it. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\GettingStarted\GettingStartedGuideViewModel $viewModel
  @var bool $raised  true lifts the guide above a bar at the foot of the screen
--}}
<div
  id="getting-started"
  x-sync
  x-data="{ next: null }"
  x-on:ajax:merged="
    if (next === null) return;
    const control = next === 'page' ? document.getElementById('main-content') : $root.querySelector(next);
    next = null;
    $nextTick(() => control?.focus());
  "
>
  @if ($viewModel->isShown())
    <section
      aria-labelledby="getting-started-title"
      data-getting-started="{{ $viewModel->display() }}"
      @class(['fixed end-4 z-10 w-80 max-w-[calc(100vw-2rem)] print:hidden sm:end-6', 'bottom-4 sm:bottom-6' => ! $raised, 'bottom-32 sm:bottom-22' => $raised])
    >
      <h2 id="getting-started-title" class="sr-only">{{ __('Getting started') }}</h2>

      @if ($viewModel->isMinimized() !== true)
        <x-getting-started.expanded :viewModel="$viewModel" @class(['max-sm:hidden' => $viewModel->isMinimized() === null]) />
      @endif

      @if ($viewModel->isMinimized() !== false)
        <x-getting-started.minimized :viewModel="$viewModel" @class(['sm:hidden' => $viewModel->isMinimized() === null]) />
      @endif

      <p class="sr-only" aria-live="polite">{{ $viewModel->isCompleted() ? __('You’re all set!') : $viewModel->progressLabel() }}</p>
    </section>
  @endif
</div>
