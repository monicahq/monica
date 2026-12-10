{{-- What the Keep in touch board shows in a vault that holds no contact yet, and how it fills. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\KeepInTouchBoardViewModel $viewModel --}}
@php
  $ceiling = $viewModel->ceilingMessage();
  $steps = [
    [__('Add someone'), __('They start in Not decided yet.')],
    [__('Pick a rhythm'), __('Every week, every month, every three months, and so on.')],
    [__('Get a nudge'), __('When someone is overdue, you see it here.')],
  ];
@endphp
<x-panel :flush="true">
  <div class="flex flex-col items-center gap-8 px-6 py-14">
    <div class="flex max-w-115 flex-col items-center gap-3 text-center">
      <span class="flex size-12 items-center justify-center rounded-lg border border-hairline bg-card text-muted" aria-hidden="true">
        <x-icon name="people" :size="24" :stroke-width="1.5" />
      </span>

      <h2 class="mt-1 text-card-title text-ink">{{ __('Nobody to keep in touch with yet') }}</h2>

      <p class="text-sm text-pretty text-body">{{ __('This vault has no contacts. Once you add people, they land here so you can decide how often you want to hear from each of them, and Monica tells you when it has been too long.') }}</p>
    </div>

    <ol aria-label="{{ __('How it works') }}" class="grid w-full max-w-190 grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-6">
      @foreach ($steps as $index => [$step, $detail])
        <li class="flex flex-col gap-1 border-t border-hairline pt-3">
          <span class="font-mono text-xs text-muted" aria-hidden="true">{{ $index + 1 }}</span>
          <span class="text-sm font-semibold text-ink">{{ $step }}</span>
          <span class="text-sm text-muted">{{ $detail }}</span>
        </li>
      @endforeach
    </ol>

    <div class="flex flex-col items-center gap-3">
      <x-button
        :href="$ceiling === null ? $viewModel->newContactUrl() : null"
        type="button"
        :aria-disabled="$ceiling !== null ? 'true' : null"
        :aria-describedby="$ceiling !== null ? 'contact-ceiling' : null"
        data-turbo="true"
      >
        <x-slot:icon>
          <x-icon name="plus" :size="16" :stroke-width="1.6" />
        </x-slot:icon>

        {{ __('Add somebody') }}
      </x-button>

      @if ($ceiling !== null)
        <x-paywall-prompt :message="$ceiling" id="contact-ceiling" />
      @endif
    </div>
  </div>
</x-panel>
