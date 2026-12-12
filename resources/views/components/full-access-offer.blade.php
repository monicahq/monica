{{-- A free account's limits, as a strip or as a card in the column, until its reader hides it for good. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{--
  @var \App\ViewModels\FullAccessOfferViewModel $viewModel
  @var string $variant
--}}
@props([
  'viewModel',
  'variant' => 'strip',
])

@php
  $tones = [
      'danger' => ['track' => 'bg-error-edge', 'fill' => 'bg-error', 'figure' => 'text-error'],
      'warning' => ['track' => 'bg-warning-edge', 'fill' => 'bg-warning', 'figure' => 'text-warning'],
      'neutral' => ['track' => 'bg-hairline', 'fill' => 'bg-ink', 'figure' => 'text-ink'],
  ];
@endphp

@if ($variant === 'card')
  <section
    aria-labelledby="full-access-offer-title"
    class="flex flex-col gap-3 rounded-lg border border-hairline bg-canvas p-3.5 shadow-panel print:hidden"
  >
    <div class="flex items-center justify-between gap-2">
      <h2 id="full-access-offer-title" class="text-sm font-semibold text-ink">{{ __('Free plan') }}</h2>

      <x-form method="put" :action="route('fullAccessOffer.update')">
        <x-icon-button type="submit" icon="close" align="right" :label="__('Hide this offer for good')" />
      </x-form>
    </div>

    @foreach ($viewModel->meters() as $meter)
      <div class="flex flex-col gap-1.5">
        <span id="full-access-offer-card-meter-{{ $loop->index }}" aria-hidden="true" class="text-sm text-body">{{ $meter['label'] }}</span>

        <div
          role="progressbar"
          aria-labelledby="full-access-offer-card-meter-{{ $loop->index }}"
          aria-valuemin="0"
          aria-valuemax="{{ $meter['limit'] }}"
          aria-valuenow="{{ min($meter['used'], $meter['limit']) }}"
          aria-valuetext="{{ $meter['description'] }}"
          class="h-1 overflow-hidden rounded-full {{ $tones[$meter['tone']]['track'] }}"
        >
          <div class="h-full {{ $tones[$meter['tone']]['fill'] }}" style="width: {{ $meter['percent'] }}%"></div>
        </div>
      </div>
    @endforeach

    <x-button :href="route('settings.billing.index')" data-turbo="true" size="small" class="w-full">
      {{ __('Upgrade your account') }}
    </x-button>
  </section>

@else
  <section
    aria-label="{{ __('Free plan usage') }}"
    class="flex flex-wrap items-center gap-x-6 gap-y-2 border-b border-hairline bg-card px-4 py-2.5 text-base sm:px-6 print:hidden"
  >
    <x-badge tone="info" class="uppercase tracking-wide">{{ __('Free plan') }}</x-badge>

    @foreach ($viewModel->meters() as $meter)
      <div class="flex items-center gap-2.5">
        <span id="full-access-offer-meter-{{ $loop->index }}" aria-hidden="true" class="text-body">{{ $meter['label'] }}</span>

        <div
          role="progressbar"
          aria-labelledby="full-access-offer-meter-{{ $loop->index }}"
          aria-valuemin="0"
          aria-valuemax="{{ $meter['limit'] }}"
          aria-valuenow="{{ min($meter['used'], $meter['limit']) }}"
          aria-valuetext="{{ $meter['description'] }}"
          class="h-1 w-16 overflow-hidden rounded-full sm:w-30 {{ $tones[$meter['tone']]['track'] }}"
        >
          <div class="h-full {{ $tones[$meter['tone']]['fill'] }}" style="width: {{ $meter['percent'] }}%"></div>
        </div>

        <span aria-hidden="true" class="font-medium tabular-nums {{ $tones[$meter['tone']]['figure'] }}">{{ $meter['used'] }} / {{ $meter['limit'] }}</span>
      </div>
    @endforeach

    <div class="ms-auto flex items-center gap-2">
      <x-button.secondary :href="route('settings.billing.index')" data-turbo="true" size="small">
        {{ __('Upgrade your account') }}
      </x-button.secondary>

      <x-form method="put" :action="route('fullAccessOffer.update')">
        <x-icon-button type="submit" icon="close" align="right" :label="__('Hide this offer for good')" />
      </x-form>
    </div>
  </section>
@endif
