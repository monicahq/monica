{{-- One vault, opened: what happened lately beside what needs doing and the people who matter. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\VaultDashboardViewModel $viewModel --}}
@php
  $vault = $viewModel->vault();
  $ceiling = $viewModel->ceilingMessage();
  $newLifeEventUrl = $viewModel->newLifeEventUrl();
@endphp
<x-shell :title="$viewModel->title()" full-width>
  <x-slot:breadcrumb>
    <x-breadcrumb.vault :vault="$vault" :items="[['label' => __('Dashboard')]]" />
  </x-slot:breadcrumb>

  <x-slot:sidebar>
    <x-vault.sidebar :user="$viewModel->user()" :vault="$vault" current="dashboard" />
  </x-slot:sidebar>

  <section @class(['flex flex-col gap-7', 'max-sm:pb-16' => $newLifeEventUrl !== null])>
    <x-page-header :title="__('Dashboard')">
      <x-slot:actions>
        @if ($newLifeEventUrl !== null)
          <div class="max-sm:hidden">
            <x-button :href="$newLifeEventUrl">
              <x-slot:icon><x-icon name="plus" :size="16" :stroke-width="1.6" /></x-slot:icon>
              {{ __('Add a life event') }}
            </x-button>
          </div>
        @endif

        <x-button.secondary
          :href="$ceiling === null ? $viewModel->newContactUrl() : null"
          type="button"
          :aria-disabled="$ceiling !== null ? 'true' : null"
          :aria-describedby="$ceiling !== null ? 'contact-ceiling' : null"
          data-turbo="true"
          class="max-sm:w-full"
        >
          <x-slot:icon>
            <x-icon name="plus" :size="16" />
          </x-slot:icon>

          {{ __('Add somebody') }}
        </x-button.secondary>
      </x-slot:actions>
    </x-page-header>

    @if ($newLifeEventUrl !== null)
      <div data-floating-action class="fixed bottom-4 left-1/2 z-20 w-max max-w-[calc(100vw-2rem)] -translate-x-1/2 sm:hidden print:hidden">
        <x-button :href="$newLifeEventUrl" size="floating" class="shadow-pop">
          <x-slot:icon><x-icon name="plus" :size="18" :stroke-width="1.6" /></x-slot:icon>
          {{ __('Add a life event') }}
        </x-button>
      </div>
    @endif

    @if ($ceiling !== null)
      <x-paywall-prompt :message="$ceiling" id="contact-ceiling" />
    @endif

    <div class="flex flex-wrap items-start gap-8">
      <div class="flex min-w-0 flex-[3_1_30rem] flex-col gap-5">
        <h2 class="sr-only">{{ __('Timeline') }}</h2>

        @include('app.vaults._timeline', ['timeline' => $viewModel->timeline()])
      </div>

      <aside class="flex max-w-full flex-[1_1_16rem] flex-col gap-8" aria-label="{{ __('At a glance') }}">
        @foreach ($viewModel->sections() as $section)
          @include('app.vaults._dashboard-section', ['section' => $section])
        @endforeach
      </aside>
    </div>
  </section>
</x-shell>
