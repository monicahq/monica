{{-- How many accounts joined over a period the administrator picks, and on which day most did. --}}
{{--
  SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Admin\OverviewAcquisition $acquisition --}}
@php
  $bars = $acquisition->bars();
  $readout = $acquisition->readout();
  $busiest = count($bars) - 1;
@endphp

<x-panel :title="__('Acquisition')" :subtitle="$acquisition->subtitle()" icon="people" :wrap="true" flush>
  <x-slot:action>
    <nav aria-label="{{ __('Period') }}" class="flex flex-wrap gap-2 sm:justify-end">
      @foreach ($acquisition->options() as $option)
        <x-chip :href="$option['url']" :selected="$option['selected']" data-turbo="true">{{ $option['label'] }}</x-chip>
      @endforeach
    </nav>
  </x-slot:action>

  <div class="space-y-6 p-4" x-data="acquisitionChart({ readout: @js($readout) })">
    <dl class="grid grid-cols-2 gap-4 sm:flex sm:gap-16">
      <div class="min-w-0 space-y-1">
        <dt class="text-sm text-muted">{{ __('New accounts') }}</dt>
        <dd class="text-[28px] leading-tight font-semibold tracking-[-0.02em] text-ink tabular-nums [overflow-wrap:anywhere]">{{ $acquisition->newAccountsLabel() }}</dd>
        <dd class="text-sm text-muted">{{ $acquisition->coverage() }}</dd>
      </div>

      <div class="min-w-0 space-y-1">
        <dt class="text-sm text-muted">{{ $acquisition->bestCaption() }}</dt>
        <dd class="text-[28px] leading-tight font-semibold tracking-[-0.02em] text-ink tabular-nums [overflow-wrap:anywhere]">{{ $acquisition->bestLabel() }}</dd>
        <dd class="min-h-5 text-sm text-muted">{{ $acquisition->bestWhen() }}</dd>
      </div>
    </dl>

    <div class="space-y-5">
      <p class="flex flex-wrap items-baseline gap-x-2 text-sm">
        <strong class="font-semibold text-ink" x-text="shown.phrase">{{ $readout['phrase'] }}</strong>
        <span class="text-muted" x-text="shown.when">{{ $readout['when'] }}</span>
      </p>

      <div class="grid grid-cols-[2rem_minmax(0,1fr)] gap-x-2">
        <div aria-hidden="true" class="relative h-44 font-mono text-2xs text-muted tabular-nums">
          @foreach ($acquisition->guides() as $guide)
            <span class="absolute inset-x-0 -translate-y-1/2 text-end" style="bottom: {{ $guide / $acquisition->ceiling() * 100 }}%">{{ $guide }}</span>
          @endforeach
        </div>

        <div class="relative h-44">
          <div aria-hidden="true" class="absolute inset-0">
            @foreach ($acquisition->guides() as $guide)
              <span @class(['absolute inset-x-0 border-t', 'border-hairline-strong' => $guide === 0, 'border-dashed border-hairline' => $guide !== 0]) style="bottom: {{ $guide / $acquisition->ceiling() * 100 }}%"></span>
            @endforeach
          </div>

          <div
            x-ref="bars"
            role="group"
            aria-label="{{ $acquisition->subtitle() }}"
            class="absolute inset-0 flex items-end gap-px sm:gap-0.5"
            @keydown="move($event)"
            @mouseleave="rest()"
            @focusout="leave($event)"
          >
            @foreach ($bars as $bar)
              <button
                type="button"
                tabindex="{{ $loop->last ? '0' : '-1' }}"
                aria-label="{{ $bar['phrase'] }}, {{ $bar['when'] }}"
                data-phrase="{{ $bar['phrase'] }}"
                data-when="{{ $bar['when'] }}"
                class="group focus-ring flex h-full min-w-0 flex-1 cursor-default items-end rounded-xs"
                @mouseenter="show($el)"
                @focus="show($el)"
                @click="show($el)"
              >
                <span @class(['block w-full rounded-t-xs transition-colors duration-(--duration-fast) motion-reduce:transition-none', 'min-h-0.5' => $bar['count'] > 0, 'bg-ink' => $bar['best'], 'bg-muted-soft group-hover:bg-body group-focus-visible:bg-body' => ! $bar['best']]) style="height: {{ $bar['height'] }}%"></span>
              </button>
            @endforeach
          </div>
        </div>

        <span></span>

        <div aria-hidden="true" class="relative mt-1.5 h-4 font-mono text-2xs whitespace-nowrap text-muted">
          @php
            $tickNumber = 0;
          @endphp

          @foreach ($bars as $bar)
            @if ($bar['tick'] !== null)
              <span
                @class(['absolute top-0', '-translate-x-1/2 rtl:translate-x-1/2' => ! $loop->first && ! $loop->last, 'max-sm:hidden' => $tickNumber % 2 === 1 && ! $loop->last])
                style="inset-inline-{{ $loop->last ? 'end: 0' : ($loop->first ? 'start: 0' : 'start: '.(($loop->index + 0.5) / count($bars) * 100).'%') }}"
              >{{ $bar['tick'] }}</span>

              @php
                $tickNumber++;
              @endphp
            @endif
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <x-slot:footer class="flex justify-end">
    <x-link :href="route('admin.accounts.index')" class="inline-flex items-center gap-1.5">
      {{ __('Open accounts') }}
      <x-icon name="arrow-right" :size="14" mirror />
    </x-link>
  </x-slot:footer>
</x-panel>
