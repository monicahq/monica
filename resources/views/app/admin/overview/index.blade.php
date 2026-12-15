{{-- How the instance is doing, and the first thing an administrator sees. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Admin\OverviewViewModel $viewModel --}}
@use('App\Enums\EmailDeliveryStatusEnum')
<x-admin-layout :title="__('Overview')">
  <x-page-header :title="__('Overview')" :description="__('Who is joining, what the instance holds and whether its emails arrive.')">
    <x-slot:actions>
      <span class="flex items-center gap-1.5 font-mono text-xs text-muted">
        <x-icon name="clock" :size="15" />
        <x-timestamp :at="$viewModel->countedAtMoment()">{{ __('Counted at :time', ['time' => $viewModel->countedAt()]) }}</x-timestamp>
      </span>

      <x-button.secondary :href="route('admin.overview.index', ['period' => $viewModel->period()])" data-turbo="true" size="small">{{ __('Count again') }}</x-button.secondary>
    </x-slot:actions>
  </x-page-header>

  @if ($viewModel->isEmpty())
    <x-notice>
      {{ __('Nobody has signed up on this instance yet. Every figure below is zero because there is nothing to count, not because anything is wrong.') }}
    </x-notice>
  @endif

  <x-panel>
    <div class="flex flex-wrap items-center gap-x-4 gap-y-3">
      @if ($viewModel->nothingWaits())
        <span aria-hidden="true" class="flex size-9 shrink-0 items-center justify-center rounded-full border border-success-edge bg-success-tint text-success">
          <x-icon name="check" :size="16" :stroke-width="1.8" />
        </span>
      @endif

      <div class="min-w-0 flex-1 basis-60">
        <h2 class="text-card-title text-ink">{{ $viewModel->moderationTitle() }}</h2>
        <p class="text-sm text-pretty text-muted">{{ $viewModel->moderationBody() }}</p>
      </div>

      <x-button.secondary :href="route('admin.moderation.index')" data-turbo="true" size="small">{{ __('Open moderation') }}</x-button.secondary>
    </div>
  </x-panel>

  @include('app.admin.overview._acquisition', ['acquisition' => $viewModel->acquisition()])

  <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,380px),1fr))] gap-6">
    <x-panel :title="__('Activity')" :subtitle="__('Who used the instance lately')" icon="activity">
      @php
        $sentence = $viewModel->signedInSentence();
      @endphp

      <div class="space-y-3">
        <p class="flex flex-wrap items-baseline gap-x-2 text-body">
          @if ($sentence['before'] !== '')
            <span>{{ $sentence['before'] }}</span>
          @endif

          <span class="text-[28px] leading-tight font-semibold text-ink tabular-nums">{{ $viewModel->signedInRecently() }}</span>

          <span>{{ mb_trim($sentence['after']) }}</span>
        </p>

        <span
          role="meter"
          aria-valuemin="0"
          aria-valuemax="100"
          aria-valuenow="{{ $viewModel->signedInShare() }}"
          aria-label="{{ $viewModel->signedInShareSentence() }}"
          class="block h-2.5 w-full overflow-hidden rounded-full bg-hairline-soft"
        >
          <span class="block h-full rounded-full bg-ink" style="width: {{ $viewModel->signedInShare() }}%"></span>
        </span>

        <p class="text-sm text-muted">{{ $viewModel->signedInShareSentence() }}</p>
      </div>
    </x-panel>

    <x-panel :title="__('Email delivery')" :subtitle="__('What the mail provider reported back')" icon="mail">
      @php
        $hatch = 'bg-[repeating-linear-gradient(-45deg,var(--muted-soft)_0_4px,var(--hairline-strong)_4px_8px)]';

        $statuses = [
          [EmailDeliveryStatusEnum::Delivered, __('Delivered'), 'bg-success'],
          [EmailDeliveryStatusEnum::Bounced, __('Bounced'), 'bg-error'],
          [EmailDeliveryStatusEnum::Complained, __('Marked as spam'), 'bg-warning'],
          [EmailDeliveryStatusEnum::Sent, __('On its way'), $hatch],
        ];
      @endphp

      <div class="space-y-3">
        @if ($viewModel->deliveredShare() === null)
          <p class="text-body">{{ __('No email sent yet.') }}</p>
        @else
          <p class="flex flex-wrap items-baseline gap-x-2 text-body">
            <span class="text-[28px] leading-tight font-semibold text-ink tabular-nums">{{ $viewModel->deliveredShare() }}</span>

            <span>{{ $viewModel->deliveredSentence() }}</span>
          </p>
        @endif

        <div role="img" aria-label="{{ $viewModel->emailSummary() }}" class="flex h-2.5 overflow-hidden rounded-full bg-hairline-soft">
          @foreach ($statuses as [$status, $label, $fill])
            @if ($viewModel->emailShares()[$status->value] > 0)
              <span class="{{ $fill }}" style="width: {{ $viewModel->emailShares()[$status->value] }}%"></span>
            @endif
          @endforeach
        </div>

        <dl class="grid grid-cols-1 gap-x-6 gap-y-2 sm:grid-cols-2">
          @foreach ($statuses as [$status, $label, $fill])
            <div class="flex items-center justify-between gap-3">
              <dt class="flex items-center gap-2 text-body">
                <span aria-hidden="true" class="size-2.5 shrink-0 rounded-full {{ $fill }}"></span>
                {{ $label }}
              </dt>

              <dd class="font-semibold text-ink tabular-nums">{{ $viewModel->emailCountLabel($status) }}</dd>
            </div>
          @endforeach
        </dl>
      </div>
    </x-panel>
  </div>

  <x-panel :title="__('What the instance holds')" :subtitle="__('All time, since the instance was installed.')" icon="layers" flush>
    <dl class="grid grid-cols-2 gap-px bg-hairline sm:grid-cols-3 lg:grid-cols-6">
      @foreach ($viewModel->holds() as $figure)
        <div class="min-w-0 space-y-1 bg-canvas p-4">
          <dt class="text-sm text-muted">{{ $figure['label'] }}</dt>

          <dd class="text-[22px] font-semibold tracking-[-0.02em] text-ink tabular-nums [overflow-wrap:anywhere]">{{ $figure['value'] }}</dd>
        </div>
      @endforeach
    </dl>
  </x-panel>
</x-admin-layout>
